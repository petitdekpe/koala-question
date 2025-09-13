const express = require('express');
const sqlite3 = require('sqlite3').verbose();
const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
const cors = require('cors');
const rateLimit = require('express-rate-limit');
const path = require('path');

const app = express();
const PORT = process.env.PORT || 3000;
const JWT_SECRET = process.env.JWT_SECRET || 'votre-cle-secrete-changez-la-en-production';

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.static(path.join(__dirname, 'public')));

// Rate limiting
const limiter = rateLimit({
  windowMs: 15 * 60 * 1000, // 15 minutes
  max: 100 // limit each IP to 100 requests per windowMs
});
app.use(limiter);

// Rate limiting for login
const loginLimiter = rateLimit({
  windowMs: 15 * 60 * 1000, // 15 minutes
  max: 5, // limit each IP to 5 login attempts per windowMs
  skipSuccessfulRequests: true
});

// Initialize SQLite database
const db = new sqlite3.Database('./questions.db', (err) => {
  if (err) {
    console.error('Erreur lors de l\'ouverture de la base de données:', err.message);
  } else {
    console.log('Connecté à la base de données SQLite.');
  }
});

// Create tables
db.serialize(() => {
  // Table des questions
  db.run(`CREATE TABLE IF NOT EXISTS questions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date TEXT UNIQUE NOT NULL,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    success_type TEXT NOT NULL,
    success_content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  )`);
  
  // Table des administrateurs
  db.run(`CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  )`);
  
  // Table des réponses utilisateurs (pour empêcher plusieurs tentatives par jour)
  db.run(`CREATE TABLE IF NOT EXISTS user_answers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_ip TEXT NOT NULL,
    question_date TEXT NOT NULL,
    answered_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_ip, question_date)
  )`);
  
  // Créer un admin par défaut si aucun n'existe
  db.get("SELECT COUNT(*) as count FROM admins", (err, row) => {
    if (!err && row.count === 0) {
      const defaultPassword = 'admin123';
      bcrypt.hash(defaultPassword, 10, (err, hash) => {
        if (!err) {
          db.run("INSERT INTO admins (username, password_hash) VALUES (?, ?)", 
            ['admin', hash], (err) => {
              if (!err) {
                console.log('Admin par défaut créé - Username: admin, Password: admin123');
                console.log('IMPORTANT: Changez ce mot de passe dès que possible !');
              }
            });
        }
      });
    }
  });
  
  // Ajouter une question d'exemple
  const today = new Date().toISOString().split('T')[0];
  db.get("SELECT COUNT(*) as count FROM questions WHERE date = ?", [today], (err, row) => {
    if (!err && row.count === 0) {
      db.run(`INSERT INTO questions (date, question, answer, success_type, success_content) 
              VALUES (?, ?, ?, ?, ?)`, 
        [today, 'Quelle est la capitale de la France ?', 'Paris', 'text', 
         'Bravo ! Tu as trouvé la bonne réponse ! 🎉 Paris est effectivement la capitale de la France.']);
    }
  });
});

// Middleware d'authentification
const authenticateToken = (req, res, next) => {
  const authHeader = req.headers['authorization'];
  const token = authHeader && authHeader.split(' ')[1];

  if (!token) {
    return res.status(401).json({ error: 'Token d\'accès requis' });
  }

  jwt.verify(token, JWT_SECRET, (err, user) => {
    if (err) {
      return res.status(403).json({ error: 'Token invalide' });
    }
    req.user = user;
    next();
  });
};

// Routes d'authentification

