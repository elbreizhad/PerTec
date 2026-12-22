<?php
/** Changement du mot de passe de l'admin (obligatoire si c'est encore celui d'origine). */
require_once __DIR__ . '/config.php';
require_login();

$oblige = admin_mdp_a_changer();
$erreur = '';
$ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveau = (string) ($_POST['nouveau'] ?? '');
    if (!admin_mdp_correct((string) ($_POST['actuel'] ?? ''))) {
        $erreur = 'Le mot de passe actuel est incorrect.';
    } elseif (mb_strlen($nouveau) < 12 || strlen($nouveau) > 72) {
        $erreur = 'Choisissez un mot de passe de 12 à 72 caractères.';
    } elseif ($nouveau !== (string) ($_POST['confirmation'] ?? '')) {
        $erreur = 'Les deux saisies du nouveau mot de passe sont différentes.';
    } elseif (admin_mdp_correct($nouveau)) {
        $erreur = 'Le nouveau mot de passe est identique à l\'actuel.';
    } elseif (!admin_mdp_enregistrer($nouveau)) {
        $erreur = 'Le mot de passe n\'a pas pu être enregistré.';
    } else {
        session_regenerate_id(true);
        $ok = true;
        $oblige = false;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe - Admin Pertec</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Mot de passe</h1>
            </header>

            <?php if ($ok): ?>
                <div class="alert alert-success">Mot de passe changé. Utilisez-le dès la prochaine connexion.</div>
            <?php elseif ($oblige): ?>
                <div class="alert alert-error">Vous utilisez encore le mot de passe d'origine, qui est public. Choisissez-en un autre pour accéder à l'admin.</div>
            <?php endif; ?>
            <?php if ($erreur): ?>
                <div class="alert alert-error"><?= e($erreur) ?></div>
            <?php endif; ?>

            <form method="POST" class="card">
                <?= admin_jeton_champ() ?>
                <div class="form-group">
                    <label for="actuel">Mot de passe actuel</label>
                    <input type="password" id="actuel" name="actuel" required autocomplete="current-password">
                </div>
                <div class="form-group">
                    <label for="nouveau">Nouveau mot de passe (12 caractères minimum)</label>
                    <input type="password" id="nouveau" name="nouveau" required minlength="12" maxlength="72" autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="confirmation">Nouveau mot de passe, une seconde fois</label>
                    <input type="password" id="confirmation" name="confirmation" required minlength="12" maxlength="72" autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
            </form>
        </main>
    </div>
</body>
</html>
