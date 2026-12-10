<?php
require_once __DIR__ . '/config/site.php';
$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$seo = $tarifs['options_recurrentes']['options']['seo'];

$pageTitle = 'Référencement naturel à Évreux et Vernon | Pertec';
$pageDescription = 'Référencement naturel (SEO) et performance dans l\'Eure : site rapide, optimisé pour Google et les recherches locales, fiche Google, suivi. Audit de site existant.';
$canonicalUrl = '/referencement';
$activeMenu = 'referencement';
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Référencement naturel (SEO) et optimisation de la performance',
    'serviceType' => 'Référencement naturel',
    'url' => 'https://pertec.fr/referencement',
    'provider' => ['@id' => 'https://pertec.fr/#entreprise'],
    'areaServed' => [['@type' => 'AdministrativeArea', 'name' => 'Eure'], ['@type' => 'Country', 'name' => 'France']],
    'offers' => ['@type' => 'Offer', 'price' => (string) $seo['mensuel'], 'priceCurrency' => 'EUR', 'description' => $seo['label'] . ' : ' . $seo['description']],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge" data-animate><span class="dot"></span>Référencement et performance</div>
      <h1 data-animate>Être trouvé sur Google, <span class="gradient-text">et charger en un éclair.</span></h1>
      <p data-animate>Référencement naturel (SEO) à Évreux, Vernon et dans toute l'Eure : un site rapide, construit pour Google et pour les recherches de vos clients, puis suivi dans le temps. Inclus dans chaque site, et possible sur un site existant.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/contact?projet=refonte" class="btn btn-primary">Faire analyser mon site</a>
        <a href="#inclus" class="btn btn-secondary">Ce qui est inclus</a>
      </div>
    </div>
  </section>

  <!-- Les trois piliers -->
  <section id="inclus">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Trois piliers, <span class="gradient-text">inclus dans chaque site</span></h2>
        <p class="section-subtitle" data-animate>Le référencement ne s'ajoute pas après coup : il se construit dès la première ligne de code.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile dark w2" data-animate>
          <span class="v2-kicker">Technique</span>
          <h3>Un site que Google comprend</h3>
          <ul class="v2-list">
            <li>Titres et descriptions rédigés page par page</li>
            <li>Structure claire : une idée par page, des intertitres</li>
            <li>Données structurées : entreprise, services, FAQ, articles</li>
            <li>Sitemap à jour tout seul, adresses propres, redirections</li>
            <li>Lisible par les assistants IA (ChatGPT, Gemini…)</li>
          </ul>
        </div>
        <div class="v2-tile tint w2" data-animate>
          <span class="v2-kicker">Local</span>
          <h3>Trouvé dans votre ville</h3>
          <ul class="v2-list">
            <li>Une page par service et par ville où vous travaillez</li>
            <li>Fiche Google Business Profile reliée au site</li>
            <li>Méthode pour obtenir des avis régulièrement</li>
            <li>Nom, ville et coordonnées identiques partout</li>
          </ul>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Performance</span>
          <h3>Rapide, surtout sur téléphone</h3>
          <ul class="v2-list">
            <li>Code écrit à la main, sans constructeur lourd</li>
            <li>Images au format WebP, chargées au bon moment</li>
            <li>Compression et mise en cache réglées sur le serveur</li>
            <li>Mise en page stable : rien ne saute au chargement</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Pourquoi la vitesse -->
  <section>
    <div class="container">
      <div class="v2-tile w6" style="padding: clamp(2rem, 4vw, 3rem);" data-animate>
        <div class="v2-split">
          <div>
            <span class="v2-kicker">Pourquoi la vitesse compte</span>
            <h2 class="section-title" style="text-align: left; margin-bottom: 1rem;">Un site lent perd des clients <span class="gradient-text">avant même d'être lu</span></h2>
            <p style="color: var(--muted); margin-bottom: 1rem;">Google mesure l'expérience réelle des visiteurs sur téléphone (les « Core Web Vitals » : temps d'affichage du contenu principal, réactivité, stabilité de la page) et en tient compte dans son classement. Et un visiteur pressé qui attend une page blanche repart chercher un concurrent.</p>
            <p style="color: var(--muted);">C'est pour ça que je n'utilise ni thème tout fait ni empilement d'extensions : chaque site est léger par construction.</p>
          </div>
          <div class="perf-jauges" aria-label="Ce qui est optimisé sur chaque site">
            <div><span>Affichage du contenu principal</span><i class="perf-barre"></i></div>
            <div><span>Réactivité aux clics</span><i class="perf-barre"></i></div>
            <div><span>Stabilité de la mise en page</span><i class="perf-barre"></i></div>
            <div><span>Poids des images</span><i class="perf-barre"></i></div>
            <p class="perf-preuve">Exemple vérifiable : les pages de pertec.fr sont servies en moins d'une seconde, compressées et mises en cache. Testez-le vous-même sur <a href="https://pagespeed.web.dev/" target="_blank" rel="noopener">PageSpeed Insights</a>.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Site existant -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Votre site existe déjà ? <span class="gradient-text">On commence par un état des lieux.</span></h2>
        <p class="section-subtitle" data-animate>Même s'il n'a pas été fait par moi.</p>
      </div>
      <div class="v2-steps">
        <div class="v2-step" data-animate><h3>Analyse</h3><p>Sur quelles recherches il apparaît déjà (Search Console), vitesse, mobile, pages manquantes, fiche Google.</p></div>
        <div class="v2-step" data-animate><h3>Plan d'action</h3><p>Ce qui rapportera le plus, par ordre de priorité, en mots simples.</p></div>
        <div class="v2-step" data-animate><h3>Corrections</h3><p>Titres, contenus, pages par ville et par service, vitesse. Ou une refonte si c'est plus rentable.</p></div>
        <div class="v2-step" data-animate><h3>Suivi</h3><p>On regarde l'évolution des recherches et des visites, et on ajuste.</p></div>
      </div>
    </div>
  </section>

  <!-- Offre -->
  <section>
    <div class="container">
      <div class="v2-prices" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
        <div class="v2-price" data-animate>
          <h3>Inclus dans chaque site</h3>
          <div class="v2-amount">0 €<small> en plus</small></div>
          <p>Technique, local et performance : tout ce qui est décrit sur cette page fait partie des formules, dès <?= $formules['vitrine']['mensuel'] ?> €/mois.</p>
          <a href="/tarifs" class="btn btn-secondary">Voir les formules</a>
        </div>
        <div class="v2-price featured" data-animate>
          <h3><?= htmlspecialchars($seo['label']) ?></h3>
          <div class="v2-amount"><?= $seo['mensuel'] ?> €<small>/mois</small></div>
          <p><?= htmlspecialchars($seo['description']) ?> Pour les métiers où la concurrence sur Google est forte.</p>
          <a href="/contact" class="btn btn-primary">En parler</a>
        </div>
      </div>
      <p class="v2-note">Personne ne peut garantir une première place sur Google : je m'engage sur le travail fait et sur un suivi transparent des résultats.</p>
    </div>
  </section>

  <!-- Guides -->
  <section>
    <div class="container">
      <div class="section-header"><h2 class="section-title" data-animate>Pour aller <span class="gradient-text">plus loin</span></h2></div>
      <div class="v2-bento">
        <a href="/conseils/referencement-local-eure-normandie" class="v2-tile w2" style="text-decoration: none;" data-animate><span class="v2-kicker">Guide</span><h3>Le référencement local expliqué simplement</h3><p>Fiche Google, pages par ville, informations cohérentes : la méthode, avec un exemple réel.</p></a>
        <a href="/conseils/obtenir-avis-google" class="v2-tile w2" style="text-decoration: none;" data-animate><span class="v2-kicker">Guide</span><h3>Obtenir des avis Google</h3><p>Le bon moment, le bon lien, et les pratiques interdites à éviter.</p></a>
        <a href="/zone-intervention" class="v2-tile w2" style="text-decoration: none;" data-animate><span class="v2-kicker">Zone</span><h3>Évreux, Vernon, Louviers, Rouen…</h3><p>Les villes où je vous accompagne, et partout en France à distance.</p></a>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section>
    <div class="container">
      <div class="section-header"><h2 class="section-title" data-animate>Questions <span class="gradient-text">fréquentes</span></h2></div>
      <div class="faq-list">
