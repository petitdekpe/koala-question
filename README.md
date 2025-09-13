# Questions Quotidiennes - Application Symfony

Une application web interactive qui propose une question par jour avec système de réponses à tentatives limitées et interface d'administration sécurisée.

## 🌟 Fonctionnalités

### Pour les utilisateurs
- **Question quotidienne** : Une nouvelle question chaque jour
- **Système de tentatives** : 3 essais maximum par question
- **Feedback personnalisé** : Messages de succès en texte, audio ou vidéo
- **Prévention des doublons** : Impossible de répondre plusieurs fois le même jour

### Pour les administrateurs
- **Authentification sécurisée** : Login avec Symfony Security
- **Gestion des questions** : Ajouter, supprimer et organiser les questions par date
- **Messages personnalisés** : Configurer les réponses de succès (texte/audio/vidéo)
- **Statistiques** : Voir les performances quotidiennes
- **Changement de mot de passe** : Sécurité renforcée

## 🚀 Installation et Configuration

### Prérequis
- **PHP 8.2** ou supérieur
- **Composer** (gestionnaire de dépendances PHP)
- **Extension PHP SQLite** (généralement incluse)
- **Serveur web** (Apache/Nginx) ou serveur de développement PHP intégré

### Installation

1. **Cloner ou télécharger le projet**
   ```bash
   cd questions-quotidiennes
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configurer la base de données**
   La base de données SQLite est déjà configurée dans `.env`

4. **Appliquer les migrations**
   ```bash
   php bin/console doctrine:migrations:migrate --no-interaction
   ```

5. **Créer un administrateur**
   ```bash
   php bin/console app:create-admin
   # Suivez les instructions pour définir le nom d'utilisateur et mot de passe
   ```

6. **Ajouter une question d'exemple** (optionnel)
   ```bash
   php bin/console app:add-question
   ```

7. **Démarrer le serveur de développement**
   ```bash
   php -S localhost:8000 -t public
   ```

8. **Accéder à l'application**
   - **Application principale** : `http://localhost:8000`
   - **Administration** : `http://localhost:8000/admin`

## 🔐 Compte Administrateur

Créez votre compte administrateur avec la commande :
```bash
php bin/console app:create-admin [username] [password]
```

Si vous n'spécifiez pas les paramètres, ils vous seront demandés interactivement.

## 📁 Structure du Projet

```
questions-quotidiennes/
├── src/
│   ├── Entity/              # Entités Doctrine
│   │   ├── Question.php
│   │   ├── User.php
│   │   └── UserAnswer.php
│   ├── Controller/          # Contrôleurs
│   │   ├── QuestionController.php
│   │   ├── AdminController.php
│   │   └── SecurityController.php
│   ├── Repository/          # Repositories Doctrine
│   ├── Command/             # Commandes console
│   └── Security/            # Authentification
├── templates/               # Templates Twig
│   ├── question/
│   ├── admin/
│   └── security/
├── var/data/               # Base de données SQLite
└── public/                 # Point d'entrée web
```

## 🎯 Utilisation

### Pour les visiteurs
1. Visitez `http://localhost:8000`
2. Cliquez sur "Question du jour"
3. Saisissez votre réponse
4. Vous avez 3 tentatives maximum
5. Profitez du message de félicitations ou réessayez demain !

### Pour les administrateurs
1. Allez sur `http://localhost:8000/admin`
2. Connectez-vous avec vos identifiants
3. Ajoutez des questions avec leurs dates
4. Configurez les messages de succès
5. Consultez les statistiques
6. Gérez les questions existantes

## 🛡️ Sécurité

- **Authentification Symfony** avec sessions sécurisées
- **Hachage des mots de passe** avec les algorithmes recommandés
- **Protection CSRF** sur tous les formulaires
- **Validation des données** côté serveur
- **Contrôle d'accès** basé sur les rôles

## 🗄️ Base de données

L'application utilise **SQLite** qui est parfait pour :
- ✅ **Hébergement mutualisé** (aucune configuration serveur requise)
- ✅ **Déploiement simple** (fichier unique)
- ✅ **Sauvegarde facile** (copier le fichier `.db`)
- ✅ **Performance** correcte pour applications moyennes

La base de données se trouve dans `var/data/questions.db`

## 🚀 Déploiement en Production

### Hébergement mutualisé PHP
1. Uploadez tous les fichiers sauf `var/`
2. Créez le dossier `var/data/` sur le serveur
3. Uploadez le fichier `var/data/questions.db`
4. Configurez le document root sur `/public`
5. Créez un admin : `php bin/console app:create-admin`

### Variables d'environnement
Pour la production, modifiez `.env.local` :
```
APP_ENV=prod
APP_SECRET=votre-cle-secrete-unique-et-tres-longue
```

## 📝 Commandes disponibles

```bash
# Créer un administrateur
php bin/console app:create-admin [username] [password]

# Ajouter une question d'exemple pour aujourd'hui
php bin/console app:add-question

# Vider le cache (si nécessaire)
php bin/console cache:clear

# Voir toutes les routes
php bin/console debug:router
```

## 🆘 Dépannage

### L'application ne se charge pas
- Vérifiez que PHP 8.2+ est installé : `php --version`
- Vérifiez les permissions sur `var/`
- Consultez les logs dans `var/log/`

### Problèmes de base de données
- Assurez-vous que `var/data/` existe et est accessible en écriture
- Relancez les migrations : `php bin/console doctrine:migrations:migrate`

### Problèmes d'authentification
- Créez un nouvel admin : `php bin/console app:create-admin`
- Vérifiez la configuration dans `config/packages/security.yaml`

## 💡 Personnalisation

### Ajouter de nouveaux types de médias de succès
Modifiez `src/Entity/Question.php` et ajoutez votre type dans la validation `@Assert\Choice`

### Changer le nombre de tentatives
Modifiez la constante `3` dans `src/Controller/QuestionController.php`

### Personnaliser les styles
Modifiez le CSS dans `templates/base.html.twig`

## 📊 API Endpoints

### Public
- `GET /` - Page principale
- `GET /api/question/today` - Question du jour
- `GET /api/question/answered` - Vérifier si déjà répondu
- `POST /api/question/answer` - Soumettre une réponse
- `POST /api/question/finished` - Marquer comme terminé
- `GET /api/stats/today` - Statistiques publiques

### Admin (authentification requise)
- `GET /admin` - Dashboard admin
- `GET /api/admin/questions` - Liste des questions
- `POST /api/admin/questions` - Créer une question
- `DELETE /api/admin/questions/{id}` - Supprimer une question
- `POST /api/admin/change-password` - Changer le mot de passe

---

**🎉 Votre application de questions quotidiennes est prête !**

Pour toute question technique, consultez la documentation Symfony officielle.