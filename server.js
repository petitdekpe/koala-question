const express = require('express');
const sqlite3 = require('sqlite3').verbose();
const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
const cors = require('cors');
const rateLimit = require('express-rate-limit');
const path = require('path');

const app = express();
const PORT = process.env.PORT || 5555;
const JWT_SECRET = process.env.JWT_SECRET || 'your-secret-key-change-this-in-production';

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.static('public'));

// Rate limiting - simplified
const limiter = rateLimit({
    windowMs: 15 * 60 * 1000, // 15 minutes
    max: 100, // limit each IP to 100 requests per windowMs
    standardHeaders: true,
    legacyHeaders: false,
});
app.use(limiter);

// Database setup
const db = new sqlite3.Database('./questions.db', (err) => {
    if (err) {
        console.error('Erreur connexion base de données:', err);
    } else {
        console.log('Connecté à la base de données SQLite.');
        initializeDatabase();
    }
});

// Initialize database
function initializeDatabase() {
    console.log('Initialisation de la base de données...');
    
    // Questions table - force recreate to fix schema
    db.run(`DROP TABLE IF EXISTS questions`, (err) => {
        if (err) {
            console.log('Erreur suppression table questions:', err);
        } else {
            console.log('Table questions supprimée');
        }
        
        // Create fresh table with correct schema
        db.run(`CREATE TABLE questions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            date TEXT UNIQUE NOT NULL,
            question TEXT NOT NULL,
            correct_answer TEXT NOT NULL,
            success_type TEXT DEFAULT 'text',
            success_content TEXT DEFAULT 'Félicitations ! Vous avez trouvé la bonne réponse !',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )`, (err) => {
            if (err) {
                console.log('Erreur création table questions:', err);
            } else {
                console.log('Table questions créée avec succès');
            }
        });
    });

    // Users table (admin)
    db.run(`CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL,
        role TEXT DEFAULT 'admin',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )`, (err) => {
        if (err) {
            console.log('Erreur création table users:', err);
        } else {
            console.log('Table users créée/vérifiée');
            // Create default admin if no users exist
            db.get('SELECT COUNT(*) as count FROM users', (err, row) => {
                if (!err && row && row.count === 0) {
                    bcrypt.hash('admin123', 10, (err, hash) => {
                        if (!err) {
                            db.run('INSERT INTO users (username, password_hash) VALUES (?, ?)', 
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
        }
    });

    // User answers table - force recreate
    db.run(`DROP TABLE IF EXISTS user_answers`, (err) => {
        if (err) {
            console.log('Erreur suppression table user_answers:', err);
        } else {
            console.log('Table user_answers supprimée');
        }
        
        // Create fresh table
        db.run(`CREATE TABLE user_answers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_ip TEXT NOT NULL,
            question_date TEXT NOT NULL,
            attempts INTEGER DEFAULT 0,
            is_correct BOOLEAN DEFAULT FALSE,
            finished BOOLEAN DEFAULT FALSE,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )`, (err) => {
            if (err) {
                console.log('Erreur création table user_answers:', err);
            } else {
                console.log('Table user_answers créée avec succès');
            }
        });
    });

    // Add a default question for today if none exists
    const today = new Date().toISOString().split('T')[0];
    db.get('SELECT COUNT(*) as count FROM questions WHERE date = ?', [today], (err, row) => {
        if (!err && row && row.count === 0) {
            db.run('INSERT INTO questions (date, question, correct_answer) VALUES (?, ?, ?)',
                   [today, 'Quelle est la capitale de la France ?', 'Paris'], (err) => {
                if (!err) {
                    console.log('Question d\'exemple ajoutée pour aujourd\'hui');
                }
            });
        }
    });
}

// Middleware to verify JWT token
function authenticateToken(req, res, next) {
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
}

// Get today's date in YYYY-MM-DD format
function getTodayDate() {
    return new Date().toISOString().split('T')[0];
}

// Get client IP - simplified
function getClientIP(req) {
    return '127.0.0.1'; // Use localhost for development
}

// API Routes

// Get today's question
app.get('/api/question/today', (req, res) => {
    const today = getTodayDate();
    
    db.get('SELECT id, question, date FROM questions WHERE date = ?', [today], (err, row) => {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        if (!row) {
            return res.status(404).json({ error: 'Aucune question pour aujourd\'hui' });
        }
        
        res.json({
            id: row.id,
            question: row.question,
            date: row.date
        });
    });
});

// Check if user already answered today
app.get('/api/question/answered', (req, res) => {
    const today = getTodayDate();
    const userIP = getClientIP(req);
    
    db.get('SELECT attempts, is_correct, finished FROM user_answers WHERE user_ip = ? AND question_date = ?', 
           [userIP, today], (err, row) => {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        if (!row) {
            return res.json({ answered: false, attempts: 0, finished: false });
        }
        
        res.json({
            answered: row.attempts > 0,
            attempts: row.attempts,
            is_correct: row.is_correct,
            finished: row.finished
        });
    });
});

// Submit answer
app.post('/api/question/answer', (req, res) => {
    const { answer } = req.body;
    const today = getTodayDate();
    const userIP = getClientIP(req);
    
    if (!answer) {
        return res.status(400).json({ error: 'Réponse requise' });
    }
    
    // Get today's question
    db.get('SELECT correct_answer, success_type, success_content FROM questions WHERE date = ?', 
           [today], (err, question) => {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        if (!question) {
            return res.status(404).json({ error: 'Aucune question pour aujourd\'hui' });
        }
        
        // Check current attempts
        db.get('SELECT attempts, finished FROM user_answers WHERE user_ip = ? AND question_date = ?',
               [userIP, today], (err, userAnswer) => {
            if (err) {
                return res.status(500).json({ error: 'Erreur de base de données' });
            }
            
            const currentAttempts = userAnswer ? userAnswer.attempts : 0;
            const isFinished = userAnswer ? userAnswer.finished : false;
            
            if (isFinished || currentAttempts >= 3) {
                return res.status(400).json({ error: 'Vous avez déjà terminé cette question' });
            }
            
            const isCorrect = answer.toLowerCase().trim() === question.correct_answer.toLowerCase().trim();
            const newAttempts = currentAttempts + 1;
            const finished = isCorrect || newAttempts >= 3;
            
            if (userAnswer) {
                // Update existing record
                db.run('UPDATE user_answers SET attempts = ?, is_correct = ?, finished = ? WHERE user_ip = ? AND question_date = ?',
                       [newAttempts, isCorrect, finished, userIP, today], (err) => {
                    if (err) {
                        return res.status(500).json({ error: 'Erreur de base de données' });
                    }
                    
                    respondWithResult(res, isCorrect, newAttempts, finished, question);
                });
            } else {
                // Insert new record
                db.run('INSERT INTO user_answers (user_ip, question_date, attempts, is_correct, finished) VALUES (?, ?, ?, ?, ?)',
                       [userIP, today, newAttempts, isCorrect, finished], (err) => {
                    if (err) {
                        return res.status(500).json({ error: 'Erreur de base de données' });
                    }
                    
                    respondWithResult(res, isCorrect, newAttempts, finished, question);
                });
            }
        });
    });
});

function respondWithResult(res, isCorrect, attempts, finished, question) {
    if (isCorrect) {
        res.json({
            correct: true,
            attempts: attempts,
            finished: true,
            success_type: question.success_type,
            success_content: question.success_content
        });
    } else if (finished) {
        res.json({
            correct: false,
            attempts: attempts,
            finished: true,
            message: 'Désolé, vous avez épuisé vos 3 tentatives. Revenez demain !'
        });
    } else {
        res.json({
            correct: false,
            attempts: attempts,
            finished: false,
            remaining: 3 - attempts,
            message: `Mauvaise réponse. Il vous reste ${3 - attempts} tentative(s).`
        });
    }
}

// Mark question as finished (for early quit)
app.post('/api/question/finished', (req, res) => {
    const today = getTodayDate();
    const userIP = getClientIP(req);
    
    db.run('UPDATE user_answers SET finished = 1 WHERE user_ip = ? AND question_date = ?',
           [userIP, today], (err) => {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        res.json({ success: true });
    });
});

// Public stats for today
app.get('/api/stats/today', (req, res) => {
    const today = getTodayDate();
    
    db.all(`SELECT 
                COUNT(*) as total_attempts,
                COUNT(CASE WHEN is_correct = 1 THEN 1 END) as correct_answers,
                COUNT(DISTINCT user_ip) as unique_users
            FROM user_answers 
            WHERE question_date = ?`, [today], (err, rows) => {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        const stats = rows[0];
        res.json({
            total_attempts: stats.total_attempts,
            correct_answers: stats.correct_answers,
            unique_users: stats.unique_users,
            success_rate: stats.total_attempts > 0 ? Math.round((stats.correct_answers / stats.total_attempts) * 100) : 0
        });
    });
});

// Admin login
app.post('/api/admin/login', (req, res) => {
    const { username, password } = req.body;
    
    if (!username || !password) {
        return res.status(400).json({ error: 'Nom d\'utilisateur et mot de passe requis' });
    }
    
    db.get('SELECT id, username, password_hash FROM users WHERE username = ?', [username], (err, user) => {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        if (!user) {
            return res.status(401).json({ error: 'Identifiants invalides' });
        }
        
        bcrypt.compare(password, user.password_hash, (err, result) => {
            if (err) {
                return res.status(500).json({ error: 'Erreur de vérification' });
            }
            
            if (!result) {
                return res.status(401).json({ error: 'Identifiants invalides' });
            }
            
            const token = jwt.sign(
                { id: user.id, username: user.username },
                JWT_SECRET,
                { expiresIn: '24h' }
            );
            
            res.json({ token: token, username: user.username });
        });
    });
});

// Admin: Get all questions
app.get('/api/admin/questions', authenticateToken, (req, res) => {
    db.all('SELECT * FROM questions ORDER BY date DESC', (err, rows) => {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        res.json(rows);
    });
});

// Admin: Add question
app.post('/api/admin/questions', authenticateToken, (req, res) => {
    const { date, question, correct_answer, success_type, success_content } = req.body;
    
    // Debug: log received data
    console.log('Données reçues côté serveur:', req.body);
    console.log('date:', date, 'question:', question, 'correct_answer:', correct_answer);
    
    if (!date || !question || !correct_answer) {
        return res.status(400).json({ error: 'Date, question et réponse sont requises' });
    }
    
    console.log('Tentative d\'insertion avec les valeurs:', [date, question, correct_answer, success_type || 'text', success_content || 'Félicitations !']);
    
    db.run('INSERT INTO questions (date, question, correct_answer, success_type, success_content) VALUES (?, ?, ?, ?, ?)',
           [date, question, correct_answer, success_type || 'text', success_content || 'Félicitations !'], 
           function(err) {
        if (err) {
            console.log('Erreur d\'insertion:', err);
            if (err.code === 'SQLITE_CONSTRAINT') {
                return res.status(400).json({ error: 'Une question existe déjà pour cette date' });
            }
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        console.log('Insertion réussie avec ID:', this.lastID);
        res.json({ id: this.lastID, message: 'Question ajoutée avec succès' });
    });
});

// Admin: Delete question
app.delete('/api/admin/questions/:id', authenticateToken, (req, res) => {
    const questionId = req.params.id;
    
    db.run('DELETE FROM questions WHERE id = ?', [questionId], function(err) {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        if (this.changes === 0) {
            return res.status(404).json({ error: 'Question non trouvée' });
        }
        
        res.json({ message: 'Question supprimée avec succès' });
    });
});

// Admin: Change password
app.post('/api/admin/change-password', authenticateToken, (req, res) => {
    const { current_password, new_password } = req.body;
    
    if (!current_password || !new_password) {
        return res.status(400).json({ error: 'Mot de passe actuel et nouveau mot de passe requis' });
    }
    
    if (new_password.length < 6) {
        return res.status(400).json({ error: 'Le nouveau mot de passe doit contenir au moins 6 caractères' });
    }
    
    db.get('SELECT password_hash FROM users WHERE id = ?', [req.user.id], (err, user) => {
        if (err) {
            return res.status(500).json({ error: 'Erreur de base de données' });
        }
        
        if (!user) {
            return res.status(404).json({ error: 'Utilisateur non trouvé' });
        }
        
        bcrypt.compare(current_password, user.password_hash, (err, result) => {
            if (err) {
                return res.status(500).json({ error: 'Erreur de vérification' });
            }
            
            if (!result) {
                return res.status(401).json({ error: 'Mot de passe actuel incorrect' });
            }
            
            bcrypt.hash(new_password, 10, (err, hash) => {
                if (err) {
                    return res.status(500).json({ error: 'Erreur de hachage' });
                }
                
                db.run('UPDATE users SET password_hash = ? WHERE id = ?', [hash, req.user.id], (err) => {
                    if (err) {
                        return res.status(500).json({ error: 'Erreur de base de données' });
                    }
                    
                    res.json({ message: 'Mot de passe modifié avec succès' });
                });
            });
        });
    });
});

// Serve main page
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

// Handle 404 for API routes
app.use('/api/*', (req, res) => {
    res.status(404).json({ error: 'Route API non trouvée' });
});

// Serve static files for other routes
app.use('*', (req, res) => {
    res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

// Start server
app.listen(PORT, () => {
    console.log(`Serveur démarré sur http://localhost:${PORT}`);
});