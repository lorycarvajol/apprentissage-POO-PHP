# Plateforme d'Apprentissage POO PHP/MySQL

Plateforme d'apprentissage interactive pour enseigner la Programmation Orientée Objet en PHP avec MySQL.

## 🛠 Stack Technique

### Backend
- PHP 8.2+
- MySQL 8.0
- Composer
- JWT Authentication (firebase/php-jwt)
- PHPUnit

### Frontend
- React 18
- Vite
- React Router 6
- Axios
- Sass
- Chart.js
- React Query
- React Hook Form

## 📁 Structure du Projet

```
apprentissage-POO-PHP/
├── backend/
│   ├── config/           # Configuration (Database, CORS, JWT)
│   ├── src/
│   │   ├── Controllers/  # Contrôleurs API
│   │   ├── Models/       # Modèles de données
│   │   ├── Services/     # Logique métier
│   │   ├── Middleware/   # Middleware
│   │   └── Helpers/      # Fonctions utilitaires
│   ├── public/           # Point d'entrée (index.php)
│   ├── tests/            # Tests PHPUnit
│   └── composer.json     # Dépendances PHP
│
└── frontend/
    ├── src/
    │   ├── components/   # Composants React
    │   ├── pages/        # Pages
    │   ├── services/     # API client
    │   ├── hooks/        # Hooks personnalisés
    │   ├── utils/        # Utilitaires
    │   └── styles/       # Styles SASS
    └── package.json      # Dépendances npm
```

## 🚀 Installation

### Prérequis
- PHP 8.2+ (disponible dans WAMP)
- Node.js 18+
- MySQL 8.0
- Composer (installé localement dans le projet)

### Backend

1. **Installer les dépendances**
   ```bash
   cd backend
   /c/wamp64/bin/php/php8.2.26/php.exe composer.phar install
   ```

2. **Configurer les variables d'environnement**
   - Copier `.env.example` vers `.env`
   - Modifier les paramètres de connexion MySQL si nécessaire

3. **Créer la base de données**
   ```sql
   CREATE DATABASE apprentissage_poo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Démarrer le serveur PHP**
   ```bash
   cd backend/public
   /c/wamp64/bin/php/php8.2.26/php.exe -S localhost:8000
   ```

### Frontend

1. **Installer les dépendances**
   ```bash
   cd frontend
   npm install
   ```

2. **Configurer les variables d'environnement**
   - Le fichier `.env` est déjà créé avec l'URL de l'API

3. **Démarrer le serveur de développement**
   ```bash
   npm run dev
   ```

L'application sera accessible sur `http://localhost:5173`

## 🧪 Tests

### Backend
```bash
cd backend
/c/wamp64/bin/php/php8.2.26/php.exe vendor/bin/phpunit
```

### Frontend
```bash
cd frontend
npm test
```

## 📚 Développement

### Backend
- Le point d'entrée est `backend/public/index.php`
- Les routes seront définies dans le fichier index.php ou dans un fichier router séparé
- Les contrôleurs gèrent les requêtes HTTP
- Les services contiennent la logique métier
- Les modèles représentent les entités de la base de données

### Frontend
- L'application utilise React Router pour la navigation
- Axios est configuré avec des interceptors pour gérer l'authentification JWT
- React Query est utilisé pour la gestion du state serveur
- Le client API se trouve dans `src/services/api.js`

## 🔐 Authentification

L'application utilise JWT (JSON Web Tokens) pour l'authentification :
- Le token est stocké dans le localStorage
- Il est automatiquement ajouté aux requêtes via un interceptor Axios
- Expiration configurable via `.env` (par défaut 1 heure)

## 🎯 Prochaines Étapes

1. Créer le schéma de base de données
2. Implémenter le système d'authentification (User, AuthController, AuthService)
3. Créer les modèles pour le contenu pédagogique (Module, Chapitre, Théorie, Exercice)
4. Développer le système de progression
5. Ajouter la gamification (badges, points, streaks)

## 📝 License

Ce projet est développé dans un cadre éducatif.
