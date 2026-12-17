<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/form.php';
$extraHead = '  <link rel="preload" as="image" href="/images/portfolio/solution-securite.webp" imagesrcset="/images/portfolio/solution-securite-480.webp 480w, /images/portfolio/solution-securite-800.webp 800w, /images/portfolio/solution-securite.webp 1280w" imagesizes="(max-width: 760px) 260px, 400px">' . "\n";

// Prix lus depuis la grille tarifaire (source unique)
$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$pageTitle = 'Création site internet à Évreux et dans l\'Eure | Pertec';
$pageDescription = 'Création de sites internet à Évreux et dans l\'Eure : site clé en main dès 59 €/mois, rédaction et référencement local inclus. Spécialiste sécurité privée.';
$canonicalUrl = '/';
$activeMenu = '';
$ogData = [
    'title' => 'Création de sites internet à Évreux | Pertec',
    'description' => 'Sites clé en main pour les TPE de l\'Eure et les entreprises de sécurité privée. Dès 59 €/mois.',
    'type' => 'website',
    'url' => '/'
];
$schemaJson = schema_entreprise_json();
$extraScripts = '  <script src="' . asset('/js/configurateur.js') . '" defer></script>' . "\n";

require_once __DIR__ . '/includes/header.php';
?>

  <!-- Héros -->
  <section class="v2-hero">
    <div class="container v2-hero-grid">
      <div>
        <div class="hero-badge" data-animate><span class="dot"></span>Évreux · Eure · Normandie</div>
        <h1 data-animate>Création de sites internet à Évreux, <span class="gradient-text">pensés pour vous amener des clients.</span></h1>
        <p class="v2-lead" data-animate>Un site qui vous amène des demandes et fait une partie du travail à votre place : devis, rendez-vous, demandes bien remplies. Je le crée, je l'héberge et je m'en occupe. Dès <?= $formules['vitrine']['mensuel'] ?> €/mois tout compris, en ligne en 3 à 4 semaines.</p>
        <div class="hero-buttons" data-animate>
          <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir les réalisations</a>
        </div>
<?php if (!empty($avisClients)): ?>
        <a class="v2-proof" href="<?= GOOGLE_BUSINESS_URL ?>" target="_blank" rel="noopener" data-animate>
          <span class="v2-stars" aria-hidden="true">★★★★★</span>
          <span><strong>5/5 sur Google</strong> · <?= count($avisClients) ?> avis clients</span>
        </a>
<?php endif; ?>
      </div>

      <div class="a-bento" data-animate>
        <div class="a-tile a-shots">
          <div class="a-bar" aria-hidden="true"><i></i><i></i><i></i><span>Sites réalisés, en ligne</span></div>
          <div class="a-screens">
            <img src="/images/portfolio/solution-securite.webp"<?= portfolio_srcset('solution-securite.webp') ?> width="1280" height="800" alt="Site Solution Sécurité">
            <img src="/images/portfolio/cfssis.webp"<?= portfolio_srcset('cfssis.webp') ?> width="1280" height="800" alt="Site CFSSIS" loading="lazy">
            <img src="/images/portfolio/sts-securite.webp"<?= portfolio_srcset('sts-securite.webp') ?> width="1280" height="800" alt="Site STS Sécurité" loading="lazy">
            <img src="/images/portfolio/vigiprestance.webp"<?= portfolio_srcset('vigiprestance.webp') ?> width="1280" height="719" alt="Site Vigiprestance" loading="lazy">
          </div>
          <div class="a-toast" aria-hidden="true">
            <span class="a-toast-ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 4h16v12H5.5L4 17.5z"/><path d="M8 9h8M8 12h5"/></svg></span>
            <span><strong>Nouvelle demande de devis</strong>Exemple de notification reçue</span>
          </div>
        </div>
        <div class="a-tile a-price">
          <span class="v2-kicker">Tout compris</span>
          <span class="a-big"><?= $formules['vitrine']['mensuel'] ?> €<small>/mois</small></span>
          <span>Création, hébergement, domaine et modifications.</span>
        </div>
        <a class="a-tile a-stars" href="<?= GOOGLE_BUSINESS_URL ?>" target="_blank" rel="noopener">
          <span class="a-starrow" aria-hidden="true"><i>★</i><i>★</i><i>★</i><i>★</i><i>★</i></span>
          <span><strong>5/5 sur Google</strong></span>
        </a>
        <div class="a-tile a-ring">
          <svg width="72" height="72" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="28" fill="none" stroke="#eceae4" stroke-width="7"/><circle class="a-ring-arc" cx="32" cy="32" r="28" fill="none" stroke="#4f46e5" stroke-width="7" stroke-linecap="round" stroke-dasharray="176"/></svg>
          <span><strong class="a-mid">48 h</strong>Pour chaque modification : vous écrivez, c'est en ligne.</span>
        </div>
        <a class="a-tile a-pin" href="/referencement">
          <span class="a-pin-ico" aria-hidden="true"><span></span><svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg></span>
          <span><strong class="a-mid">Trouvé à Évreux</strong>Pages par ville et fiche Google reliée au site.</span>
        </a>
      </div>
    </div>

    <div class="v2-marquee" aria-label="Sites réalisés">
      <div class="v2-marquee-track">
