<?php
require_once __DIR__ . '/config/site.php';
$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$seo = $tarifs['options_recurrentes']['options']['seo'];
$garantie = $tarifs['garantie_pagespeed'];

$pageTitle = 'Référencement site internet Vernon, Évreux · 100/100 garanti';
$pageDescription = 'Référencement naturel (SEO) à Vernon, Évreux et dans l\'Eure : site noté 100/100 sur PageSpeed (garanti), pages locales, fiche Google, suivi. Analyse offerte.';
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
      <h1 data-animate>Référencement de site internet à Vernon et Évreux : <span class="gradient-text">être trouvé sur Google.</span></h1>
      <p data-animate>Référencement naturel (SEO) à Vernon, Évreux et dans toute l'Eure : un site noté 100/100 sur PageSpeed Insights (garanti), construit pour les recherches de vos clients, puis suivi dans le temps. Inclus dans chaque site, et possible sur un site existant.</p>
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

  <!-- Garantie 100/100 -->
  <section id="garantie" style="scroll-margin-top: 80px;">
    <div class="container">
      <div class="v2-tile w6" style="padding: clamp(2rem, 4vw, 3rem);" data-animate>
        <div class="v2-split">
          <div>
            <span class="v2-kicker"><?= htmlspecialchars($garantie['label']) ?></span>
            <h2 class="section-title" style="text-align: left; margin-bottom: 1rem;">100/100 partout sur PageSpeed, <span class="gradient-text">ou je corrige sans frais</span></h2>
            <p style="color: var(--muted); margin-bottom: 1rem;"><?= htmlspecialchars($garantie['texte']) ?></p>
            <p style="color: var(--muted); margin-bottom: 1rem;">Pourquoi c'est important : Google mesure l'expérience réelle des visiteurs sur téléphone (les « Core Web Vitals » : affichage du contenu principal, réactivité, stabilité de la page) et en tient compte dans son classement. Et un visiteur pressé qui attend une page blanche repart chercher un concurrent.</p>
            <p style="color: var(--muted);">C'est possible parce que je n'utilise ni thème tout fait ni empilement d'extensions : chaque site est écrit à la main, léger par construction.</p>
          </div>
          <div>
            <div class="ps-notes" aria-label="Les quatre notes garanties">
              <div class="ps-note"><span class="ps-rond">100</span><span>Performance</span></div>
              <div class="ps-note"><span class="ps-rond">100</span><span>Accessibilité</span></div>
              <div class="ps-note"><span class="ps-rond">100</span><span>Bonnes pratiques</span></div>
              <div class="ps-note"><span class="ps-rond">100</span><span>SEO</span></div>
            </div>
            <p class="perf-preuve">Sur mobile et sur ordinateur. pertec.fr est construit de la même façon : testez-le vous-même sur <a href="https://pagespeed.web.dev/analysis?url=https%3A%2F%2Fpertec.fr%2F" target="_blank" rel="noopener">PageSpeed Insights</a>.</p>
          </div>
        </div>
        <details class="ps-conditions">
          <summary>Conditions de la garantie</summary>
          <ul>
<?php foreach ($garantie['conditions'] as $c): ?>
            <li><?= htmlspecialchars($c) ?></li>