// Login admin
app.post('/api/admin/login', loginLimiter, (req, res) => {
  const { username, password } = req.body;
  
  if (!username || !password) {
    return res.status(400).json({ error: 'Nom d\'utilisateur et mot de passe requis' });
  }
  
  db.get("SELECT * FROM admins WHERE username = ?", [username], (err, admin) => {
    if (err) {
      return res.status(500).json({ error: 'Erreur de base de données' });
    }
    
    if (!admin) {
      return res.status(401).json({ error: 'Identifiants invalides' });
    }
    
    bcrypt.compare(password, admin.password_hash, (err, match) => {
      if (err) {
        return res.status(500).json({ error: 'Erreur de vérification' });
      }
      
      if (!match) {
        return res.status(401).json({ error: 'Identifiants invalides' });
      }
      
      const token = jwt.sign(
        { id: admin.id, username: admin.username },
        JWT_SECRET,
        { expiresIn: '24h' }
      );
      
      res.json({ token, username: admin.username });
    });
  });
});

// Vérifier le token
app.get('/api/admin/verify', authenticateToken, (req, res) => {
  res.json({ username: req.user.username });
});

// Routes pour les questions

// Obtenir la question du jour
app.get('/api/question/today', (req, res) => {
  const today = new Date().toISOString().split('T')[0];
  
  db.get("SELECT date, question FROM questions WHERE date = ?", [today], (err, question) => {
    if (err) {
      return res.status(500).json({ error: 'Erreur de base de données' });
    }
    
    if (!question) {
      return res.status(404).json({ error: 'Aucune question pour aujourd\'hui' });
    }
    
    res.json(question);
  });
});

// Vérifier si l'utilisateur a déjà répondu aujourd'hui
app.get('/api/question/answered', (req, res) => {
  const today = new Date().toISOString().split('T')[0];
  const userIp = req.ip;
  
  db.get("SELECT * FROM user_answers WHERE user_ip = ? AND question_date = ?", 
    [userIp, today], (err, answer) => {
      if (err) {
        return res.status(500).json({ error: 'Erreur de base de données' });
      }
      
      res.json({ hasAnswered: !!answer });
    });
});

