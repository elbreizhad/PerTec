<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/form.php';
require_once __DIR__ . '/includes/assistant.php';
require_once __DIR__ . '/includes/esquisse.php';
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
$extraScripts = '  <script src="' . asset('/js/esquisse.js') . '" defer></script>' . "\n";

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

  <!-- Esquisse : le visiteur décrit son projet, Claude en tire une esquisse dessinée -->
<?php
$esquisseData = [
    'ia' => esquisse_ia_disponible(),
    'max' => ESQUISSE_DESC_MAX,
    'formules' => array_map(fn($f) => ['label' => $f['label'], 'mensuel' => $f['mensuel']], $formules),
];
?>
  <section id="esquisse">
    <script type="application/json" id="esquisse-data"><?= json_encode($esquisseData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
    <div class="container">
      <div class="e-config" data-animate>
        <form class="e-panel" id="e-form" action="/devis" method="get">
          <span class="v2-kicker">Esquisse en 10 secondes</span>
          <h2 class="section-title">Décrivez votre projet, <span class="gradient-text">voyez l'esquisse.</span></h2>
          <p class="e-lead">Racontez votre activité et ce que vous attendez de votre site, avec vos mots : une première esquisse de votre page d'accueil se dessine, avec la formule qui vous correspond.</p>

          <label class="e-label" for="e-desc">Votre projet en quelques phrases</label>
          <textarea id="e-desc" class="e-field" name="projet" maxlength="<?= ESQUISSE_DESC_MAX ?>" placeholder="Ex. : Je suis fleuriste à Vernon, j'ouvre ma boutique au printemps. Je voudrais montrer mes compositions et permettre de commander un bouquet en ligne."></textarea>
          <span class="e-compte"><span id="e-compte">0</span>/<?= ESQUISSE_DESC_MAX ?></span>
          <div class="e-exemples">Exemples :
            <button type="button" data-exemple="Je suis plombier chauffagiste à Évreux, je travaille seul depuis 2 ans. Je veux un site simple pour que les gens du coin me trouvent pour les dépannages et l'installation de chaudières.">Plombier</button>
            <button type="button" data-exemple="On ouvre une crêperie à Louviers avec mon associée. On veut montrer la carte, l'ambiance de la salle, et que les clients puissent réserver une table.">Crêperie</button>
            <button type="button" data-exemple="Je fabrique des bougies artisanales à Pacy-sur-Eure et je voudrais les vendre en ligne, avec une boutique, des coffrets cadeaux et la livraison.">Boutique en ligne</button>
            <button type="button" data-exemple="Je dirige une société de sécurité privée à Rouen. Je veux un site qui rassure les donneurs d'ordre, présente nos prestations (gardiennage, événementiel, rondes) et permette de demander un devis.">Sécurité privée</button>
          </div>
          <details class="e-plus">
            <summary>Préciser le nom et la ville (facultatif)</summary>
            <div class="e-duo">
              <input id="e-nom" class="e-field" type="text" maxlength="50" placeholder="Nom de l'entreprise" autocomplete="organization" aria-label="Nom de l'entreprise">
              <input id="e-ville" class="e-field" type="text" maxlength="40" placeholder="Ville" autocomplete="address-level2" aria-label="Ville">
            </div>
          </details>
          <button type="submit" class="btn btn-primary" id="e-go">Dessiner mon esquisse</button>
          <p class="e-statut" id="e-statut" role="status" aria-live="polite"></p>
          <p class="e-note">Une esquisse, pas un modèle : le vrai site est conçu avec vous, avec vos photos et vos textes. <?= esquisse_ia_disponible() ? 'Textes proposés par une IA, à partir de votre description.' : '' ?></p>
        </form>

        <div>
          <div class="e-cadre" id="e-cadre" data-vue="ordi">
            <div class="e-barre" aria-hidden="true"><i></i><i></i><i></i><span id="e-adresse">votre-entreprise.fr</span>
              <div class="e-vues"><button type="button" data-vue="ordi" aria-pressed="true" title="Vue ordinateur" tabindex="-1">🖥️</button><button type="button" data-vue="mobile" aria-pressed="false" title="Vue téléphone" tabindex="-1">📱</button></div>
            </div>
            <div class="e-ecran" id="e-ecran"></div>
          </div>
          <div class="e-resume" id="e-resume"></div>
        </div>
      </div>
    </div>
  </section>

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
