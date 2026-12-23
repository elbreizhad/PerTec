<?php
$pageTitle = 'Réalisations : sites internet en ligne | Pertec';
$pageDescription = 'Sites internet réalisés et en ligne : sociétés de sécurité privée, centre de formation, artiste, application web sportive. Voyez le travail avant le devis.';
$canonicalUrl = '/realisations';
$activeMenu = 'realisations';
require_once __DIR__ . '/config/site.php';
$schemaJson = schema_collection('Réalisations : sites internet en ligne', '/realisations', [
    ['CFSSIS', 'https://cfssis.fr'],
    ['Il Manque 1', 'https://ilmanque1.fr'],
    ['Solution Sécurité', 'https://solution-securite.fr'],
    ['STS Sécurité', 'https://sts-securite.fr'],
    ['Vigiprestance', 'https://vigiprestance-securite.fr'],
    ['Manou Bolomik', 'https://www.manoubolomik.com'],
]);

require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate>
        <span class="dot"></span>
        Portfolio
      </div>
      <h1 data-animate>Réalisations : <span class="gradient-text">sites internet en ligne</span></h1>
      <p data-animate>Découvrez quelques exemples de sites internet créés pour des entrepreneurs de Normandie et de l'Eure.</p>
      <p data-animate style="font-size: 1rem;">Sécurité privée : <a href="/conseils/site-internet-entreprise-securite-privee" style="color: var(--primary-light);">ce que j'ai appris en créant ces sites</a></p>
    </div>
  </section>

  <!-- Portfolio Grid -->
  <section>
    <div class="container">
      <div class="portfolio-grid">
        <div id="cfssis" class="portfolio-card glass portfolio-featured" data-animate>
          <div class="portfolio-image" style="background-image: url('/images/portfolio/cfssis-800.webp'); background-size: cover; background-position: top center;">
            <span class="portfolio-category glass">Sécurité</span>
          </div>
          <div class="portfolio-content">
            <h2>CFSSIS</h2>
            <p>Site vitrine complet pour un centre de formation spécialisé dans la sécurité incendie et la sûreté. Design professionnel et formulaires de contact.</p>
            <div class="portfolio-tags">
              <span>Formation</span>
              <span>Sécurité</span>
              <span>Multi-pages</span>
            </div>
            <a href="https://cfssis.fr" target="_blank" rel="noopener" class="btn btn-secondary portfolio-btn">Voir le site →</a>
          </div>
        </div>

        <div id="il-manque-1" class="portfolio-card glass portfolio-featured" data-animate>
          <div class="portfolio-image" style="background-image: url('/images/portfolio/ilmanque1-800.webp'); background-size: cover; background-position: top center;">
            <span class="portfolio-category glass">Application web</span>
          </div>
          <div class="portfolio-content">
            <h2>Il Manque 1</h2>
            <p>Application web gratuite pour organiser une partie de padel, tennis ou badminton : un lien partagé dans le groupe, chacun prend sa place en un geste, sans compte ni appli à installer.</p>
            <div class="portfolio-tags">
              <span>Application web</span>
              <span>Mobile</span>
              <span>SEO</span>
            </div>
            <a href="https://ilmanque1.fr" target="_blank" rel="noopener" class="btn btn-secondary portfolio-btn">Voir le site →</a>
          </div>
        </div>

        <div id="solution-securite" class="portfolio-card glass" data-animate>
          <div class="portfolio-image" style="background-image: url('/images/portfolio/solution-securite-800.webp'); background-size: cover; background-position: top center;">
            <span class="portfolio-category glass">Sécurité</span>
          </div>
          <div class="portfolio-content">
            <h2>Solution Sécurité</h2>
            <p>Site professionnel pour une entreprise de sécurité privée. Présentation des services de gardiennage, surveillance et protection.</p>
            <div class="portfolio-tags">
              <span>Gardiennage</span>
              <span>SEO local</span>
              <span>Responsive</span>
            </div>
            <a href="https://solution-securite.fr" target="_blank" rel="noopener" class="btn btn-secondary portfolio-btn">Voir le site →</a>
          </div>
        </div>

        <div id="sts-securite" class="portfolio-card glass" data-animate>
          <div class="portfolio-image" style="background-image: url('/images/portfolio/sts-securite-800.webp'); background-size: cover; background-position: top center;">
            <span class="portfolio-category glass">Sécurité</span>
          </div>
          <div class="portfolio-content">
            <h2>STS Sécurité</h2>
            <p>Site vitrine pour une entreprise de services de sécurité. Design épuré, présentation des équipes et des services proposés.</p>
            <div class="portfolio-tags">
              <span>Sécurité privée</span>
              <span>Site vitrine</span>
              <span>Devis en ligne</span>
            </div>
            <a href="https://sts-securite.fr" target="_blank" rel="noopener" class="btn btn-secondary portfolio-btn">Voir le site →</a>
          </div>
        </div>

        <div id="vigiprestance" class="portfolio-card glass" data-animate>
          <div class="portfolio-image" style="background-image: url('/images/portfolio/vigiprestance-800.webp'); background-size: cover; background-position: top center;">
            <span class="portfolio-category glass">Sécurité</span>
          </div>
          <div class="portfolio-content">
            <h2>Vigiprestance</h2>
            <p>Site web moderne pour une société de surveillance et de gardiennage. Interface claire avec présentation des prestations et zone d'intervention.</p>
            <div class="portfolio-tags">
              <span>Surveillance</span>
              <span>Corporate</span>
              <span>Formulaire</span>
            </div>
            <a href="https://vigiprestance-securite.fr" target="_blank" rel="noopener" class="btn btn-secondary portfolio-btn">Voir le site →</a>
          </div>
        </div>

        <div id="manou-bolomik" class="portfolio-card glass" data-animate>
          <div class="portfolio-image" style="background-image: url('/images/portfolio/manoubolomik-800.webp'); background-size: cover; background-position: top center;">
            <span class="portfolio-category glass">Artiste</span>
          </div>
          <div class="portfolio-content">
            <h2>Manou Bolomik</h2>
            <p>Site vitrine et boutique pour un artiste de rap chrétien. Présentation de l'artiste, discographie, actualités et vente d'albums en ligne.</p>
            <div class="portfolio-tags">
              <span>Musique</span>
              <span>E-commerce</span>
              <span>Artiste</span>
            </div>
            <a href="https://www.manoubolomik.com" target="_blank" rel="noopener" class="btn btn-secondary portfolio-btn">Voir le site →</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Votre projet <span class="gradient-text">vous attend</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Vous aussi, obtenez un site professionnel qui vous ressemble. Devis gratuit et immédiat : votre prix en 5 questions.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a>
          <a href="/services" class="btn btn-secondary">Découvrir les services</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
