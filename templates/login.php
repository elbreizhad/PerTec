<form method="post" action="<?= url('/login') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="username">Identifiant</label>
        <input type="text" id="username" name="username" autofocus required>
    </div>
    <div class="field">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%">Se connecter</button>
</form>
<?php if (Demo::enabled()): ?>
<form method="post" action="<?= url('/demo/entrer') ?>" class="demo-entry">
    <?= csrf_field() ?>
    <p class="muted small">Découvrez l'application avec des biens, baux et loyers fictifs — sans inscription.</p>
    <button type="submit" class="btn btn-primary" style="width:100%">🎭 Essayer la démo</button>
</form>
<?php endif; ?>
