<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Création site internet Pont-Audemer (27) · dès {{vitrine}} €/mois';
$pageDescription = 'Création de site internet à Pont-Audemer, la Venise Normande. Site clé en main pour artisans, commerces et restaurants. Devis gratuit 24h.';
$canonicalUrl = '/creation-site-internet/pont-audemer';
$activeMenu = '';

$schemaJson = schema_service_ville('Pont-Audemer', 'pont-audemer');

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="hero"><div class="container"><div class="hero-content">
    <div class="hero-badge glass" data-animate><span class="dot"></span>Venise Normande</div>
    <h1 data-animate>Création de site internet<br><span class="gradient-text">à Pont-Audemer</span></h1>
    <p data-animate>Pont-Audemer, la Venise Normande, attire touristes et nouveaux habitants. Captez cette clientèle avec un site internet professionnel et bien référencé.</p>
    <div class="hero-buttons" data-animate><a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a><a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a></div>
    <div class="hero-trust" data-animate>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Tourisme</div>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Site en 3-4 semaines</div>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Devis gratuit</div>
    </div>
  </div></div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Votre site <span class="gradient-text">à Pont-Audemer</span></h2><p class="section-subtitle" data-animate>La Venise Normande attire des visiteurs toute l'année. Profitez de ce dynamisme touristique.</p></div>
    <div class="features-grid">
      <div class="feature-card glass" data-animate><div class="feature-icon">🏛️</div><h3>Attrait touristique</h3><p>Les canaux, le patrimoine, les restaurants : Pont-Audemer attire. Soyez visible pour les visiteurs.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🛍️</div><h3>Commerces locaux</h3><p>Centre-ville vivant avec boutiques et artisans. Un site vous démarque de la concurrence.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🍽️</div><h3>Restaurants</h3><p>Nombreux restaurants et bistrots. Un site avec menu et réservation attire plus de clients.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🔍</div><h3>SEO local</h3><p>Soyez en tête sur "restaurant Pont-Audemer", "hôtel Pont-Audemer", "artisan Pont-Audemer"...</p></div>
    </div>
  </div></section>

  <section><div class="container">
    <div class="zone-card glass-strong" data-animate><div class="zone-content"><div>
      <h2 class="section-title">Secteur de <span class="gradient-text">Pont-Audemer</span></h2>
      <p style="color: var(--gray-400); margin-bottom: 1.5rem;">Intervention sur Pont-Audemer et la Communauté de communes.</p>
      <div class="villes-tags"><span class="ville-tag">Pont-Audemer</span><span class="ville-tag">Corneville-sur-Risle</span><span class="ville-tag">Montfort-sur-Risle</span><span class="ville-tag">Beuzeville</span><span class="ville-tag">Honfleur</span></div>
    </div><div class="zone-map"><span class="pin">📍</span></div></div></div>
  </div></section>

<?php $villeSlug = 'pont-audemer'; require dirname(__DIR__) . '/includes/ville-details.php'; ?>

  <section class="cta-section"><div class="container"><div class="cta-box glass-strong" data-animate>
    <h2 class="section-title">Votre site <span class="gradient-text">à Pont-Audemer</span></h2>
    <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et immédiat : votre prix en 5 questions.</p>
    <div class="hero-buttons" style="justify-content: center;"><a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a></div>
  </div></div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Villes <span class="gradient-text">proches</span></h2></div>
    <div class="villes-tags" style="justify-content: center; max-width: 800px; margin: 0 auto;" data-animate>
      <a href="/creation-site-internet/bernay" class="ville-tag" style="text-decoration: none;">Bernay</a>
      <a href="/creation-site-internet/evreux" class="ville-tag" style="text-decoration: none;">Evreux</a>
      <a href="/creation-site-internet/le-havre" class="ville-tag" style="text-decoration: none;">Le Havre</a>
    </div>
  </div></section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
