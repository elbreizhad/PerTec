<?php
require_once __DIR__ . '/config/site.php';
$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$ia = $tarifs['options_recurrentes']['options']['assistant'];

$faq = [
    ['Qu\'est-ce qu\'un agent IA sur un site internet ?', 'C\'est un assistant conversationnel : une fenêtre de discussion où le visiteur pose sa question avec ses mots et reçoit une réponse rédigée tout de suite. Il s\'appuie sur une intelligence artificielle (Claude, d\'Anthropic) et sur les informations de votre entreprise : prestations, zone, horaires, tarifs publiés, démarche.'],
    ['Quelle différence avec un chatbot classique ?', 'Un chatbot classique suit des menus et des réponses écrites à l\'avance : dès que la question sort du script, il bloque. Un agent IA comprend une question formulée librement, même mal orthographiée, et répond en phrases naturelles, tout en restant limité aux informations que vous lui avez données.'],
    ['Peut-il dire n\'importe quoi à mes clients ?', 'Il a pour consigne de ne répondre qu\'à partir de vos informations, de ne jamais inventer de prix, de délai ou de promesse, et de dire simplement qu\'il ne sait pas quand la réponse n\'y est pas, en renvoyant vers votre contact. Une IA peut quand même se tromper : c\'est pour ça que vous pouvez relire toutes les conversations et que je corrige ses consignes si besoin. Il précise aussi qu\'un devis ou un échange avec vous seul engage l\'entreprise.'],
    ['Est-ce qu\'il remplace mon formulaire ou mon téléphone ?', 'Non, il les complète. Il répond aux questions et oriente le visiteur vers votre formulaire de devis, votre page contact ou votre numéro. Le client finit toujours par vous parler, mais en sachant déjà ce qu\'il veut.'],
    ['Faut-il dire aux visiteurs qu\'ils parlent à une IA ?', 'Oui. Le règlement européen sur l\'intelligence artificielle impose d\'informer les personnes qu\'elles échangent avec une IA. La bulle l\'indique clairement, et l\'assistant le confirme si on le lui demande.'],
    ['Et le RGPD ?', 'Les messages sont envoyés au fournisseur de l\'IA pour générer la réponse, puis conservés 6 mois sans adresse IP pour que vous puissiez les relire. La politique de confidentialité de votre site l\'explique, et la bulle demande aux visiteurs de ne pas y écrire d\'informations personnelles : pour un projet, ils passent par votre formulaire.'],
    ['Combien ça coûte ?', 'En option, ' . $ia['mensuel'] . ' €/mois sur le Site Vitrine et le Site Pro. Il est inclus dans le Site Complet et dans l\'offre E-commerce. Le coût de l\'IA est compris : pas de facture en plus selon le nombre de conversations, des limites protègent contre les abus.'],
    ['Ai-je quelque chose à faire ?', 'Rien de technique. Je prépare ses informations à partir de votre site et d\'un échange avec vous (vos questions les plus fréquentes, ce qu\'il ne doit pas dire), je le teste, puis je le mets en ligne. Ensuite, vous me signalez simplement ce qui change dans votre activité.'],
];

