<?php
require_once __DIR__ . '/config.php';
require_login();
require_once __DIR__ . '/../includes/assistant.php';
require_once __DIR__ . '/../includes/esquisse.php';

$reglages = assistant_reglages();
$conversations = assistant_conversations();
$esquisses = esquisse_journal();
$esquissesMois = array_filter($esquisses, fn($x) => str_starts_with($x['date'] ?? '', date('Y-m')));
$esquissesCout = array_sum(array_map(fn($x) => (float)($x['cout'] ?? 0), $esquissesMois));

// Totaux par mois
$parMois = [];
foreach ($conversations as $c) {
    $mois = substr($c['debut'], 0, 7);
    $m = &$parMois[$mois];
    $m ??= ['conversations' => 0, 'messages' => 0, 'cout' => 0.0, 'entree' => 0, 'sortie' => 0];
    $m['conversations']++;
    $m['messages'] += $c['tours'] ?? 0;
    $m['cout'] += $c['cout'] ?? 0;
    $m['entree'] += ($c['usage']['entree'] ?? 0) + ($c['usage']['ecriture_cache'] ?? 0) + ($c['usage']['lecture_cache'] ?? 0);
    $m['sortie'] += $c['usage']['sortie'] ?? 0;
    unset($m);
}
krsort($parMois);
$moisCourant = $parMois[date('Y-m')] ?? ['conversations' => 0, 'messages' => 0, 'cout' => 0.0];
$coutMoyen = $moisCourant['conversations'] ? $moisCourant['cout'] / $moisCourant['conversations'] : null;

function dollars(float $v): string {
    return number_format($v, $v < 1 ? 3 : 2, ',', ' ') . ' $';
}

