/**
 * Aperçu interactif de l'accueil - Pertec.fr
 * Le visiteur choisit son type de projet et son style : l'aperçu change de forme,
 * le prix indicatif et le lien vers le formulaire suivent.
 */
(function () {
  var racine = document.getElementById('apercu');
  if (!racine) return;

  var PROJETS = {
    vitrine: { nom: 'Site vitrine', formule: racine.dataset.vitrine || 'Site Vitrine · dès 59 €/mois', chemin: '', contact: 'creation' },
    boutique: { nom: 'Boutique en ligne', formule: racine.dataset.boutique || 'E-commerce · dès 249 €/mois', chemin: '/boutique', contact: 'boutique' },
    app: { nom: 'Application métier', formule: 'Sur devis, prix fixé à l\'avance', chemin: '/app/planning', contact: 'application' },
    refonte: { nom: 'Refonte', formule: 'Dès ' + (racine.dataset.prix || '59') + ' €/mois, reprise incluse', chemin: '', contact: 'refonte' }
  };
  var STYLES = { clair: 'clair', sombre: 'sombre', vif: 'vif' };

  var etat = { projet: 'vitrine', style: 'clair', nom: '' };
  var champ = document.getElementById('d-nom');
  var apercu = racine.querySelector('.d-preview');
  var adresse = document.getElementById('d-adresse');
  var formule = document.getElementById('d-formule');
  var cta = document.getElementById('d-cta');
  var annonce = document.getElementById('d-annonce');

  function slug(texte) {
    return texte.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'votre-entreprise';
  }

  function majNom() {
    var nom = etat.nom.trim() || 'Votre entreprise';
    racine.querySelectorAll('.d-nom-site').forEach(function (el) { el.textContent = nom; });
    adresse.textContent = slug(nom) + '.fr' + PROJETS[etat.projet].chemin;
  }

  function majProjet() {
    racine.querySelectorAll('.d-vue').forEach(function (vue) {
      vue.hidden = vue.dataset.vue !== etat.projet;
    });
    racine.querySelectorAll('.d-choix').forEach(function (b) {
      b.setAttribute('aria-pressed', String(b.dataset.projet === etat.projet));
    });
    formule.textContent = PROJETS[etat.projet].formule;
    var params = new URLSearchParams({ projet: PROJETS[etat.projet].contact });
    if (etat.nom.trim()) params.set('entreprise', etat.nom.trim());
    cta.href = cta.getAttribute('href').split('?')[0] + '?' + params.toString();
    majNom();
  }

  function majStyle() {
    apercu.dataset.style = etat.style;
    racine.querySelectorAll('.d-style').forEach(function (b) {
      b.setAttribute('aria-pressed', String(b.dataset.style === etat.style));
    });
  }

  function annoncer() {
    annonce.textContent = 'Aperçu : ' + PROJETS[etat.projet].nom + ', style ' + etat.style + '. ' + PROJETS[etat.projet].formule + '.';
  }

  racine.querySelectorAll('.d-choix').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!PROJETS[b.dataset.projet]) return;
      etat.projet = b.dataset.projet;
      majProjet();
      annoncer();
    });
  });
  racine.querySelectorAll('.d-style').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!STYLES[b.dataset.style]) return;
      etat.style = b.dataset.style;
      majStyle();
      annoncer();
    });
  });
  champ.addEventListener('input', function () {
    etat.nom = champ.value.slice(0, 32);
    majNom();
    majProjet();
  });

  majProjet();
  majStyle();
})();
