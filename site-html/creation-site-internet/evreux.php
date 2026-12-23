<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Création site internet Évreux (27) · dès {{vitrine}} €/mois';
$pageDescription = 'Création de site internet à Évreux pour artisans, commerces et PME : site clé en main dès {{vitrine}} €/mois, devis gratuit sous 24h, rendez-vous sur place.';
$canonicalUrl = '/creation-site-internet/evreux';
$activeMenu = '';
$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];

$ogData = [
    'title' => 'Création de site internet à Évreux | Pertec',
    'description' => 'Votre site internet clé en main à Évreux. Artisans, commerces, restaurants, professions libérales : un site pensé pour vous amener des clients.',
    'type' => 'website',
    'url' => '/creation-site-internet/evreux'
];

$schemaJson = schema_service_ville('Évreux', 'evreux');

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <!-- Hero Local -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <div class="hero-badge glass" data-animate>
          <span class="dot"></span>
          Créateur de sites à Évreux
        </div>

        <h1 data-animate>
          Création de site internet<br>
          <span class="gradient-text">à Évreux</span>
        </h1>

        <p data-animate>
          Artisan, commerçant, profession libérale ou PME à Évreux ? Je suis basé ici et je crée des sites pensés pour vous amener des clients.
          Formule clé en main : création, hébergement, nom de domaine et modifications compris, dès <?= $formules['vitrine']['mensuel'] ?> €/mois.
        </p>

        <div class="hero-buttons" data-animate>
          <a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>

        <div class="hero-trust" data-animate>
          <div class="trust-item">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            Basé à Évreux, rendez-vous sur place
          </div>
          <div class="trust-item">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            En ligne en 3 à 4 semaines
          </div>
          <div class="trust-item">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            Réponse sous 24 h
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Pourquoi un site à Évreux -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pourquoi créer un site internet <span class="gradient-text">à Évreux</span> ?</h2>
        <p class="section-subtitle" data-animate>Avant d'appeler, la plupart des gens cherchent sur Google, sur leur téléphone. Votre site doit être là, et donner envie de vous contacter.</p>
      </div>

      <div class="features-grid">
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📍</div>
          <h3>Être trouvé près de chez soi</h3>
          <p>« Plombier Évreux », « restaurant Évreux centre », « avocat Évreux » : votre site doit répondre à ce que tapent vos clients, avec votre métier et votre ville.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🏪</div>
          <h3>Se démarquer</h3>
          <p>Un client compare souvent deux ou trois entreprises avant d'appeler. Un site clair, avec vos réalisations et vos avis, fait la différence.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📱</div>
          <h3>Disponible le soir et le week-end</h3>
          <p>Même quand vous êtes fermé ou sur un chantier, votre site présente vos services et reçoit des demandes.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🎯</div>
          <h3>Inspirer confiance</h3>
          <p>Adresse, horaires, photos, mentions légales à jour : un site sérieux rassure avant même le premier contact.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Recherches locales -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce que vos clients <span class="gradient-text">tapent à Évreux</span></h2>
        <p class="section-subtitle" data-animate>Quelques exemples de recherches locales. Chaque site est construit pour les recherches de son métier : une page par prestation, et les communes que vous couvrez vraiment.</p>
      </div>
      <div class="villes-tags" style="justify-content: center; max-width: 860px; margin: 0 auto;" data-animate>
        <span class="ville-tag">plombier Évreux</span>
        <span class="ville-tag">électricien Évreux</span>
        <span class="ville-tag">restaurant Évreux centre</span>
        <span class="ville-tag">coiffeur Évreux</span>
        <span class="ville-tag">garage Évreux</span>
        <span class="ville-tag">avocat Évreux</span>
        <span class="ville-tag">kiné Évreux</span>
        <span class="ville-tag">traiteur Eure</span>
        <span class="ville-tag">société de gardiennage Évreux</span>
      </div>
    </div>
  </section>

  <!-- Métiers -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Un site adapté à <span class="gradient-text">votre métier</span></h2>
        <p class="section-subtitle" data-animate>Chaque métier a ses clients et ses questions. Voyez ce qu'un bon site doit contenir pour le vôtre.</p>
      </div>

      <div class="advantages" data-animate>
        <a href="/secteurs/artisan" class="advantage-item glass" style="text-decoration: none;"><span>🔧</span><div><strong>Artisans</strong> · Plombiers, électriciens, maçons</div></a>
        <a href="/secteurs/restaurant" class="advantage-item glass" style="text-decoration: none;"><span>🍽️</span><div><strong>Restaurants</strong> · Bistrots, brasseries</div></a>
        <a href="/secteurs/commerces" class="advantage-item glass" style="text-decoration: none;"><span>🏪</span><div><strong>Commerces</strong> · Boutiques, fleuristes, magasins</div></a>
        <a href="/secteurs/professions-liberales" class="advantage-item glass" style="text-decoration: none;"><span>⚖️</span><div><strong>Libéraux</strong> · Avocats, comptables, kinés</div></a>
        <a href="/secteurs/coiffeur" class="advantage-item glass" style="text-decoration: none;"><span>✂️</span><div><strong>Beauté</strong> · Coiffeurs, esthéticiennes</div></a>
        <a href="/secteurs/securite-privee" class="advantage-item glass" style="text-decoration: none;"><span>🛡️</span><div><strong>Sécurité privée</strong> · Ma spécialité</div></a>
      </div>
      <p class="v2-note" data-animate><a href="/secteurs/" style="text-decoration: underline;">Tous les secteurs</a></p>
    </div>
  </section>

  <!-- Déroulé -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Comment ça se passe <span class="gradient-text">à Évreux</span></h2>
      </div>
      <div class="v2-steps">
        <div class="v2-step" data-animate><h3>On se rencontre</h3><p>Dans vos locaux, sur un chantier ou autour d'un café à Évreux, ou en visio. 30 minutes pour comprendre votre activité et vos clients.</p></div>
        <div class="v2-step" data-animate><h3>Je construis</h3><p>Design, pages, référencement local : je prépare le site. Vous m'envoyez vos photos et vos textes, ou je les rédige selon la formule.</p></div>
        <div class="v2-step" data-animate><h3>Vous validez</h3><p>Vous relisez et demandez les changements. Rien n'est publié sans votre accord.</p></div>
        <div class="v2-step" data-animate><h3>Mise en ligne</h3><p>Nom de domaine, hébergement, site relié à votre fiche Google. Ensuite, vous m'écrivez pour chaque modification.</p></div>
      </div>
    </div>
  </section>

  <!-- Formules -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Quelle formule <span class="gradient-text">pour vous ?</span></h2>
        <p class="section-subtitle" data-animate>Tout compris : création, hébergement, nom de domaine, sécurité et modifications. Engagement <?= $tarifs['formule']['engagement'] ?> mois, puis même tarif sans engagement, ou achat en une fois.</p>
      </div>
      <div class="features-grid">
        <div class="feature-card glass" data-animate>
          <h3><?= htmlspecialchars($formules['vitrine']['label']) ?> · <?= $formules['vitrine']['mensuel'] ?> €/mois</h3>
          <p>Pour être présent et joignable : jusqu'à 6 pages. Vous fournissez vos textes, je les relis.</p>
        </div>
        <div class="feature-card glass" data-animate>
          <h3><?= htmlspecialchars($formules['pro']['label']) ?> · <?= $formules['pro']['mensuel'] ?> €/mois</h3>
          <p>Pour être trouvé sur chaque prestation : une page par service, textes rédigés et optimisés pour Google, formulaire de devis détaillé.</p>
        </div>
        <div class="feature-card glass portfolio-featured" data-animate>
          <h3><?= htmlspecialchars($formules['complet']['label']) ?> · <?= $formules['complet']['mensuel'] ?> €/mois</h3>
          <p>Pour couvrir Évreux et les communes autour : pages par ville, avis Google, réservation en ligne, bouton d'appel sur mobile.</p>
        </div>
      </div>
      <p class="v2-note" data-animate><a href="/tarifs" style="text-decoration: underline;">Comparer toutes les formules</a> · <a href="/devis" style="text-decoration: underline;">faire mon devis en ligne</a></p>
    </div>
  </section>

  <!-- Types de sites -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Quel type de site <span class="gradient-text">à Évreux</span> ?</h2>
        <p class="section-subtitle" data-animate>Du premier site d'un artisan à l'outil sur mesure d'une PME.</p>
      </div>
      <div class="features-grid features-grid-4">
        <div class="feature-card glass" data-animate>
          <h3>Site vitrine</h3>
          <p>Vos prestations, vos réalisations et vos coordonnées, pour recevoir des appels et des demandes de devis. C'est le bon point de départ pour la plupart des artisans, commerces et cabinets.</p>
        </div>
        <div class="feature-card glass" data-animate>
          <h3>Site e-commerce ou catalogue</h3>
          <p>Un catalogue suffit si vos clients passent en magasin. La boutique en ligne, à <?= $formules['ecommerce']['mensuel'] ?> €/mois, se justifie si vous expédiez ou si vous proposez le retrait sur place. <a href="/conseils/site-vitrine-catalogue-ecommerce" style="color: var(--primary); text-decoration: underline;">Comment choisir</a></p>
        </div>
        <div class="feature-card glass" data-animate>
          <h3>Site professionnel sur mesure</h3>
          <p>Espace client, devis calculé en ligne, planning d'équipe : je développe l'outil qui correspond à votre façon de travailler. Comme je suis à Évreux, on peut le mettre au point ensemble, chez vous. <a href="/sur-mesure" style="color: var(--primary); text-decoration: underline;">Les outils sur mesure</a></p>
        </div>
        <div class="feature-card glass" data-animate>
          <h3>Refonte et référencement</h3>
          <p>Votre site existe mais ne vous amène personne ? Je regarde d'abord sur quelles recherches il apparaît, puis je corrige ou je refais, sans perdre vos pages déjà visibles. <a href="/referencement" style="color: var(--primary); text-decoration: underline;">Le référencement en détail</a></p>
        </div>
      </div>
    </div>
  </section>

  <!-- Quartiers Évreux -->
  <section>
    <div class="container">
      <div class="zone-card glass-strong" data-animate>
        <div class="zone-content">
          <div>
            <h2 class="section-title">J'interviens dans <span class="gradient-text">tout Évreux</span></h2>
            <p style="color: var(--gray-400); font-size: 1.1rem; margin-bottom: 1.5rem;">
              Basé à Évreux, je me déplace dans tous les quartiers et les communes de l'agglomération.
            </p>

            <div class="villes-tags">
              <span class="ville-tag">Centre-ville</span>
              <span class="ville-tag">La Madeleine</span>
              <span class="ville-tag">Navarre</span>
              <span class="ville-tag">Saint-Michel</span>
              <span class="ville-tag">Nétreville</span>
              <span class="ville-tag">Clos au Duc</span>
              <span class="ville-tag">Guichainville</span>
              <span class="ville-tag">Gravigny</span>
            </div>

            <p style="color: var(--gray-500); font-size: 0.9rem; margin-top: 1rem;">
              Et aussi : Angerville-la-Campagne, Arnières-sur-Iton, Fauville, Le Vieil-Évreux, Saint-Sébastien-de-Morsent…
            </p>
          </div>

          <div class="zone-map">
            <span class="pin">📍</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Être trouvé sur Google <span class="gradient-text">à Évreux</span></h2>
        <p class="section-subtitle" data-animate>Préfecture de l'Eure et cœur de l'agglomération Évreux Portes de Normandie, Évreux concentre commerces, artisans, professions libérales et PME. Être visible localement demande un site bien construit et une fiche Google active.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Recherches locales</span>
          <h3>« Votre métier + Évreux »</h3>
          <p>Une page par prestation, des titres qui reprennent ce que tapent vos clients, et les communes que vous couvrez vraiment : Guichainville, Gravigny, Saint-Sébastien-de-Morsent, Arnières-sur-Iton…</p>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Fiche Google</span>
          <h3>La carte, avant les sites</h3>
          <p>Sur une recherche locale, Google affiche d'abord trois entreprises sur une carte. Je relie votre fiche à votre site et vous explique comment obtenir des avis régulièrement. Pas encore de fiche ? Je peux la créer en option.</p>
        </div>
        <div class="v2-tile tint w2" data-animate>
          <span class="v2-kicker">Sur place</span>
          <h3>On se rencontre à Évreux</h3>
          <p>Je suis basé à Évreux : on peut se voir dans vos locaux, sur un chantier ou autour d'un café, ou échanger en visio si vous préférez.</p>
        </div>
      </div>
      <p class="v2-note" data-animate>À lire : <a href="/conseils/referencement-local-eure-normandie" style="text-decoration: underline;">le référencement local expliqué simplement</a> · <a href="/conseils/obtenir-avis-google" style="text-decoration: underline;">comment obtenir des avis Google</a> · <a href="/conseils/prix-site-internet-artisan" style="text-decoration: underline;">prix d'un site internet d'artisan</a></p>
    </div>
  </section>

  <!-- FAQ Local -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Questions <span class="gradient-text">fréquentes</span></h2>
      </div>

      <div class="faq-grid">
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Combien coûte un site internet à Évreux ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Comptez à partir de {{vitrine}} €/mois tout compris pour un site vitrine (création, hébergement, nom de domaine, modifications), engagement {{engagement}} mois. Le site peut aussi être acheté en une fois. Le <a href="/devis">devis en ligne</a> vous donne le prix exact en 2 minutes.</p>
          </div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Agence web ou indépendant à Évreux : que choisir ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Une agence convient aux gros projets qui demandent plusieurs métiers à la fois. Pour un site d'artisan, de commerce ou de PME, un indépendant suffit le plus souvent, et on peut se voir : dans vos locaux, sur un chantier ou autour d'un café. Je connais les communes autour d'Évreux et ce que tapent les clients d'ici, et vous avez un seul interlocuteur, joignable, qui s'occupe du site après la mise en ligne.</p>
          </div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Combien de temps pour créer mon site ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>En général 3 à 4 semaines entre notre premier échange et la mise en ligne. Le délai dépend surtout du temps pour réunir vos textes et vos photos.</p>
          </div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Mon site sera-t-il visible sur Google à Évreux ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Chaque site est construit pour le référencement local : titres et pages qui reprennent « votre métier + Évreux », communes couvertes, données structurées. Personne ne peut garantir une première place, mais un site bien construit et relié à votre fiche Google part avec de bonnes bases. La création ou l'optimisation de la fiche Google est proposée en option si vous n'en avez pas.</p>
          </div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Je n'ai pas le temps d'écrire les textes, comment faire ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Avec le Site Vitrine, vous fournissez vos textes et je les relis. À partir du Site Pro, je les rédige moi-même à partir d'un échange : vous n'avez qu'à relire.</p>
          </div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>J'ai déjà un site, vous pouvez le refaire ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Oui. Je regarde d'abord ce qui fonctionne (pages vues, recherches qui vous amènent des visiteurs) pour ne pas perdre ce qui est acquis, puis je refais le site en gardant vos adresses importantes. <a href="/contact?projet=refonte">Demandez une analyse de votre site</a>.</p>
          </div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Je viens de créer mon entreprise à Évreux, y a-t-il une offre ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Oui, le <a href="/pack-creation">Pack Création</a> s'adresse aux entreprises créées depuis moins de <?= $tarifs['pack_creation']['age_max_mois'] ?> mois.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Prêt à lancer votre site <span class="gradient-text">à Évreux</span> ?</h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et immédiat : votre prix en 5 questions, sans engagement.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Autres villes -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Création de sites internet <span class="gradient-text">près d'Évreux</span></h2>
        <p class="section-subtitle" data-animate>J'interviens également dans les villes voisines de l'Eure.</p>
      </div>

      <div class="villes-tags" style="justify-content: center; max-width: 800px; margin: 0 auto;" data-animate>
        <a href="/creation-site-internet/louviers" class="ville-tag" style="text-decoration: none;">Louviers</a>
        <a href="/creation-site-internet/vernon" class="ville-tag" style="text-decoration: none;">Vernon</a>
        <a href="/creation-site-internet/bernay" class="ville-tag" style="text-decoration: none;">Bernay</a>
        <a href="/creation-site-internet/val-de-reuil" class="ville-tag" style="text-decoration: none;">Val-de-Reuil</a>
        <a href="/creation-site-internet/gisors" class="ville-tag" style="text-decoration: none;">Gisors</a>
        <a href="/creation-site-internet/pont-audemer" class="ville-tag" style="text-decoration: none;">Pont-Audemer</a>
        <a href="/creation-site-internet/les-andelys" class="ville-tag" style="text-decoration: none;">Les Andelys</a>
        <a href="/creation-site-internet/rouen" class="ville-tag" style="text-decoration: none;">Rouen</a>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
