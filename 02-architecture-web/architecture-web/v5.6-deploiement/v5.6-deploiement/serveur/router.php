<?php
// Routeur pour le serveur intégré de PHP, en production locale :
//   cd serveur && php -S localhost:8000 -t public router.php
// (-t public : seul le dossier public/ est exposé ; api.php, db.php et data.sqlite restent hors d'atteinte)
// Sous Apache, public/.htaccess joue le même rôle.
$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 1. L'API
if (str_starts_with($chemin, '/api/')) {
    require __DIR__ . '/api.php';
    return true;
}

// 2. Un fichier produit par le build (assets/index-xxxx.js, favicon…) : servi tel quel
if ($chemin !== '/' && is_file(__DIR__ . '/public' . $chemin)) {
    return false;
}

// 3. Toute autre URL (/, /formations/3, /formations/nouvelle…) → index.html.
//    C'est Vue Router, dans le navigateur, qui choisira la vue à afficher.
//    Sans cette règle, recharger /formations/3 donnerait une 404 du serveur.
header('Content-Type: text/html; charset=utf-8');
readfile(__DIR__ . '/public/index.html');
return true;
