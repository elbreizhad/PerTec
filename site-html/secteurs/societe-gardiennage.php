<?php
$pageTitle = 'Site internet pour société de gardiennage et surveillance | Pertec';
$pageDescription = 'Création de site web pour société de gardiennage, surveillance et agence de sécurité : une page par prestation, zone, devis, mentions CNAPS. 3 sites réalisés, dès 59 €/mois.';

$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$realisations = [
    ['nom' => 'Vigiprestance', 'url' => 'https://vigiprestance-securite.fr', 'image' => 'vigiprestance.webp', 'type' => 'Surveillance et gardiennage', 'texte' => 'Prestations et zone d\'intervention claires, formulaire de contact.'],
    ['nom' => 'Solution Sécurité', 'url' => 'https://solution-securite.fr', 'image' => 'solution-securite.webp', 'type' => 'Gardiennage et protection', 'texte' => 'Gardiennage, surveillance et protection, référencement local.'],
    ['nom' => 'STS Sécurité', 'url' => 'https://sts-securite.fr', 'image' => 'sts-securite.webp', 'type' => 'Entreprise de sécurité privée', 'texte' => 'Présentation de l\'équipe et des services, demande de devis en ligne.'],
];
$canonicalUrl = '/secteurs/societe-gardiennage';
$activeMenu = 'securite';

require_once dirname(__DIR__) . '/config/site.php';
require_once dirname(__DIR__) . '/includes/conseils.php';
$schemaJson = schema_service_metier('sociétés de gardiennage et de surveillance', '/secteurs/societe-gardiennage', 'France');
require_once dirname(__DIR__) . '/includes/header.php';

$faq = [
    ['Avez-vous déjà créé des sites pour des sociétés de gardiennage ?', 'Oui : Vigiprestance (surveillance et gardiennage, Nantes), Solution Sécurité (gardiennage et protection, Cholet) et STS Sécurité (agence de sécurité, Rouen, Évreux et Nantes). Les trois sites sont en ligne, vous pouvez les consulter.'],
    ['Pouvez-vous refaire mon site actuel ?', 'Oui. La refonte garde votre nom de domaine et ce qui fonctionne, ajoute une page par prestation et par ville, les mentions CNAPS et un formulaire de devis adapté, et redirige les anciennes adresses pour ne pas perdre votre référencement.'],
    ['Le site affiche-t-il les mentions CNAPS obligatoires ?', 'Oui. Le numéro d\'autorisation d\'exercice et la mention de l\'article L. 612-14 du Code de la sécurité intérieure figurent dans le pied de page et les mentions légales, comme l\'impose l\'article L. 612-15.'],
    ['Faites-vous le référencement de la société ?', 'Le référencement naturel de base est inclus dans chaque site : une page par prestation et par ville, textes rédigés pour Google, fiche Google reliée, site rapide. L\'option SEO renforcé ajoute une optimisation avancée, le suivi des positions et un rapport mensuel.'],
    ['Travaillez-vous hors de Normandie ?', 'Oui, partout en France. Tout se fait à distance : un échange en visio, puis vous validez chaque étape par e-mail.'],
];
?>

  <section class="page-header">
    <div class="container">
      <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <a href="/secteurs/">Secteurs</a> › <a href="/secteurs/securite-privee">Sécurité privée</a> › <span>Gardiennage et surveillance</span></nav>
      <div class="hero-badge glass" data-animate><span class="dot"></span>Développeur web · 3 sites de gardiennage en ligne</div>
      <h1 data-animate>Site internet pour <span class="gradient-text">société de gardiennage et de surveillance</span></h1>
      <p data-animate>Gardiennage de nuit, rondes, surveillance de chantiers, agents en magasin : je conçois et code le site de votre agence de sécurité pour qu'il ressorte sur « gardiennage » et le nom de vos villes, et qu'il rassure le gestionnaire qui compare trois prestataires.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/contact?projet=creation" class="btn btn-primary">Demander un devis gratuit</a>
        <a href="#realisations-gardiennage" class="btn btn-secondary">Voir les sites réalisés</a>
      </div>
<?php if (!empty($avisClients)): ?>
      <p class="v2-proof" style="justify-content: center;" data-animate><span class="v2-stars" aria-hidden="true">★★★★★</span><span><strong>5/5 sur Google</strong>, avis de Vigi Prestance et Solution Sécurité</span></p>
