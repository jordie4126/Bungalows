# V5.6 — Build et déploiement : un seul serveur

Dernière étape de la série V5.

## Ce qui change

En développement, rien ne change : Vite sur le port 5173, PHP sur le port 8000,
le proxy entre les deux.

En **production**, Node.js et Vite disparaissent. `npm run build` compile
l'application en fichiers statiques (HTML, JS, CSS) et les écrit directement
dans `serveur/public/`. Un seul serveur PHP (ou Apache) sert alors la page
**et** l'API, sur une seule origine : plus de CORS, les en-têtes ont été
retirés de `api.php`.

```
v5.6-deploiement/
├── front/                   le code source (développement seulement)
│   ├── public/              copié tel quel dans le build
│   │   ├── .htaccess        règles Apache
│   │   └── api.php          point d'entrée public de l'API
│   └── vite.config.js       build.outDir = ../serveur/public
└── serveur/                 ce qu'on dépose sur l'hébergement
    ├── api.php, db.php, init.sql, data.sqlite   hors de la racine web
    ├── router.php           équivalent du .htaccess pour php -S
    └── public/              RACINE WEB, produite par npm run build
        ├── index.html
        ├── assets/index-xxxx.js, index-xxxx.css
        ├── .htaccess
        └── api.php          → require '../api.php'
```

Deux règles de déploiement d'une application à routes (SPA) :

1. **Seul `public/` est exposé.** Le code PHP et la base SQLite restent un
   niveau au-dessus, inaccessibles par une URL.
2. **Toute URL inconnue renvoie `index.html`.** Sinon, recharger
   `/formations/3` donnerait une 404 du serveur, car aucun fichier ne porte ce
   nom : c'est Vue Router, dans le navigateur, qui sait quoi afficher.

## Lancer en développement (comme avant)

Prérequis : PHP 8 avec `pdo_sqlite`, Node.js 20.19+ ou 22.12+.

```bash
# Terminal 1
cd serveur && php -S localhost:8000 router.php

# Terminal 2
cd front && npm install && npm run dev
```

Ouvrir http://localhost:5173

## Lancer en production (un seul serveur)

```bash
cd front
npm install
npm run build                 # écrit dans ../serveur/public

cd ../serveur
php -S localhost:8000 -t public router.php
```

Ouvrir http://localhost:8000 — Node.js n'est plus utilisé.

Sous **Apache** : faire pointer la racine du site (`DocumentRoot`) sur
`serveur/public`, avec `mod_rewrite` activé et `AllowOverride All`.

## À observer

1. Après le build, ouvrir `serveur/public/` : trois fichiers et un dossier,
   aucun `.vue`. Le navigateur ne reçoit que du HTML, du JS et du CSS.
2. En production, aller sur un détail puis appuyer sur F5 : la page se recharge
   correctement. Dans `router.php`, remplacer la règle 3 par un simple
   `return false;`, relancer, refaire F5 : que se passe-t-il ?
3. Essayer http://localhost:8000/data.sqlite : la base n'est pas téléchargeable.
4. Onglet Réseau : un seul hôte (`localhost:8000`) pour la page, les assets et
   l'API.
5. Comparer avec la V1 : un seul serveur, comme au début. Mais le HTML est
   toujours fabriqué dans le navigateur.

## Exercices

1. Modifier un texte dans un composant, relancer `npm run build` : observer le
   changement du nom des fichiers `assets/`. Pourquoi ce nom change-t-il ?
2. Déployer l'application sur un Apache local (XAMPP, WAMP, ou `apt install
   apache2 libapache2-mod-php php-sqlite3`).
3. Ajouter dans `.env.production` une variable `VITE_TITRE` différente de
   `.env`, l'afficher dans l'en-tête, comparer `npm run dev` et le build.
4. Peut-on déployer `serveur/public/` sur un hébergement statique (Netlify,
   GitHub Pages) ? Qu'est-ce qui ne fonctionnerait plus ?
