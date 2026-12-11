<section class="auth-card">
    <p class="eyebrow">Nouveau membre</p>
    <h1>Créer un compte</h1>
    <p class="muted">Inscrivez-vous pour accéder à l’espace de gestion.</p>
    <?php if ($errors): ?>
        <div class="alert error" role="alert"><strong>Vérifiez le formulaire :</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" action="/inscription" class="form-stack">
        <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
        <label>Nom complet<input name="name" autocomplete="name" required minlength="2" maxlength="100" value="<?= h($values['name'] ?? '') ?>"></label>
        <label>Adresse e-mail<input type="email" name="email" autocomplete="email" required maxlength="254" value="<?= h($values['email'] ?? '') ?>"></label>
        <label>Mot de passe<input type="password" name="password" autocomplete="new-password" required minlength="10" maxlength="4096"><small>10 caractères minimum.</small></label>
        <label>Confirmer le mot de passe<input type="password" name="password_confirmation" autocomplete="new-password" required minlength="10" maxlength="4096"></label>
        <button class="button primary" type="submit">Créer mon compte</button>
    </form>
    <p class="form-bottom">Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
</section>