<?php endif; ?>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Qui consulte le site <span class="gradient-text">d'une société de gardiennage</span> ?</h2>
        <p class="section-subtitle" data-animate>Trois visiteurs, trois questions. Le site répond à chacun en quelques secondes.</p>
      </div>
      <div class="v2-steps v2-steps-3">
        <div class="v2-step" data-animate><h3>Le donneur d'ordre</h3><p>Syndic, gestionnaire d'entrepôt, conducteur de travaux, commerçant. Il veut savoir si vous couvrez son site, à quel rythme, et si vous êtes en règle.</p></div>
        <div class="v2-step" data-animate><h3>L'acheteur d'un appel d'offres</h3><p>Il a votre dossier sous les yeux et vérifie en ligne votre sérieux, vos références et votre organisation.</p></div>
        <div class="v2-step" data-animate><h3>L'agent qui cherche un poste</h3><p>Il compare les employeurs. Une page recrutement claire vous fait passer devant.</p></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce que contient <span class="gradient-text">votre site</span></h2>
        <p class="section-subtitle" data-animate>Pensé pour le métier du gardiennage, pas adapté d'un modèle de restaurant.</p>
      </div>
      <div class="features-grid">
        <div class="feature-card glass" data-animate><div class="feature-icon">🏗️</div><h3>Une page par prestation</h3><p>Gardiennage de chantier, surveillance de nuit, rondes et levées de doute, agent de prévention en magasin, filtrage et accueil, maître-chien. Chaque page vise ses propres recherches Google.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">📍</div><h3>Zone d'intervention</h3><p>Départements et villes couverts, délais d'intervention, pages locales pour les secteurs où vous voulez vous développer.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">📝</div><h3>Devis qui pose les bonnes questions</h3><p>Type de site, horaires, nombre d'agents, qualifications (SSIAP, cynophile), ponctuel ou régulier : une demande exploitable sans rappeler.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">🏅</div><h3>Mentions CNAPS en place</h3><p>Numéro d'autorisation et mention de l'article L. 612-14 sur toutes les pages, comme l'exige l'article L. 612-15.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">👮</div><h3>Page recrutement</h3><p>Profils recherchés, secteurs, formulaire de candidature avec numéro de carte professionnelle. Visible sur Google toute l'année.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">📈</div><h3>Référencement local</h3><p>Textes rédigés pour « gardiennage + ville », fiche Google reliée, site rapide sur mobile. Suivi des positions avec Search Console.</p></div>
      </div>
    </div>
  </section>

  <section id="realisations-gardiennage">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Trois sociétés de gardiennage <span class="gradient-text">déjà en ligne</span></h2>
        <p class="section-subtitle" data-animate>De Rouen à Nantes en passant par Cholet. Cliquez pour voir les sites.</p>
      </div>
      <div class="article-refs article-refs-2">
<?php foreach ($realisations as $r): ?>
        <a href="<?= $r['url'] ?>" target="_blank" rel="noopener" class="article-ref glass" data-animate>
          <img class="article-ref-img" src="/images/portfolio/<?= $r['image'] ?>"<?= portfolio_srcset($r['image']) ?> width="640" height="360" loading="lazy" decoding="async" alt="Site internet de <?= htmlspecialchars($r['nom']) ?> (<?= htmlspecialchars(mb_strtolower($r['type'])) ?>) réalisé par Pertec">
          <span class="article-ref-body">
            <span class="article-ref-type"><?= htmlspecialchars($r['type']) ?></span>
            <strong><?= htmlspecialchars($r['nom']) ?></strong>
            <span><?= htmlspecialchars($r['texte']) ?></span>
            <span class="article-ref-link">Voir le site →</span>
          </span>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="zone-card glass-strong" data-animate>
        <div class="zone-content">
          <div>
            <h2 style="margin-bottom: 1rem;">Déjà un site ? <span class="gradient-text">La refonte</span></h2>
            <p style="color: var(--gray-400); margin-bottom: 1rem;">Beaucoup de sociétés de gardiennage ont un site d'une page, créé au lancement, qui n'apparaît sur aucune recherche. La refonte ne repart pas de zéro : on garde votre nom de domaine et votre ancienneté sur Google, on ajoute une page par prestation et par ville, les mentions CNAPS et un vrai formulaire de devis, et on redirige proprement les anciennes adresses.</p>
            <p style="color: var(--gray-400);">Envoyez-moi l'adresse de votre site actuel : je vous dis ce qui bloque, gratuitement.</p>
          </div>
          <div class="zone-map"><span class="pin" style="font-size: 5rem;">🔁</span></div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Combien coûte le site <span class="gradient-text">d'une société de gardiennage</span> ?</h2>
        <p class="section-subtitle" data-animate>Prestations, zone, recrutement : la plupart des sociétés de gardiennage partent sur 5 à 10 pages.</p>
      </div>
      <div class="features-grid home-pricing">
        <div class="feature-card glass" data-animate>
          <h3>Site Vitrine</h3>
          <p class="home-price"><?= $formules['vitrine']['mensuel'] ?> €<span style="font-size: 1rem; font-weight: 400;">/mois</span></p>
          <p>Accueil, prestations, zone d'intervention, recrutement, contact.</p>
        </div>
        <div class="feature-card glass portfolio-featured" data-animate>
          <h3>Site Complet</h3>
          <p class="home-price"><?= $formules['complet']['mensuel'] ?> €<span style="font-size: 1rem; font-weight: 400;">/mois</span></p>
          <p>Une page par prestation (gardiennage, rondes, chantiers, magasins…) et par ville.</p>
        </div>
      </div>
      <p class="home-pricing-note" data-animate>Engagement 24 mois : hébergement, nom de domaine, mises à jour et modifications compris. <a href="/tarifs" style="color: var(--primary);">Voir tous les tarifs →</a></p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Outils gratuits <span class="gradient-text">pour vos postes</span></h2>
        <p class="section-subtitle" data-animate>Développés par Pertec, sans inscription. Vos données restent dans votre navigateur.</p>
      </div>
      <div class="outils-grille">
        <a class="outil-carte" href="/outils/planning-agent-securite" data-animate><span class="outil-ico" aria-hidden="true">📅</span><h3>Planning d'agents de sécurité</h3><p>2×12 h, 3×8 h ou 24 h/24, repos de 11 h vérifiés, heures de nuit pour la paie, PDF et Excel.</p><span class="outil-lien">Créer un planning →</span></a>
        <a class="outil-carte" href="/outils/rapport-de-ronde" data-animate><span class="outil-ico" aria-hidden="true">🔦</span><h3>Rapport de ronde</h3><p>Parcours enregistré par site, anomalies en rouge, photos, PDF à envoyer au client.</p><span class="outil-lien">Ouvrir le modèle →</span></a>
        <a class="outil-carte" href="/outils/main-courante" data-animate><span class="outil-ico" aria-hidden="true">📒</span><h3>Main courante</h3><p>Un événement horodaté en un clic, bilan de vacation, PDF propre.</p><span class="outil-lien">Ouvrir le modèle →</span></a>
      </div>
    </div>
  </section>

