<?php
/**
 * Discussion en direct avec Fabien, côté bulle - Pertec.fr
 *
 * GET  : messages du fil du visiteur (le fil est lu dans sa session, jamais choisi par le navigateur)
 * POST : {texte} message du visiteur, transmis à Fabien sur Telegram
 */
require_once __DIR__ . '/includes/notifier.php';
require_once __DIR__ . '/includes/fil.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

function fil_repondre(int $code, array $donnees): void {
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$origine = $_SERVER['HTTP_ORIGIN'] ?? '';
$origineHote = parse_url($origine, PHP_URL_HOST) . (parse_url($origine, PHP_URL_PORT) ? ':' . parse_url($origine, PHP_URL_PORT) : '');
if ($origine !== '' && strcasecmp($origineHote, $_SERVER['HTTP_HOST'] ?? '') !== 0) {
    fil_repondre(403, ['erreur' => 'Origine non autorisée.']);
}

// Pas de cookie de session : pas de fil, et on n'en crée pas pour rien
if (empty($_COOKIE[session_name()])) {
    fil_repondre(200, ['fil' => false]);
}
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
$filId = (string)($_SESSION['fil'] ?? '');
$envois = $_SESSION['fil_envois'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maintenant = time();
    $envois = array_values(array_filter($envois, fn($t) => $t > $maintenant - 3600));
    if (count($envois) >= 40) {
        session_write_close();
        fil_repondre(429, ['erreur' => 'Beaucoup de messages d\'un coup : Fabien vous répond dès que possible.']);
    }
    $envois[] = $maintenant;
    $_SESSION['fil_envois'] = $envois;
}
session_write_close();

$fil = $filId !== '' ? fil_charger($filId) : null;
if (!$fil) {
    fil_repondre(200, ['fil' => false]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entree = json_decode((string)file_get_contents('php://input'), true);
    $texte = trim(mb_substr(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', (string)($entree['texte'] ?? '')), 0, 800));
    if ($texte === '') {
        fil_repondre(400, ['erreur' => 'Message vide.']);
    }
    $fil = fil_ajouter($filId, 'visiteur', $texte) ?? $fil;
    $tgId = telegram_envoyer("💬 {$fil['prenom']} : $texte");
    fil_lier_tg($tgId, $filId);
} else {
    $fil = fil_modifier($filId, function ($f) {
        if (!$f) {
            return null;
        }
        $f['vu'] = time();
        return $f;
    }) ?? $fil;
}

fil_repondre(200, fil_pour_visiteur($fil));