<?php
$realisations = [
    ['nom' => 'CFSSIS', 'image' => 'cfssis.webp', 'url' => 'https://cfssis.fr'],
    ['nom' => 'Solution Sécurité', 'image' => 'solution-securite.webp', 'url' => 'https://solution-securite.fr'],
    ['nom' => 'STS Sécurité', 'image' => 'sts-securite.webp', 'url' => 'https://sts-securite.fr'],
    ['nom' => 'Vigiprestance', 'image' => 'vigiprestance.webp', 'url' => 'https://vigiprestance-securite.fr'],
    ['nom' => 'Manou Bolomik', 'image' => 'manoubolomik.webp', 'url' => 'https://www.manoubolomik.com'],
    ['nom' => 'Il Manque 1', 'image' => 'ilmanque1.webp', 'url' => 'https://ilmanque1.fr'],
];
// Deux fois la liste pour un défilement continu ; la seconde copie est masquée aux lecteurs d'écran
foreach ([false, true] as $copie):
    foreach ($realisations as $r):
?>
        <a href="<?= $r['url'] ?>" target="_blank" rel="noopener"<?= $copie ? ' aria-hidden="true" tabindex="-1"' : '' ?>><img src="/images/portfolio/<?= $r['image'] ?>"<?= portfolio_srcset($r['image']) ?> width="1280" height="800" loading="lazy" alt="<?= $copie ? '' : 'Site ' . htmlspecialchars($r['nom']) ?>"><span><?= htmlspecialchars($r['nom']) ?></span></a>
