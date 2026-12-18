/**
 * Esquisse de site - Pertec.fr
 * Le visiteur décrit son projet ; /esquisse.php renvoie le contenu (textes courts,
 * sections, formule conseillée) et on le dessine ici dans un gabarit « croquis ».
 * Sans IA (désactivée, quota, erreur), une esquisse générique est construite
 * à partir de mots-clés. Tout texte est échappé avant d'entrer dans le HTML.
 */
(function () {
  var racine = document.getElementById('esquisse');
  if (!racine) return;
  var T;
  try { T = JSON.parse(document.getElementById('esquisse-data').textContent); } catch (e) { return; }

  var $ = function (id) { return document.getElementById(id); };
  var form = $('e-form'), desc = $('e-desc'), btn = $('e-go'), statut = $('e-statut'), ecran = $('e-ecran'), cadre = $('e-cadre');

  var SURLIGNE = { sobre: '#bcd3ea', chaleureux: '#f6c9a8', moderne: '#d3c8f7', nature: '#bfe2cb', elegant: '#ecc6d4', ocean: '#bcdcf7', ardoise: '#d3dae3' };
  var ICONES = { outil: '🔧', maison: '🏠', eclair: '⚡', goutte: '💧', flamme: '🔥', feuille: '🌿', fleur: '🌸', calendrier: '📅', bouclier: '🛡️', camion: '🚚',
    ciseaux: '✂️', coeur: '❤️', etoile: '⭐', pinceau: '🖌️', cle: '🔑', horloge: '⏱️', couverts: '🍽️', cafe: '☕', pain: '🥖', voiture: '🚗', patte: '🐾',
    livre: '📘', camera: '📷', cadeau: '🎁', bougie: '🕯️', sport: '🏋️', sante: '🩺', ordinateur: '💻', musique: '🎵', panier: '🧺', diplome: '🎓', soleil: '☀️' };

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
  }
  function ico(k) { return ICONES[k] || ICONES.etoile; }

  /* ---------- Esquisse générique, sans IA : quelques mots-clés ---------- */
  var MOTS = [
    [/fleur|bouquet/i, 'Fleuriste', 'fleur', 'elegant'],
    [/plomb|chauff|chaudi/i, 'Plombier chauffagiste', 'goutte', 'sobre'],
    [/[ée]lectri/i, 'Électricien', 'eclair', 'sobre'],
    [/s[ée]curit[ée]|gardiennage|surveillance/i, 'Sécurité privée', 'bouclier', 'ardoise'],
    [/cr[êe]pe|restau|bistro|brasserie|pizz|traiteur/i, 'Restaurant', 'couverts', 'chaleureux'],
    [/boulang|p[âa]tiss/i, 'Boulangerie pâtisserie', 'pain', 'chaleureux'],
    [/coiff|barb/i, 'Salon de coiffure', 'ciseaux', 'moderne'],
    [/canin|chien|chat\b|animal/i, 'Éducation canine', 'patte', 'nature'],
    [/bougie/i, 'Créatrice de bougies', 'bougie', 'elegant'],
    [/paysag|jardin/i, 'Paysagiste', 'feuille', 'nature'],
    [/photo/i, 'Photographe', 'camera', 'moderne'],
    [/coach|sport|fitness/i, 'Coach sportif', 'sport', 'moderne'],
    [/peint|d[ée]co/i, 'Peintre décorateur', 'pinceau', 'sobre'],
    [/menuis|charpent|ma[çc]on|couvreur|carrel/i, 'Artisan du bâtiment', 'outil', 'sobre']
  ];
  function generique(texte, nomIn, villeIn) {
    var metier = 'Votre activité', icone = 'etoile', couleur = 'ocean';
    for (var i = 0; i < MOTS.length; i++) {
      if (MOTS[i][0].test(texte)) { metier = MOTS[i][1]; icone = MOTS[i][2]; couleur = MOTS[i][3]; break; }
    }
    var m = texte.match(/(?:^|\s)(?:à|sur|près de|autour d')\s+([A-ZÉÈ][\wÀ-ÿ'-]+)/);
    var ville = villeIn || (m ? m[1] : 'votre ville');
    var nom = nomIn || 'Votre entreprise';
    var vente = /vend|boutique en ligne|e-?commerce|commander|livraison|panier/i.test(texte);
    var resto = /carte|menu|restau|cr[êe]pe|r[ée]serv/i.test(texte);
    var visuel = /montrer|photo|r[ée]alisation|composition|ambiance|galerie|chantier/i.test(texte);
    var app = /planning|espace client|application|logiciel|outil interne/i.test(texte);
    var type = vente ? 'ecommerce' : app ? 'surmesure' : 'vitrine';
    var sections = [];
    if (vente) sections.push('produits');
    if (resto) sections.push('carte');
    if (visuel) sections.push('galerie');
    sections.push('zone');
    return {
      nom: nom, metier: metier, ville: ville, icone: icone, type: type, couleur: couleur,
      raison: vente ? 'Vous parlez de vendre en ligne : il faut un panier et le paiement.'
        : app ? 'Votre besoin ressemble à un outil métier : on en parle ensemble.'
        : 'Pour présenter votre activité et être contacté, un site vitrine suffit pour commencer.',
      slogan: metier + ' · ' + ville,
      titre: vente ? 'Commandez en ligne, livré chez vous' : metier + ' à ' + ville,
      intro: nom + ' vous accueille à ' + ville + ' et alentours. Un interlocuteur unique, des explications claires et une réponse rapide.',
      services: [
        { titre: 'Notre savoir-faire', texte: 'Ce que nous proposons, expliqué simplement.', icone: icone },
        { titre: 'Sur mesure', texte: 'Chaque demande est différente : on s\'adapte à la vôtre.', icone: 'etoile' },
        { titre: 'Contact facile', texte: 'Un formulaire toujours accessible pour poser votre question.', icone: 'calendrier' }
      ],
      sections: sections,
      produits: [{ nom: 'Produit phare', texte: 'Description courte du produit.' }, { nom: 'Coffret cadeau', texte: 'Une idée à offrir.' }, { nom: 'Nouveauté', texte: 'Le dernier ajout à la boutique.' }],
      carte: [{ categorie: 'Entrées', plats: ['Plat 1', 'Plat 2'] }, { categorie: 'Plats', plats: ['Plat 3', 'Plat 4'] }, { categorie: 'Desserts', plats: ['Dessert 1', 'Dessert 2'] }],
      galerie: ['Photo 1', 'Photo 2', 'Photo 3', 'Photo 4', 'Photo 5', 'Photo 6'],
      apropos: nom + ' est une entreprise locale installée à ' + ville + '. Proximité, écoute et travail soigné.',
      communes: [ville],
      faq: [
        { q: 'Quelle zone couvrez-vous ?', r: ville + ' et les communes alentour.' },
        { q: 'Comment vous contacter ?', r: 'Par le formulaire de contact, réponse rapide.' },
        { q: 'Quels sont vos horaires ?', r: 'À compléter ensemble.' }
      ],
      cta: vente ? 'Voir la boutique' : 'Nous contacter',
      pages: vente ? ['Accueil', 'Boutique', 'À propos', 'Livraison', 'Contact'] : ['Accueil', 'Services', 'À propos', 'Contact']
    };
  }

  /* ---------- Illustration au crayon ---------- */
  function croquis(hl) {
    return '<svg viewBox="0 0 320 240" aria-hidden="true">' +
      '<defs><filter id="ek-trait" x="-5%" y="-5%" width="110%" height="110%"><feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="2" seed="4"/><feDisplacementMap in="SourceGraphic" scale="3.5"/></filter></defs>' +
      '<ellipse cx="200" cy="118" rx="105" ry="88" fill="' + hl + '" opacity=".6" filter="url(#ek-trait)"/>' +
      '<g filter="url(#ek-trait)" fill="none" stroke="#2b2b2b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' +
      '<rect x="62" y="38" width="200" height="156" rx="6"/><path d="M62 64 H262"/><circle cx="76" cy="51" r="4"/><circle cx="90" cy="51" r="4"/>' +
      '<rect x="80" y="80" width="74" height="74" rx="4"/><path d="M80 80 L154 154 M154 80 L80 154" stroke="#999" stroke-width="1.5"/>' +
      '<path d="M168 86 h70 M168 102 h52 M168 116 h60" stroke-width="3"/><rect x="168" y="132" width="56" height="18" rx="9"/>' +
      '<path d="M80 172 h160" stroke="#999" stroke-dasharray="6 6"/></g>' +
      '<g filter="url(#ek-trait)" fill="none" stroke="#b03a2e" stroke-width="2" stroke-linecap="round"><path d="M228 190 q22 8 30 -14"/><path d="M252 178 l6 -2 l1 7"/></g>' +
      '<text x="196" y="214" font-family="Caveat,cursive" font-size="17" fill="#b03a2e">vos photos ici</text>' +
      '<g transform="translate(272 26) rotate(12)"><path d="M-4 30 L10 -14 L18 -11 L4 33 Z" fill="#f2d16b" stroke="#2b2b2b" stroke-width="1.5"/><path d="M-4 30 L4 33 L-2 40 Z" fill="#e8c9a0" stroke="#2b2b2b" stroke-width="1.5"/></g>' +
      '</svg>';
  }

  /* ---------- Dessin de l'esquisse ---------- */
  function dessiner(c) {
    var hl = SURLIGNE[c.couleur] || SURLIGNE.ocean;
    var a = function (s) { return c.sections.indexOf(s) !== -1; };
    var slug = c.nom.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'votre-entreprise';
    $('e-adresse').textContent = slug + '.fr';
    var nav = ['Accueil', a('produits') ? 'Boutique' : 'Services', a('carte') ? 'La carte' : '', a('galerie') ? 'Galerie' : '', 'Contact'].filter(Boolean);

    var h = '<div class="ek" style="--hl:' + hl + '">' +
      '<div class="ek-mot">✎ Esquisse : le vrai site se dessine avec vous</div>' +
      '<div class="ek-haut"><div class="ek-logo"><i>' + ico(c.icone) + '</i>' + esc(c.nom) + '<span class="ek-note cote">← votre logo</span></div>' +
      '<div class="ek-nav">' + nav.map(function (n) { return '<span>' + esc(n) + '</span>'; }).join('') + '</div>' +
      '<span class="ek-bouton petit">' + esc(c.cta) + '</span></div>' +
      '<div class="ek-hero"><div><div class="ek-kicker">' + esc(c.slogan) + '</div><h4>' + esc(c.titre) + '</h4><p>' + esc(c.intro) + '</p>' +
      '<span class="ek-bouton">' + esc(c.cta) + '</span><span class="ek-lien">En savoir plus →</span>' +
      '<span class="ek-note bloc">accroche à affiner ensemble ✎</span></div>' + croquis(hl) + '</div>';

    if (a('produits') && c.produits.length) {
      h += '<section><h5>La boutique <span class="ek-note">vos produits, vos prix</span></h5><div class="ek-cartes">' +
        c.produits.map(function (p) { return '<div class="ek-boite"><div class="ek-img"></div><b>' + esc(p.nom) + '</b><small>' + esc(p.texte) + '</small><span class="ek-prix">Prix à définir</span><span class="ek-bouton petit">Ajouter au panier</span></div>'; }).join('') +
        '</div></section>';
    }
    h += '<section><h5>' + (a('produits') ? 'Nos engagements' : 'Nos services') + '</h5><div class="ek-cartes">' +
      c.services.map(function (s) { return '<div class="ek-boite"><span class="ek-ico">' + ico(s.icone) + '</span><b>' + esc(s.titre) + '</b><small>' + esc(s.texte) + '</small></div>'; }).join('') +
      '</div></section>';
    if (a('carte') && c.carte.length) {
      h += '<section><h5>La carte <span class="ek-note">vos plats, vos prix</span></h5><div class="ek-menu">' +
        c.carte.map(function (k) { return '<div><h6>' + esc(k.categorie) + '</h6><ul>' + k.plats.map(function (p) { return '<li>' + esc(p) + '</li>'; }).join('') + '</ul></div>'; }).join('') +
        '</div></section>';
    }
    if (a('galerie') && c.galerie.length) {
      h += '<section><h5>En images <span class="ek-note">vos vraies photos</span></h5><div class="ek-gal">' +
        c.galerie.map(function (g) { return '<div><span>' + esc(g) + '</span></div>'; }).join('') + '</div></section>';
    }
    h += '<section><h5>À propos</h5><p style="margin:0;max-width:65ch">' + esc(c.apropos) + '</p>' +
      (a('zone') && c.communes.length ? '<div class="ek-zone">' + c.communes.map(function (x) { return '<span>📍 ' + esc(x) + '</span>'; }).join('') + '</div>' : '') + '</section>';
    h += '<section><h5>Questions fréquentes</h5><ul class="ek-faq">' +
      c.faq.map(function (x) { return '<li><b>' + esc(x.q) + '</b><span>' + esc(x.r) + '</span></li>'; }).join('') + '</ul></section>';
    h += '<section><h5>Contact</h5><div class="ek-form"><span class="ek-champ">Votre nom</span><span class="ek-champ">Votre e-mail</span><span class="ek-champ large">Votre message</span></div><span class="ek-bouton">Envoyer</span></section>';
    h += '<div class="ek-bas"><span>© ' + esc(c.nom) + ' · ' + esc(c.ville) + '</span><span>Site réalisé par Pertec</span></div></div>';
    ecran.innerHTML = h;
    ecran.scrollTop = 0;

    // Formule conseillée, pages, lien vers le devis
    var f = T.formules[c.type];
    var offre = f
      ? '<strong>' + esc(f.label) + ' · ' + esc(f.mensuel) + ' €/mois</strong>'
      : '<strong>Outil sur mesure · sur devis</strong>';
    var lien = f ? '/devis?f=' + encodeURIComponent(c.type) : '/sur-mesure';
    $('e-resume').innerHTML =
      '<div><h3>Formule conseillée</h3>' + offre + '<p>' + esc(c.raison) + '</p></div>' +
      '<div><h3>Pages proposées</h3><ul>' + c.pages.map(function (p) { return '<li>' + esc(p) + '</li>'; }).join('') + '</ul></div>' +
      '<div><h3>Étape suivante</h3><p style="margin:0 0 6px">' + (f ? 'Le devis détaillé reprend cette formule, à ajuster en 2 minutes.' : 'Décrivez votre besoin, je vous réponds sous 24 h.') + '</p>' +
      '<a href="' + lien + '" data-suivi="Esquisse : vers le devis">' + (f ? 'Voir mon devis détaillé →' : 'En savoir plus →') + '</a></div>';
  }

  /* ---------- Formulaire ---------- */
  function compter() { $('e-compte').textContent = desc.value.length; }
  desc.addEventListener('input', compter);
  Array.prototype.forEach.call(racine.querySelectorAll('[data-exemple]'), function (b) {
    b.addEventListener('click', function () { desc.value = b.getAttribute('data-exemple'); compter(); desc.focus(); });
  });

  Array.prototype.forEach.call(racine.querySelectorAll('.e-vues button'), function (b) {
    b.addEventListener('click', function () {
      cadre.setAttribute('data-vue', b.getAttribute('data-vue'));
      Array.prototype.forEach.call(racine.querySelectorAll('.e-vues button'), function (x) { x.setAttribute('aria-pressed', String(x === b)); });
    });
  });

  var enCours = false;
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    if (enCours) return;
    var texte = desc.value.trim(), nom = $('e-nom').value.trim(), ville = $('e-ville').value.trim();
    if (texte.length < 15) { statut.textContent = 'Décrivez votre projet en une ou deux phrases.'; desc.focus(); return; }
    // Repris dans le devis si le visiteur y va ensuite
    try { sessionStorage.setItem('pertec_esquisse', texte); } catch (e) {}

    var secours = generique(texte, nom, ville);
    var fin = function (c, ia) {
      dessiner(c);
      enCours = false; btn.disabled = false; cadre.classList.remove('e-occupe');
      if (window.pertecSuivi) window.pertecSuivi('Esquisse', (ia ? 'IA · ' : 'générique · ') + c.type);
      if (window.matchMedia('(max-width: 960px)').matches) cadre.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };
    if (!T.ia || !window.fetch) {
      fin(secours, false);
      statut.textContent = 'Voici une première esquisse. Pour la version détaillée, décrivez votre projet dans le devis.';
      return;
    }
    enCours = true; btn.disabled = true; cadre.classList.add('e-occupe');
    statut.textContent = 'Je dessine votre esquisse…';
    var t0 = Date.now();
    fetch('/esquisse.php', {
      method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin',
      body: JSON.stringify({ description: texte, nom: nom, ville: ville })
    }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, code: r.status, j: j }; }); })
      .then(function (r) {
        if (r.ok && r.j && r.j.esquisse) {
          fin(r.j.esquisse, true);
          statut.textContent = 'Esquisse prête en ' + ((Date.now() - t0) / 1000).toFixed(1).replace('.', ',') + ' s. Faites défiler la page dessinée.';
        } else {
          fin(secours, false);
          statut.textContent = r.code === 400 && r.j && r.j.erreur ? r.j.erreur
            : r.code === 429 ? 'Beaucoup d\'esquisses aujourd\'hui : voici une version simplifiée.'
            : 'Voici une version simplifiée de votre esquisse.';
        }
      })
      .catch(function () { fin(secours, false); statut.textContent = 'Voici une version simplifiée de votre esquisse.'; });
  });

  // Premier dessin quand la section approche, pour ne rien charger (polices comprises) avant
  var premier = function () { dessiner(generique(racine.querySelector('[data-exemple]').getAttribute('data-exemple'), '', '')); };
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (e) {
      if (e[0].isIntersecting) { io.disconnect(); if (!ecran.firstChild) premier(); }
    }, { rootMargin: '400px' });
    io.observe(racine);
  } else {
    premier();
  }
})();
