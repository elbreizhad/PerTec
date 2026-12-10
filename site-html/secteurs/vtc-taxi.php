<?php
$pageTitle = 'Site internet VTC et taxi avec réservation en ligne | Pertec';
$pageDescription = 'Création de site internet pour chauffeur VTC ou taxi : réservation en ligne, transferts gares et aéroports, tarifs. Clients directs, sans commission. Devis gratuit.';
$canonicalUrl = '/secteurs/vtc-taxi';
$activeMenu = 'secteurs';

require_once dirname(__DIR__) . '/config/site.php';
$schemaJson = schema_service_metier('chauffeur VTC et taxi', '/secteurs/vtc-taxi');
require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate><span class="dot"></span>Site pour VTC et taxis</div>
      <h1 data-animate>Site internet pour <span class="gradient-text">chauffeur VTC et taxi</span></h1>
      <p data-animate>Vos clients réservent leur course en ligne, directement chez vous : plus de commission à reverser, et une clientèle d'habitués qui revient.</p>
      <div class="hero-buttons" data-animate style="justify-content: center;"><a href="/contact?projet=creation" class="btn btn-primary">Demander un devis gratuit</a><a href="/tarifs" class="btn btn-secondary">Voir les tarifs</a></div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>La réservation <span class="gradient-text">en une minute</span></h2>
        <p class="section-subtitle" data-animate>Le parcours que suit votre client, de Google à la confirmation de la course.</p>
      </div>
      <div class="v2-steps v2-steps-3">
        <div class="v2-step" data-animate><h3>Il vous trouve</h3><p>Sur « taxi + ville », « VTC gare » ou « transfert aéroport », avec votre fiche Google et vos avis.</p></div>
        <div class="v2-step" data-animate><h3>Il réserve</h3><p>Départ, arrivée, date, heure, passagers et bagages : un formulaire simple, pensé pour le téléphone.</p></div>
        <div class="v2-step" data-animate><h3>Vous confirmez</h3><p>Vous recevez la demande par e-mail ou SMS, vous confirmez la course et le prix. Le client a tout par écrit.</p></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce que contient <span class="gradient-text">votre site</span></h2>
      </div>
      <div class="features-grid">
        <div class="feature-card glass" data-animate><div class="feature-icon">📅</div><h3>Réservation en ligne</h3><p>Formulaire de réservation complet, accessible depuis chaque page, même le soir et le week-end.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">✈️</div><h3>Transferts gares et aéroports</h3><p>Une page par trajet fréquent avec vos forfaits : les recherches les plus rentables pour un chauffeur.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">💶</div><h3>Tarifs clairs</h3><p>Forfaits, prix indicatifs, majorations : le client sait à quoi s'attendre avant de réserver.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">🚘</div><h3>Votre véhicule</h3><p>Photos, nombre de places, équipements (siège enfant, Wi-Fi, grand coffre) : ce qui fait la différence.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">🏢</div><h3>Clientèle entreprise</h3><p>Une page pour les entreprises et les hôtels : comptes, factures mensuelles, mises à disposition.</p></div>
        <div class="feature-card glass" data-animate><div class="feature-icon">⭐</div><h3>Avis Google</h3><p>Vos avis mis en avant pour rassurer un client qui ne vous connaît pas encore.</p></div>
      </div>
    </div>
  </section>

<?php require dirname(__DIR__) . '/includes/secteur-details.php'; ?>

  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Des courses en direct, <span class="gradient-text">sans commission</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Parlons de vos trajets fréquents et de votre clientèle : je vous propose un site adapté, avec un devis gratuit.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact?projet=creation" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
