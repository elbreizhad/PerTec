<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Création site internet Chartres (28) · dès {{vitrine}} €/mois';
$pageDescription = 'Création de site internet à Chartres pour artisans, commerces, PME et indépendants. Site clé en main, référencement local, abonnement mensuel. Devis gratuit.';
$canonicalUrl = '/creation-site-internet/chartres';
$activeMenu = '';

$schemaJson = schema_service_ville('Chartres', 'chartres');

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="hero"><div class="container"><div class="hero-content">
    <div class="hero-badge glass" data-animate><span class="dot"></span>Webmaster Eure-et-Loir</div>
    <h1 data-animate>Création de site internet<br><span class="gradient-text">à Chartres</span></h1>
    <p data-animate>Chartres, préfecture de l'Eure-et-Loir et ville de la cathédrale. Développez votre visibilité locale avec un site internet professionnel et moderne.</p>
    <div class="hero-buttons" data-animate><a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a><a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a></div>
    <div class="hero-trust" data-animate>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Chartres Métropole</div>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Site en 3-4 semaines</div>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Devis gratuit</div>
    </div>
  </div></div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Votre site internet <span class="gradient-text">à Chartres</span></h2><p class="section-subtitle" data-animate>Chartres et sa métropole : commerces, artisans, entreprises industrielles et une forte activité touristique.</p></div>
    <div class="features-grid">
      <div class="feature-card glass" data-animate><div class="feature-icon">⛪</div><h3>Ville touristique</h3><p>La cathédrale attire des visiteurs toute l'année : restaurants, hébergements et commerces ont tout à gagner à être bien référencés.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🏭</div><h3>Tissu économique</h3><p>Entreprises de la Cosmetic Valley, sous-traitants, services aux entreprises : un site sérieux rassure vos clients professionnels.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🔍</div><h3>SEO local</h3><p>Positionnez-vous sur "électricien Chartres", "coiffeur Lucé", "restaurant Chartres"...</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🚀</div><h3>Clé en main</h3><p>Je gère tout de A à Z. Vous vous concentrez sur votre métier.</p></div>
    </div>
  </div></section>

  <section><div class="container">
    <div class="zone-card glass-strong" data-animate><div class="zone-content"><div>
      <h2 class="section-title">Secteur de <span class="gradient-text">Chartres</span></h2>
      <p style="color: var(--gray-400); margin-bottom: 1.5rem;">Je couvre Chartres et les communes de Chartres Métropole.</p>
      <div class="villes-tags"><span class="ville-tag">Chartres</span><span class="ville-tag">Lucé</span><span class="ville-tag">Mainvilliers</span><span class="ville-tag">Lèves</span><span class="ville-tag">Champhol</span><span class="ville-tag">Luisant</span><span class="ville-tag">Le Coudray</span></div>
    </div><div class="zone-map"><span class="pin">📍</span></div></div></div>
  </div></section>

<?php $villeSlug = 'chartres'; require dirname(__DIR__) . '/includes/ville-details.php'; ?>

  <section class="cta-section"><div class="container"><div class="cta-box glass-strong" data-animate>
    <h2 class="section-title">Votre site <span class="gradient-text">à Chartres</span></h2>
    <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et immédiat : votre prix en 5 questions.</p>
    <div class="hero-buttons" style="justify-content: center;"><a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a></div>
  </div></div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Villes <span class="gradient-text">proches</span></h2></div>
    <div class="villes-tags" style="justify-content: center; max-width: 800px; margin: 0 auto;" data-animate>
      <a href="/creation-site-internet/dreux" class="ville-tag" style="text-decoration: none;">Dreux</a>
      <a href="/creation-site-internet/evreux" class="ville-tag" style="text-decoration: none;">Évreux</a>
      <a href="/creation-site-internet/vernon" class="ville-tag" style="text-decoration: none;">Vernon</a>
    </div>
  </div></section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
