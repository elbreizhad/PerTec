<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/form.php';
$extraHead = '  <link rel="preload" href="/images/portfolio/solution-securite.webp" as="image">' . "\n";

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

require_once __DIR__ . '/includes/header.php';
?>

  <!-- Héros -->
  <section class="v2-hero">
    <div class="container v2-hero-grid">
      <div>
        <div class="hero-badge" data-animate><span class="dot"></span>Évreux · Eure · Normandie</div>
        <h1 data-animate>Création de sites internet à Évreux, <span class="gradient-text">pensés pour vous amener des clients.</span></h1>
        <p class="v2-lead" data-animate>Je conçois, rédige, héberge et fais évoluer votre site. Vous, vous recevez les demandes. Dès <?= $formules['vitrine']['mensuel'] ?> €/mois tout compris, en ligne en 3 à 4 semaines.</p>
        <div class="hero-buttons" data-animate>
          <a href="/contact" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir les réalisations</a>
        </div>
<?php if (!empty($avisClients)): ?>
        <a class="v2-proof" href="<?= GOOGLE_BUSINESS_URL ?>" target="_blank" rel="noopener" data-animate>
          <span class="v2-stars" aria-hidden="true">★★★★★</span>
          <span><strong>5/5 sur Google</strong> · <?= count($avisClients) ?> avis clients</span>
        </a>
<?php endif; ?>
      </div>

      <div class="v2-stack" data-animate aria-hidden="true">
        <div class="v2-browser b1"><div class="v2-browser-bar"><i></i><i></i><i></i><span>cfssis.fr</span></div><img src="/images/portfolio/cfssis.webp" width="1280" height="800" alt=""></div>
        <div class="v2-browser b2"><div class="v2-browser-bar"><i></i><i></i><i></i><span>sts-securite.fr</span></div><img src="/images/portfolio/sts-securite.webp" width="1280" height="800" alt=""></div>
        <div class="v2-browser b3"><div class="v2-browser-bar"><i></i><i></i><i></i><span>solution-securite.fr</span></div><img src="/images/portfolio/solution-securite.webp" width="1280" height="800" alt=""></div>
        <div class="v2-floating"><strong>Site en ligne ✓</strong>Solution Sécurité, Cholet : site vitrine et référencement local</div>
      </div>
    </div>

    <div class="v2-marquee" aria-label="Sites réalisés">
      <div class="v2-marquee-track">
<?php
$realisations = [
    ['nom' => 'CFSSIS', 'image' => 'cfssis.webp', 'url' => 'https://cfssis.fr'],
    ['nom' => 'Solution Sécurité', 'image' => 'solution-securite.webp', 'url' => 'https://solution-securite.fr'],
    ['nom' => 'STS Sécurité', 'image' => 'sts-securite.webp', 'url' => 'https://sts-securite.fr'],
    ['nom' => 'Vigiprestance', 'image' => 'vigiprestance.webp', 'url' => 'https://vigiprestance.fr'],
    ['nom' => 'Manou Bolomik', 'image' => 'manoubolomik.webp', 'url' => 'https://www.manoubolomik.com'],
    ['nom' => 'Il Manque 1', 'image' => 'ilmanque1.webp', 'url' => 'https://ilmanque1.fr'],
];
// Deux fois la liste pour un défilement continu ; la seconde copie est masquée aux lecteurs d'écran
foreach ([false, true] as $copie):
    foreach ($realisations as $r):
?>
        <a href="<?= $r['url'] ?>" target="_blank" rel="noopener"<?= $copie ? ' aria-hidden="true" tabindex="-1"' : '' ?>><img src="/images/portfolio/<?= $r['image'] ?>" width="1280" height="800" loading="lazy" alt="<?= $copie ? '' : 'Site ' . htmlspecialchars($r['nom']) ?>"><span><?= htmlspecialchars($r['nom']) ?></span></a>
