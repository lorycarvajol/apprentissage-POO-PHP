# Documentation API - Plateforme d'apprentissage POO PHP

## URL de base
```
http://localhost:8000/api
```

## Authentification

L'API utilise JWT (JSON Web Tokens) pour l'authentification. Le token doit être inclus dans l'en-tête `Authorization` pour les routes protégées :

```
Authorization: Bearer <votre_token>
```

---

## Endpoints publics

### 1. Health Check
Vérifier l'état de l'API.

**GET** `/health`

**Réponse :**
```json
{
  "status": "ok",
  "timestamp": "2025-10-06 10:00:00",
  "version": "1.0.0"
}
```

---

### 2. Inscription
Créer un nouveau compte utilisateur.

**POST** `/auth/register`

**Body :**
```json
{
  "username": "johndoe",
  "email": "john.doe@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "first_name": "John",
  "last_name": "Doe"
}
```

**Réponse succès (201) :**
```json
{
  "success": true,
  "message": "Inscription réussie",
  "user": {
    "id": 1,
    "username": "johndoe",
    "email": "john.doe@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "role": "student",
    "is_active": true,
    "created_at": "2025-10-06 10:00:00",
    "updated_at": "2025-10-06 10:00:00",
    "last_login_at": null
  },
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

**Réponse erreur (400) :**
```json
{
  "success": false,
  "errors": {
    "email": "Cet email est déjà utilisé",
    "password": "Le mot de passe doit contenir au moins 6 caractères"
  }
}
```

**Règles de validation :**
- `username` : requis, min 3 caractères, max 50 caractères, unique
- `email` : requis, format email valide, unique
- `password` : requis, min 6 caractères
- `password_confirmation` : doit correspondre à `password`
- `first_name` : optionnel
- `last_name` : optionnel

---

### 3. Connexion
Se connecter avec email/username et mot de passe.

**POST** `/auth/login`

**Body :**
```json
{
  "identifier": "john.doe@example.com",
  "password": "password123"
}
```

**Note :** `identifier` peut être l'email ou le username.

**Réponse succès (200) :**
```json
{
  "success": true,
  "message": "Connexion réussie",
  "user": {
    "id": 1,
    "username": "johndoe",
    "email": "john.doe@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "role": "student",
    "is_active": true,
    "created_at": "2025-10-06 10:00:00",
    "updated_at": "2025-10-06 10:00:00",
    "last_login_at": "2025-10-06 10:05:00"
  },
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

**Réponse erreur (401) :**
```json
{
  "success": false,
  "error": "Identifiants incorrects"
}
```

---

### 4. Déconnexion
Déconnecter l'utilisateur (principalement côté client).

**POST** `/auth/logout`

**Headers :**
```
Authorization: Bearer <token>
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Déconnexion réussie"
}
```

---

## Endpoints protégés (authentification requise)

### 5. Obtenir l'utilisateur courant
Récupérer les informations de l'utilisateur authentifié.

**GET** `/auth/me`

**Headers :**
```
Authorization: Bearer <token>
```

**Réponse (200) :**
```json
{
  "success": true,
  "user": {
    "id": 1,
    "username": "johndoe",
    "email": "john.doe@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "role": "student",
    "is_active": true,
    "created_at": "2025-10-06 10:00:00",
    "updated_at": "2025-10-06 10:00:00",
    "last_login_at": "2025-10-06 10:05:00"
  }
}
```

**Réponse erreur (401) :**
```json
{
  "error": "Non authentifié"
}
```

---

### 6. Rafraîchir le token
Obtenir un nouveau token avant l'expiration.

**POST** `/auth/refresh`

**Headers :**
```
Authorization: Bearer <token>
```

**Réponse (200) :**
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

**Réponse erreur (401) :**
```json
{
  "error": "Token invalide ou expiré"
}
```

---

### 7. Route protégée (exemple)
Exemple de route nécessitant une authentification.

**GET** `/protected`

**Headers :**
```
Authorization: Bearer <token>
```

**Réponse (200) :**
```json
{
  "message": "Vous êtes authentifié !",
  "timestamp": "2025-10-06 10:00:00"
}
```

**Réponse erreur (401) :**
```json
{
  "error": "Non authentifié",
  "message": "Vous devez être connecté pour accéder à cette ressource"
}
```

---

## Codes de statut HTTP

| Code | Description |
|------|-------------|
| 200  | Succès |
| 201  | Créé avec succès |
| 400  | Requête invalide (erreurs de validation) |
| 401  | Non authentifié (token manquant ou invalide) |
| 403  | Accès interdit (permissions insuffisantes) |
| 404  | Ressource non trouvée |
| 500  | Erreur serveur interne |

---

## Format des erreurs

Toutes les erreurs suivent ce format :

```json
{
  "error": "Message d'erreur principal",
  "message": "Description détaillée (optionnel)"
}
```

Pour les erreurs de validation :

```json
{
  "success": false,
  "errors": {
    "field1": "Message d'erreur pour field1",
    "field2": "Message d'erreur pour field2"
  }
}
```

---

## Configuration JWT

- **Secret** : Défini dans `.env` (`JWT_SECRET`)
- **Expiration** : 1 heure par défaut (3600 secondes)
- **Algorithme** : HS256

---

## Exemples avec cURL

### Inscription
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "username": "johndoe",
    "email": "john.doe@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "first_name": "John",
    "last_name": "Doe"
  }'
```

### Connexion
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "identifier": "john.doe@example.com",
    "password": "password123"
  }'
```

### Obtenir l'utilisateur courant
```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Route protégée
```bash
curl -X GET http://localhost:8000/api/protected \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

## Sécurité

- ✅ Les mots de passe sont hashés avec bcrypt
- ✅ Protection contre les injections SQL avec PDO prepared statements
- ✅ Validation des entrées côté serveur
- ✅ CORS configuré pour autoriser uniquement le frontend
- ✅ JWT avec expiration automatique
- ✅ Vérification de l'unicité des emails et usernames

---

## Prochaines étapes

Les endpoints suivants seront ajoutés :
- Gestion des modules et chapitres
- Gestion des théories et exercices
- Système de progression
- Soumission d'exercices
- Système de gamification (badges, points, streaks)
- Dashboard utilisateur
