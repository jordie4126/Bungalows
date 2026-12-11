<section class="welcome-card">
    <p class="eyebrow">Espace sécurisé</p>
    <h1>Bonjour <?= h($user['name']) ?>,</h1>
    <p>Vous êtes connecté avec l’adresse <strong><?= h($user['email']) ?></strong>.</p>
    <div class="role-chip">Compte <?= h(ucfirst($user['role'])) ?></div>
    <p class="muted">Votre espace de gestion est prêt. Les modules métier seront ajoutés ensuite.</p>
</section>