<?php endforeach; endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Aperçu interactif -->
  <section id="apercu" data-prix="<?= $formules['vitrine']['mensuel'] ?>" data-vitrine="Site Vitrine · dès <?= $formules['vitrine']['mensuel'] ?> €/mois" data-boutique="E-commerce · dès <?= $formules['ecommerce']['mensuel'] ?> €/mois">
    <div class="container">
      <div class="d-config" data-animate>
        <div class="d-panel">
          <span class="v2-kicker">Aperçu en direct</span>
          <h2 class="section-title" style="text-align: left;">Voyez votre projet <span class="gradient-text">avant de le commander.</span></h2>
          <p class="d-lead">Site vitrine, boutique en ligne, application métier ou refonte : choisissez, l'aperçu se construit sous vos yeux.</p>

          <label class="d-label" for="d-nom">1 · Votre entreprise</label>
          <input id="d-nom" class="d-field" type="text" maxlength="32" placeholder="Nom de votre entreprise" autocomplete="organization">

          <span class="d-label" id="d-l-projet">2 · Votre projet</span>
          <div class="d-projets" role="group" aria-labelledby="d-l-projet">
            <button type="button" class="d-choix" data-projet="vitrine" aria-pressed="true"><strong>Site vitrine</strong><span>Présenter, rassurer, être trouvé</span></button>
            <button type="button" class="d-choix" data-projet="boutique" aria-pressed="false"><strong>Boutique en ligne</strong><span>Vendre, encaisser, livrer</span></button>
            <button type="button" class="d-choix" data-projet="app" aria-pressed="false"><strong>Application métier</strong><span>Planning, espace client, outil</span></button>
            <button type="button" class="d-choix" data-projet="refonte" aria-pressed="false"><strong>Refonte</strong><span>Moderniser un site existant</span></button>
          </div>

          <span class="d-label" id="d-l-style">3 · Votre style</span>
          <div class="d-styles" role="group" aria-labelledby="d-l-style">
            <button type="button" class="d-style" data-style="clair" aria-pressed="true"><i style="background: #4f46e5;"></i>Clair</button>
            <button type="button" class="d-style" data-style="sombre" aria-pressed="false"><i style="background: #8ea2ff;"></i>Sombre</button>
            <button type="button" class="d-style" data-style="vif" aria-pressed="false"><i style="background: #ff5a36;"></i>Vif</button>
          </div>

          <p class="d-note">Un aperçu, pas un modèle : chaque projet est dessiné sur mesure. Déjà réalisés : sites vitrines, 4 sites de sécurité privée, une application web (Il Manque 1), un outil de planning.</p>
          <div class="d-offre">
            <span>Pour ce projet<strong id="d-formule">Site Vitrine · dès <?= $formules['vitrine']['mensuel'] ?> €/mois</strong></span>
            <a id="d-cta" href="/contact?projet=creation" class="btn btn-primary">En parler sous 24 h</a>
          </div>
          <p class="sr-only" aria-live="polite" id="d-annonce"></p>
        </div>

        <div class="d-browser" aria-hidden="true">
          <div class="d-browser-bar"><i></i><i></i><i></i><span id="d-adresse">votre-entreprise.fr</span><b>Aperçu en direct</b></div>
          <div class="d-preview" data-style="clair">
            <div class="d-vue" data-vue="vitrine">
              <div class="d-top"><strong class="d-nom-site">Votre entreprise</strong><span class="d-menu">Accueil · Services · Réalisations · Contact</span></div>
              <div class="d-hero">
                <span class="d-badge">Votre ville · votre métier</span>
                <h3>Votre savoir-faire, enfin visible.</h3>
                <p>Une présentation claire, vos réalisations et une demande de devis en deux clics, sur téléphone.</p>
                <span class="d-btn">Demander un devis</span>
              </div>
              <div class="d-cards"><div><strong>Services</strong><span>Une page par prestation.</span></div><div><strong>Réalisations</strong><span>Vos plus beaux projets.</span></div><div><strong>Avis</strong><span>Reliés à votre fiche Google.</span></div></div>
            </div>
            <div class="d-vue" data-vue="boutique" hidden>
              <div class="d-top"><strong class="d-nom-site">Votre entreprise</strong><span class="d-menu">Nouveautés · Catalogue <span class="d-btn d-btn-s">Panier · 2</span></span></div>
              <div class="d-banniere"><strong>La boutique, ouverte jour et nuit</strong><span>Paiement sécurisé · retrait en magasin ou livraison</span></div>
              <div class="d-produits"><div><i></i><strong>Coffret découverte</strong></div><div><i></i><strong>Carte cadeau</strong></div><div><i></i><strong>Nouveauté de saison</strong></div><div><i></i><strong>Édition limitée</strong></div><div><i></i><strong>Best-seller</strong></div><div><i></i><strong>Pack famille</strong></div></div>
            </div>
            <div class="d-vue d-app" data-vue="app" hidden>
              <div class="d-side"><strong class="d-nom-site">Votre entreprise</strong><span class="on">Planning</span><span>Équipe</span><span>Clients</span><span>Documents</span></div>
              <div class="d-main">
                <div class="d-main-top"><strong>Planning de la semaine</strong><span class="d-btn d-btn-s">Générer automatiquement</span></div>
                <div class="d-grid">
                  <span></span><em>Lun</em><em>Mar</em><em>Mer</em><em>Jeu</em><em>Ven</em>
                  <em>Équipe A</em><b class="p">Tournée</b><b></b><b class="g">Garde</b><b class="p">Tournée</b><b></b>
                  <em>Équipe B</em><b></b><b class="p">Tournée</b><b class="p">Tournée</b><b></b><b class="g">Garde</b>
                  <em>Équipe C</em><b class="g">Garde</b><b class="p">Tournée</b><b></b><b class="p">Tournée</b><b class="p">Tournée</b>
                </div>
                <span class="d-mini">Exemple d'outil métier : répartition équitable, absences, export PDF.</span>
              </div>
            </div>
            <div class="d-vue d-refonte" data-vue="refonte" hidden>
              <div><em>Avant</em><div class="d-avant"><div class="d-nom-site">Votre entreprise</div><p>Bienvenue sur notre site internet. Cliquez sur les liens ci-dessous pour découvrir nos activités.</p><i></i><small>Pas lisible sur téléphone · lent · introuvable sur Google</small></div></div>
              <div><em class="d-acc">Après</em><div class="d-apres"><strong class="d-nom-site">Votre entreprise</strong><h3>Clair, rapide, trouvé sur Google.</h3><span class="d-btn">Nous contacter</span><span class="d-jauge">Lisible sur téléphone</span><i></i><span class="d-jauge">Vitesse de chargement</span><i></i><span class="d-jauge">Pensé pour les recherches locales</span><i></i></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Le site qui travaille : automatisations concrètes, avec la démo du devis en ligne -->
  <section id="automatisations">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Votre site peut faire <span class="gradient-text">une partie du travail</span></h2>
        <p class="section-subtitle" data-animate>Un site ne sert pas qu'à être vu : il peut répondre, chiffrer et prendre des rendez-vous pendant que vous êtes sur le terrain.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile dark w2" data-animate><span class="v2-kicker">Devis en ligne</span><h3>Le devis part tout seul</h3><p>Votre client compose sa demande, voit le prix et reçoit aussitôt un devis numéroté en PDF. Vous êtes prévenu et vous le retrouvez dans votre espace.</p><p><a href="/devis" data-suivi="Démo devis : accueil" class="v2-tile-lien">Essayez le mien →</a></p></div>
        <div class="v2-tile tint w2" data-animate><span class="v2-kicker">Rendez-vous</span><h3>Réservé sans un appel</h3><p>Le client choisit un créneau libre et reçoit la confirmation. Vous gardez la main sur vos disponibilités. Compris dans le <?= htmlspecialchars($formules['complet']['label']) ?>.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Demandes</span><h3>Des demandes complètes</h3><p>Le formulaire pose les bonnes questions (type de travaux, ville, délai) : vous rappelez avec tout en main, au lieu de courir après les informations.</p></div>
      </div>
      <p class="v2-note" data-animate>Un besoin propre à votre métier (planning, suivi, espace client) ? <a href="/sur-mesure" style="text-decoration: underline;">Je développe aussi des outils métier</a>.</p>
    </div>
  </section>

  <!-- Référencement et performance -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Trouvé sur Google, <span class="gradient-text">sur la carte et par les IA</span></h2>
        <p class="section-subtitle" data-animate>Le référencement est construit dans chaque site. Et comme de plus en plus de gens posent leurs questions à ChatGPT ou lisent le résumé de Google, un site clair et précis a plus de chances d'y être repris.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w2" data-animate><span class="v2-kicker">SEO technique</span><h3>Un site que Google comprend</h3><p>Titres page par page, structure claire, données structurées, sitemap automatique, lisible par les IA.</p></div>
        <div class="v2-tile tint w2" data-animate><span class="v2-kicker">SEO local</span><h3>Trouvé dans votre ville</h3><p>Une page par service et par ville, fiche Google reliée, méthode pour obtenir des avis.</p></div>
        <div class="v2-tile dark w2" data-animate><span class="v2-kicker">Performance</span><h3>Léger par construction</h3><p>Code sur mesure, images WebP, cache et compression : pages servies en moins d'une seconde.</p></div>
      </div>
      <p class="v2-note" data-animate><a href="/referencement" style="text-decoration: underline;">Tout sur le référencement et la performance</a> · votre site existe déjà ? <a href="/contact?projet=refonte" style="text-decoration: underline;">faites-le analyser</a></p>
    </div>
  </section>

  <!-- Spécialité sécurité privée -->
  <section>
    <div class="container">
      <div class="v2-tile dark w6" style="padding: clamp(2rem, 4vw, 3.5rem);" data-animate>
        <div class="v2-split">
          <div>
            <span class="v2-kicker">Spécialité</span>
            <h2 class="section-title" style="color: #fff; text-align: left; margin-bottom: 1rem;">Le spécialiste des sites pour la <span class="gradient-text" style="background: linear-gradient(120deg, #a5b4fc, #f0abfc, #ffb199); -webkit-background-clip: text; background-clip: text;">sécurité privée</span></h2>
            <p>Sociétés de gardiennage, agences de sécurité, centres de formation SSIAP : je connais vos clients, vos obligations CNAPS et ce qui rassure un donneur d'ordre. Partout en France, à distance.</p>
            <div class="v2-logos"><span>STS Sécurité</span><span>Vigi Prestance</span><span>Solution Sécurité</span><span>CFSSIS</span></div>
            <div class="hero-buttons" style="justify-content: flex-start; margin-top: 1.75rem;">
              <a href="/secteurs/securite-privee" class="btn btn-primary" style="background: #fff; color: var(--ink);">Sites pour la sécurité privée</a>
              <a href="/conseils/faire-connaitre-entreprise-securite-privee" class="btn btn-secondary" style="background: transparent; color: #fff; border-color: rgba(255,255,255,0.35);">Le guide pour trouver des clients</a>
            </div>
          </div>
          <div class="v2-stack" style="aspect-ratio: 1 / 0.75;" aria-hidden="true">
            <div class="v2-browser b1"><div class="v2-browser-bar"><i></i><i></i><i></i><span>vigiprestance-securite.fr</span></div><img src="/images/portfolio/vigiprestance.webp"<?= portfolio_srcset('vigiprestance.webp') ?> width="1280" height="719" loading="lazy" alt=""></div>
            <div class="v2-browser b2" style="top: 30%;"><div class="v2-browser-bar"><i></i><i></i><i></i><span>sts-securite.fr</span></div><img src="/images/portfolio/sts-securite.webp"<?= portfolio_srcset('sts-securite.webp') ?> width="1280" height="800" loading="lazy" alt=""></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Pour qui -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pour les entreprises <span class="gradient-text">de l'Eure</span></h2>
        <p class="section-subtitle" data-animate>Chaque métier a ses clients et ses recherches Google. Votre site est construit pour les vôtres.</p>
      </div>
      <div class="v2-bento">
