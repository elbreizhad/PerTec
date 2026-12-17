<?php
require_once dirname(__DIR__) . '/config/site.php';
require_once __DIR__ . '/stats.php';
if (SITE_BASE === '') {
    stats_track_pageview();
} else {
    // Aperçu : pas de statistiques ni d'indexation (liens réécrits par page_finaliser)
    $noindex = true;
    header('X-Robots-Tag: noindex, nofollow');
}
ob_start('page_finaliser');
/**
 * Header partagé - Pertec.fr
 * Variables à définir avant inclusion :
 * - $pageTitle : titre de la page
 * - $pageDescription : meta description
 * - $canonicalUrl : URL canonique (chemin relatif, ex: "/services")
 * - $activeMenu : menu actif (services, tarifs, realisations, apropos, contact)
 * - $schemaJson : (optionnel) JSON-LD Schema.org
 * - $ogData : (optionnel) surcharge Open Graph ['title', 'description', 'type', 'url', 'image']
 * - $extraHead : (optionnel) HTML ajouté en fin de <head> (scripts, CSS spécifiques)
 * - $bodyClass : (optionnel) classe CSS du <body>
 * - $noindex : (optionnel) true pour une page à ne pas indexer (ex. 404)
 */
$ogData = $ogData ?? [];
$ogImage = $ogData['image'] ?? '/images/og-pertec.jpg';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
<?php if (!empty($noindex)): ?>
  <meta name="robots" content="noindex">
<?php else: ?>
  <link rel="canonical" href="https://pertec.fr<?= htmlspecialchars($canonicalUrl) ?>">
<?php endif; ?>
<?php if (GOOGLE_SITE_VERIFICATION !== ''): ?>
  <meta name="google-site-verification" content="<?= htmlspecialchars(GOOGLE_SITE_VERIFICATION) ?>">
<?php endif; ?>

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">

  <!-- Partage (Open Graph) -->
  <meta property="og:site_name" content="Pertec">
  <meta property="og:title" content="<?= htmlspecialchars($ogData['title'] ?? $pageTitle) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($ogData['description'] ?? $pageDescription) ?>">
  <meta property="og:type" content="<?= htmlspecialchars($ogData['type'] ?? 'website') ?>">
  <meta property="og:url" content="https://pertec.fr<?= htmlspecialchars($ogData['url'] ?? $canonicalUrl) ?>">
  <meta property="og:image" content="https://pertec.fr<?= htmlspecialchars($ogImage) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="fr_FR">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Police hébergée sur le site (pas d'appel à Google Fonts) -->
  <link rel="preload" href="/fonts/inter-variable.woff2" as="font" type="font/woff2" crossorigin>

  <!-- CSS -->
  <link rel="stylesheet" href="<?= asset('/css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('/css/v2.css') ?>">
  <link rel="stylesheet" href="<?= asset('/css/menu.css') ?>">

<?php if (!empty($schemaJson)): ?>
  <!-- Schema.org -->
  <script type="application/ld+json">
  <?= $schemaJson ?>
  </script>
<?php endif; ?>
<?= $extraHead ?? '' ?>
</head>
<body<?= !empty($bodyClass) ? ' class="' . htmlspecialchars($bodyClass) . '"' : '' ?>>
  <!-- Background Effects -->
  <div class="bg-effects">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="grid-pattern"></div>
  </div>

  <!-- Header -->
  <header class="header">
    <div class="container">
      <div class="header-inner">
        <a href="/" class="logo">
          <svg class="logo-ico" viewBox="2 6 44 40" width="34" height="31" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="8" width="32" height="26" rx="3"/><circle cx="10" cy="13" r="1.5" fill="currentColor" stroke="none"/><circle cx="16" cy="13" r="1.5" fill="currentColor" stroke="none"/><circle cx="22" cy="13" r="1.5" fill="currentColor" stroke="none"/><path d="M4 18h32"/><path d="M10 30l6-6 6 6 4-4 6 6" stroke-width="1.6"/><circle cx="28" cy="24" r="2" fill="currentColor" stroke="none"/><path d="M34 32v10l4-4 4 6 2-2-4-6h4z" fill="currentColor" stroke="none"/></svg><span class="logo-nom">Per<span>tec</span></span>
        </a>

<?php require_once __DIR__ . '/menu.php'; [$menuBureau, $menuMobile] = pertec_menu($activeMenu ?? ''); echo $menuBureau; ?>

        <button class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu-mobile">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Menu téléphone -->
<?= $menuMobile ?>
  <main id="contenu">
