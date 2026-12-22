<?php
require_once __DIR__ . '/config.php';
require_login();
require_once __DIR__ . '/../includes/fil.php';

$messages_file = pertec_data_file('messages.json');
$messages = [];
if (file_exists($messages_file)) {
    $messages = json_decode(file_get_contents($messages_file), true) ?: [];
}

// Marquer comme lu
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $idx = (int)$_GET['view'];
    if (isset($messages[$idx]) && empty($messages[$idx]['read'])) {
        $empreinte = pertec_empreinte($messages[$idx]);
        pertec_json_modifier($messages_file, function (array &$liste) use ($empreinte) {
            foreach ($liste as &$l) if (pertec_empreinte($l) === $empreinte) $l['read'] = true;
        });
        $messages[$idx]['read'] = true;
    }
}

// Supprimer (formulaire avec jeton, vérifié par require_login)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
    $empreinte = (string) ($_POST['empreinte'] ?? '');
    pertec_json_modifier($messages_file, function (array &$liste) use ($empreinte) {
        foreach ($liste as $i => $l) {
            if (pertec_empreinte($l) === $empreinte) {
                array_splice($liste, $i, 1);
                break;
            }
        }
    });
    header('Location: messages.php?deleted=1');
    exit;
}

// Vue d'un message
$viewing = null;
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $idx = (int)$_GET['view'];
    if (isset($messages[$idx])) {
        $viewing = $messages[$idx];
        $viewing_idx = $idx;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin Pertec</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Messages</h1>
                <div class="header-actions">
                    <span class="badge-info"><?= count($messages) ?> message(s)</span>
                </div>
            </header>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success">Message supprimé.</div>
            <?php endif; ?>

            <?php if ($viewing): ?>
                <div class="card message-detail">
                    <div class="message-header">
                        <a href="messages.php" class="btn btn-secondary">&larr; Retour</a>
                        <form method="post" action="messages.php" style="display:inline" onsubmit="return confirm('Supprimer ce message ?')"><?= admin_jeton_champ() ?><input type="hidden" name="action" value="supprimer"><input type="hidden" name="empreinte" value="<?= pertec_empreinte($viewing) ?>"><button type="submit" class="btn btn-danger">Supprimer</button></form>
                    </div>

                    <div class="message-meta">
                        <p><strong>Date :</strong> <?= e($viewing['date'] ?? '') ?></p>
                        <p><strong>Nom :</strong> <?= e($viewing['nom'] ?? '') ?></p>
                        <p><strong>Entreprise :</strong> <?= e($viewing['entreprise'] ?? '-') ?></p>
                        <p><strong>Email :</strong> <a href="mailto:<?= e($viewing['email'] ?? '') ?>"><?= e($viewing['email'] ?? '') ?></a></p>
                        <p><strong>Téléphone :</strong> <a href="tel:<?= e($viewing['telephone'] ?? '') ?>"><?= e($viewing['telephone'] ?? '') ?></a></p>
                        <p><strong>Ville :</strong> <?= e($viewing['ville'] ?? '-') ?></p>
                        <p><strong>Type de projet :</strong> <?= e($viewing['projet'] ?? '-') ?></p>
                    </div>

                    <div class="message-body">
                        <h3><?= ($viewing['source'] ?? '') === 'assistant' ? 'Son mot' : 'Message' ?></h3>
                        <p><?= nl2br(e(($viewing['message'] ?? '') !== '' ? $viewing['message'] : '—')) ?></p>
                    </div>

                    <?php if (($viewing['source'] ?? '') === 'assistant'): ?>
                    <div class="message-body">
                        <h3>Conversation avec l'assistant<?= !empty($viewing['page']) ? ' · depuis ' . e($viewing['page']) : '' ?></h3>
                        <?php if (empty($viewing['conversation'])): ?>
                            <p>Aucune question posée avant la demande.</p>
                        <?php else: foreach ($viewing['conversation'] as $x): ?>
                            <p style="margin:.6rem 0 .2rem;"><small style="opacity:.6;"><?= e($x['h'] ?? '') ?></small> <strong>Visiteur :</strong> <?= nl2br(e($x['visiteur'] ?? '')) ?></p>
                            <p style="margin:0 0 .6rem;opacity:.85;"><strong>Assistant :</strong> <?= nl2br(e($x['assistant'] ?? '')) ?></p>
                        <?php endforeach; endif; ?>
                    </div>
                    <?php $filDirect = !empty($viewing['fil']) ? fil_charger((string)$viewing['fil']) : null; ?>
                    <?php if ($filDirect && !empty($filDirect['messages'])): ?>
                    <div class="message-body">
                        <h3>Échange en direct (Telegram)</h3>
                        <?php foreach ($filDirect['messages'] as $m): ?>
                            <p style="margin:.4rem 0;"><small style="opacity:.6;"><?= date('d/m H:i', (int)$m['t']) ?></small> <strong><?= $m['de'] === 'fabien' ? 'Vous' : e($filDirect['prenom'] ?? 'Visiteur') ?> :</strong> <?= nl2br(e($m['texte'])) ?></p>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <div class="message-actions">
                        <?php if (!empty($viewing['email'])): ?><a href="mailto:<?= e($viewing['email']) ?>?subject=<?= rawurlencode(($viewing['source'] ?? '') === 'assistant' ? 'Votre question sur pertec.fr' : 'Re: Votre demande de devis - Pertec') ?>" class="btn btn-primary">Répondre par email</a><?php endif; ?>
                        <?php if (!empty($viewing['telephone'])): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $viewing['telephone'])) ?>" class="btn btn-primary">Appeler</a><?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card">
                    <?php if (empty($messages)): ?>
                        <p class="empty-state">Aucun message reçu pour le moment.</p>
                    <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Projet</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_reverse($messages, true) as $i => $msg): ?>
                                <tr class="<?= ($msg['read'] ?? false) ? '' : 'unread' ?>">
                                    <td><?= e($msg['date'] ?? '') ?></td>
                                    <td><?= e($msg['nom'] ?? '') ?></td>
                                    <td><?= e($msg['email'] ?? '') ?></td>
                                    <td><?= e($msg['telephone'] ?? '') ?></td>
                                    <td><?= ($msg['source'] ?? '') === 'assistant' ? '💬 ' : '' ?><?= e($msg['projet'] ?? '-') ?></td>
                                    <td>
                                        <a href="messages.php?view=<?= $i ?>" class="btn btn-small">Voir</a>
                                        <form method="post" action="messages.php" style="display:inline" onsubmit="return confirm('Supprimer ?')"><?= admin_jeton_champ() ?><input type="hidden" name="action" value="supprimer"><input type="hidden" name="empreinte" value="<?= pertec_empreinte($msg) ?>"><button type="submit" class="btn btn-small btn-danger">X</button></form>
                                    </td>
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
