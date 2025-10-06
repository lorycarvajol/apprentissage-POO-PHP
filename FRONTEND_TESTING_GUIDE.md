# Guide de test du Frontend - Authentification

## Serveurs en cours d'exécution

### Backend API
- **URL**: http://localhost:8000
- **Status**: ✅ En ligne
- **Endpoint test**: http://localhost:8000/api/health

### Frontend React
- **URL**: http://localhost:5173
- **Status**: ✅ En ligne
- **Framework**: React 18 + Vite

---

## Test de l'authentification

### 1. Accéder à l'application

Ouvrez votre navigateur et allez sur : **http://localhost:5173**

Vous devriez être automatiquement redirigé vers `/login` car vous n'êtes pas encore connecté.

---

### 2. Créer un nouveau compte

**Option A : Utiliser l'interface**

1. Cliquez sur "S'inscrire" en bas de la page de connexion
2. Remplissez le formulaire :
   - **Nom d'utilisateur**: testuser
   - **Email**: test@example.com
   - **Mot de passe**: password123
   - **Confirmation**: password123
   - **Prénom** (optionnel): Test
   - **Nom** (optionnel): User
3. Cliquez sur "S'inscrire"
4. Vous devriez être automatiquement connecté et redirigé vers le Dashboard

**Option B : Utiliser un compte existant**

Un utilisateur a déjà été créé lors des tests de l'API :
- **Email/Username**: john.doe@example.com ou johndoe
- **Mot de passe**: password123

---

### 3. Se connecter

Sur la page de connexion (`http://localhost:5173/login`) :

1. Entrez votre email ou nom d'utilisateur
2. Entrez votre mot de passe
3. Cliquez sur "Se connecter"
4. Vous serez redirigé vers le Dashboard

---

### 4. Dashboard

Une fois connecté, vous verrez :
- **En-tête** avec votre nom et bouton de déconnexion
- **Informations du compte** :
  - Nom d'utilisateur
  - Email
  - Prénom/Nom
  - Rôle (student/admin)
  - Statut du compte
- **Section "Démarrage rapide"** avec aperçu des modules (placeholders pour l'instant)

---

### 5. Tester la protection des routes

**Test 1 : Accès sans authentification**

1. Déconnectez-vous en cliquant sur "Déconnexion"
2. Essayez d'accéder directement à http://localhost:5173/dashboard
3. ✅ Vous devriez être automatiquement redirigé vers `/login`

**Test 2 : Persistance de la session**

1. Connectez-vous
2. Rafraîchissez la page (F5)
3. ✅ Vous devriez rester connecté (le token est stocké dans localStorage)

**Test 3 : Déconnexion**

1. Cliquez sur "Déconnexion"
2. ✅ Vous êtes redirigé vers `/login`
3. ✅ Le token est supprimé du localStorage

---

## Comptes de test disponibles

### Compte créé lors des tests API
```
Email: john.doe@example.com
Username: johndoe
Password: password123
Prénom: John
Nom: Doe
Rôle: student
```

### Compte créé lors des tests frontend (si créé)
```
Email: alice@example.com
Username: alice
Password: password123
Prénom: Alice
Nom: Smith
Rôle: student
```

---

## Fonctionnalités implémentées

### Pages
- ✅ Page de connexion (`/login`)
- ✅ Page d'inscription (`/register`)
- ✅ Dashboard (`/dashboard`)
- ✅ Redirection automatique vers `/dashboard` pour la route `/`

### Authentification
- ✅ Inscription avec validation des champs
- ✅ Connexion par email ou username
- ✅ Protection des routes (ProtectedRoute)
- ✅ Stockage du token JWT dans localStorage
- ✅ Vérification automatique de l'authentification au chargement
- ✅ Déconnexion

### Gestion d'état
- ✅ AuthContext pour partager l'état d'authentification
- ✅ Hook `useAuth()` pour accéder facilement aux fonctions d'auth
- ✅ Gestion des erreurs de connexion/inscription
- ✅ État de chargement pendant les requêtes

### UI/UX
- ✅ Design moderne avec dégradé violet
- ✅ Formulaires avec validation et messages d'erreur
- ✅ Spinner de chargement
- ✅ Responsive (mobile-friendly)

---

## Points à vérifier

### ✅ Connexion réussie
- Le token est stocké dans localStorage
- L'utilisateur est redirigé vers `/dashboard`
- Les informations de l'utilisateur s'affichent correctement

### ✅ Erreurs de connexion
- Email/username incorrect → Message d'erreur affiché
- Mot de passe incorrect → Message d'erreur affiché
- Champs vides → Validation HTML5

### ✅ Inscription réussie
- Validation des champs (email, mot de passe min 6 caractères, etc.)
- Email déjà utilisé → Message d'erreur
- Username déjà utilisé → Message d'erreur
- Mots de passe non identiques → Message d'erreur

### ✅ Navigation
- Route `/` redirige vers `/dashboard`
- Routes protégées redirigent vers `/login` si non connecté
- Lien "S'inscrire" depuis `/login` fonctionne
- Lien "Se connecter" depuis `/register` fonctionne

---

## Console de développement

Ouvrez la console du navigateur (F12) pour voir :
- Les requêtes HTTP vers l'API
- Les erreurs éventuelles
- Les logs d'authentification

---

## Résolution de problèmes

### Problème : CORS Error
**Solution** : Vérifiez que le backend est bien démarré sur http://localhost:8000

### Problème : "Route non trouvée"
**Solution** : Vérifiez que l'URL de l'API dans `.env` est correcte :
```
VITE_API_URL=http://localhost:8000/api
```

### Problème : Le token expire
**Solution** : Le token JWT expire après 1 heure. Reconnectez-vous ou utilisez l'endpoint `/auth/refresh` (à implémenter dans le frontend si nécessaire).

### Problème : Les styles ne s'appliquent pas
**Solution** : Vérifiez que les fichiers CSS sont bien importés dans les composants.

---

## Prochaines étapes

Une fois l'authentification validée, nous pourrons implémenter :
- Liste des modules et chapitres
- Affichage des théories
- Système d'exercices avec éditeur de code
- Suivi de la progression
- Système de gamification (badges, points, streaks)
- Dashboard avec statistiques et graphiques

---

## Commandes utiles

### Redémarrer le frontend
```bash
cd frontend
npm run dev
```

### Redémarrer le backend
```bash
cd backend/public
/c/wamp64/bin/php/php8.2.26/php.exe -S localhost:8000
```

### Vérifier les logs du backend
Les logs s'affichent dans le terminal où le serveur PHP est lancé.

### Nettoyer le localStorage
Dans la console du navigateur :
```javascript
localStorage.clear()
```
