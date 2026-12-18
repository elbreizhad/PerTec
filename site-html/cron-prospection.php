<?php
/**
 * Envoi des e-mails de prospection programmés - Pertec.fr
 * À appeler toutes les 10-15 minutes par une tâche planifiée de l'hébergeur :
 *   https://pertec.fr/cron-prospection.php?cle=<clé affichée dans Admin › Prospection › Envois programmés>
 * ou en ligne de commande : php cron-prospection.php
 * Seuls les envois validés dans l'admin partent, en semaine de 8 h à 19 h.
 */
require_once __DIR__ . '/includes/prospection.php';

header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

if (PHP_SAPI !== 'cli' && !hash_equals(prospection_cle_cron(), (string) ($_GET['cle'] ?? ''))) {
    http_response_code(403);
    exit("Clé manquante ou incorrecte.\n");
}
@touch(pertec_data_subdir('prospection') . '/dernier-cron.txt');
$b = prospection_envoyer_programmes();
echo date('Y-m-d H:i') . ' · envoyés : ' . $b['envoyes'] . ' · échecs : ' . $b['echecs'] . ' · annulés : ' . $b['annules'] . "\n";
