<?php
/**
 * « Parler à Fabien » depuis la bulle de l'assistant - Pertec.fr
 *
 * Le visiteur laisse son prénom et un moyen de le joindre, sans quitter la discussion.
 * Fabien reçoit un e-mail avec toute la conversation (lue dans la session, jamais
 * envoyée par le navigateur) et, si c'est réglé, une alerte Telegram sur son téléphone.
 * La demande est aussi rangée dans admin > Messages.
 */
require_once __DIR__ . '/admin/mailer.php';
require_once __DIR__ . '/includes/stats.php';
require_once __DIR__ . '/includes/notifier.php';
require_once __DIR__ . '/includes/fil.php';
require_once __DIR__ . '/includes/assistant.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

function contact_repondre(int $code, array $donnees): void {
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    contact_repondre(405, ['erreur' => 'Méthode non autorisée.']);
}
$origine = $_SERVER['HTTP_ORIGIN'] ?? '';
$origineHote = parse_url($origine, PHP_URL_HOST) . (parse_url($origine, PHP_URL_PORT) ? ':' . parse_url($origine, PHP_URL_PORT) : '');
if ($origine !== '' && strcasecmp($origineHote, $_SERVER['HTTP_HOST'] ?? '') !== 0) {
    contact_repondre(403, ['erreur' => 'Origine non autorisée.']);
}

$entree = json_decode(file_get_contents('php://input'), true);
if (!is_array($entree)) {
    contact_repondre(400, ['erreur' => 'Requête invalide.']);
}

$merci = 'C\'est transmis à Fabien. S\'il est disponible, il vous répond ici même ; sinon il vous recontacte sous 24 h ouvrées (du lundi au vendredi, 9 h - 18 h).';

// Piège à robots : on fait comme si tout allait bien
if (!empty($entree['site'])) {
    contact_repondre(200, ['ok' => true, 'message' => $merci]);
}

$propre = fn($v, int $max) => trim(mb_substr(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', is_scalar($v) ? (string)$v : ''), 0, $max));
$prenom = $propre($entree['prenom'] ?? '', 60);
$joindre = $propre($entree['joindre'] ?? '', 120);
$precision = trim(mb_substr(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', (string)($entree['precision'] ?? '')), 0, 600));

$email = filter_var($joindre, FILTER_VALIDATE_EMAIL) ? $joindre : '';
$chiffres = preg_replace('/[^0-9+]/', '', $joindre);
$telephone = $email === '' && preg_match('/^\+?[0-9]{9,15}$/', $chiffres) ? $joindre : '';

if ($prenom === '') {
    contact_repondre(400, ['erreur' => 'Indiquez votre prénom.', 'champ' => 'prenom']);
}
if ($email === '' && $telephone === '') {
    contact_repondre(400, ['erreur' => 'Indiquez un e-mail ou un numéro de téléphone valide.', 'champ' => 'joindre']);
}

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

// Limite : 3 demandes par heure et par visiteur
$maintenant = time();
$_SESSION['assistant_contacts'] = array_values(array_filter($_SESSION['assistant_contacts'] ?? [], fn($t) => $t > $maintenant - 3600));
if (count($_SESSION['assistant_contacts']) >= 3) {
    contact_repondre(429, ['erreur' => 'Votre demande est déjà partie. Pour compléter, écrivez à contact@pertec.fr.']);
}
$_SESSION['assistant_contacts'][] = $maintenant;

// La conversation vient de la session : le navigateur ne peut pas l'inventer
$conv = $_SESSION['assistant'] ?? [];
$echanges = array_slice(is_array($conv['echanges'] ?? null) ? $conv['echanges'] : [], -20);
$page = $propre($entree['page'] ?? '', 200);
// Fil de discussion en direct : Fabien pourra répondre depuis Telegram
$filId = fil_creer($prenom, $email, $telephone, $page);
$_SESSION['fil'] = $filId;
session_write_close();

$fil = '';
foreach ($echanges as $x) {
    $fil .= "[{$x['h']}] Visiteur : {$x['visiteur']}\n[{$x['h']}] Assistant : {$x['assistant']}\n\n";
}

// Rangée avec les autres messages (admin > Messages)
$fichier = pertec_data_file('messages.json');
$f = fopen($fichier, 'c+');
if ($f) {
    flock($f, LOCK_EX);
    $liste = json_decode(stream_get_contents($f), true) ?: [];
    $liste[] = [
        'date' => date('d/m/Y H:i'),
        'nom' => $prenom,
        'entreprise' => '',
        'email' => $email,
        'telephone' => $telephone,
        'ville' => '',
        'projet' => 'Assistant : parler à Fabien',
        'message' => $precision,
        'source' => 'assistant',
        'page' => $page,
        'conversation' => $echanges,
        'fil' => $filId,
        'read' => false,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ];
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($f);
    flock($f, LOCK_UN);
    fclose($f);
}

// Le visiteur a sa réponse tout de suite ; le résumé, l'e-mail et l'alerte partent ensuite
stats_track_event('devis'); // compté avec les demandes, comme le formulaire de contact
$json = json_encode(['ok' => true, 'message' => $merci], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
header('Content-Length: ' . strlen($json));
echo $json;
ignore_user_abort(true);
@set_time_limit(60);
if (function_exists('litespeed_finish_request')) {
    litespeed_finish_request();
} elseif (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
} else {
    flush();
}

$settings = pertec_settings();
$base = rtrim($settings['site_url'] ?? 'https://pertec.fr', '/');
$contact = $settings['contact_email'] ?? 'contact@pertec.fr';
$joindreTexte = $email !== '' ? "E-mail : $email" : "Téléphone : $telephone";

// Résumé de ce qu'il a demandé avant, pour reprendre sans contresens
$resume = assistant_resumer($echanges);
$questions = '';
foreach (array_slice($echanges, -6) as $x) {
    $questions .= '• ' . mb_substr(preg_replace('/\s+/u', ' ', (string)$x['visiteur']), 0, 160) . "\n";
}

// E-mail à Fabien, avec le résumé et toute la conversation
$corps = "$prenom veut vous parler (depuis l'assistant du site).\n\n$joindreTexte\n"
    . ($precision !== '' ? "Précision : $precision\n" : '')
    . ($page !== '' ? "Page : $base$page\n" : '')
    . ($resume !== '' ? "\nRésumé :\n$resume\n" : '')
    . "\nConversation avec l'assistant :\n" . ($fil !== '' ? $fil : "(aucune question posée)\n")
    . "\nAdmin : $base/admin/messages.php\n";
$mailer = new PertecMailer($settings);
$mailer->send($contact, "[Pertec] $prenom veut vous parler · assistant", $corps, $email !== '' ? "$prenom <$email>" : null);

// Alerte sur le téléphone : qui, comment le joindre, et ce qu'il a demandé avant
$tgId = telegram_envoyer("💬 $prenom veut vous parler\n$joindreTexte"
    . ($page !== '' ? "\nDepuis : $page" : '')
    . ($precision !== '' ? "\nSon mot : « " . mb_substr($precision, 0, 300) . " »" : '')
    . ($resume !== '' ? "\n\n🧾 Résumé\n" . mb_substr($resume, 0, 1500) : '')
    . ($questions !== '' ? "\n\n❓ Ses questions\n" . $questions : "\n\n(aucune question posée à l'assistant avant)")
    . "\n↩️ Répondez à ce message : $prenom verra votre réponse dans la bulle du site."
    . "\n$base/admin/messages.php");
fil_lier_tg($tgId, $filId);
