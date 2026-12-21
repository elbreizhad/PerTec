<?php
/** @var array $spaces @var array|null $created */
$form = $_SESSION['space_form'] ?? [];
unset($_SESSION['space_form']);
$fv = fn($k) => e((string) ($form[$k] ?? ''));
?>
<div class="page-head"><h1>Paramètres</h1></div>
<?= render_template('partials/settings_nav', ['active' => 'proprietaires']) ?>
<div class="page-head">
    <div><h2 style="margin:0">Propriétaires</h2>
        <p class="muted small">Ouvrez un espace à un autre propriétaire : il y gère son propre patrimoine (biens, baux, locataires, loyers, état des lieux, fiscalité).</p></div>
    <a href="#nouveau" class="btn btn-primary">+ Nouveau propriétaire</a>
</div>

<div class="card" style="margin-bottom:1rem">
    <strong>🔒 Données séparées</strong>
    <p class="small" style="margin:.3rem 0 0">Chaque espace a ses propres tables dans la base : un propriétaire ne voit <strong>jamais</strong> vos biens, vos locataires ni vos réglages, ni ceux des autres espaces.
        De votre côté, vous ne voyez ici que le nom de l'espace et le nombre de biens et de baux, pas leur contenu.
        Ses emails partent par votre serveur d'envoi s'il n'en configure pas un, avec son adresse en « Répondre à ».</p>
</div>

<?php if ($created): ?>
    <div class="card" style="border-color:#16a34a;margin-bottom:1rem">
        <strong>✔ <?= !empty($created['reset']) ? 'Nouveau mot de passe pour ' : 'Espace créé pour ' ?><?= e($created['name']) ?></strong>
        <dl class="kv" style="margin:.5rem 0 0">
            <dt>Adresse</dt><dd><a href="<?= e($created['url']) ?>" target="_blank"><?= e($created['url']) ?></a></dd>
            <dt>Identifiant</dt><dd><code><?= e($created['username']) ?></code></dd>
            <?php if ($created['password']): ?><dt>Mot de passe</dt><dd><code><?= e($created['password']) ?></code> <span class="small muted">(affiché une seule fois)</span></dd><?php endif; ?>
        </dl>
        <p class="small muted" style="margin:.4rem 0 0"><?= !empty($created['mailed']) ? 'Ces accès lui ont été envoyés par email.' : 'Transmettez-lui ces accès.' ?>
            Il peut aussi se connecter depuis la page de connexion habituelle : il est alors dirigé vers son espace.</p>
    </div>
<?php endif; ?>

<?php if (!$spaces): ?>
    <div class="card empty">Aucun autre propriétaire pour l'instant.</div>
<?php else: ?>
<div class="table-wrap"><table>
    <thead><tr><th>Propriétaire</th><th>Adresse de l'espace</th><th>Identifiant</th><th class="right">Biens</th><th class="right">Baux actifs</th><th>État</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($spaces as $sp): $url = Space::url($sp); ?>
        <tr>
            <td><strong><?= e($sp['name']) ?></strong><?php if ($sp['email']): ?><br><span class="small muted"><?= e($sp['email']) ?></span><?php endif; ?>
                <br><span class="small muted">Créé le <?= e(date('d/m/Y', strtotime($sp['created_at']))) ?></span></td>
            <td><a href="<?= e($url) ?>" target="_blank"><?= e($url) ?></a></td>
            <td><?= e(implode(', ', array_column($sp['users'], 'username')) ?: '—') ?></td>
            <td class="right"><?= (int) $sp['stats']['properties'] ?></td>
            <td class="right"><?= (int) $sp['stats']['leases'] ?></td>
            <td><?= (int) $sp['active'] ? '<span class="badge badge-paid">Actif</span>' : '<span class="badge badge-late">Désactivé</span>' ?></td>
            <td class="right">
                <details class="owner-actions">
                    <summary class="btn btn-sm">Gérer</summary>
                    <div class="owner-actions-body">
                        <form method="post" action="<?= url('/proprietaires/' . $sp['id'] . '/motdepasse') ?>">
                            <?= csrf_field() ?>
                            <label class="small">Nouveau mot de passe <span class="muted">(vide = généré)</span></label>
                            <div style="display:flex;gap:.4rem"><input type="text" name="password" autocomplete="new-password" minlength="8"><button class="btn btn-sm">Changer</button></div>
                        </form>
                        <form method="post" action="<?= url('/proprietaires/' . $sp['id'] . '/etat') ?>">
                            <?= csrf_field() ?>
                            <?php if ((int) $sp['active']): ?>
                                <button class="btn btn-sm" onclick="return confirm('Désactiver cet espace ? Le propriétaire et ses locataires ne pourront plus s\'y connecter. Les données sont conservées.')">Désactiver l'espace</button>
                            <?php else: ?>
                                <input type="hidden" name="active" value="1"><button class="btn btn-sm">Réactiver l'espace</button>
                            <?php endif; ?>
                        </form>
                        <form method="post" action="<?= url('/proprietaires/' . $sp['id'] . '/supprimer') ?>">
                            <?= csrf_field() ?>
                            <label class="small">Supprimer définitivement l'espace et <strong>toutes ses données</strong> : recopiez <code><?= e($sp['slug']) ?></code></label>
                            <div style="display:flex;gap:.4rem"><input name="confirm" autocomplete="off"><button class="btn btn-sm btn-danger">Supprimer</button></div>
                        </form>
                    </div>
                </details>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>

<form method="post" action="<?= url('/proprietaires') ?>" class="mt" id="nouveau">
    <?= csrf_field() ?>
    <fieldset>
        <legend>Nouveau propriétaire</legend>
        <div class="form-grid">
            <div class="field"><label>Nom du propriétaire *</label><input name="name" value="<?= $fv('name') ?>" required placeholder="Ex : Jean Dupont ou SCI des Lilas"></div>
            <div class="field"><label>Email</label><input type="email" name="email" value="<?= $fv('email') ?>" placeholder="pour lui envoyer ses accès"></div>
            <div class="field"><label>Identifiant de connexion *</label><input name="username" value="<?= $fv('username') ?>" required minlength="3" autocomplete="off"></div>
            <div class="field"><label>Mot de passe</label><input type="text" name="password" minlength="8" autocomplete="new-password" placeholder="vide = généré automatiquement"></div>
            <div class="field"><label>Adresse de l'espace</label>
                <div style="display:flex;align-items:center;gap:.3rem"><span class="small muted"><?= e(App::realBase() . Space::URL_ROOT) ?>/</span><input name="slug" value="<?= $fv('slug') ?>" placeholder="déduite du nom" pattern="[a-z0-9-]*"></div></div>
        </div>
        <label class="check-item" style="padding-left:0"><input type="checkbox" name="send_email" value="1" checked> Lui envoyer ses accès par email (si l'email est renseigné)</label>
    </fieldset>
    <button class="btn btn-primary">Créer l'espace</button>
</form>
