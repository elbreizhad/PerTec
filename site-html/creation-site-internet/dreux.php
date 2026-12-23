<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Création site internet Dreux (28) · dès {{vitrine}} €/mois';
$pageDescription = 'Création de site internet à Dreux pour artisans, commerces et PME. Site clé en main avec référencement local, à 45 min d\'Évreux. Devis gratuit sous 24h.';
$canonicalUrl = '/creation-site-internet/dreux';
$activeMenu = '';

$schemaJson = schema_service_ville('Dreux', 'dreux');

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="hero"><div class="container"><div class="hero-content">
    <div class="hero-badge glass" data-animate><span class="dot"></span>Webmaster Eure-et-Loir</div>
    <h1 data-animate>Création de site internet<br><span class="gradient-text">à Dreux</span></h1>
    <p data-animate>Dreux, à la frontière de l'Eure et de l'Eure-et-Loir, à 45 minutes d'Évreux. Développez votre visibilité locale avec un site internet professionnel et moderne.</p>
    <div class="hero-buttons" data-animate><a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a><a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a></div>
    <div class="hero-trust" data-animate>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Entre Eure et Eure-et-Loir</div>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Site en 3-4 semaines</div>
      <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Devis gratuit</div>
    </div>
  </div></div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Votre site internet <span class="gradient-text">à Dreux</span></h2><p class="section-subtitle" data-animate>Dreux et son agglomération : un bassin de vie tourné à la fois vers la Normandie et l'Île-de-France.</p></div>
    <div class="features-grid">
      <div class="feature-card glass" data-animate><div class="feature-icon">🏰</div><h3>Ville d'histoire</h3><p>Chapelle royale, beffroi, centre-ville commerçant : soyez visible auprès des habitants comme des visiteurs.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🛣️</div><h3>Axe N12 / N154</h3><p>Une clientèle mobile qui compare en ligne avant de se déplacer. Votre site doit répondre avant vos concurrents.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🔍</div><h3>SEO local</h3><p>Positionnez-vous sur "plombier Dreux", "restaurant Dreux", "garage Vernouillet"...</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🚀</div><h3>Clé en main</h3><p>Je gère tout de A à Z. Vous vous concentrez sur votre métier.</p></div>
    </div>
  </div></section>

  <section><div class="container">
    <div class="zone-card glass-strong" data-animate><div class="zone-content"><div>
      <h2 class="section-title">Secteur de <span class="gradient-text">Dreux</span></h2>
      <p style="color: var(--gray-400); margin-bottom: 1.5rem;">Je couvre Dreux, son agglomération et les communes voisines côté Eure.</p>
      <div class="villes-tags"><span class="ville-tag">Dreux</span><span class="ville-tag">Vernouillet</span><span class="ville-tag">Luray</span><span class="ville-tag">Chérisy</span><span class="ville-tag">Anet</span><span class="ville-tag">Saint-Lubin-des-Joncherets</span><span class="ville-tag">Nonancourt</span></div>
    </div><div class="zone-map"><span class="pin">📍</span></div></div></div>
  </div></section>

<?php $villeSlug = 'dreux'; require dirname(__DIR__) . '/includes/ville-details.php'; ?>

  <section class="cta-section"><div class="container"><div class="cta-box glass-strong" data-animate>
    <h2 class="section-title">Votre site <span class="gradient-text">à Dreux</span></h2>
    <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et immédiat : votre prix en 5 questions.</p>
    <div class="hero-buttons" style="justify-content: center;"><a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a></div>
  </div></div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Villes <span class="gradient-text">proches</span></h2></div>
    <div class="villes-tags" style="justify-content: center; max-width: 800px; margin: 0 auto;" data-animate>
      <a href="/creation-site-internet/evreux" class="ville-tag" style="text-decoration: none;">Évreux</a>
      <a href="/creation-site-internet/vernon" class="ville-tag" style="text-decoration: none;">Vernon</a>
      <a href="/creation-site-internet/chartres" class="ville-tag" style="text-decoration: none;">Chartres</a>
    </div>
  </div></section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
