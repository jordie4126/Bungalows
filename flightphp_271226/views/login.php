<section class="auth-card">
    <p class="eyebrow">Bienvenue</p>
    <h1>Connexion</h1>
    <p class="muted">Connectez-vous à votre espace de gestion.</p>
    <?php if ($registered): ?><div class="alert success" role="status">Votre compte est créé. Vous pouvez vous connecter.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert error" role="alert"><?= h($error) ?></div><?php endif; ?>
    <form method="post" action="/connexion" class="form-stack">
        <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
        <label>Adresse e-mail<input type="email" name="email" autocomplete="username" required maxlength="254" value="<?= h($email) ?>"></label>
        <label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label>
        <button class="button primary" type="submit">Se connecter</button>
    </form>
    <p class="form-bottom">Pas encore de compte ? <a href="/inscription">Créer un compte</a></p>
</section>
