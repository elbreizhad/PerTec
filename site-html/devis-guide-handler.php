<?php
/**
 * Devis guidé (/devis) : reçoit la prise de contact légère
 *  - mode « conseil » : prénom + e-mail, le visiteur reçoit son conseil par e-mail
 *  - mode « rappel »  : prénom + téléphone, Fabien rappelle
 *  - mode « message » : prénom + e-mail + message écrit (téléphone facultatif)
 * Le conseil est recalculé côté serveur à partir des réponses (includes/conseil.php).
 * La demande rejoint les messages de l'admin, comme le formulaire de contact.
 */

session_start();

require_once __DIR__ . '/admin/mailer.php';
require_once __DIR__ . '/includes/turnstile.php';
require_once __DIR__ . '/includes/stats.php';
require_once __DIR__ . '/includes/conseil.php';

header('Content-Type: application/json; charset=utf-8');

function repondre(bool $ok, string $message, int $code = 200): never {
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    repondre(false, 'Méthode non autorisée', 405);
}

$csrf = $_POST['csrf_token'] ?? '';
if ($csrf === '' || !hash_equals($_SESSION['csrf_token'] ?? '', $csrf)) {
    repondre(false, 'Session expirée. Rechargez la page, vos réponses sont gardées.', 400);
}

// Piège à robots : on fait comme si tout allait bien
if (!empty($_POST['website'])) {
    repondre(true, 'C\'est noté, merci !');
}

$tarifs = require __DIR__ . '/config/tarifs.php';
$settings = pertec_settings();

// Champs d'une ligne : sans caractères de contrôle (ils finissent dans l'objet et les en-têtes de l'e-mail)
$ligne = fn(string $cle, int $max) => mb_substr(trim(preg_replace('/[\x00-\x1F\x7F<>]+/u', ' ', (string) ($_POST[$cle] ?? ''))), 0, $max);
$mode = in_array($_POST['mode'] ?? '', ['rappel', 'message'], true) ? $_POST['mode'] : 'conseil';
$texte = mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', (string) ($_POST['message'] ?? ''))), 0, 2000);
$prenom = $ligne('prenom', 80);
$email = $ligne('email', 160);
$telephone = $ligne('telephone', 40);
$quand = in_array($_POST['quand'] ?? '', ['Dès que possible', 'Le matin', 'L\'après-midi', 'En fin de journée'], true) ? $_POST['quand'] : '';
$reponses = json_decode($_POST['reponses'] ?? '{}', true);
$reponses = is_array($reponses) ? $reponses : [];
// Seules les clés connues sont gardées
$propres = [];
foreach (conseil_questions($tarifs) as $q) {
    $v = $reponses[$q['k']] ?? null;
    if ($q['multi'] ?? false) {
        $propres[$q['k']] = array_values(array_filter((array) $v, fn($x) => is_string($x) && isset($q['o'][$x])));
    } elseif (is_string($v) && isset($q['o'][$v])) {
        $propres[$q['k']] = $v;
    }
}

if ($prenom === '') {
    repondre(false, 'Il manque votre prénom.', 400);
}
if ($mode === 'message' && mb_strlen($texte) < 3) {
    repondre(false, 'Il manque votre message.', 400);
}
if ($mode !== 'rappel' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    repondre(false, 'Cette adresse e-mail semble incomplète.', 400);
}
if ($mode === 'rappel' && !preg_match('/\d{6,}/', preg_replace('/\D/', '', $telephone))) {
    repondre(false, 'Ce numéro de téléphone semble incomplet.', 400);
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $email = '';
}

$secret = get_turnstile_secret_key();
if ($secret) {
    $verif = verify_turnstile($_POST['cf-turnstile-response'] ?? '', $secret, $_SERVER['REMOTE_ADDR'] ?? null);
    if (!$verif['success']) {
        repondre(false, $verif['error'], 400);
    }
}

// Conseil recalculé (seulement si le questionnaire a été fait)
$aRepondu = !empty($propres['but']) || isset($propres['services']);
$conseil = $aRepondu ? conseil_calculer($propres, $tarifs) : null;
$raisons = conseil_raisons($tarifs);
$nomFormule = $conseil ? $tarifs['formule']['options'][$conseil['f']]['label'] . ($conseil['ia'] ? ' + assistant IA' : '') : '';
$prix = $conseil ? conseil_prix_texte($conseil, $propres, $tarifs) : '';
$pourquoi = $conseil ? implode("\n", array_map(fn($k) => '- ' . $raisons[$k], $conseil['raisons'])) : '';

