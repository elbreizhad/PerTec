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

        <nav class="nav">
          <div class="nav-dropdown">
            <a href="/services" class="nav-link<?= in_array($activeMenu, ['services','referencement','tarifs'], true) ? ' active' : '' ?>">Services <svg width="10" height="6" viewBox="0 0 10 6" fill="currentColor" style="margin-left: 4px;"><path d="M1 1l4 4 4-4"/></svg></a>
            <div class="nav-dropdown-menu">
              <a href="/services">Site internet clé en main</a>
              <a href="/referencement">Référencement et performance</a>
              <a href="/sur-mesure">Projets sur mesure</a>
              <a href="/tarifs">Tarifs</a>
              <a href="/simulateur">Simulateur de prix</a>
            </div>
          </div>
          <div class="nav-dropdown">
            <a href="/secteurs/" class="nav-link<?= in_array($activeMenu, ['secteurs','securite'], true) ? ' active' : '' ?>">Secteurs <svg width="10" height="6" viewBox="0 0 10 6" fill="currentColor" style="margin-left: 4px;"><path d="M1 1l4 4 4-4"/></svg></a>
            <div class="nav-dropdown-menu">
              <a href="/secteurs/securite-privee" class="nav-dropdown-pilier">Sécurité privée</a>
              <a href="/secteurs/societe-gardiennage" class="nav-dropdown-sous">Gardiennage</a>
              <a href="/secteurs/centre-formation-securite" class="nav-dropdown-sous">Centres de formation</a>
              <a href="/secteurs/artisan">Artisans</a>
              <a href="/secteurs/commerces">Commerces</a>
              <a href="/secteurs/restaurant">Restaurants</a>
              <a href="/secteurs/professions-liberales">Professions libérales</a>
              <a href="/secteurs/vtc-taxi">VTC et taxis</a>
              <a href="/secteurs/">Tous les secteurs →</a>
            </div>
          </div>
          <div class="nav-dropdown">
            <a href="/outils/" class="nav-link<?= ($activeMenu === 'outils') ? ' active' : '' ?>">Outils gratuits <svg width="10" height="6" viewBox="0 0 10 6" fill="currentColor" style="margin-left: 4px;"><path d="M1 1l4 4 4-4"/></svg></a>
            <div class="nav-dropdown-menu">
              <a href="/outils/planning-agent-securite">Planning agents de sécurité</a>
              <a href="/outils/rapport-de-ronde">Rapport de ronde</a>
              <a href="/outils/main-courante">Main courante</a>
              <a href="/outils/">Tous les outils →</a>
            </div>
          </div>
          <a href="/simulateur" class="nav-link nav-link-simu<?= ($activeMenu === 'simulateur') ? ' active' : '' ?>"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h2M14 11h2M8 15h2M14 15h2M8 19h8"/></svg>Simulateur</a>
          <a href="/realisations" class="nav-link<?= ($activeMenu === 'realisations') ? ' active' : '' ?>">Réalisations</a>
          <a href="/conseils/" class="nav-link<?= ($activeMenu === 'conseils') ? ' active' : '' ?>">Conseils</a>
        </nav>

        <a href="/contact" class="btn btn-primary header-cta">Devis gratuit</a>

        <button class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu-mobile">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="menu-mobile">
    <div class="mobile-menu-section">
      <span class="mobile-menu-title">Services</span>
      <a href="/services">Site internet clé en main</a>
      <a href="/referencement">Référencement et performance</a>
      <a href="/sur-mesure">Projets sur mesure</a>
      <a href="/tarifs">Tarifs</a>
      <a href="/simulateur" class="mobile-menu-simu"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h2M14 11h2M8 15h2M14 15h2M8 19h8"/></svg>Simulateur de prix</a>
    </div>
    <div class="mobile-menu-section">
      <span class="mobile-menu-title">Secteurs</span>
      <a href="/secteurs/securite-privee">Sécurité privée</a>
      <a href="/secteurs/societe-gardiennage" class="mobile-sous">↳ Gardiennage et surveillance</a>
      <a href="/secteurs/centre-formation-securite" class="mobile-sous">↳ Centres de formation</a>
      <a href="/secteurs/artisan">Artisans</a>
      <a href="/secteurs/commerces">Commerces</a>
      <a href="/secteurs/restaurant">Restaurants</a>
      <a href="/secteurs/vtc-taxi">VTC et taxis</a>
      <a href="/secteurs/">Tous les secteurs</a>
    </div>
    <div class="mobile-menu-section">
      <span class="mobile-menu-title">Outils gratuits</span>
      <a href="/outils/planning-agent-securite">Planning agents de sécurité</a>
      <a href="/outils/rapport-de-ronde">Rapport de ronde</a>
      <a href="/outils/main-courante">Main courante</a>
      <a href="/outils/">Tous les outils</a>
    </div>
    <a href="/realisations">Réalisations</a>
    <a href="/conseils/">Conseils</a>
    <a href="/contact">Contact</a>
    <a href="/contact" class="btn btn-primary">Devis gratuit</a>
  </div>
  <main id="contenu">
