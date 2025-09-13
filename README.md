# Questions Quotidiennes - Application Web

Une application web interactive qui propose une question par jour avec système de réponses à tentatives limitées et interface d'administration sécurisée.

## 🌟 Fonctionnalités

### Pour les utilisateurs
- **Question quotidienne** : Une nouvelle question chaque jour
- **Système de tentatives** : 3 essais maximum par question
- **Feedback personnalisé** : Messages de succès en texte, audio ou vidéo
- **Prévention des doublons** : Impossible de répondre plusieurs fois le même jour

### Pour les administrateurs
- **Authentification sécurisée** : Login avec nom d'utilisateur et mot de passe
- **Gestion des questions** : Ajouter, supprimer et organiser les questions par date
- **Messages personnalisés** : Configurer les réponses de succès (texte/audio/vidéo)
- **Changement de mot de passe** : Sécurité renforcée

## 🚀 Installation et Configuration

### Prérequis
- Node.js (version 14 ou supérieure)
- npm ou yarn

### Installation

1. **Cloner ou télécharger le projet**
   ```bash
   cd questions-quotidiennes
   ```

2. **Installer les dépendances**
   ```bash
   npm install
   ```

3. **Démarrer le serveur**
   ```bash
   npm start
   ```
   
   Ou en mode développement avec auto-restart :
   ```bash
   npm run dev
   ```

4. **Accéder à l'application**
   Ouvrez votre navigateur et allez sur : `http://localhost:3000`

## 🔐 Compte Administrateur par Défaut

**⚠️ IMPORTANT - SÉCURITÉ**

Un compte administrateur par défaut est créé automatiquement :
- **Nom d'utilisateur** : `admin`
- **Mot de passe** : `admin123`

**🔑 CHANGEZ CE MOT DE PASSE IMMÉDIATEMENT** après la première connexion via l'interface d'administration.

## 📁 Structure du Projet

```
questions-quotidiennes/
├── server.js              # Serveur Express et API
├── package.json            # Dépendances et scripts
├── questions.db           # Base de données SQLite (créée automatiquement)
├── public/
│   └── index.html         # Interface utilisateur
└── README.md              # Ce fichier
```

## 🔧 Configuration

### Variables d'environnement (optionnelles)

Créez un fichier `.env` pour personnaliser :
```
PORT=3000
JWT_SECRET=votre-cle-secrete-super-secure
```

### Base de données

L'application utilise SQLite avec création automatique des tables :
- `questions` : Stockage des questions et réponses
- `admins` : Comptes administrateurs
- `user_answers` : Suivi des réponses utilisateurs

## 🎯 Utilisation

### Pour les visiteurs
1. Cliquez sur "Question du jour"
2. Saisissez votre réponse
3. Vous avez 3 tentatives maximum
4. Profitez du message de félicitations ou réessayez demain !

### Pour les administrateurs
1. Cliquez sur "⚙️ Admin" en haut à droite
2. Connectez-vous avec vos identifiants
3. Ajoutez des questions avec leurs dates
4. Configurez les messages de succès
5. Gérez les questions existantes

## 🛡️ Sécurité

- **Hachage des mots de passe** avec bcrypt
- **Authentification JWT** avec expiration
- **Limitation du taux de requêtes** anti-spam
- **Validation des données** côté serveur
- **Protection CORS** configurée

## 🚨 Support et Maintenance

### Scripts disponibles
- `npm start` : Démarrer en production
- `npm run dev` : Mode développement avec nodemon

### Sauvegarde
La base de données `questions.db` contient toutes vos données. Sauvegardez ce fichier régulièrement.

### Logs
Le serveur affiche les informations importantes dans la console :
- Connexions à la base de données
- Création du compte admin par défaut
- Erreurs éventuelles

## 🆘 Dépannage

### L'application ne se lance pas
- Vérifiez que Node.js est installé : `node --version`
- Vérifiez que les dépendances sont installées : `npm install`
- Vérifiez que le port 3000 est libre

### Problèmes de connexion admin
- Utilisez les identifiants par défaut : admin/admin123
- Vérifiez la console du navigateur pour les erreurs
- Redémarrez le serveur si nécessaire

### Base de données corrompue
- Supprimez le fichier `questions.db`
- Redémarrez le serveur (recrée automatiquement la base)

## 📝 Développement

L'application est construite avec :
- **Backend** : Node.js, Express, SQLite
- **Frontend** : HTML5, CSS3, JavaScript vanilla
- **Sécurité** : bcrypt, JWT, express-rate-limit
- **Base de données** : SQLite avec sqlite3

---

**Bon amusement avec vos questions quotidiennes ! 🎉**