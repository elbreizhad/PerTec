<?php
/**
 * Pertec - Devis (page d'entrée)
 * Pour le visiteur qui ne sait pas ce qu'il lui faut : 5 questions en mots courants,
 * une formule conseillée avec ses raisons, puis une prise de contact légère
 * (conseil par e-mail, rappel, message ou assistant).
 * Le configurateur complet (devis PDF détaillé) est sur /devis-detaille.
 */
// Anciens liens vers le configurateur (/devis?f=pro, ?projet=…&go=1, ?creation=1…) : ils vont au devis détaillé
if (array_intersect(['f', 'rec', 'projet', 'go', 'creation'], array_keys($_GET))) {
    header('Location: /devis-detaille?' . http_build_query($_GET), true, 301);
    exit;
}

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

$pageTitle = 'Devis site internet gratuit en 5 questions | Pertec';
$pageDescription = '5 questions simples sur votre activité : la formule qu\'il vous faut, pourquoi, et son prix dès ' . $formules['vitrine']['mensuel'] . ' €/mois tout compris. Gratuit, sans engagement.';
$canonicalUrl = '/devis';
$activeMenu = 'devis';
$extraHead = '  <link rel="stylesheet" href="' . asset('/css/devis-guide.css') . '">' . "\n";

require_once __DIR__ . '/includes/header.php';
?>

  <section class="db">
    <div class="container db-grille">
      <div class="db-intro">
        <h1><span class="db-h1-k">Devis site internet gratuit et immédiat</span>Quel site internet vous faut-il ?</h1>
        <p>Pas besoin de rien connaître en technique. Répondez à 5 questions sur votre activité : votre prix s'affiche aussitôt, avec ce qu'il vous faut et pourquoi.</p>
        <ul class="db-rassure">
          <li><strong>Prix affiché tout de suite</strong>, sans donner vos coordonnées</li>
          <li>Gratuit et sans engagement</li>
          <li>Dès <?= $formules['vitrine']['mensuel'] ?> €/mois tout compris</li>
          <li class="db-bureau">Un seul interlocuteur, à Évreux</li>
          <li>Vous préférez en parler ? <a href="tel:<?= PERTEC_TEL_INTL ?>" style="font-weight: 600; white-space: nowrap;"><?= PERTEC_TEL ?></a></li>
        </ul>
      </div>

      <div class="db-carte" id="db" aria-live="polite">
        <noscript><p>Ce questionnaire a besoin de JavaScript. Vous pouvez <a href="/contact">m'écrire</a> ou consulter les <a href="/tarifs">tarifs</a>.</p></noscript>
      </div>
    </div>

    <!-- Formulaire de prise de contact : déplacé dans la carte par le script au bon moment -->
    <form id="db-form" class="db-form" action="/devis-guide-handler.php" method="POST" novalidate hidden>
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

  <section class="section db-seo">
    <div class="container">
      <h2 class="section-title" data-animate>Comment se passe <span class="gradient-text">votre devis</span></h2>
      <ol class="db-etapes" data-animate>
        <li><strong>Vous répondez à 5 questions</strong><span>Votre activité, ce que le site doit faire, où sont vos clients. Aucun mot technique.</span></li>
        <li><strong>Vous voyez la formule conseillée et son prix</strong><span>Avec les raisons du choix, en location dès <?= $formules['vitrine']['mensuel'] ?> €/mois tout compris ou à l'achat dès <?= number_format($formules['vitrine']['achat'], 0, ',', ' ') ?> €.</span></li>
        <li><strong>Vous choisissez la suite</strong><span>Recevoir tout de suite votre <a href="/devis-detaille">devis PDF</a> par e-mail, être rappelé ou m'écrire.</span></li>
      </ol>

      <h2 class="section-title" data-animate>Les formules <span class="gradient-text">et leurs prix</span></h2>
      <p class="section-subtitle" data-animate>Création, hébergement, nom de domaine et modifications compris. Location sur <?= $tarifs['formule']['engagement'] ?> mois, ou achat en une fois.</p>
      <div class="db-formules">
<?php foreach ($formules as $id => $f): ?>
        <a class="db-fcarte<?= $f['badge'] ? ' db-freco' : '' ?>" href="/devis-detaille?f=<?= $id ?>" data-animate>
          <?php if ($f['badge']): ?><em><?= htmlspecialchars($f['badge']) ?></em><?php endif; ?>
          <strong><?= htmlspecialchars($f['label']) ?></strong>
          <b><?= $f['mensuel'] ?> €<small>/mois</small></b>
          <small>ou <?= number_format($f['achat'], 0, ',', ' ') ?> € à l'achat</small>
          <span><?= htmlspecialchars($f['description']) ?></span>
          <i>Composer ce devis →</i>
        </a>
<?php endforeach; ?>
      </div>
      <p class="db-plus" data-animate>Tout comparer : <a href="/tarifs">tarifs détaillés</a> · <a href="/referencement">référencement et garantie 100/100</a> · <a href="/zone-intervention">zone d'intervention</a></p>

      <h2 class="section-title" data-animate>Questions fréquentes <span class="gradient-text">sur le devis</span></h2>
      <div class="faq-list">
        <div class="faq-item glass" data-animate>
          <button class="faq-question"><span>Le devis est-il vraiment gratuit ?</span><span class="faq-toggle">+</span></button>
          <div class="faq-answer"><p>Oui, gratuit et sans engagement. Vous pouvez répondre aux questions, voir le prix et vous arrêter là : rien n'est réservé tant que vous n'avez pas validé.</p></div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question"><span>Je ne connais rien en technique, est-ce un problème ?</span><span class="faq-toggle">+</span></button>
          <div class="faq-answer"><p>Non. Les questions portent sur votre activité, pas sur la technique. Je m'occupe du reste : création, hébergement, nom de domaine, mises à jour et modifications.</p></div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question"><span>Devis guidé ou devis détaillé : lequel choisir ?</span><span class="faq-toggle">+</span></button>
          <div class="faq-answer"><p>Si vous ne savez pas ce qu'il vous faut, le devis guidé de cette page vous conseille une formule en 5 questions. Si vous savez déjà ce que vous voulez, le <a href="/devis-detaille">devis détaillé</a> vous laisse choisir la formule et les options, et vous envoie un devis numéroté par e-mail.</p></div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question"><span>Combien de temps pour avoir une réponse ?</span><span class="faq-toggle">+</span></button>
          <div class="faq-answer"><p>Le prix s'affiche tout de suite. Si vous laissez vos coordonnées, je vous recontacte sous 24 h ouvrées. Une fois le devis validé, comptez en général 3 à 4 semaines avant la mise en ligne.</p></div>
        </div>
        <div class="faq-item glass" data-animate>
          <button class="faq-question"><span>Que se passe-t-il après <?= $tarifs['formule']['engagement'] ?> mois de location ?</span><span class="faq-toggle">+</span></button>
          <div class="faq-answer"><p><?= htmlspecialchars($tarifs['location']['apres']) ?></p></div>
        </div>
      </div>
    </div>
  </section>

  <script type="application/json" id="db-data"><?= json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <script src="<?= asset('/js/devis-guide.js') ?>" defer></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
