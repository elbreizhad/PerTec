<?php /** Sous-menu des paramètres (onglets de /parametres + page Propriétaires). @var string $active */
$tabsSet = ['general' => 'Coordonnées & signature', 'messagerie' => 'Emails', 'compte' => 'Mon compte'];
$onSettings = ($active ?? '') !== 'proprietaires'; ?>
<nav class="tabs">
    <?php foreach ($tabsSet as $id => $lbl): ?>
        <a href="<?= $onSettings ? '#' . $id : url('/parametres') . '#' . $id ?>"><?= e($lbl) ?></a>
    <?php endforeach; ?>
    <?php if (class_exists('Space') && Space::canManage()): ?>
        <a href="<?= url('/proprietaires') ?>"<?= $onSettings ? '' : ' class="active"' ?>>Propriétaires</a>
    <?php endif; ?>
</nav>
