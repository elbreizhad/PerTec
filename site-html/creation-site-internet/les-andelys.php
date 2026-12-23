<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Création site internet Les Andelys (27) · dès {{vitrine}} €/mois';
$pageDescription = 'Création de site internet aux Andelys, cité du Château Gaillard. Site clé en main pour artisans, commerces et restaurants. Devis gratuit 24h.';
$canonicalUrl = '/creation-site-internet/les-andelys';
$activeMenu = '';

$schemaJson = schema_service_ville('Les Andelys', 'les-andelys');

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="hero"><div class="container"><div class="hero-content">
    <div class="hero-badge glass" data-animate><span class="dot"></span>Château Gaillard</div>
    <h1 data-animate>Création de site internet<br><span class="gradient-text">aux Andelys</span></h1>
    <p data-animate>Les Andelys, cité du Château Gaillard dominant la Seine. Profitez de l'attrait touristique avec un site professionnel bien référencé.</p>
    <div class="hero-buttons" data-animate><a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a><a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a></div>
    <div class="hero-trust" data-animate>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Site touristique</div>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Site en 3-4 semaines</div>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Devis gratuit</div>
    </div>
  </div></div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Site internet <span class="gradient-text">aux Andelys</span></h2><p class="section-subtitle" data-animate>Le Château Gaillard attire des milliers de visiteurs. Captez cette clientèle touristique.</p></div>
    <div class="features-grid">
      <div class="feature-card glass" data-animate><div class="feature-icon">🏰</div><h3>Patrimoine majeur</h3><p>Le Château Gaillard et les bords de Seine attirent des visiteurs. Restaurants, hôtels : soyez visibles.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🚣</div><h3>Tourisme fluvial</h3><p>Croisières sur la Seine, véloroute... Une clientèle qui cherche où manger, dormir, visiter.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🏘️</div><h3>Bassin local</h3><p>9 000 habitants + communes voisines. Artisans et commerces ont tout à gagner à être visibles.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🔍</div><h3>SEO local</h3><p>"Restaurant Les Andelys", "hôtel près Château Gaillard"... Soyez en tête des recherches.</p></div>
    </div>
  </div></section>

  <section><div class="container">
    <div class="zone-card glass-strong" data-animate><div class="zone-content"><div>
      <h2 class="section-title">Secteur des <span class="gradient-text">Andelys</span></h2>
      <p style="color: var(--gray-400); margin-bottom: 1.5rem;">Je couvre Les Andelys et la vallée de la Seine.</p>
      <div class="villes-tags"><span class="ville-tag">Les Andelys</span><span class="ville-tag">Gaillon</span><span class="ville-tag">Vernon</span><span class="ville-tag">Muids</span><span class="ville-tag">Courcelles-sur-Seine</span><span class="ville-tag">Écouis</span></div>
    </div><div class="zone-map"><span class="pin">📍</span></div></div></div>
  </div></section>

<?php $villeSlug = 'les-andelys'; require dirname(__DIR__) . '/includes/ville-details.php'; ?>

  <section class="cta-section"><div class="container"><div class="cta-box glass-strong" data-animate>
    <h2 class="section-title">Votre site <span class="gradient-text">aux Andelys</span></h2>
    <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et immédiat : votre prix en 5 questions.</p>
    <div class="hero-buttons" style="justify-content: center;"><a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a></div>
  </div></div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Villes <span class="gradient-text">proches</span></h2></div>
    <div class="villes-tags" style="justify-content: center; max-width: 800px; margin: 0 auto;" data-animate>
      <a href="/creation-site-internet/vernon" class="ville-tag" style="text-decoration: none;">Vernon</a>
      <a href="/creation-site-internet/gisors" class="ville-tag" style="text-decoration: none;">Gisors</a>
      <a href="/creation-site-internet/evreux" class="ville-tag" style="text-decoration: none;">Evreux</a>
      <a href="/creation-site-internet/rouen" class="ville-tag" style="text-decoration: none;">Rouen</a>
    </div>
  </div></section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
