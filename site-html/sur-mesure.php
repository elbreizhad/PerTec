<?php
require_once __DIR__ . '/config/site.php';
$pageTitle = 'Outils métier et applications web sur mesure | Pertec';
$pageDescription = 'Outils métier sur mesure : devis automatiques, plannings, rondes et main courante pour la sécurité privée, réservation, espace client. Pour les TPE, sur devis.';
$canonicalUrl = '/sur-mesure';
$activeMenu = 'sur-mesure';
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
      <div class="hero-badge" data-animate><span class="dot"></span>Outils métier</div>
      <h1 data-animate>Outils métier sur mesure : <span class="gradient-text">gagnez du temps chaque semaine</span></h1>
      <p data-animate>Devis qui partent tout seuls, plannings générés en un clic, rapports et main courante sur téléphone, espace client : je développe l'outil qui colle à votre façon de travailler, simple à utiliser, sur ordinateur comme sur téléphone.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/contact" class="btn btn-primary">Parler de votre projet</a>
        <a href="#exemples" class="btn btn-secondary">Voir des exemples</a>
      </div>
    </div>
  </section>

  <!-- Sécurité privée : le métier que je connais le mieux -->
  <section>
    <div class="container">
      <div class="v2-tile dark w6" style="padding: clamp(2rem, 4vw, 3.5rem);" data-animate>
        <span class="v2-kicker">Sécurité privée</span>
        <h2 class="section-title" style="color: #fff; text-align: left; margin-bottom: 1rem;">Les outils des sociétés de sécurité</h2>
        <p>Planning des agents, rapports de ronde, main courante : trois outils sont déjà en ligne, gratuits et utilisables tels quels. Je prépare des versions pro (données enregistrées, partage avec les agents sur téléphone, envoi au client) avec les sociétés qui veulent les essayer.</p>
        <div class="hero-buttons" style="margin-top: 1.5rem; justify-content: flex-start;">
          <a href="/outils/" class="btn btn-primary">Voir les outils gratuits</a>
          <a href="/secteurs/securite-privee" class="btn btn-secondary">Sites pour la sécurité privée</a>
        </div>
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
        <p class="section-subtitle" data-animate>Des besoins concrets, pour des équipes de 1 à 50 personnes.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Organisation</span><h3>Plannings et tournées</h3><p>Répartition automatique des gardes, des tournées ou des créneaux, selon vos règles.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Clients</span><h3>Réservation et espace client</h3><p>Prise de rendez-vous, inscriptions, documents à télécharger, suivi de dossier.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Ventes</span><h3>Devis automatiques</h3><p>Le client compose sa demande, voit le prix et reçoit son devis en PDF. <a href="/devis-detaille" data-suivi="Démo devis : outils métier" style="text-decoration: underline;">Essayez celui de ce site</a>.</p></div>
        <div class="v2-tile w3" data-animate><span class="v2-kicker">Interne</span><h3>Outils de gestion</h3><p>Fiches, suivi d'activité, relances : remplacer un tableur devenu ingérable.</p></div>
        <div class="v2-tile w3" data-animate><span class="v2-kicker">Terrain</span><h3>Rapports sur téléphone</h3><p>Interventions, rondes, contrôles saisis sur place avec l'heure et les photos, envoyés au client sans ressaisie.</p></div>
        <a href="/developpeur-full-stack-ia" class="v2-tile w6" style="text-decoration: none;" data-animate><span class="v2-kicker">Intelligence artificielle</span><h3>Avec de l'IA intégrée →</h3><p>Répondre aux clients, préparer les devis, trier les demandes, écrire un premier jet : je branche l'IA sur vos données, avec des garde-fous. Voir la page développeur full-stack IA.</p></a>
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
          <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir les réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
