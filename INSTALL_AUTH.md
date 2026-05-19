# Guide d'Installation - Authentification FitSpace

## Configuration de la base de données

### 1. Configurer la connexion à la base de données

Modifiez le fichier `.env` (à la racine du projet):

```env
database.default.hostname = localhost
database.default.database = fitspace_db
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

Créez la base de données MySQL:
```sql
CREATE DATABASE fitspace_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Exécuter les migrations

Créez les tables:
```bash
php spark migrate
```

### 3. Charger les données de test

Insérez les utilisateurs de test:
```bash
php spark db:seed UserSeeder
```

#### Utilisateurs disponibles après le seeding:

| Email | Mot de passe | Rôle |
|-------|-------------|------|
| admin@fitspace.com | admin123 | Admin |
| jean@email.com | password123 | User |
| marie@email.com | password123 | User |

## Lancer l'application

```bash
php spark serve
```

Puis ouvrez: `http://localhost:8080`

## Points clés de l'authentification

### Flux d'authentification:
1. **GET /login** - Affiche le formulaire de connexion
2. **POST /auth/authenticate** - Valide et connecte l'utilisateur
3. **Session** - L'utilisateur est stocké dans la session
4. **Filtres** - Les routes protégées utilisent les filtres `auth` et `admin`

### Structure des fichiers:

#### Contrôleurs:
- `app/Controllers/AuthController.php` - Authentification et inscription
- `app/Controllers/UserController.php` - Profil et dashboard client
- `app/Controllers/AdminController.php` - Dashboard et gestion admin

#### Modèles:
- `app/Models/UserModel.php` - Gestion des utilisateurs

#### Filtres:
- `app/Filters/AuthFilter.php` - Protège les routes client
- `app/Filters/AdminFilter.php` - Protège les routes admin

#### Vues:
- `app/Views/login.php` - Connexion
- `app/Views/inscription.php` - Inscription
- `app/Views/dashboard.php` - Dashboard client
- `app/Views/profile.php` - Profil utilisateur
- `app/Views/admin_dashboard.php` - Dashboard admin

### Routes principales:

```php
// Public
GET  /                          → Accueil
GET  /login                     → Connexion
GET  /inscription               → Inscription
GET  /creneaux                  → Liste des créneaux

// Auth (GET/POST)
POST /auth/authenticate         → Se connecter
POST /auth/register             → S'inscrire
GET  /auth/logout               → Se déconnecter

// Client protégé
GET  /dashboard                 → Mon tableau de bord
GET  /reservations              → Mes réservations
GET  /profile                   → Mon profil
POST /profile/update            → Mettre à jour le profil
POST /profile/change-password   → Changer le mot de passe

// Admin protégé
GET  /admin                     → Vue d'ensemble admin
GET  /admin/reservations        → Gestion des réservations
GET  /admin/creneaux            → Gestion des créneaux
GET  /admin/clients             → Gestion des clients
```

## Problèmes courants

### "Connexion réussie" mais redirection vers /
- Vérifiez que la table `users` a été créée avec `php spark migrate`
- Vérifiez que les données ont été insérées avec `php spark db:seed UserSeeder`

### Erreur "CSRF token mismatch"
- Assurez-vous que chaque formulaire inclut `<?php echo csrf_field(); ?>`
- Les formulaires POST doivent toujours avoir un token CSRF

### "Session not found"
- Vérifiez que le dossier `writable/session/` existe et est accessible en écriture
- Vérifiez la configuration de session dans `app/Config/Session.php`

## Sécurité

✅ Les mots de passe sont hashés avec `PASSWORD_DEFAULT` (bcrypt)
✅ CSRF tokens sur tous les formulaires
✅ Filtres d'authentification sur les routes protégées
✅ Validation des emails uniques
✅ Vérification du rôle pour les routes admin