<?php foreach ([
    ['/secteurs/artisan', 'Artisans', 'Plombiers, électriciens, menuisiers : des demandes de devis complètes, une page par prestation.'],
    ['/secteurs/commerces', 'Commerces', 'Horaires à jour, produits phares, click & collect : des clients qui viennent en boutique.'],
    ['/secteurs/restaurant', 'Restaurants', 'La carte lisible sur téléphone, les horaires, la réservation et les groupes.'],
    ['/secteurs/professions-liberales', 'Professions libérales', 'Un site sobre qui rassure, vos domaines d\'intervention et la prise de rendez-vous.'],
] as [$url, $titre, $texte]): ?>
        <a href="<?= $url ?>" class="v2-tile w3" style="text-decoration: none;" data-animate>
          <h3><?= $titre ?> →</h3>
          <p><?= htmlspecialchars($texte) ?></p>
        </a>
<?php endforeach; ?>
      </div>
      <p class="v2-note" data-animate><a href="/secteurs/" style="text-decoration: underline;">Tous les secteurs</a> · <a href="/sur-mesure" style="text-decoration: underline;">Applications et outils sur mesure</a></p>
    </div>
  </section>

<?php if (!empty($avisClients)): ?>
  <!-- Avis -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ils m'ont <span class="gradient-text">confié leur site</span></h2>
      </div>
      <div class="v2-avis">
