<?php
/**
 * Téléchargement du devis en PDF (/devis-pdf?t=jeton), même accès que /devis-voir.
 */
require_once __DIR__ . '/includes/devis-pdf.php';

header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');

$devis = devis_par_jeton((string) ($_GET['t'] ?? ''));
if (!$devis) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Devis introuvable. Vérifiez le lien reçu par e-mail.";
    exit;
}
$pdf = devis_pdf($devis);
header('Content-Type: application/pdf');
header('Content-Disposition: ' . (isset($_GET['dl']) ? 'attachment' : 'inline') . '; filename="' . devis_pdf_nom($devis) . '"');
header('Content-Length: ' . strlen($pdf));
header('Cache-Control: private, no-store');
echo $pdf;