$pageTitle = 'Agent IA pour site internet : réponses 24 h/24 | Pertec';
$pageDescription = 'Un assistant IA qui répond à vos visiteurs 24 h/24 à partir de vos informations et les oriente vers un devis. Option ' . $ia['mensuel'] . ' €/mois, incluse dans le Site Complet.';
$canonicalUrl = '/assistant-ia';
$activeMenu = 'assistant-ia';
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Assistant IA pour site internet',
    'alternateName' => ['Agent IA pour site web', 'Chatbot IA pour entreprise'],
    'serviceType' => 'Assistant conversationnel (intelligence artificielle) pour site internet',
    'description' => $ia['description'],
    'url' => 'https://pertec.fr/assistant-ia',
    'provider' => ['@id' => 'https://pertec.fr/#entreprise'],
    'areaServed' => [['@type' => 'AdministrativeArea', 'name' => 'Eure'], ['@type' => 'Country', 'name' => 'France']],
    'offers' => ['@type' => 'Offer', 'price' => (string) $ia['mensuel'], 'priceCurrency' => 'EUR',
        'description' => $ia['label'] . ', par mois. Inclus dans le ' . $formules['complet']['label'] . ' et l\'offre ' . $formules['ecommerce']['label'] . '.'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge" data-animate><span class="dot"></span>Assistant IA pour votre site</div>
      <h1 data-animate>Un agent IA qui répond à vos clients, <span class="gradient-text">même quand vous ne pouvez pas.</span></h1>
      <p data-animate>Le soir, le week-end, en pleine intervention : vos visiteurs ont des questions à toute heure. Un assistant IA sur votre site leur répond tout de suite, avec vos informations, et les amène jusqu'à votre demande de devis.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/contact" class="btn btn-primary" data-essayer-assistant>Essayer l'assistant</a>
        <a href="#prix" class="btn btn-secondary">Voir le prix</a>
      </div>
    </div>
  </section>

  <!-- Pourquoi -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pourquoi un assistant qui répond <span class="gradient-text">en permanence ?</span></h2>
        <p class="section-subtitle" data-animate>Parce qu'un visiteur sans réponse ne revient pas toujours : il ouvre le site d'à côté.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile dark w2" data-animate>
          <span class="v2-kicker">Disponibilité</span>
          <h3>Les questions arrivent quand vous êtes occupé</h3>
          <p>Un visiteur peut découvrir votre site le soir, le week-end ou pendant que vous êtes sur un chantier, au moment où vous ne décrochez pas. L'assistant répond à 23 h comme à 9 h, sans faire attendre jusqu'au lendemain.</p>
        </div>
        <div class="v2-tile tint w2" data-animate>
          <span class="v2-kicker">Premier contact</span>
          <h3>Plus facile qu'un appel</h3>
          <p>Taper une question est moins intimidant que téléphoner ou remplir un long formulaire, surtout pour un sujet délicat ou quand on ne sait pas encore exactement ce qu'on veut. L'assistant aide à formuler la demande.</p>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Votre temps</span>
          <h3>Moins de questions répétées</h3>
          <p>Zone couverte, délais, déroulé, documents à prévoir : l'assistant répond aux questions qui reviennent tout le temps. Les demandes qui vous arrivent sont plus claires et plus sérieuses.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Comment il amène des clients -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Comment il vous amène <span class="gradient-text">de nouveaux clients</span></h2>
        <p class="section-subtitle" data-animate>Son but n'est pas de discuter : c'est de transformer un visiteur qui hésite en demande de devis.</p>
      </div>
      <div class="v2-steps">
        <div class="v2-step" data-animate><h3>Il répond tout de suite</h3><p>Le visiteur pose sa question avec ses mots et obtient une réponse claire en quelques secondes, au lieu de chercher dans les pages.</p></div>
        <div class="v2-step" data-animate><h3>Il rassure</h3><p>Il s'appuie sur vos vraies informations : prestations, zone, agréments, façon de travailler. Rien d'inventé.</p></div>
        <div class="v2-step" data-animate><h3>Il oriente</h3><p>Dès que le projet est concret, il propose votre devis en ligne, votre formulaire ou votre numéro, avec le bon lien.</p></div>
        <div class="v2-step" data-animate><h3>Vous apprenez</h3><p>Vous relisez les conversations : ce que vos clients demandent vraiment, ce qui manque sur votre site, ce qui les fait hésiter.</p></div>
      </div>
    </div>
  </section>

  <!-- Exemples par métier -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Des exemples <span class="gradient-text">selon votre métier</span></h2>
        <p class="section-subtitle" data-animate>L'assistant est préparé pour votre activité : ce qu'il doit dire, et ce qu'il ne doit pas dire.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Sécurité privée et gardiennage</span>
          <h3>Préparer la demande de devis</h3>
          <p>Type de site à protéger, dates, horaires, agents ou maître-chien : il explique ce qu'il faut préciser et envoie vers le devis, sans annoncer de tarif à la place du dirigeant. <a href="/secteurs/societe-gardiennage">Sites pour la sécurité privée</a></p>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Détective privé</span>
          <h3>Un premier contact discret</h3>
          <p>Ce qu'un détective peut faire légalement, comment se passe un premier rendez-vous, la confidentialité : des réponses le soir, sans avoir à appeler. Les détails de l'affaire restent pour l'entretien.</p>
        </div>
        <div class="v2-tile w2" data-animate>
          <span class="v2-kicker">Artisans et services</span>
          <h3>Zone, délais, urgences</h3>
          <p>« Vous intervenez à Louviers ? », « Sous combien de temps ? » : il répond et, pour une urgence, met en avant votre numéro plutôt qu'une longue discussion.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Ce qu'il fait / ne fait pas -->
  <section>
    <div class="container">
      <div class="v2-tile w6" style="padding: clamp(2rem, 4vw, 3rem);" data-animate>
        <div class="v2-split">
          <div>
            <span class="v2-kicker">Ce qui est compris</span>
            <h2 class="section-title" style="text-align: left; margin-bottom: 1rem;">Prêt à l'emploi, <span class="gradient-text">sans rien à régler</span></h2>
            <ul class="v2-list">
              <li>Bulle de discussion aux couleurs du site, sur ordinateur et téléphone</li>
              <li>Réponses tirées de vos informations, mises à jour avec votre site</li>
              <li>Consignes adaptées à votre métier, testées avant la mise en ligne</li>
              <li>Toutes les conversations consultables, pour savoir ce que cherchent vos clients</li>
              <li>Mention IA et politique de confidentialité à jour</li>
              <li>Limites contre les abus, coût de l'IA compris dans le prix</li>
            </ul>
          </div>
          <div>
            <span class="v2-kicker">Ce qu'il ne fait pas</span>
            <h2 class="section-title" style="text-align: left; margin-bottom: 1rem;">Il ne se fait pas <span class="gradient-text">passer pour vous</span></h2>
            <ul class="v2-list">
              <li>Il dit clairement qu'il est une IA</li>
              <li>Il n'invente ni prix, ni délai, ni promesse</li>
              <li>Il ne signe rien et ne remplace pas votre devis</li>
              <li>Il ne demande pas de données personnelles : le visiteur les laisse dans votre formulaire</li>
              <li>Il reconnaît quand il ne sait pas et renvoie vers vous</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Prix -->
  <section id="prix" style="scroll-margin-top: 80px;">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Combien <span class="gradient-text">ça coûte ?</span></h2>
        <p class="section-subtitle" data-animate>Un prix fixe par mois, IA comprise : pas de surprise selon le nombre de conversations.</p>
      </div>
      <div class="v2-prices" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
        <div class="v2-price" data-animate>
          <h3>En option</h3>
          <div class="v2-amount"><?= $ia['mensuel'] ?> €<small>/mois</small></div>
          <p>Sur le <?= htmlspecialchars($formules['vitrine']['label']) ?> et le <?= htmlspecialchars($formules['pro']['label']) ?>, en location comme à l'achat.</p>
          <a href="/devis" class="btn btn-secondary">Composer mon devis</a>
        </div>
        <div class="v2-price featured" data-animate>
          <h3>Inclus dans le <?= htmlspecialchars($formules['complet']['label']) ?></h3>
          <div class="v2-amount"><?= $formules['complet']['mensuel'] ?> €<small>/mois</small></div>
          <p>Le site complet avec l'assistant IA, les pages par ville, les avis Google et la FAQ. Aussi inclus dans l'offre <?= htmlspecialchars($formules['ecommerce']['label']) ?>.</p>
          <a href="/tarifs" class="btn btn-primary">Voir les formules</a>
        </div>
      </div>
      <p class="v2-note">Sur le <?= htmlspecialchars($formules['pro']['label']) ?>, l'option porte l'abonnement à <?= $formules['pro']['mensuel'] + $ia['mensuel'] ?> €/mois : le <?= htmlspecialchars($formules['complet']['label']) ?>, qui l'inclut, revient moins cher. Prix HT, TVA non applicable.</p>
    </div>
  </section>

  <!-- Pour aller plus loin -->
  <section>
    <div class="container">
      <div class="v2-bento">
        <a href="/conseils/assistant-ia-site-internet" class="v2-tile w3" style="text-decoration: none;" data-animate><span class="v2-kicker">Guide</span><h3>Un assistant IA sur son site : utile pour trouver des clients ?</h3><p>Quand il amène vraiment des demandes, quand il ne sert à rien, et les 5 règles pour qu'il ne fasse pas fuir vos clients.</p></a>
        <a href="/conseils/site-internet-ia-ou-professionnel" class="v2-tile w3" style="text-decoration: none;" data-animate><span class="v2-kicker">Guide</span><h3>Faire son site avec l'IA ou passer par un professionnel ?</h3><p>Ce que l'IA fait bien, où elle coince, et le bon choix selon votre cas.</p></a>
        <a href="/developpeur-full-stack-ia" class="v2-tile w6" style="text-decoration: none;" data-animate><span class="v2-kicker">Au-delà de l'assistant</span><h3>Développeur full-stack IA →</h3><p>Devis préparés par l'IA, tri des demandes, premiers jets de rédaction : des outils complets, de l'écran au serveur, avec l'IA intégrée là où elle sert.</p></a>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section>
    <div class="container">
      <div class="section-header"><h2 class="section-title" data-animate>Questions <span class="gradient-text">fréquentes</span></h2></div>
      <div class="faq-list">
<?php foreach ($faq as [$q, $r]): ?>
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
        <h2 class="section-title">Un assistant IA <span class="gradient-text">sur votre site ?</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Dites-moi votre métier et les questions que vos clients posent le plus : je vous montre ce que l'assistant leur répondrait.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact" class="btn btn-primary">En parler</a>
          <a href="/devis" class="btn btn-secondary">Devis en ligne</a>
        </div>
      </div>
    </div>
  </section>

  <script>
    // « Essayer l'assistant » ouvre la bulle de ce site quand elle est en ligne ; sinon, le lien mène au contact.
    document.querySelectorAll('[data-essayer-assistant]').forEach(function (lien) {
      lien.addEventListener('click', function (e) {
        var bulle = document.querySelector('.pa-lanceur');
        if (bulle) { e.preventDefault(); bulle.click(); }
      });
    });
  </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
