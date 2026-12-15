<?php
/**
 * Pertec - Simulateur de prix
 * Tous les montants sont lus dans config/tarifs.php (source unique) et passés au script en JSON.
 */
require_once __DIR__ . '/config/site.php';

$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$maintenance = $tarifs['maintenance'];

$opts = fn(array $liste, array $champs) => array_map(
    fn($o) => array_filter([
        'label' => $o['label'],
        'd' => $o['description'],
        'm' => in_array('m', $champs, true) ? $o['mensuel'] : null,
        'a' => in_array('a', $champs, true) ? $o['achat'] : null,
        'p' => in_array('p', $champs, true) ? $o['prix'] : null,
    ], fn($v) => $v !== null),
    $liste
);

$simulation = [
    'engagement' => $tarifs['formule']['engagement'],
    'acompte' => $tarifs['achat']['acompte'],
    'maintMin' => $maintenance['minimum'],
    'heure' => $maintenance['heure'],
    'sansHeb' => $maintenance['sans_hebergement'],
    'maint' => array_map(fn($n) => [
        'label' => $n['label'], 'd' => $n['description'], 'dP' => $n['description_sans_hebergement'],
        'm' => $n['mensuel'], 'mE' => $n['ecommerce'],
    ], $maintenance['niveaux']),
    'formules' => array_map(fn($f) => array_filter([
        'label' => $f['label'], 'd' => $f['description'], 'm' => $f['mensuel'], 'a' => $f['achat'], 'badge' => $f['badge'],
    ], fn($v) => $v !== null), $formules),
    'montee' => array_map(fn($g) => [
        'vers' => $g['vers'], 'opts' => $opts($g['options'], ['m', 'a']),
    ], $tarifs['options_montee']['groupes']),
    'plus' => $opts($tarifs['options_plus']['options'], ['m', 'a']),
    'rec' => $opts($tarifs['options_recurrentes']['options'], ['m']),
    'uni' => $opts($tarifs['options_uniques']['options'], ['p']),
];

$pageTitle = 'Simulateur de prix de site internet, location ou achat | Pertec';
$pageDescription = 'Calculez le prix de votre site internet en 1 minute : formule, options, location dès ' . $formules['vitrine']['mensuel'] . ' €/mois ou achat, avec le coût comparé sur 3 ans.';
$canonicalUrl = '/simulateur';
$activeMenu = 'simulateur';
$extraHead = '  <link rel="stylesheet" href="' . asset('/css/simulateur.css') . '">' . "\n";

require_once __DIR__ . '/includes/header.php';
?>

  <section class="page-header simu-entete">
    <div class="container">
      <h1>Combien coûtera <span class="gradient-text">votre site</span> ?</h1>
      <p>Choisissez votre formule et vos options : le prix se calcule tout seul, en location comme à l'achat. Vous recevez ensuite un devis précis sous 24 h.</p>
    </div>
  </section>

  <section class="simu-zone">
    <div class="container">
      <div class="simu-grille">
        <div>
          <div class="simu-carte">
            <h2>1. Location ou achat ?</h2>
            <p class="simu-aide">Même site, deux façons de payer.</p>
            <div class="simu-mode" role="group" aria-label="Mode de paiement">
              <button type="button" id="m-location" data-mode="location" aria-pressed="true">Location mensuelle</button>
              <button type="button" id="m-achat" data-mode="achat" aria-pressed="false">Achat</button>
            </div>
            <p class="simu-note" id="modenote"></p>
            <div id="maint-box" hidden>
              <h2 class="simu-sous-titre">Maintenance</h2>
              <p class="simu-aide">Obligatoire la première année, puis vous la gardez ou vous partez avec votre site.</p>
              <p class="simu-question">Où sera hébergé votre site ?</p>
              <div class="simu-mode" role="group" aria-label="Hébergement du site">
                <button type="button" id="hp-non" data-hp="0" aria-pressed="true">Chez Pertec</button>
                <button type="button" id="hp-oui" data-hp="1" aria-pressed="false">Chez mon hébergeur</button>
              </div>
              <p class="simu-note" id="hpnote"></p>
              <div class="simu-cartes" id="maint" role="radiogroup" aria-label="Maintenance"></div>
            </div>
          </div>

          <div class="simu-carte">
            <h2>2. Votre formule</h2>
            <p class="simu-aide">Le nombre de pages et les fonctions incluses font la différence. <a href="/tarifs#comparatif">Voir le comparatif détaillé</a></p>
            <div class="simu-cartes" id="formules" role="radiogroup" aria-label="Formule"></div>
          </div>

          <div class="simu-carte" id="montee-sec">
            <h2 id="montee-titre">Compléter la formule</h2>
            <p class="simu-aide">Ajoutez seulement ce qui vous manque.</p>
            <div class="simu-opts" id="montee"></div>
            <div class="simu-conseil" id="nudge" hidden></div>
          </div>

          <div class="simu-carte">
            <h2>3. Options</h2>
            <p class="simu-aide">Facultatives, à ajouter maintenant ou plus tard.</p>
            <details open><summary>Pour aller plus loin <span class="simu-n" id="n-plus"></span></summary><div class="simu-opts" id="plus"></div></details>
            <details><summary>Options mensuelles <span class="simu-n" id="n-rec"></span></summary><div class="simu-opts" id="rec"></div></details>
            <details><summary>Prestations ponctuelles <span class="simu-n" id="n-uni"></span></summary><div class="simu-opts" id="uni"></div></details>
          </div>
        </div>

        <aside class="simu-resultat" aria-live="polite">
          <p class="simu-k" id="r-label">Votre abonnement</p>
          <p class="simu-big" id="r-big"><?= $formules['complet']['mensuel'] ?> €<small> /mois</small></p>
          <p class="simu-sub" id="r-sub"></p>
          <ul class="simu-lignes" id="r-lines"></ul>
          <div class="simu-cmp">
            <p>Coût total sur 3 ans</p>
            <div class="simu-barre" id="b-loc"><span>Location</span><i></i><b></b></div>
            <div class="simu-barre" id="b-ach"><span>Achat</span><i></i><b></b></div>
            <p class="simu-verdict" id="verdict"></p>
          </div>
          <a class="btn btn-primary simu-cta" id="cta" href="/contact">Recevoir mon devis gratuit</a>
          <p class="simu-tva"><?= htmlspecialchars($tarifs['config']['tva_mention']) ?>. Estimation indicative, le devis fait foi.</p>
          <button type="button" class="simu-reset" id="reset">Tout réinitialiser</button>
        </aside>
      </div>

      <noscript><p class="simu-note">Le simulateur a besoin de JavaScript. Tous les prix sont aussi sur la page <a href="/tarifs">Tarifs</a>.</p></noscript>
    </div>
  </section>

  <script type="application/json" id="simu-data"><?= json_encode($simulation, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <script src="<?= asset('/js/simulateur.js') ?>" defer></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
