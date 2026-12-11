<?php $templatePath = __DIR__ . '/' . $template; ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> · Pharmacie</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/">Pharmacie<span>+</span></a>
    <nav aria-label="Navigation principale">
        <?php if (current_user()): ?>
            <span class="nav-user"><?= h(current_user()['name']) ?></span>
            <form action="/deconnexion" method="post" class="inline-form">
                <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
                <button class="nav-link" type="submit">Déconnexion</button>
            </form>
        <?php else: ?>
            <a href="/connexion">Connexion</a>
            <a class="nav-cta" href="/inscription">Créer un compte</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page-shell">
    <?php require $templatePath; ?>
</main>
<footer>Application de gestion · Pharmacie</footer>
</body>
</html>
