/**
 * Aperçu interactif de l'accueil - Pertec.fr
 * Le visiteur choisit son métier, son projet, les fonctions voulues et son style :
 * l'aperçu se reconstruit, la formule la moins chère qui couvre ses choix est calculée
 * à partir de config/tarifs.php (#apercu-data) et le lien vers le devis suit.
 */
(function () {
  var racine = document.getElementById('apercu');
  if (!racine) return;
  var T;
  try { T = JSON.parse(document.getElementById('apercu-data').textContent); } catch (e) { return; }

  // Contenu de l'aperçu selon le métier (exemples, pas des références clients)
  var METIERS = {
    artisan: {
      menu: 'Accueil · Prestations · Réalisations · Contact', badge: 'Artisan · votre ville',
      titre: 'Votre savoir-faire, enfin visible.',
      texte: 'Vos prestations, vos réalisations et une demande de devis en deux clics, sur téléphone.',
      bouton: 'Nous contacter', besoin: 'Votre besoin : rénovation', resa: 'Prendre rendez-vous',
      cartes: [['Prestations', 'Une page par service.'], ['Réalisations', 'Vos chantiers en photos.'], ['Zone', 'Les communes que vous couvrez.']],
      app: 'Planning des chantiers',
      q: 'Vous intervenez à Louviers ?',
      r: 'Oui, Louviers fait partie de notre zone d\'intervention. Voulez-vous une demande de devis ?'
    },
    commerce: {
      menu: 'Accueil · Produits · Horaires · Contact', badge: 'Boutique · centre-ville',
      titre: 'Votre boutique, aussi ouverte en ligne.',
      texte: 'Horaires, nouveautés et produits phares : vos clients savent quoi trouver avant de venir.',
      bouton: 'Voir les horaires', besoin: 'Votre demande : commande spéciale', resa: 'Réserver un essayage',
      cartes: [['Nouveautés', 'Les arrivages de la semaine.'], ['Horaires et accès', 'Toujours à jour.'], ['Idées cadeaux', 'Vos coups de cœur.']],
      app: 'Planning de la boutique',
      q: 'Vous êtes ouverts le dimanche matin ?',
      r: 'Oui, le dimanche de 9 h à 12 h 30. Vous pouvez aussi nous appeler pour mettre un article de côté.'
    },
    restaurant: {
      menu: 'La carte · Menu du jour · Réserver · Accès', badge: 'Restaurant · cuisine maison',
      titre: 'Une table qui donne envie avant d\'arriver.',
      texte: 'La carte, le menu du jour, les photos et la réservation en un geste, sur téléphone.',
      bouton: 'Voir la carte', besoin: 'Votre demande : repas de groupe', resa: 'Réserver une table',
      cartes: [['La carte', 'Toujours à jour.'], ['Menu du jour', 'Changé en une minute.'], ['Groupes', 'Demande en ligne.']],
      app: 'Planning du service',
      q: 'Vous avez des plats sans gluten ?',
      r: 'Oui, plusieurs plats de la carte peuvent être préparés sans gluten. Précisez-le en réservant, la cuisine sera prévenue.'
    },
    liberal: {
      menu: 'Le cabinet · Domaines · Honoraires · Rendez-vous', badge: 'Cabinet · sur rendez-vous',
      titre: 'Un cabinet qui inspire confiance dès la première visite.',
      texte: 'Vos domaines, vos honoraires et la prise de rendez-vous, présentés clairement.',
      bouton: 'Prendre rendez-vous', besoin: 'Votre demande : premier rendez-vous', resa: 'Choisir un créneau',
      cartes: [['Domaines', 'Une page par spécialité.'], ['Honoraires', 'Clairs et affichés.'], ['Accès', 'Plan, parking, horaires.']],
      app: 'Planning du cabinet',
      q: 'Vous recevez le samedi ?',
      r: 'Le cabinet reçoit du lundi au vendredi. Vous pouvez choisir un créneau en ligne ou laisser vos coordonnées pour être rappelé.'
    },
    securite: {
      menu: 'Prestations · Secteurs · Recrutement · Devis', badge: 'Sécurité privée · autorisation CNAPS',
      titre: 'Une société de sécurité qui rassure les donneurs d\'ordre.',
      texte: 'Prestations, zone d\'intervention, mentions CNAPS et demande de devis : tout ce qu\'un acheteur vérifie.',
      bouton: 'Demander un devis', besoin: 'Votre besoin : surveillance de chantier', resa: 'Planifier une visite de site',
      cartes: [['Gardiennage', 'Une page par prestation.'], ['Mentions CNAPS', 'Affichées comme il se doit.'], ['Recrutement', 'Dépôt de CV en ligne.']],
      app: 'Planning des agents',
      q: 'Vous faites de la surveillance de chantier la nuit ?',
      r: 'Oui, de jour comme de nuit, avec rondes. Décrivez votre site et vos horaires, nous vous envoyons un devis.'
    }
  };
  var PROJETS = {
    vitrine: { nom: 'Site internet', chemin: '' },
    boutique: { nom: 'Boutique en ligne', chemin: '/boutique' },
    app: { nom: 'Application métier', chemin: '/app/planning' },
    refonte: { nom: 'Refonte', chemin: '' }
  };
  // Formule minimale exigée par chaque fonction (config/tarifs.php, comparatif)
  var BESOIN = { devis: 'pro', resa: 'complet', avis: 'complet' };
  var ORDRE = ['vitrine', 'pro', 'complet'];

  var etat = { metier: 'artisan', projet: 'vitrine', style: 'clair', nom: '', f: {} };
  var $ = function (sel) { return racine.querySelector(sel); };
  var tous = function (sel, fn) { racine.querySelectorAll(sel).forEach(fn); };
  var champ = $('#d-nom');
  var apercu = $('.d-preview');
  var navigateur = $('.d-browser');
  var adresse = $('#d-adresse');
  var formule = $('#d-formule');
  var detail = $('#d-detail');
  var cta = $('#d-cta');
  var annonce = $('#d-annonce');
  var chat = $('.d-chat');

  function slug(texte) {
    return texte.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'votre-entreprise';
  }
  function presser(sel, attr, valeur) {
    tous(sel, function (b) { b.setAttribute('aria-pressed', String(b.dataset[attr] === valeur)); });
  }

  // Formule la moins chère qui couvre les fonctions choisies (assistant IA en option si non inclus)
  function calcul() {
    var ia = !!etat.f.ia;
    if (etat.projet === 'app') return null;
    if (etat.projet === 'boutique') {
      return { id: 'ecommerce', prix: T.formules.ecommerce.mensuel, option: false };
    }
    var mini = 0;
    Object.keys(BESOIN).forEach(function (k) { if (etat.f[k]) mini = Math.max(mini, ORDRE.indexOf(BESOIN[k])); });
    var meilleur = null;
    ORDRE.slice(mini).forEach(function (id) {
      var option = ia && T.ia.inclus.indexOf(id) === -1;
      var prix = T.formules[id].mensuel + (option ? T.ia.mensuel : 0);
      if (!meilleur || prix <= meilleur.prix) meilleur = { id: id, prix: prix, option: option };
    });
    return meilleur;
  }

  function majOffre() {
    var c = calcul();
    if (!c) {
      formule.textContent = 'Sur devis, prix fixé à l\'avance';
      detail.textContent = 'Développé pour votre façon de travailler, sur ordinateur et téléphone.';
      cta.textContent = 'En parler sous 24 h';
      var p = new URLSearchParams({ projet: 'application' });
      if (etat.nom.trim()) p.set('entreprise', etat.nom.trim());
      cta.href = '/contact?' + p.toString();
      return;
    }
    var label = T.formules[c.id].label;
    if (etat.projet === 'boutique') {
      formule.textContent = label + ' · ' + c.prix + ' €/mois';
      detail.textContent = 'Paiement en ligne, gestion des produits, avis Google et assistant IA inclus.';
      cta.textContent = 'Voir mon devis détaillé';
      cta.href = '/devis?f=ecommerce';
      return;
    }
    formule.textContent = (etat.projet === 'refonte' ? 'Refonte · ' : '') + label + ' · ' + c.prix + ' €/mois';
    var inclus = [];
    if (etat.f.devis) inclus.push('devis en ligne');
    if (etat.f.resa) inclus.push('réservation');
    if (etat.f.avis) inclus.push('avis Google');
    if (etat.f.ia && !c.option) inclus.push('assistant IA');
    var texte = inclus.length ? 'Inclus : ' + inclus.join(', ') + '. ' : 'Domaine, hébergement et modifications compris. ';
    if (c.option) texte += 'Assistant IA en option (+' + T.ia.mensuel + ' €/mois).';
    else if (c.id === 'complet' && !etat.f.resa && !etat.f.avis && etat.f.ia) texte += 'Moins cher que le ' + T.formules.pro.label + ' avec l\'option.';
    detail.textContent = texte.trim();
    cta.textContent = 'Voir mon devis détaillé';
    var params = new URLSearchParams({ f: c.id });
    if (c.option) params.set('rec', 'assistant');
    cta.href = '/devis?' + params.toString();
  }

  function majMetier() {
    var m = METIERS[etat.metier];
    tous('[data-m]', function (el) {
      var k = el.dataset.m;
      if (k === 'cartes') {
        el.innerHTML = '';
        m.cartes.forEach(function (c) {
          var d = document.createElement('div');
          var s = document.createElement('strong'); s.textContent = c[0];
          var t = document.createElement('span'); t.textContent = c[1];
          d.appendChild(s); d.appendChild(t); el.appendChild(d);
        });
      } else if (m[k] !== undefined) {
        el.textContent = m[k];
      }
    });
    presser('[data-metier]', 'metier', etat.metier);
  }

  function majFonctions() {
    var boutique = etat.projet === 'boutique';
    $('.d-bloc-fonctions').hidden = etat.projet === 'app';
    tous('.d-fonction', function (b) {
      var k = b.dataset.fonction;
      // La boutique comprend devis, avis et assistant ; elle n'a pas de réservation
      b.hidden = boutique && k === 'resa';
      var actif = boutique ? k !== 'resa' : !!etat.f[k];
      b.setAttribute('aria-pressed', String(actif));
      b.disabled = boutique;
    });
    var vitrine = etat.projet === 'vitrine';
    tous('.d-x', function (x) { x.hidden = !(vitrine && etat.f[x.dataset.x]); });
    var avecChat = (vitrine && etat.f.ia) || boutique;
    if (avecChat && chat.hidden) { chat.hidden = false; chat.classList.remove('d-chat-anim'); void chat.offsetWidth; chat.classList.add('d-chat-anim'); }
    if (!avecChat) chat.hidden = true;
    var m = METIERS[etat.metier];
    $('[data-m="bouton"]').textContent = vitrine && etat.f.devis ? 'Devis en 2 minutes' : m.bouton;
  }

  function majProjet() {
    tous('.d-vue', function (vue) { vue.hidden = vue.dataset.vue !== etat.projet; });
    presser('.d-choix', 'projet', etat.projet);
    majNom();
  }

  function majNom() {
    var nom = etat.nom.trim() || 'Votre entreprise';
    tous('.d-nom-site', function (el) { el.textContent = nom; });
    adresse.textContent = slug(nom) + '.fr' + PROJETS[etat.projet].chemin;
  }

  function tout() { majMetier(); majProjet(); majFonctions(); majOffre(); }

  function annoncer() {
    annonce.textContent = 'Aperçu : ' + PROJETS[etat.projet].nom + ', ' + formule.textContent + '. ' + detail.textContent;
  }

  tous('[data-metier]', function (b) {
    b.addEventListener('click', function () {
      if (!METIERS[b.dataset.metier]) return;
      etat.metier = b.dataset.metier; tout(); annoncer();
    });
  });
  tous('.d-choix', function (b) {
    b.addEventListener('click', function () {
      if (!PROJETS[b.dataset.projet]) return;
      etat.projet = b.dataset.projet; tout(); annoncer();
    });
  });
  tous('.d-fonction', function (b) {
    b.addEventListener('click', function () {
      if (b.disabled) return;
      var k = b.dataset.fonction;
      etat.f[k] = !etat.f[k]; tout(); annoncer();
    });
  });
  tous('.d-styles .d-style', function (b) {
    b.addEventListener('click', function () {
      etat.style = b.dataset.style;
      apercu.dataset.style = etat.style;
      presser('.d-styles .d-style', 'style', etat.style);
    });
  });
  tous('.d-devices button', function (b) {
    b.addEventListener('click', function () {
      navigateur.dataset.device = b.dataset.device;
      presser('.d-devices button', 'device', b.dataset.device);
    });
  });
  champ.addEventListener('input', function () {
    etat.nom = champ.value.slice(0, 32);
    majNom(); majOffre();
  });

  tout();
})();
