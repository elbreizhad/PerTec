<?php
$pageTitle = 'Site internet pour centre de formation SSIAP et sécurité | Pertec';
$pageDescription = 'Création de site pour centre de formation SSIAP, APS et SST : une page par formation, sessions à jour, financement CPF, infos Qualiopi, inscriptions. Dès 59 €/mois.';

$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$canonicalUrl = '/secteurs/centre-formation-securite';
$activeMenu = 'securite';

require_once dirname(__DIR__) . '/config/site.php';
require_once dirname(__DIR__) . '/includes/conseils.php';
$schemaJson = schema_service_metier('centres de formation en sécurité (SSIAP, APS, SST)', '/secteurs/centre-formation-securite', 'France');
require_once dirname(__DIR__) . '/includes/header.php';

$faq = [
    ['Avez-vous déjà créé le site d\'un centre de formation ?', 'Oui, celui de CFSSIS, centre de formation en sécurité privée, sécurité incendie et secourisme. Il est en ligne, vous pouvez le consulter.'],
    ['Peut-on mettre à jour les sessions soi-même ?', 'Selon votre fonctionnement : soit dans un espace simple, soit en m\'envoyant les dates par e-mail pour une mise à jour sous 48 h, comprise dans l\'abonnement.'],
    ['Le site gère-t-il les inscriptions ?', 'Il recueille des demandes complètes (formation, session, situation, financement envisagé) que vous recevez par e-mail. Pour les formations sur Mon Compte Formation, un lien mène à votre fiche officielle.'],
    ['Le site affiche-t-il les informations attendues par Qualiopi ?', 'Le site prévoit la place pour les informations que le référentiel demande de rendre accessibles : conditions d\'accès, délais, tarifs, accessibilité, indicateurs de résultats. Vous restez responsable de leur contenu et de leur mise à jour.'],
    ['Et le numéro d\'autorisation CNAPS ?', 'Pour les formations aux activités privées de sécurité, l\'article R. 625-21 du Code de la sécurité intérieure impose de reproduire l\'identification de l\'autorisation sur tout document informatif ou publicitaire : il figure dans le pied de page et les mentions légales.'],
];
?>

  <section class="page-header">
    <div class="container">
      <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <a href="/secteurs/">Secteurs</a> › <a href="/secteurs/securite-privee">Sécurité privée</a> › <span>Centres de formation</span></nav>
      <div class="hero-badge glass" data-animate><span class="dot"></span>Développeur web · site de CFSSIS réalisé</div>
      <h1 data-animate>Site internet pour <span class="gradient-text">centre de formation SSIAP et sécurité</span></h1>
      <p data-animate>SSIAP 1, 2 et 3, agent de prévention et de sécurité, recyclages, SST : je conçois et code le site de votre organisme de formation pour qu'il ressorte sur « formation SSIAP » et le nom de votre ville, et que chaque visite se transforme en demande d'inscription.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/contact?projet=creation" class="btn btn-primary">Demander un devis gratuit</a>
        <a href="https://cfssis.fr" target="_blank" rel="noopener" class="btn btn-secondary">Voir le site de CFSSIS</a>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Trois questions, <span class="gradient-text">une page par formation</span></h2>
        <p class="section-subtitle" data-animate>Un futur stagiaire veut savoir où, quand, et qui paie. Si la page répond, il s'inscrit.</p>
      </div>
      <div class="v2-steps v2-steps-3">
        <div class="v2-step" data-animate><h3>Où ?</h3><p>Lieu, accès, villes desservies. Une page locale par site de formation pour apparaître sur « formation SSIAP + ville ».</p></div>
        <div class="v2-step" data-animate><h3>Quand ?</h3><p>Les prochaines sessions, toujours à jour. C'est la page la plus consultée d'un centre de formation.</p></div>
        <div class="v2-step" data-animate><h3>Qui paie ?</h3><p>CPF, France Travail, OPCO, employeur : le financement expliqué selon la situation du stagiaire.</p></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce que contient <span class="gradient-text">le site de votre centre</span></h2>
        <p class="section-subtitle" data-animate>Pensé pour un organisme de formation sécurité, avec ses obligations.</p>
      </div>
      <div class="features-grid">
        <div class="feature-card glass" data-animate><div class="feature-icon">📚</div><h3>Catalogue clair</h3><p>Une page par formation : objectifs, prérequis, durée, programme, évaluation, prix, débouchés. Chacune vise ses recherches Google.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">🗓️</div><h3>Sessions à jour</h3><p>Calendrier des prochaines dates par formation et par lieu, mis à jour par vos soins ou sous 48 h sur simple e-mail.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">💶</div><h3>Financement expliqué</h3><p>CPF, France Travail, OPCO, employeur : un parcours simple selon la situation, avec lien vers votre fiche Mon Compte Formation.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">✅</div><h3>Infos Qualiopi accessibles</h3><p>Conditions d'accès, délais, tarifs, accessibilité, indicateurs de résultats : la place prévue pour ce que le référentiel demande de publier.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">✍️</div><h3>Demande d'inscription</h3><p>Formation, session, situation, financement envisagé : vous recevez une demande complète, prête à traiter.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">🏢</div><h3>Espace entreprises</h3><p>Formations intra, recyclages annuels, demande de devis pour un groupe : la page qui fait revenir les sociétés de sécurité.</p></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Réalisation : <span class="gradient-text">CFSSIS</span></h2>
        <p class="section-subtitle" data-animate>Centre de formation en sécurité privée, sécurité incendie et secourisme.</p>
      </div>
      <div class="article-refs" style="max-width: 640px; margin: 0 auto;">
        <a href="https://cfssis.fr" target="_blank" rel="noopener" class="article-ref glass" data-animate>
          <img class="article-ref-img" src="/images/portfolio/cfssis.webp"<?= portfolio_srcset('cfssis.webp') ?> width="640" height="360" loading="lazy" decoding="async" alt="Site internet de CFSSIS, centre de formation sécurité incendie et sûreté, réalisé par Pertec">
          <span class="article-ref-body">
            <span class="article-ref-type">Centre de formation sécurité</span>
            <strong>CFSSIS</strong>
            <span>Site multi-pages pour présenter les formations en sécurité incendie et sûreté et recevoir les demandes d'inscription.</span>
            <span class="article-ref-link">Voir le site →</span>
          </span>
        </a>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Combien coûte le site <span class="gradient-text">d'un centre de formation</span> ?</h2>
        <p class="section-subtitle" data-animate>Le nombre de pages dépend surtout de votre catalogue.</p>
      </div>
      <div class="features-grid home-pricing">
        <div class="feature-card glass" data-animate>
          <h3>Site Vitrine</h3>
          <p class="home-price"><?= $formules['vitrine']['mensuel'] ?> €<span style="font-size: 1rem; font-weight: 400;">/mois</span></p>
          <p>Jusqu'à 5 pages : quelques formations, sessions, financement, contact.</p>
        </div>
        <div class="feature-card glass portfolio-featured" data-animate>
          <h3>Site Complet</h3>
          <p class="home-price"><?= $formules['complet']['mensuel'] ?> €<span style="font-size: 1rem; font-weight: 400;">/mois</span></p>
          <p>Jusqu'à 15 pages : une page par formation et par lieu.</p>
        </div>
      </div>
      <p class="home-pricing-note" data-animate>Engagement 24 mois : hébergement, nom de domaine, mises à jour des sessions et modifications compris. <a href="/tarifs" style="color: var(--primary);">Voir tous les tarifs →</a></p>
      <p style="color: var(--gray-400); text-align: center; max-width: 700px; margin: 2rem auto 0;" data-animate>Besoin d'un vrai calendrier en ligne, d'un espace stagiaire ou d'un outil de suivi des recyclages ? Je développe aussi des <a href="/sur-mesure" style="color: var(--primary-light);">applications sur mesure</a>.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Les guides pour <span class="gradient-text">les centres de formation</span></h2>
      </div>
      <div class="v2-bento">
