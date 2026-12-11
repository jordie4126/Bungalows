# Gestion de pharmacie — socle d'authentification

Application PHP avec FlightPHP et SQLite. Ce premier périmètre couvre l'inscription, la connexion et la déconnexion.

## Prérequis

- PHP 8.1 ou supérieur avec `pdo_sqlite` et `mbstring`
- Composer

## Installation et lancement

```sh
composer install
php -S 127.0.0.1:8000 -t public public/router.php
```

Ouvrir ensuite <http://127.0.0.1:8000/inscription>. La base `var/pharmacie.sqlite` est créée au premier accès à partir de `schema.sql`.

Les comptes créés par inscription reçoivent le rôle `utilisateur`. Le formulaire ne permet pas de choisir un rôle privilégié. Les mots de passe sont stockés avec `password_hash()` et vérifiés par `password_verify()`.

## Écrans

- `/inscription` : création de compte
- `/connexion` : ouverture de session
- `/` : accueil réservé aux personnes connectées
- `POST /deconnexion` : fermeture de session

Les erreurs de connexion restent génériques afin de ne pas révéler si une adresse e-mail est enregistrée. Les formulaires POST vérifient un jeton CSRF et l'identifiant de session est renouvelé après la connexion.
