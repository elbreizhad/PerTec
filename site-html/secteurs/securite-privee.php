<?php
$pageTitle = 'Création de site internet pour société de sécurité | Pertec';
$pageDescription = 'Développeur web spécialisé sécurité privée : création et refonte de sites pour société de sécurité, gardiennage, centre de formation. 4 sites réalisés, dès {{vitrine}} €/mois.';

$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$realisations = [
    ['nom' => 'STS Sécurité', 'url' => 'https://sts-securite.fr', 'image' => 'sts-securite.webp', 'type' => 'Entreprise de sécurité privée', 'texte' => 'Présentation de l\'équipe et des services, demande de devis en ligne.'],
    ['nom' => 'Vigiprestance', 'url' => 'https://vigiprestance-securite.fr', 'image' => 'vigiprestance.webp', 'type' => 'Surveillance et gardiennage', 'texte' => 'Prestations et zone d\'intervention claires, formulaire de contact.'],
    ['nom' => 'Solution Sécurité', 'url' => 'https://solution-securite.fr', 'image' => 'solution-securite.webp', 'type' => 'Gardiennage et protection', 'texte' => 'Gardiennage, surveillance et protection, référencement local.'],
    ['nom' => 'CFSSIS', 'url' => 'https://cfssis.fr', 'image' => 'cfssis.webp', 'type' => 'Centre de formation sécurité', 'texte' => 'Formations en sécurité incendie et sûreté, demandes d\'inscription.'],
];
$canonicalUrl = '/secteurs/securite-privee';
$activeMenu = 'securite';

require_once dirname(__DIR__) . '/config/site.php';
require_once dirname(__DIR__) . '/includes/conseils.php';
$schemaJson = schema_service_metier('entreprises de sécurité privée', '/secteurs/securite-privee', 'France');
require_once dirname(__DIR__) . '/includes/header.php';
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate>
        <span class="dot"></span>
        Développeur web spécialisé sécurité privée
      </div>
      <h1 data-animate>Création de site internet pour <span class="gradient-text">société de sécurité privée</span></h1>
      <p data-animate>Gardiennage, surveillance, sécurité événementielle, centres de formation : je suis développeur web et j'ai déjà créé 4 sites dans le secteur, de Rouen à Nantes en passant par Cholet. Je conçois et code moi-même votre site, pour qu'il inspire confiance aux donneurs d'ordre et ressorte sur Google, partout en France.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
        <a href="#realisations-securite" class="btn btn-secondary">Voir les 4 sites</a>
      </div>
<?php if (!empty($avisClients)): ?>
      <p class="v2-proof" style="justify-content: center;" data-animate><span class="v2-stars" aria-hidden="true">★★★★★</span><span><strong>5/5 sur Google</strong>, avis de Vigi Prestance et Solution Sécurité</span></p>
