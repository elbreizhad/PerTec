<?php
/**
 * Admin - Inscriptions « Version pro » des outils de sécurité privée
 * Sert à mesurer l'intérêt avant de développer les versions payantes.
 */
require_once __DIR__ . '/config.php';
require_login();
require_once dirname(__DIR__) . '/includes/outil-pro.php';

$fichier = pertec_data_file('outils-pro.json');
$liste = is_file($fichier) ? (json_decode(file_get_contents($fichier), true) ?: []) : [];

// Ouvrir la page marque tout comme lu
if (array_filter($liste, fn($i) => empty($i['lu']))) {
    $marquees = array_map(fn($i) => ['lu' => true] + $i, $liste);
    file_put_contents($fichier, json_encode($marquees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$parOutil = [];
foreach (OUTILS_PRO as $cle => $o) {
    $parOutil[$cle] = count(array_filter($liste, fn($i) => ($i['outil'] ?? '') === $cle));
}
$liste = array_reverse($liste);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Version pro - Admin Pertec</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
    <style>
        .op-compteurs { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 1.5rem; }
        .op-compteurs .card { flex: 1 1 200px; margin: 0; }
        .op-compteurs strong { display: block; font-size: 2rem; }
        tr.unread td:first-child { font-weight: 700; }
        .op-besoin { white-space: pre-wrap; max-width: 420px; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Version pro des outils</h1>
                <div class="header-actions">
                    <span class="badge-info"><?= count($liste) ?> inscription(s)</span>
                </div>
            </header>

            <div class="op-compteurs">
                <?php foreach (OUTILS_PRO as $cle => $o): ?>
                    <div class="card"><strong><?= $parOutil[$cle] ?></strong><?= e($o['nom']) ?></div>
                <?php endforeach; ?>
            </div>

            <div class="card">
                <p style="margin-top:0;color:#94a3b8;">Les visiteurs des outils gratuits qui veulent être prévenus de la version pro. Quand un outil en réunit assez, écris-leur pour leur faire tester une première version.</p>
                <?php if (!$liste): ?>
                    <p class="empty-state">Aucune inscription pour le moment.</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead><tr><th>Date</th><th>Outil</th><th>E-mail</th><th>Société</th><th>Équipe</th><th>Ce qui lui manque</th></tr></thead>
                        <tbody>
                        <?php foreach ($liste as $i): ?>
                            <tr class="<?= empty($i['lu']) ? 'unread' : '' ?>">
                                <td><?= e(date('d/m/Y H:i', strtotime($i['date']))) ?></td>
                                <td><?= e(OUTILS_PRO[$i['outil']]['nom'] ?? $i['outil']) ?></td>
                                <td><a href="mailto:<?= e($i['email']) ?>"><?= e($i['email']) ?></a></td>
                                <td><?= e($i['societe']) ?></td>
                                <td><?= e($i['equipe']) ?></td>
                                <td class="op-besoin"><?= e($i['besoin']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
