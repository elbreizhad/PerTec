<?php
/**
 * Point d'entrée de l'esquisse de site - Pertec.fr
 *
 * Reçoit la description du projet en JSON et renvoie le contenu de l'esquisse
 * (textes courts, sections, formule conseillée). En cas d'indisponibilité,
 * le navigateur dessine une esquisse générique sans appel.
 */
require_once __DIR__ . '/includes/esquisse.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

function esquisse_repondre(int $code, array $donnees): void {
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    esquisse_repondre(405, ['erreur' => 'Méthode non autorisée.']);
}

// Uniquement depuis le site lui-même
$origine = $_SERVER['HTTP_ORIGIN'] ?? '';
$origineHote = parse_url($origine, PHP_URL_HOST) . (parse_url($origine, PHP_URL_PORT) ? ':' . parse_url($origine, PHP_URL_PORT) : '');
if ($origine !== '' && strcasecmp($origineHote, $_SERVER['HTTP_HOST'] ?? '') !== 0) {
    esquisse_repondre(403, ['erreur' => 'Origine non autorisée.']);
}

if (!esquisse_ia_disponible()) {
    esquisse_repondre(503, ['erreur' => 'indisponible']);
}
$reglages = esquisse_reglages();

$entree = json_decode(file_get_contents('php://input'), true);
if (!is_array($entree)) {
    esquisse_repondre(400, ['erreur' => 'Requête invalide.']);
}
$propre = fn($v, int $max) => mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', (string)$v)), 0, $max);
$desc = $propre($entree['description'] ?? '', ESQUISSE_DESC_MAX + 1);
$nom = $propre($entree['nom'] ?? '', 50);
$ville = $propre($entree['ville'] ?? '', 40);

if (mb_strlen($desc) < ESQUISSE_DESC_MIN) {
    esquisse_repondre(400, ['erreur' => 'Décrivez votre projet en une ou deux phrases.']);
}
if (mb_strlen($desc) > ESQUISSE_DESC_MAX) {
    esquisse_repondre(400, ['erreur' => 'Description trop longue (' . ESQUISSE_DESC_MAX . ' caractères au maximum).']);
}

$journal = ['date' => date('Y-m-d H:i:s'), 'description' => $desc, 'nom' => $nom, 'ville' => $ville];

// Même demande déjà dessinée : resservie sans nouvel appel
$cle = esquisse_cle_cache($desc, $nom, $ville);
if ($esquisse = esquisse_cache_lire($cle)) {
    esquisse_journaliser($journal + ['type' => $esquisse['type'] ?? '', 'metier' => $esquisse['metier'] ?? '', 'cache' => true, 'cout' => 0]);
    esquisse_repondre(200, ['esquisse' => $esquisse]);
}

if (!esquisse_quota_ok($_SERVER['REMOTE_ADDR'] ?? '')) {
    esquisse_repondre(429, ['erreur' => 'quota']);
}

try {
    $reponse = esquisse_appeler($reglages['cle'], $reglages['modele'], esquisse_consigne($desc, $nom, $ville));
} catch (\Throwable $e) {
    error_log('Esquisse IA : ' . get_class($e) . ' : ' . $e->getMessage());
    esquisse_journaliser($journal + ['type' => '', 'metier' => '', 'echec' => 'API indisponible', 'cout' => 0]);
    esquisse_repondre(502, ['erreur' => 'api']);
}

$texte = '';
foreach (json_decode(json_encode($reponse->content), true) ?: [] as $bloc) {
    if (($bloc['type'] ?? '') === 'text') {
        $texte .= $bloc['text'];
    }
}
$u = $reponse->usage;
$cout = assistant_cout($reglages['modele'], [
    'entree' => (int)($u->inputTokens ?? 0),
    'ecriture_cache' => (int)($u->cacheCreationInputTokens ?? 0),
    'lecture_cache' => (int)($u->cacheReadInputTokens ?? 0),
    'sortie' => (int)($u->outputTokens ?? 0),
]);

$donnees = $reponse->stopReason === 'end_turn' ? json_decode($texte, true) : null;
if (!is_array($donnees)) {
    esquisse_journaliser($journal + ['type' => '', 'metier' => '', 'echec' => (string)$reponse->stopReason, 'cout' => $cout]);
    esquisse_repondre(502, ['erreur' => 'reponse']);
}

$esquisse = esquisse_respecter(esquisse_nettoyer($donnees), $desc);
esquisse_cache_ecrire($cle, $esquisse);
esquisse_journaliser($journal + ['type' => $esquisse['type'], 'metier' => $esquisse['metier'], 'modele' => $reglages['modele'], 'cout' => $cout]);

esquisse_repondre(200, ['esquisse' => $esquisse]);
