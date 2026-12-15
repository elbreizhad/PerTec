<?php
/**
 * Document de devis consultable et imprimable (/devis-voir?t=jeton)
 * Accessible seulement avec le jeton secret reçu par e-mail ; jamais indexé.
 */
require_once __DIR__ . '/includes/devis.php';

header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');

$devis = devis_par_jeton((string) ($_GET['t'] ?? ''));
if (!$devis) {
    http_response_code(404);
}
$expire = $devis && strtotime($devis['validite'] . ' 23:59:59') < time();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= $devis ? 'Devis ' . htmlspecialchars($devis['numero']) . ' · Pertec' : 'Devis introuvable · Pertec' ?></title>
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <style>
    @font-face { font-family: 'Inter'; font-weight: 100 900; font-display: swap; src: url('/fonts/inter-variable.woff2') format('woff2'); }
    * { box-sizing: border-box; }
    body { margin: 0; background: #efeee9; color: #0e0e16; font: 15px/1.5 Inter, Arial, sans-serif; }
    .barre { display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center; max-width: 840px; margin: 0 auto; padding: 16px max(4vw, 16px); }
    .barre a { color: #0e0e16; font-weight: 700; text-decoration: none; }
    .barre div { display: flex; gap: 8px; flex-wrap: wrap; }
    .btn { font: inherit; font-weight: 600; border: 0; border-radius: 999px; padding: 11px 18px; min-height: 44px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; }
    .btn-p, .barre .btn-p { background: linear-gradient(120deg, #4f46e5, #7c3aed 55%, #c026d3); color: #fff; }
    .btn-s { background: #fff; color: #0e0e16; border: 1px solid rgba(14,14,22,.15); }
    .feuille { background: #fff; max-width: 840px; margin: 0 auto 40px; padding: clamp(20px, 5vw, 48px); border-radius: 16px; box-shadow: 0 12px 32px rgba(14,14,22,.08); }
    .alerte { max-width: 840px; margin: 0 auto 16px; padding: 12px 16px; border-radius: 12px; background: #fff4e5; color: #7a4100; }
    .vide { max-width: 560px; margin: 15vh auto; padding: 0 16px; text-align: center; }
    .btn:focus-visible, .barre a:focus-visible { outline: 3px solid #ff5a36; outline-offset: 2px; }
    @media (max-width: 560px) { .devis-doc table td { display: block; width: 100% !important; text-align: left !important; padding-right: 0 !important; } .devis-doc thead { display: none; } }
    @media print {
      @page { size: A4; margin: 14mm; }
      body { background: #fff; }
      .barre, .alerte { display: none; }
      .feuille { box-shadow: none; padding: 0; margin: 0; max-width: none; border-radius: 0; }
    }
  </style>
</head>
<body>
<?php if (!$devis): ?>
  <div class="vide">
    <h1>Devis introuvable</h1>
    <p>Ce lien n'est pas valide. Vérifiez qu'il est complet, ou écrivez-moi à contact@pertec.fr et je vous renvoie votre devis.</p>
    <p><a class="btn btn-p" href="/devis">Faire un nouveau devis</a></p>
  </div>
<?php else: ?>
  <div class="barre">
    <a href="/">← pertec.fr</a>
    <div>
      <a class="btn btn-p" href="/devis-pdf?t=<?= htmlspecialchars($devis['jeton']) ?>&amp;dl=1">Télécharger le PDF</a>
      <button type="button" class="btn btn-s" onclick="window.print()">Imprimer</button>
      <a class="btn btn-s" href="mailto:contact@pertec.fr?subject=<?= rawurlencode('Devis ' . $devis['numero']) ?>">Répondre par e-mail</a>
    </div>
  </div>
<?php if ($expire): ?>
  <p class="alerte">Ce devis a dépassé sa date de validité. Les prix ont peut-être changé : <a href="/devis">refaites un devis</a> ou écrivez-moi pour le mettre à jour.</p>
<?php endif; ?>
  <div class="feuille"><?= devis_document($devis) ?></div>
<?php endif; ?>
</body>
</html>
