# 🚀 Guide de Déploiement - Questions Quotidiennes

## Checklist avant déploiement ✅

- [x] `.gitignore` configuré (node_modules exclu)
- [x] `package.json` avec script "start"
- [x] Code testé en local
- [ ] Compte créé sur plateforme de déploiement
- [ ] Repository GitHub créé (optionnel)

## Option 1: Render.com (RECOMMANDÉ)

### 1. Créer un compte
- Aller sur [render.com](https://render.com)
- S'inscrire (gratuit)

### 2. Nouveau Web Service
- "New" → "Web Service"
- Connecter GitHub OU uploader les fichiers
- Repository: choisir votre repo

### 3. Configuration automatique
Render détecte automatiquement :
- **Runtime**: Node.js
- **Build Command**: `npm install`
- **Start Command**: `npm start`
- **Port**: Auto-détecté

### 4. Variables d'environnement (optionnel)
Dans l'onglet "Environment":
- `JWT_SECRET`: `votre-cle-secrete-ultra-secure`
- `NODE_ENV`: `production`

### 5. Déployer
- Cliquer "Create Web Service"
- Attendre 2-3 minutes
- URL publique générée !

## Option 2: Railway.app (ALTERNATIVE)

### 1. Créer un compte
- Aller sur [railway.app](https://railway.app)
- S'inscrire avec GitHub

### 2. Déploiement
- "New Project"
- "Deploy from GitHub repo" OU "Empty project" + upload
- Sélectionner votre repository

### 3. Configuration automatique
Railway configure tout automatiquement !

### 4. URL publique
Générée instantanément.

## 🗄️ À propos de SQLite en production

### ✅ Avantages
- **Fichier unique** : `questions.db` créé automatiquement
- **Zéro configuration** requise
- **Sauvegardes** : Le fichier persiste sur Render/Railway
- **Performance** correcte pour applications moyennes

### ⚠️ Limites
- **1 seule écriture** simultanée (pas de problème pour votre usage)
- **Pas de clustering** (suffisant pour commencer)

### 💾 Sauvegardes automatiques
- Render/Railway sauvegardent automatiquement
- Le fichier `questions.db` persiste entre redémarrages

## 🔐 Sécurité en production

### 1. Changer le mot de passe admin
**IMMÉDIATEMENT** après déploiement :
- Aller sur votre URL → Admin
- Se connecter : admin/admin123
- Changer le mot de passe

### 2. Variables d'environnement
Ajouter dans votre plateforme :
```
JWT_SECRET=votre-cle-secrete-tres-longue-et-complexe
```

## 📊 Monitoring

### Render.com
- Dashboard avec logs en temps réel
- Métriques CPU/RAM
- Redémarrage automatique si crash

### Railway.app
- Logs intégrés
- Métriques simples
- Auto-healing

## 🆘 Dépannage

### L'app ne se lance pas
1. Vérifier les logs dans le dashboard
2. S'assurer que `package.json` est correct
3. Vérifier que toutes les dépendances sont listées

### Base de données vide
- Normal au premier lancement
- Le compte admin se crée automatiquement
- Les tables se créent automatiquement

### URL ne fonctionne pas
- Attendre 2-3 minutes après déploiement
- Vérifier les logs pour erreurs
- Redémarrer le service si nécessaire

## 💰 Coûts

### Render.com (Gratuit)
- 500 heures/mois
- Application s'endort après 15min d'inactivité
- Se réveille en 30 secondes

### Railway.app (Gratuit)
- 500 heures/mois
- Comportement similaire

### Pour plus d'usage
- Plans payants ~5-10$/mois
- Application toujours active

---

**🎉 Votre application sera accessible 24h/24 sur internet !**