$nomsMois = ['01' => 'janvier', '02' => 'février', '03' => 'mars', '04' => 'avril', '05' => 'mai', '06' => 'juin',
    '07' => 'juillet', '08' => 'août', '09' => 'septembre', '10' => 'octobre', '11' => 'novembre', '12' => 'décembre'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistant IA - Admin Pertec</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Assistant IA</h1>
                <div class="header-actions">
                    <a href="settings.php#assistant" class="btn btn-secondary">Réglages</a>
                </div>
            </header>

            <?php if ($reglages['cle'] === ''): ?>
                <div class="alert alert-error">Aucune clé API enregistrée : l'assistant est invisible. Ajoutez-la dans <a href="settings.php#assistant">Paramètres</a>.</div>
            <?php elseif (!$reglages['actif']): ?>
                <div class="alert alert-info">Aperçu : la bulle s'affiche seulement pour vous (admin connecté). <a href="../" target="_blank">Tester sur le site</a>, puis activez-la pour tous dans <a href="settings.php#assistant">Paramètres</a>.</div>
            <?php else: ?>
                <div class="alert alert-success">L'assistant est en ligne pour tous les visiteurs · modèle <?= e(ASSISTANT_MODELES[$reglages['modele']]['label']) ?>.</div>
            <?php endif; ?>

            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-icon">💬</div>
                    <div class="stat-content">
                        <span class="stat-value"><?= $moisCourant['conversations'] ?></span>
                        <span class="stat-label">Conversations ce mois-ci</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✉️</div>
                    <div class="stat-content">
                        <span class="stat-value"><?= $moisCourant['messages'] ?></span>
                        <span class="stat-label">Questions posées</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💶</div>
                    <div class="stat-content">
                        <span class="stat-value"><?= dollars($moisCourant['cout']) ?></span>
                        <span class="stat-label">Coût estimé ce mois-ci</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📏</div>
                    <div class="stat-content">
                        <span class="stat-value"><?= $coutMoyen === null ? '–' : dollars($coutMoyen) ?></span>
                        <span class="stat-label">Par conversation</span>
                    </div>
                </div>
            </div>

            <p class="form-hint">Coût estimé d'après les tokens réellement consommés et les tarifs officiels d'Anthropic (novembre 2026). Le montant facturé fait foi : il est consultable sur platform.claude.com. Les conversations sont conservées <?= ASSISTANT_JOURNAL_MOIS ?> mois, sans adresse IP.</p>

            <?php if ($parMois): ?>
            <div class="card">
                <h2>Par mois</h2>
                <table class="data-table">
                    <thead><tr><th>Mois</th><th>Conversations</th><th>Questions</th><th>Tokens lus / écrits</th><th>Coût estimé</th></tr></thead>
                    <tbody>
                    <?php foreach ($parMois as $mois => $m): ?>
                        <tr>
                            <td><?= ucfirst($nomsMois[substr($mois, 5, 2)]) ?> <?= substr($mois, 0, 4) ?></td>
                            <td><?= $m['conversations'] ?></td>
                            <td><?= $m['messages'] ?></td>
                            <td><?= number_format($m['entree'], 0, ',', ' ') ?> / <?= number_format($m['sortie'], 0, ',', ' ') ?></td>
                            <td><?= dollars($m['cout']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <div class="card" id="esquisses">
                <h2>Esquisses demandées</h2>
                <p class="form-hint">Projets décrits sur l'accueil : <?= count($esquissesMois) ?> ce mois-ci, coût estimé <?= dollars($esquissesCout) ?>. Conservés <?= ESQUISSE_JOURNAL_MOIS ?> mois, sans adresse IP. Ce sont des pistes : le visiteur n'a pas forcément laissé ses coordonnées.</p>
                <?php if (!$esquisses): ?>
                    <p class="form-hint">Aucune esquisse pour l'instant.</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead><tr><th>Date</th><th>Projet décrit</th><th>Métier · formule</th><th>Coût</th></tr></thead>
                        <tbody>
                        <?php foreach (array_slice($esquisses, 0, 100) as $x): ?>
                            <tr>
                                <td style="white-space: nowrap;"><?= e(date('d/m H:i', strtotime($x['date']))) ?></td>
                                <td><?= e($x['description'] ?? '') ?><?php if (($x['nom'] ?? '') !== '' || ($x['ville'] ?? '') !== ''): ?><br><small><?= e(trim(($x['nom'] ?? '') . ' · ' . ($x['ville'] ?? ''), ' ·')) ?></small><?php endif; ?></td>
                                <td><?= e(trim(($x['metier'] ?? '') . ' · ' . ($x['type'] ?? ''), ' ·')) ?: '–' ?><?= !empty($x['echec']) ? ' <small>(échec : ' . e($x['echec']) . ')</small>' : '' ?><?= !empty($x['cache']) ? ' <small>(déjà dessinée)</small>' : '' ?></td>
                                <td><?= dollars((float)($x['cout'] ?? 0)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2>Conversations</h2>
                <?php if (!$conversations): ?>
                    <p class="form-hint">Aucune conversation pour l'instant.</p>
                <?php else: ?>
                    <div class="pa-convs">
                    <?php foreach (array_slice($conversations, 0, 100, true) as $c): ?>
                        <details class="pa-conv">
                            <summary>
                                <span class="pa-conv-date"><?= e(date('d/m/Y H:i', strtotime($c['debut']))) ?></span>
                                <span class="pa-conv-q"><?= e(mb_strimwidth($c['echanges'][0]['visiteur'] ?? '', 0, 90, '…')) ?></span>
                                <span class="pa-conv-meta"><?= (int)$c['tours'] ?> question<?= $c['tours'] > 1 ? 's' : '' ?> · <?= dollars($c['cout'] ?? 0) ?></span>
                            </summary>
                            <p class="pa-conv-info">Page : <?= e($c['page'] ?: '?') ?> · <?= e(ASSISTANT_MODELES[$c['modele']]['label'] ?? $c['modele']) ?></p>
                            <?php foreach ($c['echanges'] as $x): ?>
                                <div class="pa-ligne pa-ligne-v"><strong><?= e($x['h']) ?> · Visiteur</strong><?= nl2br(e($x['visiteur'])) ?></div>
                                <div class="pa-ligne pa-ligne-a"><strong>Assistant</strong><?= nl2br(e($x['assistant'])) ?></div>
                            <?php endforeach; ?>
                        </details>
                    <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
