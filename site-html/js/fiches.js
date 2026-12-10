/* Modèles imprimables (rapport de ronde, main courante) : ajout de lignes et impression. */
(function () {
  'use strict';
  document.querySelectorAll('[data-fiche]').forEach(function (fiche) {
    var corps = fiche.querySelector('tbody');
    var modele = corps && corps.querySelector('tr');
    if (!modele) return;
    function ajouter(n) {
      for (var i = 0; i < n; i++) {
        var tr = modele.cloneNode(true);
        tr.querySelectorAll('input, textarea').forEach(function (c) { c.value = ''; });
        tr.querySelectorAll('select').forEach(function (c) { c.selectedIndex = 0; });
        corps.appendChild(tr);
      }
    }
    var bAjout = fiche.querySelector('[data-fiche-ajout]');
    var bRetrait = fiche.querySelector('[data-fiche-retrait]');
    var bImpr = fiche.querySelector('[data-fiche-imprimer]');
    var bVider = fiche.querySelector('[data-fiche-vider]');
    if (bAjout) bAjout.addEventListener('click', function () { ajouter(1); });
    if (bRetrait) bRetrait.addEventListener('click', function () { if (corps.rows.length > 1) corps.deleteRow(-1); });
    if (bImpr) bImpr.addEventListener('click', function () { window.print(); });
    if (bVider) bVider.addEventListener('click', function () {
      fiche.querySelectorAll('input:not([type=checkbox]), textarea').forEach(function (c) { c.value = ''; });
      fiche.querySelectorAll('input[type=checkbox]').forEach(function (c) { c.checked = false; });
    });
    var date = fiche.querySelector('input[type=date][data-aujourdhui]');
    if (date && !date.value) date.value = new Date().toISOString().slice(0, 10);
  });
})();
