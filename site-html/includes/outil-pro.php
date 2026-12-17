<?php
/**
 * Bloc « Version pro » des outils gratuits de sécurité privée.
 * Mesure l'intérêt avant de développer : le visiteur laisse son e-mail pour être prévenu
 * (et, s'il veut, la taille de son équipe et ce qui lui manque). Envoi vers /outil-pro-handler.php.
 * Aucune session ouverte : la page de l'outil reste légère.
 */

const OUTILS_PRO = [
    'planning' => [
        'nom' => 'Planning des agents',
        'promesse' => 'Plannings enregistrés en ligne, visibles par chaque agent sur son téléphone, plusieurs sites, absences et heures du mois prêtes pour la paie.',
    ],
    'ronde' => [
        'nom' => 'Rapport de ronde',
        'promesse' => 'Rondes saisies sur téléphone par l\'agent, avec l\'heure et les photos, historique par site et rapport envoyé au client automatiquement.',
    ],
    'main-courante' => [
        'nom' => 'Main courante',
        'promesse' => 'Main courante partagée entre les agents d\'un site, horodatée, consultable par le client et archivée en PDF chaque mois.',
    ],
];

function outil_pro_bloc(string $outil): string {
    $o = OUTILS_PRO[$outil] ?? null;
    if (!$o) {
        return '';
    }
    $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    ob_start(); ?>
  <section class="outil-pro" id="version-pro">
    <div class="container">
      <div class="outil-pro-carte" data-animate>
        <div>
          <span class="v2-kicker">En préparation</span>
          <h2><?= $e($o['nom']) ?> : la version pro</h2>
          <p><?= $e($o['promesse']) ?></p>
          <p class="outil-pro-note">L'outil gratuit reste gratuit. Laissez votre e-mail pour être prévenu et, si vous voulez, l'essayer en avant-première et donner votre avis. Aucun engagement.</p>
        </div>
        <form class="outil-pro-form" action="/outil-pro-handler.php" method="post">
          <input type="hidden" name="outil" value="<?= $e($outil) ?>">
          <input type="hidden" name="js" value="">
          <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
          <label>E-mail professionnel *<input type="email" name="email" required maxlength="160" autocomplete="email" placeholder="vous@societe.fr"></label>
          <label>Société<input type="text" name="societe" maxlength="160" autocomplete="organization"></label>
          <label>Taille de l'équipe
            <select name="equipe"><option value="">Choisir</option><option>1 à 10 agents</option><option>11 à 50 agents</option><option>Plus de 50 agents</option></select>
          </label>
          <label>Ce qui vous manque aujourd'hui<textarea name="besoin" rows="2" maxlength="600" placeholder="Facultatif"></textarea></label>
          <button type="submit" class="btn btn-primary">Me prévenir</button>
          <p class="outil-pro-retour" aria-live="polite"<?= ($_GET['pro'] ?? '') === 'ok' ? '' : ' hidden' ?>><?= ($_GET['pro'] ?? '') === 'ok' ? 'Merci, c\'est noté : je vous écris dès que la version pro est prête à essayer.' : '' ?></p>
        </form>
      </div>
    </div>
  </section>
  <script>
  (function () {
    var f = document.currentScript.previousElementSibling.querySelector('form');
    f.js.value = 'ok';
    f.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var b = f.querySelector('button'), r = f.querySelector('.outil-pro-retour');
      b.disabled = true;
      fetch(f.action, { method: 'POST', body: new FormData(f), headers: { 'Accept': 'application/json' } })
        .then(function (x) { return x.json(); })
        .then(function (d) {
          r.textContent = d.message; r.hidden = false;
          if (d.success) {
            Array.prototype.forEach.call(f.querySelectorAll('label, button'), function (el) { el.hidden = true; });
            if (window.pertecSuivi) window.pertecSuivi('Version pro', f.outil.value);
          } else { b.disabled = false; }
        })
        .catch(function () { r.textContent = 'L\'envoi n\'a pas marché. Écrivez-moi à contact@pertec.fr.'; r.hidden = false; b.disabled = false; });
    });
  })();
  </script>
<?php
    return ob_get_clean();
}
