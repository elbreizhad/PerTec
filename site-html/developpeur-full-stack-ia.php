<?php
require_once __DIR__ . '/config/site.php';
$tarifs = require __DIR__ . '/config/tarifs.php';
$ia = $tarifs['options_recurrentes']['options']['assistant'];

$faq = [
    ['Qu\'est-ce qu\'un développeur full-stack IA ?', 'C\'est un développeur qui construit une application de bout en bout, l\'interface que voit l\'utilisateur comme le serveur, la base de données, les e-mails ou les PDF, et qui y intègre l\'intelligence artificielle là où elle rend service. L\'IA n\'est pas un gadget ajouté à côté : elle est branchée sur vos données et sur votre façon de travailler, avec des garde-fous.'],
    ['Quelle IA utilisez-vous ?', 'Les modèles Claude, d\'Anthropic, appelés depuis le serveur par leur API. C\'est ce qui fait fonctionner l\'assistant et l\'esquisse de site de pertec.fr. Le modèle se choisit selon la tâche, du plus rapide et économique au plus fin, et se change sans toucher au reste.'],
    ['L\'IA peut-elle se tromper ?', 'Oui, c\'est pour ça que je l\'encadre : elle travaille à partir de vos informations, avec des consignes précises (ne pas inventer de prix ni de délai, dire quand elle ne sait pas), ses réponses sont vérifiées par le code quand c\'est possible, et vous pouvez relire ce qu\'elle a produit. Pour les décisions qui engagent l\'entreprise, c\'est toujours vous qui validez.'],
    ['Combien ça coûte ?', 'L\'assistant IA pour site internet est une option à ' . $ia['mensuel'] . ' €/mois, incluse dans le Site Complet et l\'offre E-commerce, coût de l\'IA compris. Un outil sur mesure avec de l\'IA se chiffre sur devis, selon ce qu\'il doit faire : je vous donne un prix fixe avant de commencer.'],
    ['Travaillez-vous seulement autour d\'Évreux ?', 'Je suis basé à Évreux et je me déplace dans l\'Eure et les départements voisins, mais un outil web se développe très bien à distance : les échanges se font aussi par téléphone et en visio, partout en France.'],
];

