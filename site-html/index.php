<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/form.php';
require_once __DIR__ . '/includes/assistant.php';
// Affiché dès le rendu serveur (et non par le script) pour que rien ne bouge au chargement
$assistantActif = assistant_disponible();
$extraHead = '  <link rel="preload" as="image" href="/images/portfolio/solution-securite.webp" imagesrcset="/images/portfolio/solution-securite-480.webp 480w, /images/portfolio/solution-securite-800.webp 800w, /images/portfolio/solution-securite.webp 1280w" imagesizes="(max-width: 760px) 260px, 400px">' . "\n";

// Prix lus depuis la grille tarifaire (source unique)
$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$pageTitle = 'Création site internet à Évreux et dans l\'Eure | Pertec';
$pageDescription = 'Création de sites internet à Évreux, dans l\'Eure et en France : clé en main dès {{vitrine}} €/mois, hébergement et référencement inclus. Spécialité : sécurité privée.';
$canonicalUrl = '/';
$activeMenu = '';
$ogData = [
    'title' => 'Création de sites internet à Évreux | Pertec',
    'description' => 'Sites clé en main pour toutes les entreprises, avec une spécialité : la sécurité privée. Dès {{vitrine}} €/mois.',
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
        <div class="hero-badge"><span class="dot"></span>Basé à Évreux · partout en France</div>
        <h1>Création de sites internet à Évreux, <span class="gradient-text">pensés pour vous amener des clients.</span></h1>
        <p class="v2-lead">Un site qui vous amène des demandes<span class="v2-lead-plus"> et fait une partie du travail à votre place : devis, rendez-vous, demandes bien remplies</span>. Je le crée, je l'héberge et je m'en occupe. Dès <?= $formules['vitrine']['mensuel'] ?> €/mois tout compris, en ligne en 3 à 4 semaines.</p>
        <div class="hero-buttons" data-animate>
          <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir les réalisations</a>
        </div>
<?php if ($assistantActif): ?>
        <button type="button" class="v2-ia-essai" data-ouvrir-assistant>
          <span class="v2-ia-essai-ico" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 10h8M8 14h5M21 12a8.5 8.5 0 0 1-12.4 7.6L3 21l1.4-5.1A8.5 8.5 0 1 1 21 12z"/></svg></span>
          <span><strong>Posez votre question à l'assistant IA</strong>Il répond tout de suite, 24 h/24. Le même peut répondre sur votre site.</span>
          <span class="v2-ia-essai-fleche" aria-hidden="true">→</span>
        </button>
<?php endif; ?>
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
        <a class="a-tile a-pin a-ps" href="/referencement#garantie">
          <span class="ps-rond" aria-hidden="true">100</span>
          <span><strong class="a-mid">100/100 garanti</strong>Sur les 4 notes de PageSpeed (Google), mobile et ordinateur.</span>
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
<?php
$apercuData = [
    'formules' => array_map(fn($f) => ['label' => $f['label'], 'mensuel' => $f['mensuel']], $formules),
    'ia' => [
        'mensuel' => $tarifs['options_recurrentes']['options']['assistant']['mensuel'],
        'inclus' => $tarifs['options_recurrentes']['options']['assistant']['inclus'],
    ],
];
?>
  <section id="apercu">
    <script type="application/json" id="apercu-data"><?= json_encode($apercuData, JSON_UNESCAPED_UNICODE) ?></script>
    <div class="container">
      <div class="d-config" data-animate>
        <div class="d-panel">
          <span class="v2-kicker">Aperçu en direct</span>
          <h2 class="section-title" style="text-align: left;">Voyez votre site <span class="gradient-text">avant de le commander.</span></h2>
          <p class="d-lead">Votre nom, votre métier, ce que le site doit faire pour vous : l'aperçu se construit sous vos yeux, et le prix suit.</p>

          <label class="d-label" for="d-nom">1 · Votre entreprise</label>
          <input id="d-nom" class="d-field" type="text" maxlength="32" placeholder="Nom de votre entreprise" autocomplete="organization">

          <span class="d-label" id="d-l-metier">2 · Votre métier</span>
          <div class="d-metiers" role="group" aria-labelledby="d-l-metier">
            <button type="button" class="d-style" data-metier="artisan" aria-pressed="true">🔧 Artisan</button>
            <button type="button" class="d-style" data-metier="commerce" aria-pressed="false">🛍️ Commerce</button>
            <button type="button" class="d-style" data-metier="restaurant" aria-pressed="false">🍽️ Restaurant</button>
            <button type="button" class="d-style" data-metier="liberal" aria-pressed="false">⚖️ Libéral, santé</button>
            <button type="button" class="d-style" data-metier="securite" aria-pressed="false">🛡️ Sécurité privée</button>
          </div>

          <span class="d-label" id="d-l-projet">3 · Votre projet</span>
          <div class="d-projets" role="group" aria-labelledby="d-l-projet">
            <button type="button" class="d-choix" data-projet="vitrine" aria-pressed="true"><strong>Site internet</strong><span>Présenter, rassurer, être trouvé</span></button>
            <button type="button" class="d-choix" data-projet="boutique" aria-pressed="false"><strong>Boutique en ligne</strong><span>Vendre, encaisser, livrer</span></button>
            <button type="button" class="d-choix" data-projet="app" aria-pressed="false"><strong>Application métier</strong><span>Planning, espace client, outil</span></button>
            <button type="button" class="d-choix" data-projet="refonte" aria-pressed="false"><strong>Refonte</strong><span>Moderniser un site existant</span></button>
          </div>

          <div class="d-bloc-fonctions">
            <span class="d-label" id="d-l-fonctions">4 · Ce que votre site fait pour vous</span>
            <div class="d-fonctions" role="group" aria-labelledby="d-l-fonctions">
              <button type="button" class="d-fonction" data-fonction="devis" aria-pressed="false"><strong>Devis en ligne</strong><span>Formulaire détaillé</span></button>
              <button type="button" class="d-fonction" data-fonction="resa" aria-pressed="false"><strong>Réservation</strong><span>Créneaux en ligne</span></button>
              <button type="button" class="d-fonction" data-fonction="avis" aria-pressed="false"><strong>Avis Google</strong><span>Affichés sur le site</span></button>
              <button type="button" class="d-fonction" data-fonction="ia" aria-pressed="false"><strong>Assistant IA <em>Nouveau</em></strong><span>Répond 24 h/24</span></button>
            </div>
          </div>

          <span class="d-label" id="d-l-style">5 · Votre style</span>
          <div class="d-styles" role="group" aria-labelledby="d-l-style">
            <button type="button" class="d-style" data-style="clair" aria-pressed="true"><i style="background: #4f46e5;"></i>Clair</button>
            <button type="button" class="d-style" data-style="sombre" aria-pressed="false"><i style="background: #8ea2ff;"></i>Sombre</button>
            <button type="button" class="d-style" data-style="vif" aria-pressed="false"><i style="background: #ff5a36;"></i>Vif</button>
          </div>

          <div class="d-offre">
            <span>Pour ce projet<strong id="d-formule"><?= htmlspecialchars($formules['vitrine']['label']) ?> · <?= $formules['vitrine']['mensuel'] ?> €/mois</strong><small id="d-detail">Domaine, hébergement et modifications compris.</small></span>
            <a id="d-cta" href="/devis?f=vitrine" class="btn btn-primary">Voir mon devis détaillé</a>
          </div>
          <p class="d-note">Un aperçu, pas un modèle : chaque site est dessiné pour vous. Prix en location, hors options ; tout le détail sur la page <a href="/tarifs">Tarifs</a>.</p>
          <p class="sr-only" aria-live="polite" id="d-annonce"></p>
        </div>

        <div class="d-browser" data-device="ordi">
          <div class="d-browser-bar" aria-hidden="true"><i></i><i></i><i></i><span id="d-adresse">votre-entreprise.fr</span>
            <div class="d-devices"><button type="button" data-device="ordi" aria-pressed="true" title="Vue ordinateur" tabindex="-1">🖥️</button><button type="button" data-device="mobile" aria-pressed="false" title="Vue téléphone" tabindex="-1">📱</button></div>
          </div>
          <div class="d-ecran" aria-hidden="true">
          <div class="d-preview" data-style="clair">
            <div class="d-vue" data-vue="vitrine">
              <div class="d-top"><strong class="d-nom-site">Votre entreprise</strong><span class="d-menu" data-m="menu">Accueil · Prestations · Réalisations · Contact</span></div>
              <div class="d-hero">
                <span class="d-badge" data-m="badge">Artisan · votre ville</span>
                <h3 data-m="titre">Votre savoir-faire, enfin visible.</h3>
                <p data-m="texte">Vos prestations, vos réalisations et une demande de devis en deux clics, sur téléphone.</p>
                <span class="d-btn" data-m="bouton">Nous contacter</span>
              </div>
              <div class="d-extras">
                <div class="d-x" data-x="devis"><strong>Votre devis en 2 minutes</strong><span class="d-champ" data-m="besoin">Votre besoin : rénovation</span><span class="d-champ">Code postal</span><span class="d-btn d-btn-s">Recevoir mon devis</span></div>
                <div class="d-x" data-x="resa"><strong data-m="resa">Prendre rendez-vous</strong><span class="d-creneaux"><b>Mar · 9:00</b><b>Mar · 14:30</b><b>Mer · 10:00</b></span><span class="d-mini">Créneaux libres en temps réel</span></div>
                <div class="d-x" data-x="avis"><strong><span class="d-g">G</span> Avis Google</strong><span class="d-skel"></span><span class="d-skel court"></span><span class="d-mini">Vos avis clients, repris de votre fiche</span></div>
              </div>
              <div class="d-cards" data-m="cartes"><div><strong>Prestations</strong><span>Une page par service.</span></div><div><strong>Réalisations</strong><span>Vos chantiers en photos.</span></div><div><strong>Zone</strong><span>Les communes que vous couvrez.</span></div></div>
            </div>
            <div class="d-vue" data-vue="boutique" hidden>
              <div class="d-top"><strong class="d-nom-site">Votre entreprise</strong><span class="d-menu">Nouveautés · Catalogue <span class="d-btn d-btn-s">Panier · 2</span></span></div>
              <div class="d-banniere"><strong>La boutique, ouverte jour et nuit</strong><span>Paiement sécurisé · retrait en magasin ou livraison</span></div>
              <div class="d-produits"><div><i></i><strong>Coffret découverte</strong></div><div><i></i><strong>Carte cadeau</strong></div><div><i></i><strong>Nouveauté de saison</strong></div><div><i></i><strong>Édition limitée</strong></div><div><i></i><strong>Best-seller</strong></div><div><i></i><strong>Pack famille</strong></div></div>
            </div>
            <div class="d-vue d-app" data-vue="app" hidden>
              <div class="d-side"><strong class="d-nom-site">Votre entreprise</strong><span class="on">Planning</span><span>Équipe</span><span>Clients</span><span>Documents</span></div>
              <div class="d-main">
                <div class="d-main-top"><strong data-m="app">Planning de la semaine</strong><span class="d-btn d-btn-s">Générer automatiquement</span></div>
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
            <div class="d-chat" hidden>
              <span class="d-chat-tag">Exemple · assistant IA</span>
              <p class="d-q" data-m="q">Vous intervenez à Louviers ?</p>
              <p class="d-r" data-m="r">Oui, Louviers fait partie de notre zone d'intervention. Voulez-vous une demande de devis ?</p>
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Ce que fait le site : être trouvé, puis travailler pour vous -->
  <section id="automatisations">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Trouvé sur Google, <span class="gradient-text">puis utile au quotidien</span></h2>
        <p class="section-subtitle" data-animate>Le référencement est construit dans chaque site. Et une fois trouvé, il répond, chiffre et prend des rendez-vous pendant que vous travaillez.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile tint w3" data-animate><span class="v2-kicker">Référencement local</span><h3>Trouvé dans votre ville</h3><p>Une page par service et par ville, fiche Google reliée, méthode pour obtenir des avis. Un site clair et précis a aussi plus de chances d'être repris par les assistants IA.</p></div>
        <div class="v2-tile w3" data-animate><span class="v2-kicker">Performance</span><h3>Rapide et lisible</h3><p>Code sur mesure, images légères, titres page par page, données structurées : un site que Google comprend et qui s'affiche vite sur téléphone.</p></div>
        <div class="v2-tile dark w3" data-animate><span class="v2-kicker">Devis en ligne</span><h3>Le devis part tout seul</h3><p>Votre client compose sa demande, voit le prix et reçoit aussitôt un devis en PDF. Vous êtes prévenu et vous le retrouvez dans votre espace.</p><p><a href="/devis" data-suivi="Démo devis : accueil" class="v2-tile-lien">Essayez le mien →</a></p></div>
        <div class="v2-tile w3" data-animate><span class="v2-kicker">Rendez-vous et demandes</span><h3>Moins de temps au téléphone</h3><p>Le client réserve un créneau libre, ou remplit un formulaire qui pose les bonnes questions : vous rappelez avec tout en main. Réservation et <a href="/assistant-ia">assistant IA 24 h/24</a> compris dans le <?= htmlspecialchars($formules['complet']['label']) ?>.</p></div>
      </div>
      <p class="v2-note" data-animate><a href="/referencement" style="text-decoration: underline;">Tout sur le référencement</a> · <a href="/sur-mesure" style="text-decoration: underline;">Outils métier sur mesure</a> · votre site existe déjà ? <a href="/contact?projet=refonte" style="text-decoration: underline;">faites-le analyser</a></p>
    </div>
  </section>

  <!-- Pour qui : tous les métiers, avec la sécurité privée comme spécialité -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Un site pensé pour <span class="gradient-text">votre métier</span></h2>
        <p class="section-subtitle" data-animate>Chaque métier a ses clients et ses recherches Google. Votre site est construit pour les vôtres, quel que soit votre secteur.</p>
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
      <p class="v2-note" data-animate><a href="/secteurs/" style="text-decoration: underline;">Tous les secteurs</a></p>

      <div class="v2-tile dark w6" style="padding: clamp(2rem, 4vw, 3.5rem); margin-top: 2.5rem;" data-animate>
        <div class="v2-split">
          <div>
            <span class="v2-kicker">Ma spécialité</span>
            <h3 class="section-title" style="color: #fff; text-align: left; margin-bottom: 1rem;">Sites pour la <span class="gradient-text" style="background: linear-gradient(120deg, #a5b4fc, #f0abfc, #ffb199); -webkit-background-clip: text; background-clip: text;">sécurité privée</span></h3>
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
          <a href="/devis?f=<?= $id ?>" class="btn <?= $formule['badge'] ? 'btn-primary' : 'btn-secondary' ?>">Demander un devis gratuit</a>
        </div>
<?php endforeach; ?>
      </div>
      <a class="simu-banniere" href="/devis" data-animate>
        <span class="simu-banniere-ico" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h2M14 11h2M8 15h2M14 15h2M8 19h8"/></svg></span>
        <span><strong>Votre devis détaillé en 2 minutes</strong>Choisissez formule et options, voyez le prix en direct (location ou achat) et recevez le devis par e-mail.</span>
        <span class="simu-banniere-fleche" aria-hidden="true">→</span>
      </a>
      <p class="v2-note">Location : engagement <?= $tarifs['formule']['engagement'] ?> mois, puis sans engagement. Achat : maintenance dès <?= $tarifs['maintenance']['mensuel'] ?> €/mois, <?= $tarifs['maintenance']['minimum'] ?> mois minimum. <?= htmlspecialchars($tarifs['config']['tva_mention']) ?> · <a href="/tarifs" style="text-decoration: underline;">Comparer les formules</a></p>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Prêt à <span class="gradient-text">lancer</span> votre site ?</h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Basé à Évreux, je me déplace dans toute l'Eure ou on échange en visio, partout en France. Je vous réponds sous 24 h.</p>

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

        <div class="villes-tags" style="justify-content: center; margin-top: 2rem;">
<?php foreach (['evreux' => 'Évreux', 'vernon' => 'Vernon', 'louviers' => 'Louviers', 'val-de-reuil' => 'Val-de-Reuil', 'bernay' => 'Bernay', 'les-andelys' => 'Les Andelys', 'gisors' => 'Gisors', 'pont-audemer' => 'Pont-Audemer', 'rouen' => 'Rouen', 'le-havre' => 'Le Havre'] as $slug => $ville): ?>
          <a href="/creation-site-internet/<?= $slug ?>" class="ville-tag" style="text-decoration: none;"><?= $ville ?></a>
<?php endforeach; ?>
        </div>
        <p style="margin-top: 1rem;"><a href="/zone-intervention" style="text-decoration: underline;">Toute la zone d'intervention →</a></p>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
