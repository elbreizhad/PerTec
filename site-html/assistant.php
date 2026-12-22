<?php
/**
 * Point d'entrée de l'assistant IA (bulle de discussion) - Pertec.fr
 *
 * Reçoit le message du visiteur en JSON, ajoute la question à la conversation
 * gardée en session, appelle Claude et renvoie la réponse.
 * L'historique reste côté serveur : le navigateur n'envoie que le nouveau
 * message, il ne peut donc pas réécrire la conversation.
 */
require_once __DIR__ . '/includes/assistant.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

function assistant_repondre(int $code, array $donnees): void {
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

const ASSISTANT_REPLI = 'Le plus simple est de laisser vos coordonnées à Fabien avec le bouton « Parler à Fabien », ou de lui écrire : https://pertec.fr/contact (réponse sous 24 h en semaine).';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    assistant_repondre(405, ['erreur' => 'Méthode non autorisée.']);
}

// Uniquement depuis le site lui-même
$origine = $_SERVER['HTTP_ORIGIN'] ?? '';
$origineHote = parse_url($origine, PHP_URL_HOST) . (parse_url($origine, PHP_URL_PORT) ? ':' . parse_url($origine, PHP_URL_PORT) : '');
if ($origine !== '' && strcasecmp($origineHote, $_SERVER['HTTP_HOST'] ?? '') !== 0) {
    assistant_repondre(403, ['erreur' => 'Origine non autorisée.']);
}

if (!assistant_disponible()) {
    assistant_repondre(503, ['erreur' => 'L\'assistant n\'est pas disponible pour le moment. ' . ASSISTANT_REPLI]);
}
$reglages = assistant_reglages();

$entree = json_decode(file_get_contents('php://input'), true);
if (!is_array($entree)) {
    assistant_repondre(400, ['erreur' => 'Requête invalide.']);
}

require_once __DIR__ . '/includes/session.php';
pertec_session();

// Nouvelle conversation à la demande du visiteur
if (($entree['action'] ?? '') === 'nouveau') {
    unset($_SESSION['assistant'], $_SESSION['assistant_attente'], $_SESSION['fil']);
    assistant_repondre(200, ['ok' => true]);
}

$texte = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', (string)($entree['message'] ?? '')));
if ($texte === '') {
    assistant_repondre(400, ['erreur' => 'Message vide.']);
}
if (mb_strlen($texte) > ASSISTANT_MESSAGE_MAX) {
    assistant_repondre(400, ['erreur' => 'Message trop long (' . ASSISTANT_MESSAGE_MAX . ' caractères au maximum).']);
}

// Conversation en cours : consignes et modèle figés au premier message,
// pour que la suite de la conversation reste cohérente (et en cache).
$conv = $_SESSION['assistant'] ?? null;
if (!is_array($conv)) {
    $conv = [
        'id' => bin2hex(random_bytes(6)),
        'debut' => date('Y-m-d H:i:s'),
        'maj' => date('Y-m-d H:i:s'),
        'page' => mb_substr((string)($entree['page'] ?? ''), 0, 200),
        'modele' => $reglages['modele'],
        'consignes' => assistant_consignes(),
        'messages' => [],
        'echanges' => [],
        'usage' => ['entree' => 0, 'ecriture_cache' => 0, 'lecture_cache' => 0, 'sortie' => 0],
        'cout' => 0.0,
        'tours' => 0,
    ];
}

if ($conv['tours'] >= ASSISTANT_TOURS_MAX) {
    assistant_repondre(200, ['reponse' => 'Nous avons fait le tour de ce que je peux vous dire ici. ' . ASSISTANT_REPLI, 'fin' => true]);
}
// Une question à la fois : la session n'est pas verrouillée pendant que l'assistant répond
if (($_SESSION['assistant_attente'] ?? 0) > time() - 130) {
    assistant_repondre(429, ['erreur' => 'Je réponds encore à votre question précédente, un instant.']);
}
if (!assistant_quota_ok($_SERVER['REMOTE_ADDR'] ?? '')) {
    assistant_repondre(429, ['erreur' => 'L\'assistant a beaucoup servi aujourd\'hui. ' . ASSISTANT_REPLI]);
}

$messages = $conv['messages'];
$messages[] = ['role' => 'user', 'content' => $texte];

// La session est libérée pendant l'appel : les autres pages du visiteur ne restent pas bloquées
$_SESSION['assistant'] = $conv;
$_SESSION['assistant_attente'] = time();
session_write_close();

try {
    $reponse = assistant_appeler($reglages['cle'], $conv['modele'], $conv['consignes'], $messages);
} catch (\Throwable $e) {
    error_log('Assistant IA : ' . get_class($e) . ' : ' . $e->getMessage());
    pertec_session();
    unset($_SESSION['assistant_attente']);
    session_write_close();
    assistant_repondre(502, ['erreur' => 'Je n\'arrive pas à répondre pour le moment. ' . ASSISTANT_REPLI]);
}

// Blocs de la réponse au format de l'API, gardés tels quels pour le message suivant
$blocs = json_decode(json_encode($reponse->content), true) ?: [];
$texteReponse = '';
foreach ($blocs as $bloc) {
    if (($bloc['type'] ?? '') === 'text') {
        $texteReponse .= $bloc['text'];
    }
}
$texteReponse = trim($texteReponse);
// [[contact]] en fin de réponse : le site affiche le bouton « Parler à Fabien »
$proposeContact = str_contains($texteReponse, '[[contact]]');
$texteReponse = trim(str_replace('[[contact]]', '', $texteReponse));

$u = $reponse->usage;
$usage = [
    'entree' => (int)($u->inputTokens ?? 0),
    'ecriture_cache' => (int)($u->cacheCreationInputTokens ?? 0),
    'lecture_cache' => (int)($u->cacheReadInputTokens ?? 0),
    'sortie' => (int)($u->outputTokens ?? 0),
];
foreach ($usage as $k => $v) {
    $conv['usage'][$k] += $v;
}
$conv['cout'] += assistant_cout($conv['modele'], $usage);

if ($reponse->stopReason === 'refusal' || $texteReponse === '') {
    // Réponse refusée ou vide : on ne l'ajoute pas à l'historique, la question non plus
    $texteReponse = 'Je ne peux pas répondre à cette question. ' . ASSISTANT_REPLI;
} else {
    $messages[] = ['role' => 'assistant', 'content' => $blocs];
    $conv['messages'] = $messages;
}

$conv['tours']++;
$conv['maj'] = date('Y-m-d H:i:s');
$conv['echanges'][] = ['h' => date('H:i'), 'visiteur' => $texte, 'assistant' => $texteReponse];
pertec_session();
unset($_SESSION['assistant_attente']);
// « Nouvelle conversation » demandée pendant la réponse : on ne ramène pas l'ancienne
if (($_SESSION['assistant']['id'] ?? '') === $conv['id']) {
    $_SESSION['assistant'] = $conv;
}
session_write_close();

// Journal pour l'admin : sans les consignes ni les blocs techniques
$journal = $conv;
unset($journal['consignes'], $journal['messages']);
assistant_journaliser($journal);

assistant_repondre(200, [
    'reponse' => $texteReponse,
    'fin' => $conv['tours'] >= ASSISTANT_TOURS_MAX,
    'contact' => $proposeContact,
]);