<?php foreach (array_filter([
    ['/conseils/site-internet-centre-formation-securite', 'Contenu du site', 'Le site d\'un centre de formation SSIAP ou APS', 'Une page par formation, des sessions à jour, Qualiopi, CNAPS.', null],
    ['/conseils/remplir-sessions-formation-ssiap', 'Remplissage', 'Remplir ses sessions SSIAP et APS', 'Entreprises, prescripteurs, recyclages, pages par ville.', 'remplir-sessions-formation-ssiap'],
    ['/conseils/creer-centre-formation-ssiap', 'Création', 'Créer un centre de formation SSIAP ou APS', 'Agrément préfectoral, autorisation CNAPS, Qualiopi.', 'creer-centre-formation-ssiap'],
], fn($l) => $l[4] === null || conseil_est_publie(conseils_tous()[$l[4]])) as [$url, $kicker, $titre, $texte]): ?>
        <a href="<?= $url ?>" class="v2-tile w2" style="text-decoration: none;" data-animate>
          <span class="v2-kicker"><?= htmlspecialchars($kicker) ?></span>
          <h3><?= htmlspecialchars($titre) ?></h3>
          <p><?= htmlspecialchars($texte) ?></p>
        </a>
<?php endforeach; ?>
      </div>
      <p style="color: var(--gray-400); text-align: center; max-width: 700px; margin: 2rem auto 0;" data-animate>Pour les exercices de rédaction de vos stagiaires : mes modèles gratuits de <a href="/outils/rapport-de-ronde" style="color: var(--primary-light);">rapport de ronde</a> et de <a href="/outils/main-courante" style="color: var(--primary-light);">main courante</a>, téléchargeables en PDF.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header"><h2 class="section-title" data-animate>Questions <span class="gradient-text">fréquentes</span></h2></div>
      <div class="faq-list">
<?php foreach ($faq as [$q, $r]): ?>
        <div class="faq-item glass" data-animate>
          <button class="faq-question"><span><?= htmlspecialchars($q) ?></span><span>+</span></button>
          <div class="faq-answer"><p><?= htmlspecialchars($r) ?></p></div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Un site qui remplit <span class="gradient-text">vos sessions</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Envoyez-moi votre catalogue : je vous propose une structure de site et un devis sous 24 h. Vous parlez directement au développeur qui le fabrique.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact?projet=creation" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/secteurs/securite-privee" class="btn btn-secondary">Toute l'offre sécurité privée</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