<?php endforeach; endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Ce qui est inclus -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Tout est fait pour vous. <span class="gradient-text">Rien à gérer.</span></h2>
        <p class="section-subtitle" data-animate>Un seul interlocuteur, du premier échange aux modifications des années suivantes.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile dark w3" data-animate>
          <span class="v2-kicker">Tout compris</span>
          <div class="v2-big">dès <?= $formules['vitrine']['mensuel'] ?> €<small style="font-size: 1rem; font-weight: 500;">/mois</small></div>
          <p>Création, hébergement, nom de domaine, sécurité et vos modifications. Pas de frais de création.</p>
          <ul class="v2-list">
            <li>Design sur mesure, parfait sur téléphone</li>
            <li>Textes rédigés pour vous et pour Google</li>
            <li>Modifications faites sous 48 h</li>
            <li>Le site vous appartient au bout de <?= $tarifs['formule']['engagement'] ?> mois</li>
          </ul>
          <a href="/tarifs" class="btn btn-primary">Voir les formules</a>
        </div>
        <div class="v2-tile tint w3" data-animate>
          <span class="v2-kicker">Référencement local</span>
          <h3>Être trouvé à Évreux, Vernon, Louviers…</h3>
          <p>Une page par service et par ville, votre fiche Google reliée au site, des titres pensés pour ce que tapent vos clients.</p>
          <div class="v2-tile-img"><img src="/images/conseils/referencement-local-3-piliers.webp" width="1400" height="700" loading="lazy" alt="Les trois piliers du référencement local : fiche Google, site, informations cohérentes"></div>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Rédaction</span>
          <h3>Pas une ligne à écrire</h3>
          <p>30 minutes d'échange suffisent : je rédige vos pages, vous relisez.</p>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Réactivité</span>
          <h3>Un message, c'est fait</h3>
          <p>Horaires, photos, tarifs : vous m'écrivez, la modification est en ligne sous 48 h.</p>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Fiche Google</span>
          <h3>Reliée à votre site</h3>
          <p>Votre fiche Google renvoie vers le site, et je vous explique comment obtenir des avis régulièrement.</p>
        </div>
      </div>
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
            <div class="v2-browser b1"><div class="v2-browser-bar"><i></i><i></i><i></i><span>vigiprestance.fr</span></div><img src="/images/portfolio/vigiprestance.webp" width="1280" height="719" loading="lazy" alt=""></div>
            <div class="v2-browser b2" style="top: 30%;"><div class="v2-browser-bar"><i></i><i></i><i></i><span>sts-securite.fr</span></div><img src="/images/portfolio/sts-securite.webp" width="1280" height="800" loading="lazy" alt=""></div>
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
        <p class="section-subtitle" data-animate>Pas de frais de création. Tout est compris dans l'abonnement.</p>
      </div>
      <div class="v2-prices">
<?php foreach ($formules as $id => $formule): ?>
        <div class="v2-price<?= $formule['badge'] ? ' featured' : '' ?>" data-animate>
          <h3><?= htmlspecialchars($formule['label']) ?><?= $formule['badge'] ? ' · ' . htmlspecialchars($formule['badge']) : '' ?></h3>
          <div class="v2-amount"><?= $formule['mensuel'] ?> €<small>/mois</small></div>
          <p><?= htmlspecialchars($formule['description']) ?></p>
          <a href="/contact" class="btn <?= $formule['badge'] ? 'btn-primary' : 'btn-secondary' ?>">Demander un devis</a>
        </div>
<?php endforeach; ?>
      </div>
      <p class="v2-note">Engagement <?= $tarifs['formule']['engagement'] ?> mois, puis <?= $tarifs['maintenance']['mensuel'] ?> €/mois de maintenance ou transfert du site. <?= htmlspecialchars($tarifs['config']['tva_mention']) ?> · <a href="/tarifs" style="text-decoration: underline;">Comparer les formules</a></p>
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
