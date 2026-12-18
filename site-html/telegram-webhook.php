<?php
/**
 * Réponses de Fabien depuis Telegram - Pertec.fr
 *
 * Telegram appelle cette adresse à chaque message écrit au bot (réglé par
 * telegram_brancher depuis admin > Paramètres). Seuls les appels portant le
 * secret partagé, et venant de la discussion de Fabien, sont pris en compte.
 * Un message envoyé avec « Répondre » sur une alerte va au visiteur concerné ;
 * sans « Répondre », il va à la discussion la plus récente.
 */
require_once __DIR__ . '/includes/notifier.php';
require_once __DIR__ . '/includes/fil.php';
require_once __DIR__ . '/admin/mailer.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

function webhook_fin(): void {
    echo '{"ok":true}';
    exit;
}

$settings = pertec_settings();
$secret = (string)($settings['telegram_secret'] ?? '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $secret === ''
    || !hash_equals($secret, (string)($_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? ''))) {
    telegram_journal('refusé : secret absent ou différent (' . ($_SERVER['REQUEST_METHOD'] ?? '?') . ')');
    http_response_code(403);
    exit;
}

$maj = json_decode((string)file_get_contents('php://input'), true);
$msg = is_array($maj) ? ($maj['message'] ?? null) : null;
$tg = telegram_reglages();
if (!is_array($msg) || (string)($msg['chat']['id'] ?? '') !== $tg['chat']) {
    telegram_journal('ignoré : message d\'une autre discussion (' . ($msg['chat']['id'] ?? 'aucune') . ', attendu ' . $tg['chat'] . ')');
    webhook_fin(); // autre personne que Fabien : ignoré
}

$monId = (int)($msg['message_id'] ?? 0);
$texte = trim((string)($msg['text'] ?? ''));
$repondA = (int)($msg['reply_to_message']['message_id'] ?? 0);

if ($texte === '' ) {
    telegram_envoyer('Seuls les messages texte s\'affichent sur le site.', null, $monId);
    webhook_fin();
}
if ($texte[0] === '/') {
    telegram_envoyer("Pour répondre à un visiteur : appuyez longuement sur son alerte, puis « Répondre ». Votre message s'affiche dans la bulle du site.", null, $monId);
    webhook_fin();
}

// À quel visiteur ?
$filId = $repondA ? fil_par_tg($repondA) : null;
$devine = false;
if (!$filId) {
    $dernier = fil_dernier_actif();
    $filId = $dernier['id'] ?? null;
    $devine = true;
}
if (!$filId || !($fil = fil_ajouter($filId, 'fabien', mb_substr($texte, 0, 2000)))) {
    telegram_journal('reçu mais aucun visiteur trouvé (réponse à ' . $repondA . ')');
    telegram_envoyer('Je ne sais pas à quel visiteur l\'envoyer. Appuyez longuement sur son alerte, puis « Répondre ».', null, $monId);
    webhook_fin();
}
fil_lier_tg($monId, $filId);
$prenom = $fil['prenom'] ?? 'le visiteur';
telegram_journal("réponse transmise à $prenom" . ($devine ? ' (discussion la plus récente)' : '') . (fil_en_ligne($fil) ? ', en ligne' : ', hors ligne'));

if (fil_en_ligne($fil)) {
    // Le visiteur a le site ouvert : il voit le message dans la bulle
    telegram_reagir($monId, '👍');
    if ($devine) {
        $info = telegram_envoyer("→ envoyé à $prenom (discussion la plus récente). Pour un autre visiteur, utilisez « Répondre » sur son alerte.", null, $monId);
        fil_lier_tg($info, $filId);
    }
    webhook_fin();
}

// Le visiteur a quitté le site : il le verra en revenant ; s'il a laissé un e-mail, on le lui envoie
$base = rtrim($settings['site_url'] ?? 'https://pertec.fr', '/');
if (!empty($fil['email'])) {
    $mailer = new PertecMailer($settings);
    $ok = $mailer->send(
        $fil['email'],
        'Fabien vous a répondu · Pertec',
        "Bonjour $prenom,\n\n$texte\n\nFabien Perrin · Pertec\n\nVous pouvez répondre directement à cet e-mail, ou continuer la discussion sur $base"
            . ($fil['page'] ?? '') . " (bulle en bas de l'écran, depuis le même navigateur).\n",
        $settings['contact_email'] ?? 'contact@pertec.fr'
    );
    $info = telegram_envoyer($ok
        ? "📧 $prenom n'est plus sur le site : votre réponse lui est partie par e-mail ({$fil['email']})."
        : "⚠️ $prenom n'est plus sur le site et l'e-mail n'est pas parti. Écrivez-lui : {$fil['email']}", null, $monId);
} else {
    $info = telegram_envoyer("📵 $prenom n'est plus sur le site. Il verra votre réponse s'il revient ; sinon appelez-le : " . ($fil['telephone'] ?? ''), null, $monId);
}
fil_lier_tg($info, $filId);
webhook_fin();
