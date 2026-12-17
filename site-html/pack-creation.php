<?php
/**
 * Pack Création : offre pour les entreprises récentes (moins de N mois).
 * Conditions et prestations offertes lues dans config/tarifs.php ('pack_creation').
 */
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/conseils.php';

$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$pack = $tarifs['pack_creation'];
$uniques = $tarifs['options_uniques']['options'];
$offerts = array_map(fn($k) => $uniques[$k], $pack['offerts']);
$valeur = array_sum(array_column($offerts, 'prix'));
$mois = $pack['age_max_mois'];
$vitrine = $formules['vitrine']['mensuel'];
$engagement = $tarifs['formule']['engagement'];

$pageTitle = 'Site internet pour création d\'entreprise | Pertec';
$pageDescription = 'Vous venez de créer votre entreprise ? Site clé en main dès ' . $vitrine . ' €/mois, logo et fiche Google offerts (' . $valeur . ' € de valeur), rien à avancer. Partout en France.';
$canonicalUrl = '/pack-creation';
$activeMenu = 'tarifs';

$faq = [
    ['Qui peut en profiter ?', 'Toute entreprise créée depuis moins de ' . $mois . ' mois au moment de la signature : auto-entrepreneur, artisan, commerçant, profession libérale, société. La date de création est vérifiée avec votre numéro SIRET.'],
    ['Faut-il choisir le Site Vitrine ?', 'Non. Le Pack Création s\'applique à toutes les formules, en location comme à l\'achat. Le Site Vitrine est simplement la formule la plus fréquente au démarrage.'],
    ['Je n\'ai encore ni clients ni photos, est-ce trop tôt ?', 'Non, c\'est même le bon moment : votre site et votre fiche Google commencent à être connus de Google dès maintenant, et on les complète au fur et à mesure (réalisations, avis, photos). En location, les modifications sont comprises.'],
    ['J\'ai déjà un logo, que se passe-t-il ?', 'On garde le vôtre. La fiche Google reste offerte. Les prestations offertes ne se transforment pas en remise sur l\'abonnement.'],
    ['Y a-t-il un engagement ?', 'Les mêmes conditions que les autres sites : en location, engagement de ' . $engagement . ' mois puis sans engagement, et le site vous est transféré gratuitement si vous partez.'],
];
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Offer',
            'name' => $pack['label'],
            'description' => 'Site internet clé en main pour les entreprises créées depuis moins de ' . $mois . ' mois, ' . implode(' et ', array_map(fn($o) => lcfirst($o['label']), $offerts)) . ' offerts.',
            'url' => 'https://pertec.fr/pack-creation',
            'price' => (string) $vitrine,
            'priceCurrency' => 'EUR',
            'seller' => ['@id' => 'https://pertec.fr/#entreprise'],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $faq),
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge" data-animate><span class="dot"></span><?= htmlspecialchars($pack['label']) ?> · entreprises de moins de <?= $mois ?> mois</div>
      <h1 data-animate>Vous venez de créer votre entreprise ? <span class="gradient-text">Votre site, sans rien avancer.</span></h1>
      <p data-animate>Un site clé en main dès <?= $vitrine ?> €/mois, avec <?= htmlspecialchars(implode(' et ', array_map(fn($o) => lcfirst($o['label']), $offerts))) ?> offerts. Vous vous occupez de vos premiers clients, je m'occupe de les faire venir.</p>
      <div class="hero-buttons" style="justify-content: center; margin-top: 2rem;" data-animate>
        <a href="/devis?creation=1" class="btn btn-primary" data-suivi="Pack Création : devis haut">Faire mon devis <?= htmlspecialchars($pack['label']) ?></a>
        <a href="/realisations" class="btn btn-secondary">Voir les réalisations</a>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Ce qui est <span class="gradient-text">compris</span></h2>
        <p class="section-subtitle" data-animate>Tout ce qu'il faut pour exister en ligne dès les premières semaines.</p>
      </div>
      <div class="v2-bento">
        <div class="v2-tile dark w3" data-animate><span class="v2-kicker">Votre site</span><h3>Clé en main, dès <?= $vitrine ?> €/mois</h3><p>Conception, textes, hébergement, nom de domaine, HTTPS, sauvegardes et modifications. Toutes les formules sont possibles, en location ou à l'achat.</p></div>