<?php foreach ([
    ['Combien de temps avant d\'être bien placé sur Google ?', 'Le plus souvent, quelques semaines pour les premières apparitions et quelques mois pour se stabiliser, selon la concurrence dans votre métier et votre ville. Une fiche Google bien remplie avec des avis peut donner des résultats plus vite dans la carte.'],
    ['Quelle différence entre référencement naturel et publicité Google ?', 'Le référencement naturel (SEO) vous fait apparaître dans les résultats classiques sans payer chaque clic ; il se construit dans la durée. La publicité (Google Ads) affiche une annonce tant que vous payez. Les deux peuvent se compléter, mais le SEO reste quand vous arrêtez de payer.'],
    ['Pouvez-vous améliorer un site fait par quelqu\'un d\'autre ?', 'Oui. Je commence par un état des lieux : recherches sur lesquelles le site apparaît, vitesse, pages manquantes, fiche Google. Selon l\'outil utilisé, on corrige l\'existant ou on repart sur une base plus légère si c\'est plus rentable.'],
    ['Pourquoi mon site WordPress ou Wix est-il lent ?', 'Souvent à cause des thèmes et extensions qui chargent beaucoup de code inutile, et d\'images trop lourdes. Une partie se corrige ; au-delà, un site écrit sur mesure reste plus léger et plus rapide.'],
    ['Le site sera-t-il visible dans les assistants IA ?', 'Les pages sont lisibles par les robots des IA, les informations clés sont balisées et un résumé dédié (llms.txt) est fourni. Ce qui compte ensuite, comme pour Google, c\'est que d\'autres sites et vos avis parlent de vous.'],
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
        <h2 class="section-title">Votre site est-il <span class="gradient-text">bien référencé ?</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Envoyez-moi son adresse : je vous dis ce qui bloque et ce qui rapporterait le plus, sous 24 h.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact?projet=refonte" class="btn btn-primary">Faire analyser mon site</a>
          <a href="/realisations" class="btn btn-secondary">Voir les réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
