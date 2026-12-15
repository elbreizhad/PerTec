<?php
/**
 * Admin - Devis en ligne
 * Liste des devis envoyés depuis /devis, détail, suivi du statut.
 * Un devis n'est jamais supprimé (numérotation continue) : on l'archive.
 */
require_once __DIR__ . '/config.php';
require_login();
require_once dirname(__DIR__) . '/includes/devis.php';

if (empty($_SESSION['admin_devis_jeton'])) {
    $_SESSION['admin_devis_jeton'] = bin2hex(random_bytes(16));
}
$jetonAdmin = $_SESSION['admin_devis_jeton'];

const DEVIS_STATUTS = [
    'envoye' => 'Envoyé',
    'rappele' => 'Client rappelé',
    'accepte' => 'Accepté',
    'refuse' => 'Refusé',
    'archive' => 'Archivé',
];

// Changement de statut (POST + jeton)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($jetonAdmin, (string) ($_POST['jeton'] ?? ''))) {
    $numero = (string) ($_POST['numero'] ?? '');
    $statut = (string) ($_POST['statut'] ?? '');
    if (isset(DEVIS_STATUTS[$statut])) {
        devis_modifier(function (array $liste) use ($numero, $statut) {
            foreach ($liste as &$d) {
                if (($d['numero'] ?? '') === $numero) {
                    $d['statut'] = $statut;
                    $d['historique'][] = ['date' => date('c'), 'statut' => $statut];
                }
            }
            return $liste;
        });
    }
    header('Location: devis.php?n=' . rawurlencode($numero) . '&ok=1');
    exit;
}

// Ouverture d'un devis : marqué comme lu
$numeroVu = (string) ($_GET['n'] ?? '');
$vu = null;
if ($numeroVu !== '') {
    $vu = devis_modifier(function (array $liste, &$trouve) use ($numeroVu) {
        foreach ($liste as &$d) {
            if (($d['numero'] ?? '') === $numeroVu) {
                $d['lu'] = true;
                $trouve = $d;
            }
        }
        return $liste;
    });
}