$pageTitle = 'Développeur full-stack IA à Évreux | Pertec';
$pageDescription = 'Développeur full-stack IA à Évreux : sites, applications et outils métier avec IA intégrée (assistant, devis, rédaction), pour les TPE et PME.';
$canonicalUrl = '/developpeur-full-stack-ia';
$activeMenu = 'full-stack-ia';
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Développement full-stack IA',
    'alternateName' => ['Développeur full-stack IA', 'Intégration de l\'intelligence artificielle dans une application web'],
    'serviceType' => 'Développement web full-stack avec intelligence artificielle',
    'url' => 'https://pertec.fr/developpeur-full-stack-ia',
    'provider' => ['@id' => 'https://pertec.fr/#entreprise'],
    'areaServed' => [['@type' => 'AdministrativeArea', 'name' => 'Eure'], ['@type' => 'Country', 'name' => 'France']],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge" data-animate><span class="dot"></span>Full-stack IA</div>
      <h1 data-animate>Développeur full-stack IA <span class="gradient-text">à Évreux</span></h1>
      <p data-animate>Je conçois des sites, des applications web et des outils métier complets, de l'écran au serveur, et j'y intègre l'intelligence artificielle là où elle fait gagner du temps ou des clients : répondre aux visiteurs, préparer un devis, rédiger un premier jet.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/contact" class="btn btn-primary">Parler de votre projet</a>
        <a href="#en-service" class="btn btn-secondary">Voir ce qui tourne déjà</a>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Full-stack : <span class="gradient-text">tout, de bout en bout</span></h2>
        <p class="section-subtitle" data-animate>Un seul interlocuteur pour l'ensemble : pas de site d'un côté, d'outil de l'autre et d'IA rapportée par-dessus.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Interface</span><h3>Ce que voit l'utilisateur</h3><p>Pages rapides et lisibles sur téléphone, formulaires simples, parcours pensés pour vos clients ou vos équipes.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Serveur</span><h3>Ce qui travaille derrière</h3><p>Données, comptes, e-mails automatiques, devis en PDF, tâches planifiées, espace d'administration.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">IA</span><h3>Branchée sur votre métier</h3><p>Les modèles Claude d'Anthropic, appelés par API depuis le serveur, avec vos informations et des consignes précises.</p></div>
      </div>
    </div>
  </section>

  <section id="en-service">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Déjà en service <span class="gradient-text">sur pertec.fr</span></h2>
        <p class="section-subtitle" data-animate>Pas de promesse en l'air : ces outils tournent sur ce site, vous pouvez les essayer.</p>
      </div>
      <div class="v2-bento">
        <a href="/assistant-ia" class="v2-tile w3" style="text-decoration: none;" data-animate><span class="v2-kicker">IA conversationnelle</span><h3>Assistant IA 24 h/24 →</h3><p>Il répond aux visiteurs à partir des informations de l'entreprise, n'invente ni prix ni délai, et les amène jusqu'au devis. Les conversations se relisent dans l'administration.</p></a>
        <a href="/devis-detaille#esquisse" class="v2-tile w3" style="text-decoration: none;" data-animate><span class="v2-kicker">IA générative</span><h3>Esquisse de site →</h3><p>Le visiteur décrit son projet en quelques phrases ; l'IA en tire les textes d'une page d'accueil, dessinés dans un gabarit maîtrisé. L'IA ne produit que des textes courts, vérifiés par le code.</p></a>
        <a href="/devis" class="v2-tile w3" style="text-decoration: none;" data-animate><span class="v2-kicker">Application</span><h3>Devis guidé →</h3><p>Cinq questions, une formule conseillée avec son prix, et le détail envoyé par e-mail.</p></a>
        <a href="/sur-mesure" class="v2-tile w3" style="text-decoration: none;" data-animate><span class="v2-kicker">Outils métier</span><h3>Applications sur mesure →</h3><p>Il Manque 1, un planning de cabinet infirmier, des outils pour la sécurité privée : des applications web utilisées au quotidien.</p></a>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce que l'IA peut faire <span class="gradient-text">pour votre entreprise</span></h2>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Clients</span><h3>Répondre et orienter</h3><p>Un assistant qui répond le soir et le week-end, et transmet des demandes déjà complètes.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Ventes</span><h3>Préparer les devis</h3><p>Une demande décrite librement transformée en fiche claire : besoin, quantités, délai, prête à chiffrer.</p></div>
        <div class="v2-tile w2" data-animate><span class="v2-kicker">Rédaction</span><h3>Écrire le premier jet</h3><p>Réponses aux e-mails, comptes rendus, fiches produits : l'IA propose, vous relisez et validez.</p></div>
        <div class="v2-tile w3" data-animate><span class="v2-kicker">Tri</span><h3>Classer ce qui arrive</h3><p>Messages, demandes, documents : rangés par sujet et par urgence pour traiter d'abord ce qui compte.</p></div>
        <div class="v2-tile w3" data-animate><span class="v2-kicker">Garde-fous</span><h3>Une IA encadrée</h3><p>Elle travaille sur vos informations, avec des limites d'usage, des réponses contrôlées par le code et un historique consultable. Ce qui engage l'entreprise reste validé par vous.</p></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <h2 class="section-title" data-animate>Questions fréquentes <span class="gradient-text">sur le full-stack IA</span></h2>
      <div class="faq-list">
<?php foreach ($faq as [$q, $r]): ?>
        <div class="faq-item glass" data-animate>
          <button class="faq-question"><span><?= htmlspecialchars($q) ?></span><span class="faq-toggle">+</span></button>
          <div class="faq-answer"><p><?= htmlspecialchars($r) ?></p></div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Une idée d'outil avec de l'IA ? <span class="gradient-text">Parlons-en.</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Décrivez-moi ce qui vous prend du temps : je vous dis si l'IA peut vraiment aider, ce qui est faisable et à quel prix.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact" class="btn btn-primary">Me contacter</a>
          <a href="/a-propos" class="btn btn-secondary">Qui suis-je ?</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