// Soumettre une réponse
app.post('/api/question/answer', (req, res) => {
  const { answer } = req.body;
  const today = new Date().toISOString().split('T')[0];
  const userIp = req.ip;
  
  if (!answer) {
    return res.status(400).json({ error: 'Réponse requise' });
  }
  
  // Vérifier si l'utilisateur a déjà répondu
  db.get("SELECT * FROM user_answers WHERE user_ip = ? AND question_date = ?", 
    [userIp, today], (err, existingAnswer) => {
      if (err) {
        return res.status(500).json({ error: 'Erreur de base de données' });
      }
      
      if (existingAnswer) {
        return res.status(409).json({ error: 'Vous avez déjà répondu aujourd\'hui' });
      }
      
      // Obtenir la question et la réponse correcte
      db.get("SELECT * FROM questions WHERE date = ?", [today], (err, question) => {
        if (err) {
          return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        if (!question) {
          return res.status(404).json({ error: 'Aucune question pour aujourd\'hui' });
        }
        
        const isCorrect = answer.toLowerCase().trim() === question.answer.toLowerCase().trim();
        
        if (isCorrect) {
          // Marquer que l'utilisateur a répondu
          db.run("INSERT INTO user_answers (user_ip, question_date) VALUES (?, ?)", 
            [userIp, today], (err) => {
              if (err) {
                return res.status(500).json({ error: 'Erreur de base de données' });
              }
              
              res.json({
                correct: true,
                successType: question.success_type,
                successContent: question.success_content
              });
            });
        } else {
          res.json({ correct: false });
        }
      });
    });
});

// Marquer comme terminé (après 3 échecs)
app.post('/api/question/finished', (req, res) => {
  const today = new Date().toISOString().split('T')[0];
  const userIp = req.ip;
  
  db.run("INSERT OR IGNORE INTO user_answers (user_ip, question_date) VALUES (?, ?)", 
    [userIp, today], (err) => {
      if (err) {
        return res.status(500).json({ error: 'Erreur de base de données' });
      }
      
      // Obtenir la bonne réponse
      db.get("SELECT answer FROM questions WHERE date = ?", [today], (err, question) => {
        if (err) {
          return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        res.json({ correctAnswer: question ? question.answer : 'Inconnue' });
      });
    });
});

// Routes d'administration (protégées)

// Obtenir toutes les questions
app.get('/api/admin/questions', authenticateToken, (req, res) => {
  db.all("SELECT * FROM questions ORDER BY date DESC", (err, questions) => {
    if (err) {
      return res.status(500).json({ error: 'Erreur de base de données' });
    }
    
    res.json(questions);
  });
});

// Ajouter une question
app.post('/api/admin/questions', authenticateToken, (req, res) => {
  const { date, question, answer, successType, successContent } = req.body;
  
  if (!date || !question || !answer || !successType || !successContent) {
    return res.status(400).json({ error: 'Tous les champs sont requis' });
  }
  
  db.run(`INSERT INTO questions (date, question, answer, success_type, success_content) 
          VALUES (?, ?, ?, ?, ?)`,
    [date, question, answer, successType, successContent], function(err) {
      if (err) {
        if (err.message.includes('UNIQUE constraint failed')) {
          return res.status(409).json({ error: 'Une question existe déjà pour cette date' });
        }
        return res.status(500).json({ error: 'Erreur de base de données' });
      }
      
      res.json({ 
        id: this.lastID,
        message: 'Question ajoutée avec succès'
      });
    });
});

// Supprimer une question
app.delete('/api/admin/questions/:id', authenticateToken, (req, res) => {
  const { id } = req.params;
  
  db.run("DELETE FROM questions WHERE id = ?", [id], function(err) {
    if (err) {
      return res.status(500).json({ error: 'Erreur de base de données' });
    }
    
    if (this.changes === 0) {
      return res.status(404).json({ error: 'Question non trouvée' });
    }
    
    res.json({ message: 'Question supprimée avec succès' });
  });
});

// Changer le mot de passe admin
app.post('/api/admin/change-password', authenticateToken, (req, res) => {
  const { currentPassword, newPassword } = req.body;
  
  if (!currentPassword || !newPassword) {
    return res.status(400).json({ error: 'Mot de passe actuel et nouveau mot de passe requis' });
  }
  
  if (newPassword.length < 6) {
    return res.status(400).json({ error: 'Le nouveau mot de passe doit contenir au moins 6 caractères' });
  }
  
  db.get("SELECT * FROM admins WHERE id = ?", [req.user.id], (err, admin) => {
    if (err) {
      return res.status(500).json({ error: 'Erreur de base de données' });
    }
    
    bcrypt.compare(currentPassword, admin.password_hash, (err, match) => {
      if (err) {
        return res.status(500).json({ error: 'Erreur de vérification' });
      }
      
      if (!match) {
        return res.status(401).json({ error: 'Mot de passe actuel incorrect' });
      }
      
      bcrypt.hash(newPassword, 10, (err, hash) => {
        if (err) {
          return res.status(500).json({ error: 'Erreur de hashage' });
        }
        
        db.run("UPDATE admins SET password_hash = ? WHERE id = ?", 
          [hash, req.user.id], (err) => {
            if (err) {
              return res.status(500).json({ error: 'Erreur de base de données' });
            }
            
            res.json({ message: 'Mot de passe changé avec succès' });
          });
      });
    });
  });
});

// Route pour servir le fichier HTML principal
app.get('/', (req, res) => {
  res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

// Gestion des erreurs 404
app.use((req, res) => {
  res.status(404).json({ error: 'Route non trouvée' });
});

// Gestion des erreurs globales
app.use((err, req, res, next) => {
  console.error(err.stack);
  res.status(500).json({ error: 'Erreur interne du serveur' });
});

// Fermer la base de données proprement
process.on('SIGINT', () => {
  db.close((err) => {
    if (err) {
      console.error(err.message);
    }
    console.log('Connexion à la base de données fermée.');
    process.exit(0);
  });
});

app.listen(PORT, () => {
  console.log(`Serveur démarré sur le port ${PORT}`);
  console.log(`Accédez à l'application sur http://localhost:${PORT}`);
});