$tous = array_reverse(devis_tous());
$voirArchives = isset($_GET['archives']);
$liste = array_values(array_filter($tous, fn($d) => $voirArchives || ($d['statut'] ?? '') !== 'archive'));
$nbAcceptes = count(array_filter($tous, fn($d) => ($d['statut'] ?? '') === 'accepte'));
$montant = function (array $d): string {
    $t = $d['totaux'];
    return implode(' + ', array_filter([$t['unique'] ? devis_euros($t['unique']) : '', $t['mensuel'] ? devis_euros($t['mensuel']) . '/mois' : '']));
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devis - Admin Pertec</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
    <style>
        .dv-statut { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; align-self: center; line-height: 1.6; background: #eef2ff; color: #3730a3; }
        .dv-statut.accepte { background: #dcfce7; color: #166534; }
        .dv-statut.refuse, .dv-statut.archive { background: #f1f5f9; color: #475569; }
        .dv-statut.rappele { background: #fef3c7; color: #92400e; }
        .dv-doc { background: #fff; border-radius: 12px; padding: 24px; margin-top: 1rem; overflow-x: auto; }
        .dv-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin: 1rem 0; }
        .dv-actions form { display: inline; }
        .dv-msg { white-space: pre-wrap; background: #f8fafc; border-radius: 8px; padding: 12px; }
        tr.unread td:first-child { font-weight: 700; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Devis en ligne</h1>
                <div class="header-actions">
                    <span class="badge-info"><?= count($tous) ?> devis · <?= $nbAcceptes ?> accepté(s)</span>
                    <a class="btn btn-secondary" href="/devis" target="_blank" rel="noopener">Ouvrir la page devis</a>
                </div>
            </header>

            <?php if (isset($_GET['ok'])): ?>
                <div class="alert alert-success">Statut mis à jour.</div>
            <?php endif; ?>

            <?php if ($vu): $c = $vu['client']; ?>
                <div class="card message-detail">
                    <div class="message-header">
                        <a href="devis.php" class="btn btn-secondary">&larr; Tous les devis</a>
                        <span class="dv-statut <?= e($vu['statut'] ?? '') ?>"><?= e(DEVIS_STATUTS[$vu['statut'] ?? 'envoye'] ?? '') ?></span>
                    </div>
                    <h2 style="margin: 1rem 0 0.25rem;"><?= e($vu['numero']) ?> · <?= e($c['entreprise'] ?: $c['nom']) ?></h2>
                    <p style="color:#64748b;margin:0 0 1rem;">Le <?= e(date('d/m/Y à H:i', strtotime($vu['date']))) ?> · <?= e($vu['formule_label']) ?> en <?= e($vu['mode']) ?> · <strong><?= e($montant($vu)) ?></strong></p>

                    <div class="message-meta">
                        <p><strong>Nom :</strong> <?= e($c['nom']) ?></p>
                        <p><strong>E-mail :</strong> <a href="mailto:<?= e($c['email']) ?>?subject=<?= rawurlencode('Votre devis ' . $vu['numero']) ?>"><?= e($c['email']) ?></a></p>
                        <p><strong>Téléphone :</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $c['telephone'])) ?>"><?= e($c['telephone']) ?></a></p>
                        <?php if ($c['ville']): ?><p><strong>Ville :</strong> <?= e($c['ville']) ?></p><?php endif; ?>
                    </div>
                    <?php if (trim($c['message'] ?? '') !== ''): ?>
                        <h3>Message</h3>
                        <p class="dv-msg"><?= e($c['message']) ?></p>
                    <?php endif; ?>

                    <div class="dv-actions">
                        <a class="btn btn-primary" href="/devis-voir?t=<?= e($vu['jeton']) ?>" target="_blank" rel="noopener">Voir le devis du client</a>
                        <a class="btn btn-secondary" href="/devis-pdf?t=<?= e($vu['jeton']) ?>" target="_blank" rel="noopener">PDF</a>
                        <?php foreach (DEVIS_STATUTS as $cle => $label): if ($cle === ($vu['statut'] ?? '')) continue; ?>
                            <form method="post">
                                <input type="hidden" name="jeton" value="<?= e($jetonAdmin) ?>">
                                <input type="hidden" name="numero" value="<?= e($vu['numero']) ?>">
                                <button class="btn btn-small btn-secondary" name="statut" value="<?= e($cle) ?>"><?= e($label) ?></button>
                            </form>
                        <?php endforeach; ?>
                    </div>

                    <div class="dv-doc"><?= devis_document($vu) ?></div>
                </div>
            <?php else: ?>
                <div class="card">
                    <p style="margin-top:0;">
                        <?php if ($voirArchives): ?><a href="devis.php">Masquer les archivés</a><?php else: ?><a href="devis.php?archives=1">Voir aussi les archivés</a><?php endif; ?>
                    </p>
                    <?php if (!$liste): ?>
                        <p class="empty-state">Aucun devis pour le moment. Ils arrivent ici dès qu'un visiteur valide le devis en ligne.</p>
                    <?php else: ?>
                        <table class="data-table">
                            <thead><tr><th>N°</th><th>Date</th><th>Client</th><th>Formule</th><th>Montant</th><th>Statut</th><th></th></tr></thead>
                            <tbody>
                            <?php foreach ($liste as $d): $c = $d['client']; ?>
                                <tr class="<?= empty($d['lu']) ? 'unread' : '' ?>">
                                    <td><?= e($d['numero']) ?></td>
                                    <td><?= e(date('d/m/Y H:i', strtotime($d['date']))) ?></td>
                                    <td><?= e($c['entreprise'] ?: $c['nom']) ?><br><small><?= e($c['nom']) ?> · <?= e($c['telephone']) ?></small></td>
                                    <td><?= e($d['formule_label']) ?><br><small><?= e($d['mode']) ?></small></td>
                                    <td><strong><?= e($montant($d)) ?></strong></td>
                                    <td><span class="dv-statut <?= e($d['statut'] ?? '') ?>"><?= e(DEVIS_STATUTS[$d['statut'] ?? 'envoye'] ?? '') ?></span></td>
                                    <td><a class="btn btn-small" href="devis.php?n=<?= rawurlencode($d['numero']) ?>">Voir</a></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
