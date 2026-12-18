<?php
/**
 * Pertec - Devis guidé (beta)
 * Pour le visiteur qui ne sait pas ce qu'il lui faut : 5 questions en mots courants,
 * une formule conseillée avec ses raisons, puis une prise de contact légère
 * (conseil par e-mail, rappel, ou assistant). Le configurateur complet reste sur /devis.
 */
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/form.php';
require_once __DIR__ . '/includes/conseil.php';
require_once __DIR__ . '/includes/assistant.php';

$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$assistantActif = assistant_disponible();
$ia = $tarifs['options_recurrentes']['options']['assistant'];

$donnees = [
    'questions' => conseil_questions($tarifs),
    'raisons' => conseil_raisons($tarifs),
    'formules' => array_map(fn($f) => ['n' => $f['label'], 'm' => $f['mensuel'], 'a' => $f['achat'], 'p' => $f['pages'], 'v' => $f['villes'] ?? 0], $formules),
    'ia' => ['m' => $ia['mensuel'], 'in' => $ia['inclus']],
    'engagement' => $tarifs['formule']['engagement'],
    'maint' => [
        'min' => $tarifs['maintenance']['minimum'],
        'm' => min(array_column($tarifs['maintenance']['niveaux'], 'mensuel')),
        'mE' => min(array_column($tarifs['maintenance']['niveaux'], 'ecommerce')),
    ],
    'assistant' => $assistantActif,
];

$pageTitle = 'Devis guidé : quel site internet vous faut-il ? | Pertec';
$pageDescription = 'Vous ne savez pas quel site choisir ? Répondez à 5 questions simples et recevez un conseil clair, avec le prix. Gratuit et sans engagement.';
$canonicalUrl = '/devis-beta';
$activeMenu = 'devis';
$noindex = true; // version de test : pas d'indexation tant que /devis n'est pas remplacé
$extraHead = '  <link rel="stylesheet" href="' . asset('/css/devis-beta.css') . '">' . "\n";

require_once __DIR__ . '/includes/header.php';
?>

  <section class="db">
    <div class="container db-grille">
      <div class="db-intro">
        <span class="db-beta">Nouveau · version de test</span>
        <h1>Quel site internet vous faut-il ?</h1>
        <p>Pas besoin de rien connaître en technique. Répondez à 5 questions sur votre activité : je vous dis ce qu'il vous faut, pourquoi, et combien ça coûte.</p>
        <ul class="db-rassure">
          <li>Gratuit et sans engagement</li>
          <li>Prix affichés, dès <?= $formules['vitrine']['mensuel'] ?> €/mois tout compris</li>
          <li>Un seul interlocuteur, à Évreux</li>
        </ul>
      </div>

      <div class="db-carte" id="db" aria-live="polite">
        <noscript><p>Ce questionnaire a besoin de JavaScript. Vous pouvez <a href="/contact">m'écrire</a> ou consulter les <a href="/tarifs">tarifs</a>.</p></noscript>
      </div>
    </div>

    <!-- Formulaire de prise de contact : déplacé dans la carte par le script au bon moment -->
    <form id="db-form" class="db-form" action="/devis-beta-handler.php" method="POST" novalidate hidden>
      <?= form_hidden_fields() ?>
      <input type="hidden" name="mode" id="db-mode" value="conseil">
      <input type="hidden" name="reponses" id="db-reponses" value="">
      <div class="db-ligne">
        <label for="db-prenom">Prénom<input type="text" id="db-prenom" name="prenom" autocomplete="given-name" required></label>
        <label for="db-email" data-pour="conseil message" data-requis="conseil message">E-mail<input type="email" id="db-email" name="email" autocomplete="email" required></label>
        <label for="db-tel" data-pour="rappel message" data-requis="rappel" hidden><span>Téléphone<span class="db-fac" data-pour="message" hidden> (facultatif)</span></span><input type="tel" id="db-tel" name="telephone" autocomplete="tel" inputmode="tel"></label>
      </div>
      <label for="db-message" data-pour="message" data-requis="message" hidden>Votre message
        <textarea id="db-message" name="message" rows="4" maxlength="2000" placeholder="Votre activité, votre projet, vos questions… Quelques mots suffisent."></textarea>
      </label>
      <label for="db-quand" data-pour="rappel" hidden>Quand vous appeler ?
        <select id="db-quand" name="quand">
          <option>Dès que possible</option>
          <option>Le matin</option>
          <option>L'après-midi</option>
          <option>En fin de journée</option>
        </select>
      </label>
      <?= form_turnstile() ?>
      <button type="submit" class="btn btn-primary db-envoyer" id="db-envoyer">Recevoir mon conseil</button>
      <p class="db-fin" id="db-fin">Gratuit, sans engagement. En envoyant, vous acceptez d'être recontacté au sujet de votre demande (<a href="/politique-confidentialite">confidentialité</a>).</p>
      <p class="db-erreur" id="db-erreur" role="alert" hidden></p>
    </form>
  </section>

  <script type="application/json" id="db-data"><?= json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <script src="<?= asset('/js/devis-beta.js') ?>" defer></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