<?php if (!empty($avisClients)): ?>
  <section>
    <div class="container">
      <div class="section-header"><h2 class="section-title" data-animate>Ce qu'en disent <span class="gradient-text">mes clients</span></h2></div>
      <div class="v2-avis">
<?php foreach ($avisClients as $avis): ?>
        <figure data-animate>
          <div class="v2-stars" aria-label="Note : <?= (int) $avis['note'] ?> sur 5"><?= str_repeat('★', (int) $avis['note']) ?></div>
          <blockquote><?= htmlspecialchars($avis['texte']) ?></blockquote>
          <figcaption><strong><?= htmlspecialchars($avis['nom']) ?></strong> · <?= htmlspecialchars($avis['entreprise']) ?> · avis Google</figcaption>
        </figure>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pour aller <span class="gradient-text">plus loin</span></h2>
      </div>
      <div class="v2-bento">
<?php foreach (array_filter([
    ['/conseils/site-internet-entreprise-securite-privee', 'Checklist', 'Que mettre sur le site d\'une entreprise de sécurité', 'Mentions CNAPS, prestations, zone, devis, preuves, recrutement.', null],
    ['/conseils/faire-connaitre-entreprise-securite-privee', 'Développement', 'Trouver des clients pour sa société de sécurité', 'Site, référencement local, fiche Google, réseau, appels d\'offres.', null],
    ['/conseils/repondre-appel-offre-gardiennage', 'Appels d\'offres', 'Répondre à un appel d\'offres de gardiennage', 'Pièces, mémoire technique, prix tenable, erreurs à éviter.', 'repondre-appel-offre-gardiennage'],
    ['/conseils/mentions-obligatoires-site-societe-securite', 'Réglementation', 'Mentions obligatoires et règles CNAPS', 'Numéro d\'autorisation, article L. 612-14, déontologie.', 'mentions-obligatoires-site-societe-securite'],
], fn($l) => $l[4] === null || conseil_est_publie(conseils_tous()[$l[4]])) as [$url, $kicker, $titre, $texte]): ?>
        <a href="<?= $url ?>" class="v2-tile w2" style="text-decoration: none;" data-animate>
          <span class="v2-kicker"><?= htmlspecialchars($kicker) ?></span>
          <h3><?= htmlspecialchars($titre) ?></h3>
          <p><?= htmlspecialchars($texte) ?></p>
        </a>
<?php endforeach; ?>
      </div>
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
        <h2 class="section-title">Un site qui fait signer <span class="gradient-text">des contrats de gardiennage</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Décrivez vos prestations et votre zone : je vous réponds sous 24 h avec une proposition. Vous parlez directement au développeur qui fabrique votre site.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact?projet=creation" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/secteurs/securite-privee" class="btn btn-secondary">Toute l'offre sécurité privée</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