<?php endif; ?>
    </div>
  </section>

  <!-- Pourquoi un site -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pourquoi un <span class="gradient-text">site internet</span> pour votre activité ?</h2>
        <p class="section-subtitle" data-animate>Vos clients recherchent une entreprise de sécurité fiable et professionnelle.</p>
      </div>

      <div class="zone-card glass-strong" data-animate>
        <div class="zone-content">
          <div>
            <p style="color: var(--gray-400); margin-bottom: 1.5rem; font-size: 1.1rem;">
              <strong>Les entreprises et particuliers</strong> vérifient la crédibilité d'une société de sécurité avant de la contacter. Un site professionnel rassure et légitime votre activité.
            </p>
            <p style="color: var(--gray-400); margin-bottom: 1.5rem;">
              Un site internet professionnel vous permet de :
            </p>
            <ul style="color: var(--gray-400); list-style: none;">
              <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Afficher vos autorisations et certifications
              </li>
              <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Présenter vos services de sécurité
              </li>
              <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Recevoir des demandes de devis qualifiées
              </li>
              <li style="display: flex; align-items: center; gap: 0.5rem;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Vous démarquer de la concurrence
              </li>
            </ul>
          </div>
          <div class="zone-map">
            <span class="pin" style="font-size: 5rem;">🛡️</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Fonctionnalités -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce que vous <span class="gradient-text">obtenez</span></h2>
        <p class="section-subtitle" data-animate>Un site complet, adapté aux métiers de la sécurité privée.</p>
      </div>

      <div class="features-grid">
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🏅</div>
          <h3>Autorisations affichées</h3>
          <p>Numéro d'autorisation d'exercice CNAPS, certifications et assurances bien visibles pour rassurer vos prospects.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📋</div>
          <h3>Services détaillés</h3>
          <p>Gardiennage, surveillance, rondes, événementiel, protection rapprochée... Chaque service sur sa page.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📍</div>
          <h3>Zone d'intervention</h3>
          <p>Carte interactive de votre zone de couverture. Apparaissez sur les recherches locales.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📝</div>
          <h3>Demande de devis</h3>
          <p>Formulaire adapté à vos prestations : type de mission, durée, effectifs nécessaires.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">⭐</div>
          <h3>Témoignages clients</h3>
          <p>Affichez les retours de vos clients satisfaits pour renforcer votre crédibilité.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📱</div>
          <h3>Contact rapide</h3>
          <p>Numéro de téléphone et formulaire accessibles en un clic, 24h/24.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Types de services -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Un site adapté à <span class="gradient-text">votre métier</span></h2>
        <p class="section-subtitle" data-animate>Une société de gardiennage, un centre SSIAP et une équipe cynophile n'ont pas les mêmes clients. Le site non plus.</p>
      </div>
      <div class="outils-grille">
        <a class="outil-carte" href="/secteurs/societe-gardiennage" data-animate><span class="outil-ico" aria-hidden="true">🏢</span><h3>Gardiennage et surveillance</h3><p>Sociétés de gardiennage, rondes, surveillance de chantiers et de magasins, agences de sécurité. 3 sites réalisés.</p><span class="outil-lien">Site pour société de gardiennage →</span></a>
        <a class="outil-carte" href="/secteurs/centre-formation-securite" data-animate><span class="outil-ico" aria-hidden="true">🎓</span><h3>Centres de formation</h3><p>SSIAP 1, 2 et 3, agent de prévention et de sécurité, SST : catalogue, sessions, financement, Qualiopi.</p><span class="outil-lien">Site pour centre de formation →</span></a>
      </div>
      <div class="features-grid" style="margin-top: 2rem;">
        <div class="feature-card glass" id="evenementiel" data-animate><div class="feature-icon">🎪</div><h3>Sécurité événementielle</h3><p>Les organisateurs cherchent souvent au dernier moment. Le site met en avant les types d'événements couverts (concerts, salons, sport, mariages), la capacité à mobiliser une équipe vite, et un formulaire de devis par événement : date, lieu, jauge, nombre d'agents.</p></div>
        <div class="feature-card glass" id="telesurveillance" data-animate><div class="feature-icon">📹</div><h3>Télésurveillance et vidéoprotection</h3><p>Ici, le client achète de la confiance dans une organisation qu'il ne voit pas : le site explique le fonctionnement du centre de surveillance, les levées de doute, les délais d'intervention et les engagements, en mots simples.</p></div>
        <div class="feature-card glass" id="cynophile" data-animate><div class="feature-icon">🐕</div><h3>Maître-chien et cynophile</h3><p>Chantiers, parkings, entrepôts : le site présente les équipes cynophiles, les qualifications, les sites protégés et la zone couverte, avec des photos réelles plutôt que des images de banque.</p></div>
      </div>
    </div>
  </section>

  <!-- Réalisations -->
  <section id="realisations-securite">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Déjà <span class="gradient-text">4 sites</span> dans la sécurité</h2>
        <p class="section-subtitle" data-animate>Entreprises d'agents de sécurité, de gardiennage et centre de formation : ces sites sont en ligne.</p>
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

  <!-- Refonte et référencement -->
  <section>
    <div class="container">
      <div class="features-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
        <div class="feature-card glass" id="refonte" data-animate><div class="feature-icon">🔁</div><h3>Refonte du site de votre société de sécurité</h3><p>Un site d'une page créé au lancement n'apparaît sur aucune recherche. La refonte garde votre nom de domaine et ce que Google connaît déjà, ajoute une page par prestation et par ville, les mentions CNAPS et un vrai formulaire de devis, et redirige les anciennes adresses. Envoyez-moi votre site actuel : je vous dis gratuitement ce qui bloque.</p></div>
        <div class="feature-card glass" id="referencement" data-animate><div class="feature-icon">📈</div><h3>Référencement d'une société de sécurité</h3><p>Les clients tapent « gardiennage + ville » ou « agent de sécurité événementiel + ville ». Chaque site est construit pour ces recherches : une page par prestation et par ville, des textes écrits pour vos clients, une fiche Google reliée, un site rapide sur mobile. <a href="/referencement" style="color: var(--primary-light);">Le référencement en détail →</a></p></div>
      </div>
    </div>
  </section>

  <!-- Tarifs -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Combien coûte un site <span class="gradient-text">pour une société de sécurité</span> ?</h2>
        <p class="section-subtitle" data-animate>Une page par prestation, une zone d'intervention claire, une page recrutement : la plupart des sociétés de sécurité partent sur 5 à 10 pages.</p>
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
          <p>Une page par prestation (gardiennage, rondes, SSIAP, événementiel…) ou par secteur.</p>
        </div>
      </div>
      <p class="home-pricing-note" data-animate>Engagement {{engagement}} mois, tout inclus. <a href="/tarifs" style="color: var(--primary);">Voir tous les tarifs →</a></p>
      <p style="color: var(--gray-400); text-align: center; max-width: 700px; margin: 2rem auto 0;" data-animate>Avant de vous lancer : <a href="/conseils/site-internet-entreprise-securite-privee" style="color: var(--primary-light);">la checklist du site d'une entreprise de sécurité</a> (mentions CNAPS, devis, recrutement), et <a href="/conseils/faire-connaitre-entreprise-securite-privee" style="color: var(--primary-light);">comment trouver des clients pour sa société de sécurité</a>.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Outils gratuits pour <span class="gradient-text">les sociétés de sécurité</span></h2>
        <p class="section-subtitle" data-animate>Développés par Pertec, sans inscription, utilisables tout de suite. Rien n'est envoyé sur internet.</p>
      </div>
      <div class="outils-grille">
        <a class="outil-carte" href="/outils/planning-agent-securite" data-animate><span class="outil-ico" aria-hidden="true">📅</span><h3>Planning d'agents de sécurité</h3><p>2×12 h, 3×8 h ou 24 h/24, repos de 11 h vérifiés, export Excel et PDF.</p><span class="outil-lien">Créer un planning →</span></a>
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
        <h2 class="section-title" data-animate>Les guides pour <span class="gradient-text">développer votre société</span></h2>
        <p class="section-subtitle" data-animate>Ce que j'ai appris en créant des sites pour la sécurité privée. <a href="/conseils/" style="color: var(--primary-light);">Tous les conseils →</a></p>
      </div>
      <div class="v2-bento">
