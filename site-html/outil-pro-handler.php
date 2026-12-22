<?php
/**
 * Inscriptions « Version pro » des outils de sécurité privée (bloc includes/outil-pro.php).
 * Enregistre la demande, prévient Pertec par e-mail. Réponse JSON (ou redirection sans JavaScript).
 */
require_once __DIR__ . '/includes/session.php';
pertec_session();

require_once __DIR__ . '/admin/mailer.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/stats.php';
require_once __DIR__ . '/includes/outil-pro.php';

$json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
function outil_pro_reponse(bool $ok, string $message, bool $json, string $outil = ''): void {
    if ($json) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($ok ? 200 : 400);
        echo json_encode(['success' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
    } else {
        $pages = ['planning' => 'planning-agent-securite', 'ronde' => 'rapport-de-ronde', 'main-courante' => 'main-courante'];
        header('Location: /outils/' . ($pages[$outil] ?? '') . ($ok ? '?pro=ok' : '') . '#version-pro', true, 303);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$outil = (string) ($_POST['outil'] ?? '');
if (!isset(OUTILS_PRO[$outil])) {
    outil_pro_reponse(false, 'Outil inconnu.', $json);
}
$merci = 'Merci, c\'est noté : je vous écris dès que la version pro est prête à essayer.';

// Robots : champ piège rempli, ou formulaire envoyé sans JavaScript ni passage par la page
if (!empty($_POST['website'])) {
    outil_pro_reponse(true, $merci, $json, $outil);
}

// Limite : 5 inscriptions par heure et par session
$maintenant = time();
$_SESSION['outil_pro'] = array_values(array_filter($_SESSION['outil_pro'] ?? [], fn($t) => $t > $maintenant - 3600));
if (count($_SESSION['outil_pro']) >= 5) {
    outil_pro_reponse(false, 'Vous êtes déjà inscrit. Pour une question : contact@pertec.fr.', $json, $outil);
}

$champ = fn(string $nom, int $max) => trim(mb_substr(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) ($_POST[$nom] ?? '')), 0, $max));
$inscription = [
    'date' => date('c'),
    'outil' => $outil,
    'email' => $champ('email', 160),
    'societe' => $champ('societe', 160),
    'equipe' => $champ('equipe', 40),
    'besoin' => trim(mb_substr((string) ($_POST['besoin'] ?? ''), 0, 600)),
    'js' => ($_POST['js'] ?? '') === 'ok',
    'lu' => false,
];
if (!filter_var($inscription['email'], FILTER_VALIDATE_EMAIL)) {
    outil_pro_reponse(false, 'Il manque un e-mail valide.', $json, $outil);
}

// Enregistrement sous verrou ; une même adresse pour un même outil n'est gardée qu'une fois
$fichier = pertec_data_file('outils-pro.json');
$h = fopen($fichier, 'c+');
if (!$h) {
    outil_pro_reponse(false, 'L\'inscription n\'a pas pu être enregistrée. Écrivez-moi à contact@pertec.fr.', $json, $outil);
}
flock($h, LOCK_EX);
$liste = json_decode(stream_get_contents($h) ?: '[]', true) ?: [];
$doublon = false;
foreach ($liste as $i) {
    if (strcasecmp($i['email'] ?? '', $inscription['email']) === 0 && ($i['outil'] ?? '') === $outil) {
        $doublon = true;
    }
}
if (!$doublon) {
    $liste[] = $inscription;
    ftruncate($h, 0);
    rewind($h);
    fwrite($h, json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
    fflush($h);
}
flock($h, LOCK_UN);
fclose($h);
$_SESSION['outil_pro'][] = $maintenant;

if (!$doublon) {
    $settings = pertec_settings();
    $contact = $settings['contact_email'] ?? 'contact@pertec.fr';
    $base = rtrim($settings['site_url'] ?? 'https://pertec.fr', '/');
    $texte = "Nouvelle inscription « version pro » : " . OUTILS_PRO[$outil]['nom'] . "\n\n"
        . "E-mail : {$inscription['email']}\n"
        . ($inscription['societe'] ? "Société : {$inscription['societe']}\n" : '')
        . ($inscription['equipe'] ? "Équipe : {$inscription['equipe']}\n" : '')
        . ($inscription['besoin'] !== '' ? "\nCe qui lui manque :\n{$inscription['besoin']}\n" : '')
        . "\nToutes les inscriptions : $base/admin/outils-pro.php\n";
    (new PertecMailer($settings))->send($contact, '[Pertec] Version pro ' . OUTILS_PRO[$outil]['nom'] . ' · ' . $inscription['email'], $texte, $inscription['email']);
    stats_track_event('version-pro');
}

outil_pro_reponse(true, $merci, $json, $outil);
