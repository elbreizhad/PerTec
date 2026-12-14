<?php
require_once __DIR__ . '/config/site.php';
$pageTitle = 'Application web et outil sur mesure à Évreux | Pertec';
$pageDescription = 'Applications web et outils métier sur mesure : planning, réservation, espace client, organisation. Développés à Évreux pour les TPE et indépendants. Sur devis.';
$canonicalUrl = '/sur-mesure';
$activeMenu = 'secteurs';
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Développement d\'applications web sur mesure',
    'serviceType' => 'Développement web sur mesure',
    'url' => 'https://pertec.fr/sur-mesure',
    'provider' => ['@id' => 'https://pertec.fr/#entreprise'],
    'areaServed' => ['@type' => 'Country', 'name' => 'France'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge" data-animate><span class="dot"></span>Projets sur mesure</div>
      <h1 data-animate>Des outils web <span class="gradient-text">taillés pour votre métier</span></h1>
      <p data-animate>Quand un site ne suffit pas : planning automatique, réservation, espace client, outil interne. Je développe l'application dont vous avez besoin, simple à utiliser, sur ordinateur comme sur téléphone.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/contact" class="btn btn-primary">Parler de votre projet</a>
        <a href="#exemples" class="btn btn-secondary">Voir des exemples</a>
      </div>
    </div>
  </section>

  <section id="exemples">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Deux exemples <span class="gradient-text">en service</span></h2>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w3" data-animate>
          <span class="v2-kicker">Application web gratuite</span>
          <h3>Il Manque 1</h3>
          <p>Organiser une partie de padel, tennis ou badminton sans s'épuiser dans un groupe de discussion : un lien partagé, chacun prend sa place en un geste, liste d'attente automatique. Sans compte ni appli à installer.</p>
          <a href="https://ilmanque1.fr" target="_blank" rel="noopener" class="btn btn-secondary">Voir l'application →</a>
          <div class="v2-tile-img"><img src="/images/portfolio/ilmanque1.webp"<?= portfolio_srcset('ilmanque1.webp') ?> width="1280" height="800" loading="lazy" alt="Page d'accueil de l'application Il Manque 1"></div>
        </div>
        <div class="v2-tile w3" data-animate>
          <span class="v2-kicker">Outil métier</span>
          <h3>Planning de cabinet infirmier</h3>
          <p>Génération automatique des tournées, équité entre associés sur les week-ends et jours fériés, remplaçantes, agenda du téléphone et export PDF : des heures gagnées chaque mois.</p>
          <a href="/conseils/planning-cabinet-infirmier" class="btn btn-secondary">Lire le cas →</a>
          <div class="v2-tile-img"><img src="/images/conseils/planning-infirmier-calendrier.webp" width="1400" height="700" loading="lazy" alt="Calendrier de tournées généré automatiquement pour un cabinet infirmier"></div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce que je peux <span class="gradient-text">développer</span></h2>
        <p class="section-subtitle" data-animate>Des besoins concrets, pour des équipes de 1 à 20 personnes.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Organisation</span><h3>Plannings et tournées</h3><p>Répartition automatique des gardes, des tournées ou des créneaux, selon vos règles.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Clients</span><h3>Réservation et espace client</h3><p>Prise de rendez-vous, inscriptions, documents à télécharger, suivi de dossier.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Interne</span><h3>Outils de gestion</h3><p>Fiches, devis, suivi d'activité : remplacer un tableur devenu ingérable.</p></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header"><h2 class="section-title" data-animate>Comment <span class="gradient-text">ça se passe</span></h2></div>
      <div class="v2-steps">
        <div class="v2-step" data-animate><h3>On cadre le besoin</h3><p>Ce qui vous fait perdre du temps aujourd'hui, et ce que l'outil doit faire.</p></div>
        <div class="v2-step" data-animate><h3>Devis précis</h3><p>Fonctionnalités, délai et prix fixés à l'avance, sans surprise.</p></div>
        <div class="v2-step" data-animate><h3>Versions testables</h3><p>Vous essayez l'outil au fur et à mesure et on ajuste ensemble.</p></div>
        <div class="v2-step" data-animate><h3>Mise en service</h3><p>Hébergement, sauvegardes et évolutions : je reste votre contact.</p></div>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Un outil en tête ? <span class="gradient-text">Parlons-en.</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Décrivez-moi ce qui vous fait perdre du temps : je vous dis ce qui est faisable et à quel prix, sous 24 h.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact" class="btn btn-primary">Demander un devis</a>
          <a href="/realisations" class="btn btn-secondary">Voir les réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