<?php foreach ($offerts as $o): ?>
        <div class="v2-tile tint w3" data-animate><span class="v2-kicker">Offert · <?= $o['prix'] ?> € de valeur</span><h3><?= htmlspecialchars($o['label']) ?></h3><p><?= htmlspecialchars($o['description']) ?></p></div>
<?php endforeach; ?>
        <div class="v2-tile w3" data-animate><span class="v2-kicker">Au démarrage</span><h3>0 € à avancer en location</h3><p>L'abonnement démarre à la mise en ligne : rien à payer avant. Votre trésorerie reste pour votre activité. <a href="/conseils/location-site-internet">Location ou achat ?</a></p></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pourquoi <span class="gradient-text">dès la création</span> ?</h2>
      </div>
      <div class="v2-steps">
        <div class="v2-step" data-animate><h3>Être trouvé tout de suite</h3><p>Google met du temps à connaître une nouvelle entreprise : plus le site et la fiche arrivent tôt, plus vite vous apparaissez.</p></div>
        <div class="v2-step" data-animate><h3>Faire sérieux</h3><p>Un logo et un site cohérents rassurent les premiers clients, qui ne vous connaissent pas encore.</p></div>
        <div class="v2-step" data-animate><h3>Collecter les premiers avis</h3><p>Avec une fiche Google prête, chaque client satisfait peut laisser un avis dès le premier chantier. <a href="/conseils/obtenir-avis-google">Comment les demander</a>.</p></div>
        <div class="v2-step" data-animate><h3>Rester sur votre métier</h3><p>Je m'occupe du site et de ses évolutions. Vous gardez votre temps pour lancer votre activité.</p></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="v2-tile dark w6" style="padding: clamp(2rem, 4vw, 3.5rem);" data-animate>
        <span class="v2-kicker">Sécurité privée</span>
        <h2 class="section-title" style="color: #fff; text-align: left; margin-bottom: 1rem;">Vous venez d'obtenir votre autorisation CNAPS ?</h2>
        <p>Le <?= htmlspecialchars($pack['label']) ?> s'applique aussi aux nouvelles sociétés de sécurité. Je conseille alors le <?= htmlspecialchars($formules['pro']['label']) ?> : une page par prestation, mentions CNAPS prêtes et formulaire de devis détaillé, pour rassurer vos premiers donneurs d'ordre. Je connais le secteur : 4 sites réalisés pour des sociétés de sécurité et des centres de formation. <?= lien_conseil('trouver-clients-apres-autorisation-cnaps', 'Lire : trouver ses premiers clients après l\'autorisation CNAPS') ?></p>
        <div class="hero-buttons" style="margin-top: 1.5rem; justify-content: flex-start;">
          <a href="/devis?creation=1&amp;f=pro" class="btn btn-primary" data-suivi="Pack Création : sécurité">Devis <?= htmlspecialchars($pack['label']) ?> sécurité</a>
          <a href="/secteurs/securite-privee" class="btn btn-secondary">Sites pour la sécurité privée</a>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="section-header"><h2 class="section-title" data-animate>Questions <span class="gradient-text">fréquentes</span></h2></div>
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
        <h2 class="section-title">Lancez votre entreprise <span class="gradient-text">avec un vrai site</span></h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Composez votre site en 2 minutes : le <?= htmlspecialchars($pack['label']) ?> est déjà coché, le devis arrive tout de suite par e-mail.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis?creation=1" class="btn btn-primary" data-suivi="Pack Création : devis bas">Faire mon devis</a>
          <a href="/tarifs" class="btn btn-secondary">Voir les tarifs</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
