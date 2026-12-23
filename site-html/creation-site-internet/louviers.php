<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Création site internet Louviers (27) · dès {{vitrine}} €/mois';
$pageDescription = 'Création de site internet à Louviers et dans l\'agglo Seine-Eure : vitrine, e-commerce, catalogue ou institutionnel, référencement inclus. Dès {{vitrine}} €/mois.';
$canonicalUrl = '/creation-site-internet/louviers';
$activeMenu = '';

$ogData = [
    'title' => 'Création de site internet à Louviers | Pertec',
    'description' => 'Site vitrine, e-commerce ou institutionnel pour les entreprises de Louviers et de l\'agglomération Seine-Eure. Dès {{vitrine}} €/mois.',
    'type' => 'website',
    'url' => '/creation-site-internet/louviers'
];

$schemaJson = schema_service_ville('Louviers', 'louviers');

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <div class="hero-badge glass" data-animate><span class="dot"></span>Webmaster Eure</div>
        <h1 data-animate>Création de site internet<br><span class="gradient-text">à Louviers</span></h1>
        <p data-animate>Artisans, commerces, professions libérales et PME de Louviers et de l'agglomération Seine-Eure : un site clé en main, pensé pour les recherches de vos clients, avec un interlocuteur basé à une vingtaine de minutes.</p>
        <div class="hero-buttons" data-animate>
          <a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
        <div class="hero-trust" data-animate>
          <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>À 20 min d'Évreux</div>
          <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Site en 3-4 semaines</div>
          <div class="trust-item"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Devis gratuit</div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pourquoi un site internet <span class="gradient-text">à Louviers</span> ?</h2>
        <p class="section-subtitle" data-animate>Louviers et l'agglo Seine-Eure : un bassin économique dynamique de plus de 70 000 habitants.</p>
      </div>
      <div class="features-grid">
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🏙️</div>
          <h3>Agglo Seine-Eure</h3>
          <p>Louviers, Val-de-Reuil, Pont-de-l'Arche, Le Vaudreuil : vos clients cherchent dans toute l'agglomération. Votre site doit couvrir les communes où vous intervenez vraiment.</p>
        </div>
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🤝</div>
          <h3>Des clients qui comparent</h3>
          <p>Entre Rouen et Évreux, particuliers comme entreprises consultent plusieurs sites avant d'appeler. Prestations, zone, références et devis simple font la différence.</p>
        </div>
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🏪</div>
          <h3>Commerce de centre-ville</h3>
          <p>Boutiques, restaurants et services du centre : horaires, produits et accès à jour pour capter ceux qui cherchent « près de moi ».</p>
        </div>
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🚀</div>
          <h3>Clé en main</h3>
          <p>Domaine, hébergement, création, référencement et modifications : je m'occupe de tout. Textes rédigés pour vous à partir du <?= htmlspecialchars((require dirname(__DIR__) . '/config/tarifs.php')['formule']['options']['pro']['label']) ?>.</p>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="zone-card glass-strong" data-animate>
        <div class="zone-content">
          <div>
            <h2 class="section-title">Zone <span class="gradient-text">Seine-Eure</span></h2>
            <p style="color: var(--gray-400); margin-bottom: 1.5rem;">J'accompagne les professionnels de Louviers et des communes de l'agglomération. Premier rendez-vous dans vos locaux ou en visio.</p>
            <div class="villes-tags">
              <span class="ville-tag">Louviers</span>
              <span class="ville-tag">Val-de-Reuil</span>
              <span class="ville-tag">Pont-de-l'Arche</span>
              <span class="ville-tag">Le Vaudreuil</span>
              <span class="ville-tag">Incarville</span>
              <span class="ville-tag">Acquigny</span>
              <span class="ville-tag">Alizay</span>
              <span class="ville-tag">Pinterville</span>
            </div>
          </div>
          <div class="zone-map"><span class="pin">📍</span></div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Être trouvé sur Google <span class="gradient-text">à Louviers</span></h2>
        <p class="section-subtitle" data-animate>Vos clients cherchent « votre métier + Louviers » ou « + Val-de-Reuil ». Votre site doit être la meilleure réponse.</p>
      </div>
      <div class="features-grid features-grid-4">
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📍</div>
          <h3>Une page par service</h3>
          <p>Chaque prestation importante a sa page, avec un vrai texte : c'est ce qui permet de ressortir sur plusieurs recherches à la fois, pas seulement sur le nom de l'entreprise.</p>
        </div>
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🗺️</div>
          <h3>Toute l'agglomération</h3>
          <p>Louviers, Val-de-Reuil, Pont-de-l'Arche, Incarville… On cite les communes que vous couvrez vraiment, sans fausses adresses ni pages copiées-collées.</p>
        </div>
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">⭐</div>
          <h3>Fiche Google et avis</h3>
          <p>La carte qui s'affiche au-dessus des résultats dépend surtout de votre fiche Google et de vos avis. Je relie la fiche au site et vous explique comment obtenir des avis régulièrement.</p>
        </div>
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🏭</div>
          <h3>Clients professionnels</h3>
          <p>Pour les sous-traitants et entreprises de services des zones d'activités : prestations détaillées, références, zone d'intervention et formulaire de demande précis.</p>
        </div>
      </div>
      <div class="zone-card glass-strong" style="margin-top: 2rem;" data-animate>
        <div>
          <h3 style="margin-bottom: 0.75rem;">Les recherches qui comptent à Louviers</h3>
          <p style="color: var(--gray-400); margin-bottom: 1rem;">Ce sont des recherches comme celles-ci, combinant un métier ou un type de site et une commune, que votre site doit viser :</p>
          <div class="villes-tags">
            <span class="ville-tag">création site internet Louviers</span>
            <span class="ville-tag">site vitrine Louviers</span>
            <span class="ville-tag">site e-commerce Louviers</span>
            <span class="ville-tag">référencement Louviers</span>
            <span class="ville-tag">plombier Louviers</span>
            <span class="ville-tag">restaurant Louviers</span>
            <span class="ville-tag">entreprise Val-de-Reuil</span>
          </div>
          <p style="color: var(--gray-400); margin-top: 1rem;">Pour aller plus loin : <a href="/conseils/referencement-local-eure-normandie" style="color: var(--primary-light);">le référencement local expliqué simplement</a>, <a href="/conseils/site-vitrine-catalogue-ecommerce" style="color: var(--primary-light);">site vitrine, catalogue ou e-commerce : que choisir ?</a> et <a href="/conseils/prix-site-internet-artisan" style="color: var(--primary-light);">combien coûte un site internet</a>.</p>
        </div>
      </div>
    </div>
  </section>
<?php $villeSlug = 'louviers'; require dirname(__DIR__) . '/includes/ville-details.php'; ?>

  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Votre site <span class="gradient-text">à Louviers</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et immédiat : votre prix en 5 questions, sans engagement.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header"><h2 class="section-title" data-animate>Villes <span class="gradient-text">proches</span></h2></div>
      <div class="villes-tags" style="justify-content: center; max-width: 800px; margin: 0 auto;" data-animate>
        <a href="/creation-site-internet/evreux" class="ville-tag" style="text-decoration: none;">Évreux</a>
        <a href="/creation-site-internet/val-de-reuil" class="ville-tag" style="text-decoration: none;">Val-de-Reuil</a>
        <a href="/creation-site-internet/vernon" class="ville-tag" style="text-decoration: none;">Vernon</a>
        <a href="/creation-site-internet/rouen" class="ville-tag" style="text-decoration: none;">Rouen</a>
        <a href="/creation-site-internet/bernay" class="ville-tag" style="text-decoration: none;">Bernay</a>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