<?php endforeach; ?>
          </ul>
        </details>
      </div>
    </div>
  </section>

  <!-- Site existant -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Votre site existe déjà ? <span class="gradient-text">On commence par un état des lieux.</span></h2>
        <p class="section-subtitle" data-animate>Même s'il n'a pas été fait par moi. L'analyse est offerte : vous savez ce qui bloque avant de décider quoi que ce soit.</p>
      </div>
      <div class="v2-steps">
        <div class="v2-step" data-animate><h3>Analyse offerte</h3><p>Sur quelles recherches il apparaît déjà (Search Console), notes PageSpeed, mobile, pages manquantes, fiche Google.</p></div>
        <div class="v2-step" data-animate><h3>Plan d'action</h3><p>Ce qui rapportera le plus, par ordre de priorité, en mots simples.</p></div>
        <div class="v2-step" data-animate><h3>Corrections</h3><p>Titres, contenus, pages par ville et par service, vitesse. Chiffrées sur devis, ou une refonte si c'est plus rentable.</p></div>
        <div class="v2-step" data-animate><h3>Suivi</h3><p>On regarde l'évolution des recherches et des visites, et on ajuste.</p></div>
      </div>
    </div>
  </section>

  <!-- Offre -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Les offres <span class="gradient-text">référencement</span></h2>
      </div>
      <div class="v2-prices">
        <div class="v2-price" data-animate>
          <h3>Inclus dans chaque site</h3>
          <div class="v2-amount">0 €<small> en plus</small></div>
          <p>Technique, local, performance et garantie 100/100 : tout ce qui est décrit sur cette page fait partie des formules, dès <?= $formules['vitrine']['mensuel'] ?> €/mois.</p>
          <a href="/tarifs" class="btn btn-secondary">Voir les formules</a>
        </div>
        <div class="v2-price featured" data-animate>
          <h3><?= htmlspecialchars($seo['label']) ?></h3>
          <div class="v2-amount"><?= $seo['mensuel'] ?> €<small>/mois</small></div>
          <p><?= htmlspecialchars($seo['description']) ?> Pour les métiers où la concurrence sur Google est forte.</p>
          <a href="/contact" class="btn btn-primary">En parler</a>
        </div>
        <div class="v2-price" data-animate>
          <h3>Site existant</h3>
          <div class="v2-amount">Analyse<small> offerte</small></div>
          <p>Votre site a été fait ailleurs ? Je l'analyse (Google, vitesse, fiche Google), je vous dis ce qui rapporterait le plus, puis les corrections sont chiffrées sur devis.</p>
          <a href="/contact?projet=refonte" class="btn btn-secondary">Faire analyser mon site</a>
        </div>
      </div>
      <p class="v2-note">Personne ne peut garantir une première place sur Google : je m'engage sur le travail fait et sur un suivi transparent des résultats.</p>
    </div>
  </section>

  <!-- Local -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Référencement à Vernon, Évreux <span class="gradient-text">et dans l'Eure</span></h2>
        <p class="section-subtitle" data-animate>Pas une agence : un développeur indépendant basé à Évreux. Vous avez un seul interlocuteur, celui qui écrit le code de votre site et suit ses résultats.</p>
      </div>
      <div class="v2-bento">
        <a href="/creation-site-internet/vernon" class="v2-tile w2" style="text-decoration: none;" data-animate><span class="v2-kicker">Vernon</span><h3>Référencement à Vernon</h3><p>Vernon, Saint-Marcel, Giverny et la vallée de la Seine : pages locales et fiche Google.</p></a>
        <a href="/creation-site-internet/evreux" class="v2-tile w2" style="text-decoration: none;" data-animate><span class="v2-kicker">Évreux</span><h3>Référencement à Évreux</h3><p>Évreux et son agglomération, là où je suis basé : rendez-vous sur place possible.</p></a>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Louviers · Bernay</span><h3>Et dans toute l'Eure</h3><p><a href="/creation-site-internet/louviers" style="text-decoration: underline;">Louviers</a>, <a href="/creation-site-internet/bernay" style="text-decoration: underline;">Bernay</a>, <a href="/creation-site-internet/val-de-reuil" style="text-decoration: underline;">Val-de-Reuil</a>, <a href="/creation-site-internet/les-andelys" style="text-decoration: underline;">Les Andelys</a>, <a href="/creation-site-internet/gisors" style="text-decoration: underline;">Gisors</a>, <a href="/creation-site-internet/pont-audemer" style="text-decoration: underline;">Pont-Audemer</a>… et à distance partout en France.</p></div>
      </div>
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
    ['Que garantit exactement la note 100/100 ?', 'Qu\'à la mise en ligne, les pages de votre site obtiennent 100 dans les quatre notes de PageSpeed Insights (Performance, Accessibilité, Bonnes pratiques, SEO), sur mobile et sur ordinateur. Sinon je corrige sans frais. Les outils extérieurs que vous demandez d\'ajouter (carte Google interactive, vidéo YouTube, module de réservation d\'un autre prestataire, outils publicitaires) ne sont pas couverts, car ils chargent un code que je ne contrôle pas. Une bonne note ne garantit pas une première place sur Google, mais elle retire un frein.'],
    ['Faut-il une agence de référencement à Vernon ou à Évreux ?', 'Pas forcément. Pour un artisan, un commerce ou une PME locale, l\'essentiel tient en quelques points : un site rapide et bien construit, une page par service et par ville, une fiche Google complète avec des avis. Je m\'en occupe en direct, sans intermédiaire, à Vernon, Évreux et dans toute l\'Eure.'],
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