<?php foreach ($avisClients as $avis): ?>
        <figure data-animate>
          <div class="v2-stars" aria-label="Note : <?= (int) $avis['note'] ?> sur 5"><?= str_repeat('★', (int) $avis['note']) ?></div>
          <blockquote><?= htmlspecialchars($avis['texte']) ?></blockquote>
          <figcaption><strong><?= htmlspecialchars($avis['nom']) ?></strong><?= !empty($avis['entreprise']) ? ' · ' . htmlspecialchars($avis['entreprise']) : '' ?> · avis Google</figcaption>
        </figure>
<?php endforeach; ?>
      </div>
      <p class="v2-note"><a href="<?= GOOGLE_BUSINESS_URL ?>" target="_blank" rel="noopener" style="text-decoration: underline;">Voir les avis sur Google</a></p>
    </div>
  </section>
<?php endif; ?>

  <!-- Étapes -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>En ligne en <span class="gradient-text">3 à 4 semaines</span></h2>
      </div>
      <div class="v2-steps">
        <div class="v2-step" data-animate><h3>On échange</h3><p>30 minutes pour comprendre votre activité, vos clients et votre secteur.</p></div>
        <div class="v2-step" data-animate><h3>Je construis</h3><p>Textes, design, photos, référencement : je prépare tout le site.</p></div>
        <div class="v2-step" data-animate><h3>Vous validez</h3><p>Vous relisez et demandez les changements. Rien n'est publié sans votre accord.</p></div>
        <div class="v2-step" data-animate><h3>Mise en ligne</h3><p>Nom de domaine, hébergement, fiche Google reliée. Je reste votre contact.</p></div>
      </div>
    </div>
  </section>

  <!-- Prix -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Des prix <span class="gradient-text">clairs</span></h2>
        <p class="section-subtitle" data-animate>En location sans frais de création, ou à l'achat en une fois. Vous choisissez.</p>
      </div>
      <div class="v2-prices cols-4">
