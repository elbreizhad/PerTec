<?php
$pageTitle = 'Fabien Perrin, créateur de sites à Évreux | Pertec';
$pageDescription = 'Fabien Perrin, développeur full-stack IA à Évreux : sites clé en main pour les TPE de l\'Eure, sites pour la sécurité privée et outils sur mesure.';
$canonicalUrl = '/a-propos';
$activeMenu = 'apropos';

require_once __DIR__ . '/config/site.php';
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    '@id' => 'https://pertec.fr/a-propos#fabien-perrin',
    'name' => 'Fabien Perrin',
    'jobTitle' => 'Développeur full-stack IA, créateur de sites internet',
    'url' => 'https://pertec.fr/a-propos',
    'worksFor' => ['@id' => 'https://pertec.fr/#entreprise'],
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Évreux', 'postalCode' => '27000', 'addressCountry' => 'FR'],
    'knowsAbout' => ['Création de sites internet', 'Référencement local', 'Développement web PHP', 'Sites pour entreprises de sécurité privée', 'Applications web sur mesure', 'Développement full-stack', 'Intégration de l\'intelligence artificielle (API Claude)'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate>
        <span class="dot"></span>
        À propos
      </div>
      <h1 data-animate>Fabien Perrin, <span class="gradient-text">créateur de sites internet à Évreux</span></h1>
      <p data-animate>Créateur de sites internet passionné, basé à Évreux, au service des entrepreneurs de l'Eure.</p>
    </div>
  </section>

  <!-- Presentation -->
  <section>
    <div class="container">
      <div class="zone-card glass-strong" data-animate>
        <div class="zone-content">
          <div>
            <h2 class="section-title" style="font-size: 2rem;">Qui suis-je ?</h2>
            <p style="color: var(--gray-400); margin-bottom: 1.5rem;">
              Je suis <strong>Fabien Perrin</strong>, développeur web indépendant basé à Évreux. Je crée des <a href="/creation-site-internet/evreux" style="text-decoration: underline;">sites internet à Évreux</a> et partout en France pour les artisans, commerçants et petites entreprises.
            </p>
            <p style="color: var(--gray-400); margin-bottom: 1.5rem;">
              Après plusieurs années d'expérience dans le digital, j'ai décidé de mettre mes compétences au service des entrepreneurs locaux qui méritent une présence en ligne professionnelle sans se ruiner ni perdre du temps.
            </p>
            <p style="color: var(--gray-400);">
              Ma mission : vous permettre de vous concentrer sur votre métier pendant que je m'occupe de tout le reste. Du nom de domaine à la mise en ligne, en passant par la rédaction des textes.
            </p>
            <p style="color: var(--gray-400); margin-top: 1.5rem;">
              Au fil des projets, je me suis spécialisé dans <a href="/secteurs/securite-privee" style="color: var(--primary); text-decoration: underline;">les sites pour la sécurité privée</a> (STS Sécurité, Vigi Prestance, Solution Sécurité, CFSSIS), et je développe aussi des <a href="/sur-mesure" style="color: var(--primary); text-decoration: underline;">applications sur mesure</a> comme Il Manque 1. Développeur <a href="/developpeur-full-stack-ia" style="color: var(--primary); text-decoration: underline;">full-stack IA</a>, j'intègre l'intelligence artificielle dans les sites et les outils que je construis : l'assistant et l'esquisse de ce site en sont deux exemples.
            </p>
          </div>
          <div class="zone-map">
            <span class="pin" style="font-size: 5rem;">👨‍💻</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Pourquoi le clé en main -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pourquoi le <span class="gradient-text">clé en main</span> ?</h2>
        <p class="section-subtitle" data-animate>J'ai conçu cette formule après avoir constaté les difficultés des entrepreneurs face au web.</p>
      </div>

      <div class="features-grid">
        <div class="feature-card glass" data-animate>
          <div class="feature-icon">😫</div>
          <h3>Le problème</h3>
          <p>Beaucoup d'entrepreneurs perdent des heures à essayer de créer leur site eux-mêmes ou se retrouvent avec des devis incompréhensibles à plusieurs milliers d'euros.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">💡</div>
          <h3>La solution</h3>
          <p>Une formule tout compris à prix fixe, sans surprise. Vous me décrivez votre activité, je m'occupe de tout : technique, design, textes, mise en ligne.</p>
        </div>

        <div class="feature-card glass" data-animate>
          <div class="feature-icon">🎯</div>
          <h3>Le résultat</h3>
          <p>Un site professionnel livré en 3-4 semaines, prêt à accueillir vos clients et optimisé pour Google. Sans que vous ayez perdu une minute de votre temps.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Mes valeurs -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Mes <span class="gradient-text">valeurs</span></h2>
        <p class="section-subtitle" data-animate>Les principes qui guident mon travail au quotidien.</p>
      </div>

      <div class="values-grid">
        <div class="value-card glass" data-animate>
          <div class="icon">🤝</div>
          <h3>Proximité</h3>
          <p>Je privilégie les échanges humains. On peut discuter par visio, par téléphone et construire une vraie relation de confiance.</p>
        </div>

        <div class="value-card glass" data-animate>
          <div class="icon">💎</div>
          <h3>Transparence</h3>
          <p>Prix clairs, devis détaillés, pas de frais cachés. Vous savez exactement ce que vous payez et ce que vous obtenez.</p>
        </div>

        <div class="value-card glass" data-animate>
          <div class="icon">⚡</div>
          <h3>Réactivité</h3>
          <p>Réponse sous 24h maximum, livraison en 3-4 semaines. Je m'adapte à vos contraintes et respecte mes engagements.</p>
        </div>

        <div class="value-card glass" data-animate>
          <div class="icon">✨</div>
          <h3>Qualité</h3>
          <p>Sites modernes, rapides et optimisés. Je ne fais pas de compromis sur la qualité, chaque projet reçoit toute mon attention.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Compétences -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Mes <span class="gradient-text">compétences</span></h2>
        <p class="section-subtitle" data-animate>Les technologies et expertises que je mets à votre service.</p>
      </div>

      <div class="features-grid" data-animate>
        <div class="feature-card glass">
          <div class="feature-icon">🎨</div>
          <h3>Design & UX</h3>
          <p>Création d'interfaces modernes et intuitives, adaptées à tous les écrans.</p>
        </div>
        <div class="feature-card glass">
          <div class="feature-icon">💻</div>
          <h3>Développement Web</h3>
          <p>Sites performants en HTML, CSS, JavaScript, PHP. WordPress ou sur-mesure.</p>
        </div>
        <div class="feature-card glass">
          <div class="feature-icon">🔍</div>
          <h3>SEO & Référencement</h3>
          <p>Optimisation pour Google, Search Console, référencement local.</p>
        </div>
        <div class="feature-card glass">
          <div class="feature-icon">✍️</div>
          <h3>Rédaction Web</h3>
          <p>Textes optimisés pour le référencement et la conversion.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Travaillons <span class="gradient-text">ensemble</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Vous avez un projet ? Discutons-en ! Premier échange gratuit et sans engagement.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact" class="btn btn-primary">Prendre contact</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
