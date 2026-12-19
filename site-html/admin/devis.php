<?php
/**
 * Admin - Devis en ligne
 * Liste des devis envoyés depuis /devis, détail, suivi du statut.
 * Un devis n'est jamais supprimé (numérotation continue) : on l'archive.
 */
require_once __DIR__ . '/config.php';
require_login();
require_once dirname(__DIR__) . '/includes/devis.php';
require_once dirname(__DIR__) . '/includes/esquisse.php';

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
    <?php if (!empty($vu['esquisse'])): ?><link rel="stylesheet" href="/css/esquisse.css?v=<?= filemtime(dirname(__DIR__) . '/css/esquisse.css') ?>"><?php endif; ?>
    <style>
        .dv-statut { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; align-self: center; line-height: 1.6; background: #eef2ff; color: #3730a3; }
        .dv-statut.accepte { background: #dcfce7; color: #166534; }
        .dv-statut.refuse, .dv-statut.archive { background: #f1f5f9; color: #475569; }
        .dv-statut.rappele { background: #fef3c7; color: #92400e; }
        .dv-doc { background: #fff; border-radius: 12px; padding: 24px; margin-top: 1rem; overflow-x: auto; }
        .dv-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin: 1rem 0; }
        .dv-actions form { display: inline; }
        .dv-msg { white-space: pre-wrap; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); color: inherit; border-radius: 8px; padding: 12px; }
        tr.unread td:first-child { font-weight: 700; }
        .dv-bloc { margin-top: 1.75rem; }
        .dv-bloc > h3 { margin: 0 0 0.75rem; padding-bottom: 0.4rem; border-bottom: 1px solid rgba(255,255,255,.12); }
        .dv-champs { display: grid; grid-template-columns: max-content 1fr; gap: 6px 18px; margin: 0; }
        .dv-champs dt { color: var(--gray-400); }
        .dv-champs dd { margin: 0; overflow-wrap: anywhere; }
        .dv-badge { display: inline-block; padding: 1px 8px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #ede9fe; color: #5b21b6; vertical-align: middle; }
        .dv-badge.gris { background: rgba(255,255,255,.1); color: var(--gray-400); }
        .dv-conseil { margin: 0.5rem 0 0; padding-left: 1.2rem; }
        .dv-conseil li { margin: 3px 0; }
        .dv-esq-barre { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin: 1rem 0 0.5rem; flex-wrap: wrap; }
        .dv-esq-vues button[aria-pressed="true"] { background: #0e0e16; color: #fff; }
        .dv-esq { max-height: 720px; overflow-y: auto; border: 1px solid rgba(255,255,255,.12); border-radius: 12px; background: #e9e6df; }
        .dv-esq[data-vue="mobile"] { padding: 16px 0; }
        .dv-esq[data-vue="mobile"] .ek { max-width: 375px; margin: 0 auto; border: 9px solid #1b1f24; border-radius: 28px; overflow: hidden; }
        @media (max-width: 640px) { .dv-champs { grid-template-columns: 1fr; } .dv-champs dt { margin-top: 6px; } }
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
                    <a class="btn btn-secondary" href="/devis-detaille" target="_blank" rel="noopener">Ouvrir la page devis</a>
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
                    <p style="color:var(--gray-400);margin:0 0 1rem;">Le <?= e(date('d/m/Y à H:i', strtotime($vu['date']))) ?> · <?= e($vu['formule_label']) ?> en <?= e($vu['mode']) ?> · <strong><?= e($montant($vu)) ?></strong></p>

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


                    <section class="dv-bloc">
                        <h3>Formulaire envoyé</h3>
                        <dl class="dv-champs">
                            <dt>Nom</dt><dd><?= e($c['nom']) ?></dd>
                            <dt>Entreprise</dt><dd><?= e($c['entreprise'] ?? '') ?: '—' ?></dd>
                            <dt>E-mail</dt><dd><a href="mailto:<?= e($c['email']) ?>?subject=<?= rawurlencode('Votre devis ' . $vu['numero']) ?>"><?= e($c['email']) ?></a></dd>
                            <dt>Téléphone</dt><dd><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $c['telephone'])) ?>"><?= e($c['telephone']) ?></a></dd>
                            <dt>Ville</dt><dd><?= e($c['ville'] ?? '') ?: '—' ?></dd>
                            <dt>Accord pour être recontacté</dt><dd>Oui (case obligatoire)</dd>
                            <dt>Envoyé le</dt><dd><?= e(date('d/m/Y à H:i', strtotime($vu['date']))) ?></dd>
                            <dt>Choix du devis</dt><dd><?= e($vu['formule_label']) ?> en <?= e($vu['mode']) ?><?= !empty($vu['selection']['creation']) ? ' · Pack Création' : '' ?></dd>
                        </dl>
                        <?php if (trim($c['message'] ?? '') !== ''): ?>
                            <p style="margin:1rem 0 0.35rem;color:var(--gray-400);">Message</p>
                            <p class="dv-msg" style="margin:0;"><?= e($c['message']) ?></p>
                        <?php endif; ?>
                    </section>

                    <?php if (!empty($vu['esquisse'])):
                        $esq = $vu['esquisse'];
                        $ed = $esq['donnees'];
                        $optLabels = esquisse_options();
                        $formulesT = devis_tarifs()['formule']['options'];
                        $conseilFormule = $ed['type'] === 'surmesure' ? 'Outil sur mesure' : ($formulesT[$ed['type']]['label'] ?? $ed['type']);
                    ?>
                    <section class="dv-bloc">
                        <h3>Esquisse dessinée par le client
                            <?php if ($esq['ia']): ?><span class="dv-badge">IA</span><?php else: ?><span class="dv-badge gris">générique (mots-clés)</span><?php endif; ?>
                        </h3>
                        <p style="margin:0 0 0.35rem;color:var(--gray-400);">Sa description<?= ($esq['nom'] || $esq['ville']) ? ' (' . e(trim($esq['nom'] . ' · ' . $esq['ville'], ' ·')) . ')' : '' ?></p>
                        <?php if (trim($c['message'] ?? '') === $esq['description']): ?>
                            <p style="margin:0;">Même texte que le message ci-dessus.</p>
                        <?php else: ?>
                            <p class="dv-msg" style="margin:0;"><?= e($esq['description']) ?></p>
                        <?php endif; ?>
                        <p style="margin:1rem 0 0;"><strong>Conseillé :</strong></p>
                        <ul class="dv-conseil">
                            <li><strong><?= e($conseilFormule) ?></strong><?= $ed['raison'] !== '' ? ' : ' . e($ed['raison']) : '' ?></li>
                            <?php foreach ($ed['options'] ?? [] as $o): ?>
                                <li><strong><?= e($optLabels[$o['cle']][0] ?? $o['cle']) ?></strong><?= $o['raison'] !== '' ? ' : ' . e($o['raison']) : '' ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if ($ed['type'] !== ($vu['formule'] ?? '')): ?>
                            <p style="margin:0.5rem 0 0;color:#fbbf24;">Le client a finalement choisi : <?= e($vu['formule_label']) ?>.</p>
                        <?php endif; ?>
                        <div class="dv-esq-barre">
                            <span style="color:var(--gray-400);">Dessinée avec les options du devis envoyé, comme le client l'a vue en dernier.</span>
                            <span class="dv-esq-vues">
                                <button type="button" class="btn btn-small btn-secondary" data-vue="ordi" aria-pressed="true">Ordinateur</button>
                                <button type="button" class="btn btn-small btn-secondary" data-vue="mobile" aria-pressed="false">Téléphone</button>
                            </span>
                        </div>
                        <div class="dv-esq" id="dv-esq" data-vue="ordi"><p style="padding:1rem;margin:0;">Chargement de l'esquisse…</p></div>
                        <script type="application/json" id="dv-esq-data"><?= json_encode(['c' => $ed, 'S' => $vu['selection'] ?? null, 'T' => devis_simulation()], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
                        <script src="/js/esquisse.js?v=<?= filemtime(dirname(__DIR__) . '/js/esquisse.js') ?>"></script>
                        <script>
                        (function () {
                            var boite = document.getElementById('dv-esq');
                            try {
                                var d = JSON.parse(document.getElementById('dv-esq-data').textContent);
                                boite.innerHTML = window.pertecEsquisse.dessiner(d.c, d.S, d.T);
                                boite.firstChild.classList.add('ek-fixe');
                            } catch (x) { boite.textContent = 'Esquisse impossible à afficher.'; }
                            document.querySelectorAll('.dv-esq-vues button').forEach(function (b) {
                                b.addEventListener('click', function () {
                                    boite.setAttribute('data-vue', b.getAttribute('data-vue'));
                                    document.querySelectorAll('.dv-esq-vues button').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
                                });
                            });
                        })();
                        </script>
                    </section>
                    <?php endif; ?>

                    <section class="dv-bloc">
                        <h3>Le devis</h3>
                        <div class="dv-doc" style="margin-top:0;"><?= devis_document($vu) ?></div>
                    </section>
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
                                    <td><?= e($d['formule_label']) ?><br><small><?= e($d['mode']) ?><?= !empty($d['esquisse']) ? ' · ✎ esquisse' . ($d['esquisse']['ia'] ? ' IA' : '') : '' ?></small></td>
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