<?php foreach ($formules as $id => $formule): ?>
        <div class="v2-price<?= $formule['badge'] ? ' featured' : '' ?>" data-animate>
          <h3><?= htmlspecialchars($formule['label']) ?><?= $formule['badge'] ? ' · ' . htmlspecialchars($formule['badge']) : '' ?></h3>
          <div class="v2-amount"><?= $formule['mensuel'] ?> €<small>/mois</small></div>
          <p><?= htmlspecialchars($formule['description']) ?></p>
          <p class="v2-achat">ou <?= number_format($formule['achat'], 0, ',', ' ') ?> € à l'achat</p>
          <a href="/devis?f=<?= $id ?>" class="btn <?= $formule['badge'] ? 'btn-primary' : 'btn-secondary' ?>">Demander un devis</a>
        </div>
<?php endforeach; ?>
      </div>
      <a class="simu-banniere" href="/devis" data-animate>
        <span class="simu-banniere-ico" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h2M14 11h2M8 15h2M14 15h2M8 19h8"/></svg></span>
        <span><strong>Votre devis détaillé en 2 minutes</strong>Choisissez formule et options, voyez le prix en direct (location ou achat) et recevez le devis par e-mail.</span>
        <span class="simu-banniere-fleche" aria-hidden="true">→</span>
      </a>
      <a class="simu-banniere pack-banniere" href="/pack-creation" data-suivi="Pack Création : accueil" data-animate>
        <span class="simu-banniere-ico" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 14.4 7.2 16.9l.9-5.4L4.2 7.7l5.4-.8z"/><path d="M8 21h8"/></svg></span>
        <span><strong>Entreprise créée depuis moins de <?= $tarifs['pack_creation']['age_max_mois'] ?> mois ?</strong>Pack Création : logo et fiche Google offerts, rien à avancer au démarrage.</span>
        <span class="simu-banniere-fleche" aria-hidden="true">→</span>
      </a>
      <p class="v2-note">Location : engagement <?= $tarifs['formule']['engagement'] ?> mois, puis sans engagement. Achat : maintenance dès <?= $tarifs['maintenance']['mensuel'] ?> €/mois, <?= $tarifs['maintenance']['minimum'] ?> mois minimum. <?= htmlspecialchars($tarifs['config']['tva_mention']) ?> · <a href="/tarifs" style="text-decoration: underline;">Comparer les formules</a></p>
    </div>
  </section>

  <!-- Local -->
  <section>
    <div class="container">
      <div class="v2-tile tint w6" style="padding: clamp(2rem, 4vw, 3rem);" data-animate>
        <div class="v2-split">
          <div>
            <span class="v2-kicker">Basé à Évreux</span>
            <h2 class="section-title" style="text-align: left; margin-bottom: 1rem;">Un créateur de sites <span class="gradient-text">près de chez vous</span></h2>
            <p>Je me déplace dans toute l'Eure pour vous rencontrer, ou on échange en visio. Et pour la sécurité privée, j'accompagne des entreprises partout en France.</p>
          </div>
          <div>
            <div class="villes-tags">
