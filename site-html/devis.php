<?php
/**
 * Pertec - Devis en ligne
 * Le client compose son site (simulateur), laisse ses coordonnées et reçoit tout de suite un devis numéroté.
 * Les montants affichés sont lus dans config/tarifs.php ; le devis envoyé est recalculé côté serveur.
 */
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/form.php';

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
        'v' => $o['villes'] ?? null,
        'in' => $o['inclus'] ?? null, // formules qui comprennent déjà l'option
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
        'label' => $f['label'], 'd' => $f['description'], 'm' => $f['mensuel'], 'a' => $f['achat'], 'badge' => $f['badge'], 'v' => $f['villes'] ?? 0,
    ], fn($v) => $v !== null), $formules),
    'montee' => array_map(fn($g) => [
        'vers' => $g['vers'], 'opts' => $opts($g['options'], ['m', 'a']),
    ], $tarifs['options_montee']['groupes']),
    'plus' => $opts($tarifs['options_plus']['options'], ['m', 'a']),
    'rec' => $opts($tarifs['options_recurrentes']['options'], ['m']),
    'uni' => $opts($tarifs['options_uniques']['options'], ['p']),
    'creation' => isset($tarifs['pack_creation']) ? [
        'label' => $tarifs['pack_creation']['label'],
        'age' => $tarifs['pack_creation']['age_max_mois'],
        'offerts' => $tarifs['pack_creation']['offerts'],
    ] : null,
];

$pageTitle = 'Devis site internet en ligne, immédiat et gratuit | Pertec';
$pageDescription = 'Composez votre site (formule, options, location dès ' . $formules['vitrine']['mensuel'] . ' €/mois ou achat) et recevez tout de suite votre devis détaillé par e-mail. Gratuit et sans engagement.';
$canonicalUrl = '/devis';
$activeMenu = 'devis';
$extraHead = '  <link rel="stylesheet" href="' . asset('/css/simulateur.css') . '">' . "\n";

require_once __DIR__ . '/includes/header.php';
?>

  <section class="page-header simu-entete">
    <div class="container">
      <h1>Devis site internet <span class="gradient-text">en 2 minutes</span></h1>
      <p>Composez votre site : le prix se calcule au fur et à mesure, en location comme à l'achat. Laissez vos coordonnées et recevez tout de suite votre devis détaillé par e-mail. Gratuit et sans engagement.</p>
      <a class="simu-guide" href="/devis-beta">Vous ne savez pas quoi choisir ? <strong>Laissez-vous guider en 5 questions →</strong></a>
    </div>
  </section>

  <section class="simu-zone">
    <div class="container">
      <div class="simu-grille">
        <div>
<?php if (isset($tarifs['pack_creation'])):
    $pc = $tarifs['pack_creation'];
    $valeurPack = array_sum(array_map(fn($k) => $tarifs['options_uniques']['options'][$k]['prix'], $pc['offerts']));
    $nomsPack = implode(' et ', array_map(fn($k) => lcfirst($tarifs['options_uniques']['options'][$k]['label']), $pc['offerts'])); ?>
          <label class="simu-creation" for="creation">
            <input type="checkbox" id="creation">
            <span><b>Mon entreprise a moins de <?= $pc['age_max_mois'] ?> mois</b>
            <em><?= htmlspecialchars($pc['label']) ?> : <?= htmlspecialchars($nomsPack) ?> offerts (<?= $valeurPack ?> € de valeur). <a href="/pack-creation">En savoir plus</a></em></span>
          </label>
<?php endif; ?>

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
          <a class="btn btn-primary simu-cta" id="cta" href="#coordonnees">Recevoir ce devis</a>
          <p class="simu-tva"><?= htmlspecialchars($tarifs['config']['tva_mention']) ?>. Estimation indicative, le devis fait foi.</p>
          <button type="button" class="simu-reset" id="reset">Tout réinitialiser</button>
        </aside>
      </div>

      <div class="simu-carte simu-coord" id="coordonnees">
        <h2>4. Recevez votre devis</h2>
        <p class="simu-aide">Votre devis numéroté arrive tout de suite par e-mail, avec le devis en PDF. Je vous recontacte ensuite sous 24 h ouvrées pour en parler.</p>
        <form id="devis-form" action="/devis-handler.php" method="POST" novalidate>
          <?= form_hidden_fields() ?>
          <input type="hidden" name="selection" id="selection" value="">
          <div class="form-grid">
            <div class="form-group">
              <label for="d-nom">Nom et prénom <span>*</span></label>
              <input type="text" id="d-nom" name="nom" autocomplete="name" required>
            </div>
            <div class="form-group">
              <label for="d-entreprise">Entreprise <span>*</span></label>
              <input type="text" id="d-entreprise" name="entreprise" autocomplete="organization" required>
            </div>
            <div class="form-group">
              <label for="d-email">E-mail <span>*</span></label>
              <input type="email" id="d-email" name="email" autocomplete="email" required>
            </div>
            <div class="form-group">
              <label for="d-telephone">Téléphone <span>*</span></label>
              <input type="tel" id="d-telephone" name="telephone" autocomplete="tel" required>
            </div>
            <div class="form-group full">
              <label for="d-ville">Ville</label>
              <input type="text" id="d-ville" name="ville" autocomplete="address-level2">
            </div>
            <div class="form-group full">
              <label for="d-message">Votre activité, votre site actuel, vos questions (facultatif)</label>
              <textarea id="d-message" name="message" rows="4"></textarea>
            </div>
            <div class="form-group full checkbox-group">
              <input type="checkbox" id="d-consent" name="consent" value="1" required>
              <label for="d-consent">J'accepte d'être recontacté au sujet de ce devis <span>*</span></label>
            </div>
            <?= form_turnstile() ?>
            <div class="form-group full">
              <p class="simu-recap" id="d-recap"></p>
              <button type="submit" class="btn btn-primary form-submit">Recevoir mon devis par e-mail</button>
              <p class="simu-erreur" id="d-erreur" role="alert" hidden></p>
            </div>
          </div>
        </form>
        <div class="simu-envoye" id="d-envoye" hidden tabindex="-1"></div>
      </div>

      <noscript><p class="simu-note">Le devis en ligne a besoin de JavaScript. Tous les prix sont sur la page <a href="/tarifs">Tarifs</a>, et vous pouvez aussi <a href="/contact">m'écrire</a>.</p></noscript>
    </div>
  </section>

  <script type="application/json" id="simu-data"><?= json_encode($simulation, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <script src="<?= asset('/js/simulateur.js') ?>" defer></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
