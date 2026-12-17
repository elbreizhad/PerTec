<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Création site internet Évreux · Dès {{vitrine}} €/mois | Pertec';
$pageDescription = 'Création de site internet à Évreux pour artisans, commerces et PME. Site clé en main dès {{vitrine}} €/mois. Devis gratuit sous 24h. Webdesigner et webmaster local dans l\'Eure.';
$canonicalUrl = '/creation-site-internet/evreux';
$activeMenu = '';

$ogData = [
    'title' => 'Création Site Internet Evreux | Pertec.fr',
    'description' => 'Votre site internet clé en main à Evreux. Artisans, commerces, restaurants : obtenez un site pro qui vous apporte des clients.',
    'type' => 'website',
    'url' => '/creation-site-internet/evreux'
];

$schemaJson = schema_service_ville('Évreux', 'evreux');

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <!-- Hero Local -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <div class="hero-badge glass" data-animate>
          <span class="dot"></span>
          Webmaster à Evreux
        </div>

        <h1 data-animate>
          Création de site internet<br>
          <span class="gradient-text">à Évreux</span>
        </h1>

        <p data-animate>
          Vous êtes artisan, commerçant ou chef d'entreprise à Evreux ?
          Webdesigner installé dans l'Eure, je crée des sites internet professionnels qui vous apportent de nouveaux clients.
          Formule clé en main : domaine, hébergement, création et rédaction inclus.
        </p>

        <div class="hero-buttons" data-animate>
          <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>

        <div class="hero-trust" data-animate>
          <div class="trust-item">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            Basé à Evreux
          </div>
          <div class="trust-item">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            Site livré en 3-4 semaines
          </div>
          <div class="trust-item">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            Devis gratuit 24h
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Pourquoi un site à Evreux -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pourquoi créer un site internet <span class="gradient-text">à Évreux</span> ?</h2>
        <p class="section-subtitle" data-animate>Evreux compte plus de 50 000 habitants et des milliers d'entreprises. Vos clients vous cherchent sur Google.</p>
      </div>

      <div class="features-grid">
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📍</div>
          <h3>Visibilité locale</h3>
          <p>Apparaissez en première page Google quand un Ebroïcien cherche vos services. "Plombier Evreux", "Restaurant Evreux"... Soyez là où on vous cherche.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🏪</div>
          <h3>Concurrence locale</h3>
          <p>Vos concurrents à Evreux ont déjà un site ? Démarquez-vous avec un design moderne et un référencement optimisé pour la ville.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">📱</div>
          <h3>Clients 24h/24</h3>
          <p>Même quand votre commerce est fermé, votre site travaille pour vous. Les Ebroïciens peuvent vous découvrir à tout moment.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🎯</div>
          <h3>Crédibilité</h3>
          <p>En 2024, ne pas avoir de site internet fait amateur. Montrez à vos clients d'Evreux que vous êtes un professionnel sérieux.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Secteurs à Evreux -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Sites internet pour tous les <span class="gradient-text">métiers à Évreux</span></h2>
        <p class="section-subtitle" data-animate>Artisans, commerçants, professions libérales : une solution adaptée à votre activité.</p>
      </div>

      <div class="advantages" data-animate>
        <div class="advantage-item glass">
          <span>🔧</span>
          <div><strong>Artisans</strong> · Plombiers, électriciens, maçons</div>
        </div>
        <div class="advantage-item glass">
          <span>🍽️</span>
          <div><strong>Restaurants</strong> · Bistrots, brasseries, traiteurs</div>
        </div>
        <div class="advantage-item glass">
          <span>🏪</span>
          <div><strong>Commerces</strong> · Boutiques, fleuristes, magasins</div>
        </div>
        <div class="advantage-item glass">
          <span>⚖️</span>
          <div><strong>Libéraux</strong> · Avocats, comptables, kinés</div>
        </div>
        <div class="advantage-item glass">
          <span>✂️</span>
          <div><strong>Beauté</strong> · Coiffeurs, esthéticiennes, spas</div>
        </div>
        <div class="advantage-item glass">
          <span>🏢</span>
          <div><strong>TPE/PME</strong> · Toutes entreprises locales</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Ce qui est inclus -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Tout inclus dans <span class="gradient-text">votre site</span></h2>
        <p class="section-subtitle" data-animate>Formule clé en main : vous n'avez rien à faire, je gère tout de A à Z.</p>
      </div>

      <div class="features-grid">
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🌐</div>
          <h3>Nom de domaine</h3>
          <p>Réservation et configuration de votre domaine .fr ou .com. Votre identité en ligne sécurisée.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🚀</div>
          <h3>Hébergement rapide</h3>
          <p>Hébergement performant avec certificat SSL, sauvegardes automatiques et maintenance incluse.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🎨</div>
          <h3>Design sur-mesure</h3>
          <p>Création d'un site moderne et responsive, adapté à votre image et optimisé pour Evreux.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">✍️</div>
          <h3>Rédaction SEO</h3>
          <p>Textes optimisés pour Google avec mots-clés locaux "Evreux", "27000", "Eure".</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Quartiers Evreux -->
  <section>
    <div class="container">
      <div class="zone-card glass-strong" data-animate>
        <div class="zone-content">
          <div>
            <h2 class="section-title">J'interviens dans <span class="gradient-text">tout Évreux</span></h2>
            <p style="color: var(--gray-400); font-size: 1.1rem; margin-bottom: 1.5rem;">
              Basé à Évreux, je connais parfaitement la ville et ses quartiers. Je travaille avec des professionnels de tous les secteurs.
            </p>

            <div class="villes-tags">
              <span class="ville-tag">Centre-ville</span>
              <span class="ville-tag">La Madeleine</span>
              <span class="ville-tag">Navarre</span>
              <span class="ville-tag">Saint-Michel</span>
              <span class="ville-tag">Nétreville</span>
              <span class="ville-tag">Clos au Duc</span>
              <span class="ville-tag">Guichainville</span>
              <span class="ville-tag">Gravigny</span>
            </div>

            <p style="color: var(--gray-500); font-size: 0.9rem; margin-top: 1rem;">
              Et aussi : Angerville-la-Campagne, Arnières-sur-Iton, Fauville, Le Vieil-Évreux...
            </p>
          </div>

          <div class="zone-map">
            <span class="pin">📍</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Être trouvé sur Google <span class="gradient-text">à Évreux</span></h2>
        <p class="section-subtitle" data-animate>Préfecture de l'Eure et cœur de l'agglomération Évreux Portes de Normandie, Évreux concentre commerces, artisans, professions libérales et PME. La concurrence en ligne y est réelle, mais encore loin de celle de Rouen ou de Paris.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Recherches locales</span>
          <h3>« Votre métier + Évreux »</h3>
          <p>Une page par prestation, des titres qui reprennent ce que tapent vos clients, et les communes que vous couvrez vraiment : Guichainville, Gravigny, Saint-Sébastien-de-Morsent, Arnières-sur-Iton…</p>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Fiche Google</span>
          <h3>La carte, avant les sites</h3>
          <p>Sur une recherche locale, Google affiche d'abord trois entreprises sur une carte. Je relie votre fiche à votre site et vous explique comment obtenir des avis régulièrement.</p>
        </div>
        <div class="v2-tile tint w2" data-animate>
          <span class="v2-kicker">Sur place</span>
          <h3>On se rencontre à Évreux</h3>
          <p>Je suis basé à Évreux : on peut se voir dans vos locaux, sur un chantier ou autour d'un café, ou échanger en visio si vous préférez.</p>
        </div>
      </div>
      <p class="v2-note" data-animate>À lire : <a href="/conseils/referencement-local-eure-normandie" style="text-decoration: underline;">le référencement local expliqué simplement</a> · <a href="/conseils/obtenir-avis-google" style="text-decoration: underline;">comment obtenir des avis Google</a> · <a href="/conseils/prix-site-internet-artisan" style="text-decoration: underline;">combien coûte un site internet</a></p>
    </div>
  </section>

  <!-- FAQ Local -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Questions <span class="gradient-text">fréquentes</span></h2>
      </div>

      <div class="faq-grid">
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Combien coûte un site internet à Evreux ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Le prix dépend de vos besoins. Comptez à partir de {{vitrine}} €/mois tout compris pour un site vitrine professionnel. Je vous établis un devis gratuit et sans engagement sous 24h.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Pourquoi choisir un webmaster local à Evreux ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Un webmaster local connaît le marché ebroïcien, vos concurrents et les attentes de vos clients. Je peux vous rencontrer facilement et adapter ma stratégie à votre zone de chalandise.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Combien de temps pour créer mon site ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>En moyenne 3 à 4 semaines entre notre premier échange et la mise en ligne. Je m'adapte à vos urgences si besoin.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Mon site sera-t-il visible sur Google à Evreux ?</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
          </button>
          <div class="faq-answer">
            <p>Oui ! Chaque site est optimisé pour le référencement local. J'intègre les mots-clés "Evreux", "27000", "Eure" et je configure votre fiche Google Business Profile.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Prêt à lancer votre site <span class="gradient-text">à Évreux</span> ?</h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Demandez votre devis gratuit. Réponse sous 24h, sans engagement.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Autres villes -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Création de sites internet <span class="gradient-text">près d'Évreux</span></h2>
        <p class="section-subtitle" data-animate>J'interviens également dans les villes voisines de l'Eure.</p>
      </div>

      <div class="villes-tags" style="justify-content: center; max-width: 800px; margin: 0 auto;" data-animate>
        <a href="/creation-site-internet/louviers" class="ville-tag" style="text-decoration: none;">Louviers</a>
        <a href="/creation-site-internet/vernon" class="ville-tag" style="text-decoration: none;">Vernon</a>
        <a href="/creation-site-internet/bernay" class="ville-tag" style="text-decoration: none;">Bernay</a>
        <a href="/creation-site-internet/val-de-reuil" class="ville-tag" style="text-decoration: none;">Val-de-Reuil</a>
        <a href="/creation-site-internet/gisors" class="ville-tag" style="text-decoration: none;">Gisors</a>
        <a href="/creation-site-internet/pont-audemer" class="ville-tag" style="text-decoration: none;">Pont-Audemer</a>
        <a href="/creation-site-internet/les-andelys" class="ville-tag" style="text-decoration: none;">Les Andelys</a>
        <a href="/creation-site-internet/rouen" class="ville-tag" style="text-decoration: none;">Rouen</a>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