<?php foreach (['evreux' => 'Évreux', 'vernon' => 'Vernon', 'louviers' => 'Louviers', 'val-de-reuil' => 'Val-de-Reuil', 'bernay' => 'Bernay', 'les-andelys' => 'Les Andelys', 'gisors' => 'Gisors', 'pont-audemer' => 'Pont-Audemer', 'rouen' => 'Rouen', 'le-havre' => 'Le Havre'] as $slug => $ville): ?>
              <a href="/creation-site-internet/<?= $slug ?>" class="ville-tag" style="text-decoration: none;"><?= $ville ?></a>
<?php endforeach; ?>
            </div>
            <p style="margin-top: 1rem;"><a href="/zone-intervention" style="text-decoration: underline;">Toute la zone d'intervention →</a></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Prêt à <span class="gradient-text">lancer</span> votre site ?</h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Demandez votre devis gratuit sans engagement. Je vous réponds sous 24h.</p>

        <form id="contact-form" action="/contact-handler.php" method="POST" class="form-grid" style="max-width: 600px; margin: 0 auto;">
          <?= form_hidden_fields() ?>

          <div class="form-group">
            <label for="nom">Nom <span>*</span></label>
            <input type="text" id="nom" name="nom" placeholder="Jean Dupont" required>
          </div>

          <div class="form-group">
            <label for="email">Email <span>*</span></label>
            <input type="email" id="email" name="email" placeholder="jean@exemple.fr" required>
          </div>

          <div class="form-group">
            <label for="telephone">Téléphone <span>*</span></label>
            <input type="tel" id="telephone" name="telephone" placeholder="06 12 34 56 78" required>
          </div>

          <div class="form-group">
            <label for="entreprise">Activité <span>*</span></label>
            <input type="text" id="entreprise" name="entreprise" placeholder="Plomberie, Restaurant..." required>
          </div>

          <div class="form-group full">
            <label for="message">Votre projet <span>*</span></label>
            <textarea id="message" name="message" placeholder="Décrivez brièvement votre projet..." required></textarea>
          </div>

          <div class="form-group full checkbox-group">
            <input type="checkbox" id="consent" name="consent" required>
            <label for="consent">J'accepte d'être recontacté concernant ma demande <span>*</span></label>
          </div>

          <?= form_turnstile() ?>

          <div class="form-group full">
            <button type="submit" class="btn btn-primary form-submit">Envoyer ma demande</button>
          </div>

          <div class="form-group full">
            <p class="form-trust">
              <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
              Réponse sous 24h · Devis gratuit et sans engagement
            </p>
          </div>
        </form>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
