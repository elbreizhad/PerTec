<?php
$pageTitle = 'Création de site internet par secteur d\'activité | Pertec';
$pageDescription = 'Sites internet sur mesure pour artisans, commerces, restaurants, auto-écoles, thérapeutes et professionnels de Normandie. Devis gratuit.';
$canonicalUrl = '/secteurs/';
$activeMenu = 'secteurs';

$secteurs = [
    ['slug' => 'securite-privee', 'icone' => '🛡️', 'label' => 'Sécurité privée', 'desc' => 'Gardiennage, surveillance, centres de formation : ma spécialité, partout en France'],
    ['slug' => 'societe-gardiennage', 'icone' => '🏢', 'label' => 'Sociétés de gardiennage', 'desc' => 'Surveillance, rondes, chantiers : 3 sites réalisés'],
    ['slug' => 'centre-formation-securite', 'icone' => '🎓', 'label' => 'Centres de formation sécurité', 'desc' => 'SSIAP, APS, SST : catalogue, sessions, Qualiopi'],
    ['slug' => 'artisan', 'icone' => '🔨', 'label' => 'Artisans', 'desc' => 'Plombiers, électriciens, maçons, menuisiers...'],
    ['slug' => 'commerces', 'icone' => '🛍️', 'label' => 'Commerces', 'desc' => 'Boutiques, épiceries, fleuristes...'],
    ['slug' => 'restaurant', 'icone' => '🍽️', 'label' => 'Restaurants', 'desc' => 'Carte en ligne, réservations, horaires'],
    ['slug' => 'professions-liberales', 'icone' => '⚖️', 'label' => 'Professions libérales', 'desc' => 'Avocats, notaires, comptables, architectes'],
    ['slug' => 'plombier', 'icone' => '🔧', 'label' => 'Plombiers', 'desc' => 'Chauffagistes, dépannage, entretien'],
    ['slug' => 'vtc-taxi', 'icone' => '🚖', 'label' => 'VTC et taxis', 'desc' => 'Réservation en ligne, transferts gares et aéroports'],
    ['slug' => 'coiffeur', 'icone' => '✂️', 'label' => 'Coiffeurs', 'desc' => 'Salons de coiffure et barbiers'],
    ['slug' => 'therapeute', 'icone' => '🌿', 'label' => 'Thérapeutes', 'desc' => 'Sophrologues, naturopathes, praticiens bien-être'],
    ['slug' => 'gite', 'icone' => '🏡', 'label' => 'Gîtes et chambres d\'hôtes', 'desc' => 'Hébergements touristiques'],
    ['slug' => 'auto-ecole', 'icone' => '🚗', 'label' => 'Auto-écoles', 'desc' => 'Permis, formations, inscription en ligne'],
    ['slug' => 'traiteur', 'icone' => '🥂', 'label' => 'Traiteurs', 'desc' => 'Événementiel, réceptions, buffets'],
    ['slug' => 'pompes-funebres', 'icone' => '🕊️', 'label' => 'Pompes funèbres', 'desc' => 'Services funéraires'],
    ['slug' => 'eglise', 'icone' => '⛪', 'label' => 'Églises et paroisses', 'desc' => 'Horaires, sacrements, vie paroissiale'],
    ['slug' => 'agriculteur', 'icone' => '🌾', 'label' => 'Agriculteurs', 'desc' => 'Producteurs locaux, vente directe'],
    ['slug' => 'club-sportif', 'icone' => '⚽', 'label' => 'Clubs sportifs', 'desc' => 'Associations, horaires, inscriptions'],
    ['slug' => 'artiste', 'icone' => '🎤', 'label' => 'Artistes', 'desc' => 'Portfolio, galerie, agenda'],
    ['slug' => 'assistante-maternelle', 'icone' => '🧸', 'label' => 'Assistantes maternelles', 'desc' => 'Présentation, places disponibles, contact'],
];
require_once dirname(__DIR__) . '/config/site.php';
$schemaJson = schema_collection('Création de site internet par secteur d\'activité', '/secteurs/',
    array_map(fn($s) => [$s['label'], '/secteurs/' . $s['slug']], $secteurs));

require_once dirname(__DIR__) . '/includes/header.php';

?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate>
        <span class="dot"></span>
        Secteurs
      </div>
      <h1 data-animate>Création de site internet <span class="gradient-text">par secteur d'activité</span></h1>
      <p data-animate>Chaque métier a ses besoins spécifiques. Découvrez nos solutions adaptées à votre activité.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="secteurs-grid">
<?php foreach ($secteurs as $s): ?>
        <a href="/secteurs/<?= $s['slug'] ?>" class="secteur-card glass" data-animate>
          <div class="secteur-card-icon">
            <span class="feature-icon" aria-hidden="true"><?= $s['icone'] ?></span>
          </div>
          <div class="secteur-card-content">
            <h2><?= htmlspecialchars($s['label']) ?></h2>
            <p><?= htmlspecialchars($s['desc']) ?></p>
            <span class="btn-link">En savoir plus →</span>
          </div>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Votre secteur n'est pas listé ?</h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Je crée des sites pour tous types d'activités. Contactez-moi pour en discuter.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a>
          <a href="/tarifs" class="btn btn-secondary">Voir les tarifs</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
