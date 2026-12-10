<?php
/**
 * Image de suivi des e-mails de prospection (1 pixel transparent).
 * /ouvert.php?c=<code prospect>&e=<n° d'envoi> : note l'ouverture dans la fiche.
 * Fiabilité limitée : images bloquées (ouverture non vue) ou préchargées (fausse ouverture).
 */
require_once __DIR__ . '/includes/prospection.php';

$code = (string) ($_GET['c'] ?? '');
$envoi = preg_replace('/[^a-z0-9]/', '', substr((string) ($_GET['e'] ?? ''), 0, 12));
if (empty($_COOKIE['pertec_nostats']) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    prospection_noter_ouverture($code, $envoi);
}

header('Content-Type: image/gif');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Robots-Tag: noindex, nofollow');
echo base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
