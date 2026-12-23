<?php
$pageTitle = 'Site internet gîte et chambre d\'hôtes, Giverny | Pertec';
$pageDescription = 'Site internet pour gîte, chambre d\'hôtes ou location saisonnière à Giverny et en Normandie : photos, tarifs, réservation en ligne. Dès {{vitrine}} €/mois.';

$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];

$canonicalUrl = '/secteurs/gite';
$activeMenu = 'secteurs';

require_once dirname(__DIR__) . '/config/site.php';
$schemaJson = schema_service_metier('gîtes et chambres d\'hôtes', '/secteurs/gite');
require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate>
        <span class="dot"></span>
        Site pour hébergement touristique
      </div>
      <h1 data-animate>Création de site internet <span class="gradient-text">gîte et chambre d'hôtes</span></h1>
      <p data-animate>Un site qui donne envie de réserver. Photos immersives, disponibilités en temps réel, réservation directe sans commission.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pourquoi un <span class="gradient-text">site internet</span> pour votre hébergement ?</h2>
        <p class="section-subtitle" data-animate>Réduisez les commissions des plateformes et créez une relation directe avec vos clients.</p>
      </div>

      <div class="zone-card glass-strong" data-animate>
        <div class="zone-content">
          <div>
            <p style="color: var(--gray-400); margin-bottom: 1.5rem; font-size: 1.1rem;">
              <strong>Booking et Airbnb prennent des commissions</strong> qui réduisent votre marge. Votre propre site vous permet d'être trouvé directement.
            </p>
            <ul style="color: var(--gray-400); list-style: none;">
              <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Réservations directes sans commission
              </li>
              <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Photos et vidéos qui font rêver
              </li>
              <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Calendrier de disponibilités en temps réel
              </li>
              <li style="display: flex; align-items: center; gap: 0.5rem;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                SEO local : "gîte + votre région"
              </li>
            </ul>
          </div>
          <div class="zone-map">
            <img src="<?= asset('/images/secteurs/gite.svg') ?>" width="400" height="300" alt="Illustration site gîte chambre d'hôtes" style="max-width: 280px; width: 100%; height: auto;">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce que contient votre <span class="gradient-text">site d'hébergement</span></h2>
      </div>

      <div class="features-grid">
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📸</div>
          <h3>Galerie photos immersive</h3>
          <p>Photos grand format de vos chambres, espaces communs, extérieurs et environs.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📅</div>
          <h3>Calendrier disponibilités</h3>
          <p>Vos clients voient en un coup d'œil les dates disponibles.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">💳</div>
          <h3>Réservation en ligne</h3>
          <p>Formulaire de réservation avec paiement d'acompte sécurisé.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">💰</div>
          <h3>Tarifs et saisons</h3>
          <p>Grille tarifaire claire : basse saison, haute saison, week-ends...</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🗺️</div>
          <h3>À découvrir aux alentours</h3>
          <p>Activités, restaurants, sites touristiques pour donner envie de venir.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">⭐</div>
          <h3>Avis des voyageurs</h3>
          <p>Témoignages de vos anciens clients pour rassurer les nouveaux.</p>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Tous types <span class="gradient-text">d'hébergement</span></h2>
      </div>

      <div class="advantages" data-animate>
        <div class="advantage-item glass"><span>🏡</span><div><strong>Gîte rural</strong></div></div>
        <div class="advantage-item glass"><span>🛏️</span><div><strong>Chambre d'hôtes</strong></div></div>
        <div class="advantage-item glass"><span>🏠</span><div><strong>Location saisonnière</strong></div></div>
        <div class="advantage-item glass"><span>🏕️</span><div><strong>Hébergement insolite</strong></div></div>
        <div class="advantage-item glass"><span>🍷</span><div><strong>Domaine viticole</strong></div></div>
        <div class="advantage-item glass"><span>🌾</span><div><strong>Ferme d'accueil</strong></div></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Tarifs site <span class="gradient-text">gîte</span></h2>
      </div>
      <div class="features-grid home-pricing">
        <div class="feature-card glass" data-animate>
          <h3>Site Vitrine</h3>
          <p class="home-price"><?= $formules['vitrine']['mensuel'] ?> €<span style="font-size: 1rem; font-weight: 400;">/mois</span></p>
          <p>Accueil, chambres, tarifs, environs, contact.</p>
        </div>
        <div class="feature-card glass portfolio-featured" data-animate>
          <h3>Site Complet</h3>
          <p class="home-price"><?= $formules['complet']['mensuel'] ?> €<span style="font-size: 1rem; font-weight: 400;">/mois</span></p>
          <p>+ Calendrier disponibilités, réservation en ligne.</p>
        </div>
      </div>
      <p class="home-pricing-note" data-animate>Engagement {{engagement}} mois, tout inclus. <a href="/tarifs" style="color: var(--primary);">Voir tous les tarifs →</a></p>
    </div>
  </section>

  <!-- Aperçu démo -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Aperçu d'un <span class="gradient-text">site de gîte</span></h2>
        <p class="section-subtitle" data-animate>Voici à quoi pourrait ressembler votre futur site.</p>
      </div>

      <div class="demo-preview glass-strong" data-animate style="border-radius: 1rem; overflow: hidden; position: relative;">
        <div style="background: linear-gradient(135deg, #27ae60, #219a52); padding: 0.5rem; text-align: center; font-size: 0.85rem; color: white;">
          <strong>Le Clos Normand</strong> — Exemple de site gîte
        </div>
        <div style="background: #faf8f5; padding: 3rem; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center;">
          <div>
            <p style="color: #27ae60; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Gîte de charme</p>
            <h3 style="font-size: 1.75rem; color: #2d3436; margin-bottom: 1rem; font-weight: 700; font-family: 'Libre Baskerville', Georgia, serif;">Votre escapade <span style="color: #27ae60;">normande</span></h3>
            <p style="color: #636e72; margin-bottom: 1.5rem;">4 personnes, jardin clos, calendrier de disponibilités, réservation directe...</p>
            <a href="/demos/gite" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 19H5V5h7V3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z"/></svg>
              Voir la démo complète
            </a>
          </div>
          <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 1rem; background: white; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
              <div style="font-size: 1.5rem;">👥</div>
              <span style="color: #2d3436;">4 personnes · 2 chambres</span>
            </div>
            <div style="display: flex; align-items: center; gap: 1rem; background: white; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
              <div style="font-size: 1.5rem;">📅</div>
              <span style="color: #2d3436;">Calendrier disponibilités</span>
            </div>
            <div style="display: flex; align-items: center; gap: 1rem; background: white; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
              <div style="font-size: 1.5rem;">⭐</div>
              <span style="color: #2d3436;">4.9/5 sur Gîtes de France</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php require dirname(__DIR__) . '/includes/secteur-details.php'; ?>

  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Remplissez votre <span class="gradient-text">calendrier</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et immédiat : votre prix en 5 questions. Un site qui donne envie de réserver.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