<?php
$guides = [
    ['faire-connaitre-entreprise-securite-privee', 'Développement', 'Trouver des clients pour sa société de sécurité', 'Site, référencement local, fiche Google, réseau, appels d\'offres : le plan sur 3 mois.'],
    ['site-internet-entreprise-securite-privee', 'Checklist', 'Que mettre sur le site d\'une entreprise de sécurité', 'Autorisation CNAPS, prestations, zone d\'intervention, recrutement.'],
    ['repondre-appel-offre-gardiennage', 'Appels d\'offres', 'Répondre à un appel d\'offres de gardiennage', 'Pièces, mémoire technique, prix tenable, erreurs à éviter.'],
    ['trouver-clients-apres-autorisation-cnaps', 'Démarrage', 'Autorisation CNAPS obtenue : les premiers clients', 'Cible, prospection, contrats de gardiennage, sous-traitance.'],
    ['mentions-obligatoires-site-societe-securite', 'Réglementation', 'Mentions obligatoires et règles CNAPS', 'Numéro d\'autorisation, article L. 612-14, déontologie.'],
    ['recruter-agents-de-securite', 'Recrutement', 'Recruter des agents de sécurité rapidement', 'Carte professionnelle, page recrutement, vivier, fidélisation.'],
    ['creer-societe-securite-privee', 'Création', 'Créer une société de sécurité privée', 'Agrément du dirigeant, autorisation d\'exercice, cartes professionnelles.'],
    ['site-internet-centre-formation-securite', 'Formation', 'Le site d\'un centre de formation SSIAP ou APS', 'Une page par formation, des sessions à jour, Qualiopi.'],
];
$tousConseils = conseils_tous();
$guides = array_slice(array_values(array_filter($guides, fn($g) => isset($tousConseils[$g[0]]) && conseil_est_publie($tousConseils[$g[0]]))), 0, 6);
foreach ($guides as [$slugGuide, $kicker, $titre, $texte]): $url = '/conseils/' . $slugGuide; ?>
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
<?php foreach ([
    ['Travaillez-vous avec des entreprises hors de Normandie ?', 'Oui. Mes clients dans la sécurité sont à Rouen, Évreux, Nantes et Cholet. Tout se fait à distance : un échange en visio pour comprendre votre activité, puis vous validez chaque étape par e-mail.'],
    ['Connaissez-vous les obligations propres au secteur ?', 'Oui : affichage de l\'autorisation CNAPS, mentions sur les prestations et les zones d\'intervention, attentes des donneurs d\'ordre et des centres de formation (Qualiopi, SSIAP, CPF). Le site est rédigé en conséquence, et vous gardez le dernier mot sur chaque texte.'],
    ['Le site peut-il m\'aider à recruter des agents ?', 'Oui. Une page recrutement avec les profils recherchés (SSIAP, APS, maître-chien…) et un formulaire de candidature vous évite de multiplier les annonces.'],
    ['Combien de temps faut-il pour être en ligne ?', 'Comptez 3 à 4 semaines entre le premier échange et la mise en ligne, selon la rapidité des validations.'],
    ['Pouvez-vous refaire le site actuel de ma société de sécurité ?', 'Oui. La refonte garde votre nom de domaine et votre ancienneté sur Google, ajoute les pages qui manquent (prestations, villes, recrutement), les mentions CNAPS et un formulaire de devis adapté, et redirige les anciennes adresses.'],
    ['Faites-vous aussi des sites pour la sécurité événementielle ou les équipes cynophiles ?', 'Oui. Le site est construit autour de vos prestations : types d\'événements couverts et devis par événement pour l\'événementiel, équipes, qualifications et sites protégés pour le cynophile.'],
    ['Êtes-vous une agence web ?', 'Je suis développeur web indépendant : je conçois, code et maintiens moi-même chaque site, sans sous-traitance. Vous avez un seul interlocuteur, du premier échange aux modifications après la mise en ligne.'],
] as [$q, $r]): ?>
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
        <h2 class="section-title">Prêt à renforcer <span class="gradient-text">votre image</span> ?</h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Demandez votre devis gratuit pour un site professionnel qui inspire confiance.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