$intitules = ['rappel' => 'Demande de rappel' . ($quand !== '' ? " ($quand)" : ''), 'message' => 'Message écrit', 'conseil' => 'Demande de conseil par e-mail'];
$message = $intitules[$mode] . "\n\n"
    . ($mode === 'message' ? "Message du visiteur :\n$texte\n\n" : '')
    . ($conseil ? "Conseil affiché : $nomFormule, $prix\n$pourquoi\n\nRéponses :\n" . conseil_reponses_texte($propres, $tarifs) : "Pas de questionnaire : le visiteur préfère en parler.");

// Enregistrement avec les autres messages de l'admin
$fichier = pertec_data_file('messages.json');
$messages = is_file($fichier) ? (json_decode(file_get_contents($fichier), true) ?: []) : [];
$messages[] = [
    'date' => date('d/m/Y H:i'),
    'nom' => $prenom,
    'entreprise' => '',
    'email' => $email,
    'telephone' => $telephone,
    'ville' => '',
    'projet' => 'Devis guidé : ' . ($conseil ? $nomFormule : ($mode === 'message' ? 'message' : 'rappel')),
    'message' => $message,
    'read' => false,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
];
file_put_contents($fichier, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

$mailer = new PertecMailer($settings);
$site = $settings['site_name'] ?? 'Pertec';
$contact = $settings['contact_email'] ?? 'contact@pertec.fr';
$url = $settings['site_url'] ?? 'https://pertec.fr';

// Notification à Fabien
$mailer->send(
    $contact,
    "[$site] Devis guidé : " . ['rappel' => "rappeler $prenom", 'message' => "message de $prenom", 'conseil' => "conseil envoyé à $prenom"][$mode],
    "Prénom : $prenom\nE-mail : " . ($email ?: '-') . "\nTéléphone : " . ($telephone ?: '-') . "\n\n$message\n\n---\nDate : " . date('d/m/Y H:i:s') . "\nVoir dans l'admin : $url/admin/messages.php",
    $email !== '' ? "$prenom <$email>" : null
);

// Accusé de réception d'un message écrit
if ($mode === 'message') {
    $mailer->send($email, "Votre message - $site",
        "Bonjour $prenom,\n\nMerci pour votre message, je l'ai bien reçu. Je vous réponds sous 24 h ouvrées.\n\nVotre message :\n$texte\n\nÀ bientôt,\nFabien Perrin\n$site · $url",
        null);
}

// Le conseil au visiteur
if ($mode === 'conseil' && $email !== '') {
    $lien = $url . ($conseil ? '/devis-detaille?f=' . $conseil['f'] . ($conseil['ia'] ? '&rec=assistant' : '') : '/devis');
    $corps = "Bonjour $prenom,\n\n"
        . ($conseil
            ? "Voici mon conseil d'après vos réponses :\n\n$nomFormule\n$prix\n\nPourquoi :\n$pourquoi\n\n"
              . "Compris : création sur mesure, hébergement, nom de domaine, modifications, et la note de 100/100 sur PageSpeed garantie.\n\n"
              . "Pour voir le détail, ajuster les options ou recevoir un devis chiffré :\n$lien\n\n"
            : '')
        . "Je vous recontacte sous 24 h ouvrées pour en parler, sans engagement. Si vous avez une question d'ici là, répondez simplement à cet e-mail.\n\n"
        . "À bientôt,\nFabien Perrin\n$site · $url\n\n"
        . "--\n" . $tarifs['config']['tva_mention'] . ". Conseil indicatif, le devis fait foi.";
    $mailer->send($email, "Votre conseil pour votre site internet - $site", $corps, null);
}

stats_track_event('devis');

repondre(true, match ($mode) {
    'rappel' => "C'est noté, merci $prenom ! Je vous rappelle sous 24 h ouvrées" . ($quand !== '' && $quand !== 'Dès que possible' ? ', ' . mb_strtolower($quand) : '') . '.',
    'message' => "Message bien reçu, merci $prenom ! Je vous réponds sous 24 h ouvrées.",
    default => "C'est envoyé, merci $prenom ! Votre conseil arrive par e-mail, et je vous recontacte sous 24 h ouvrées.",
});
