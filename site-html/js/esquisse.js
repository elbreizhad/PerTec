/**
 * Esquisse de site, reliée au devis (/devis) - Pertec.fr
 *
 * Sens 1 : le visiteur décrit son projet ; /esquisse.php renvoie les textes de l'esquisse
 *          et la formule + les options conseillées, appliquées au simulateur.
 * Sens 2 : chaque choix du simulateur (formule, options) redessine l'esquisse, sans appel.
 * Sans IA (désactivée, quota, erreur), le contenu vient de mots-clés.
 * Tout texte est échappé avant d'entrer dans le HTML.
 */
(function () {
  'use strict';
  var T = null;  // données du simulateur (formules, options), fournies par la page

  var SURLIGNE = { sobre: '#bcd3ea', chaleureux: '#f6c9a8', moderne: '#d3c8f7', nature: '#bfe2cb', elegant: '#ecc6d4', ocean: '#bcdcf7', ardoise: '#d3dae3' };
  var ICONES = { outil: '🔧', maison: '🏠', eclair: '⚡', goutte: '💧', flamme: '🔥', feuille: '🌿', fleur: '🌸', calendrier: '📅', bouclier: '🛡️', camion: '🚚',
    ciseaux: '✂️', coeur: '❤️', etoile: '⭐', pinceau: '🖌️', cle: '🔑', horloge: '⏱️', couverts: '🍽️', cafe: '☕', pain: '🥖', voiture: '🚗', patte: '🐾',
    livre: '📘', camera: '📷', cadeau: '🎁', bougie: '🕯️', sport: '🏋️', sante: '🩺', ordinateur: '💻', musique: '🎵', panier: '🧺', diplome: '🎓', soleil: '☀️' };

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
  }
  function ico(k) { return ICONES[k] || ICONES.etoile; }

  /* ---------- Contenu générique, sans IA : quelques mots-clés ---------- */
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
  // « à Évreux », « sur strasbourg », « près de Vernon » : la ville, avec une majuscule
  var PAS_VILLE = /^(internet|mesure|place|rendez|google|facebook|instagram|devis|le|la|les|un|une|des|mon|ma|mes|notre|nos|tout|toute|tous|domicile|distance|moi|nous|vous)$/i;
  function trouverVille(texte) {
    var re = /(?:^|\s)(?:à|a|sur|près de|autour d'|vers)\s+([A-Za-zÀ-ÿ][\wÀ-ÿ'-]+)/gi, m;
    while ((m = re.exec(texte))) {
      var v = m[1].replace(/['-]+$/, '');
      if (v.length > 2 && !PAS_VILLE.test(v.split(/['-]/)[0])) {
        return v.split('-').map(function (x) { return /^(sur|sous|en|de|du|la|le|les|lès)$/i.test(x) ? x.toLowerCase() : x.charAt(0).toUpperCase() + x.slice(1); }).join('-');
      }
    }
    return '';
  }

  function generique(texte, nomIn, villeIn) {
    var metier = 'Votre activité', icone = 'etoile', couleur = 'ocean';
    for (var i = 0; i < MOTS.length; i++) {
      if (MOTS[i][0].test(texte)) { metier = MOTS[i][1]; icone = MOTS[i][2]; couleur = MOTS[i][3]; break; }
    }
    var ville = villeIn || trouverVille(texte) || 'votre ville';
    var nom = nomIn || 'Votre entreprise';
    // Vendre en magasin n'est pas vendre en ligne, et ce que le client écarte ne compte pas
    var refuseVente = /\b(pas|sans|aucune?|ni|jamais)\s+(?:de |d'|du |la |une? |besoin (?:de |d'|du )?(?:la |une? )?)?(?:site )?(?:e-?commerce|boutique en ligne|vente (?:en ligne|sur (?:internet|le site))|vendre en ligne|paiement en ligne|panier)/i.test(texte);
    var vente = !refuseVente && /vendre en ligne|vente en ligne|vendre sur (?:internet|le site)|boutique en ligne|e-?commerce|command\w*[^.]{0,30}en ligne|livraison|panier|paiement en ligne/i.test(texte);
    var resa = /r[ée]serv|rendez-vous|cr[ée]neau/i.test(texte);
    var visibilite = /r[ée]f[ée]renc|google|nouveaux clients|visibilit/i.test(texte);
    var resto = /carte|menu|restau|cr[êe]pe/i.test(texte);
    var visuel = /montrer|photo|r[ée]alisation|composition|ambiance|galerie|chantier/i.test(texte);
    var app = /planning|espace client|application|logiciel|outil interne/i.test(texte);
    var type = vente ? 'ecommerce' : app ? 'surmesure' : resa ? 'complet' : visibilite ? 'pro' : 'vitrine';
    var options = [];
    if (/secteur|alentours|d[ée]partement|tout l[ea] |je me d[ée]place|communes/i.test(texte) && type !== 'surmesure') options.push({ cle: type === 'vitrine' ? 'villes' : 'villes', raison: 'Vous intervenez sur un secteur : une page par ville aide à être trouvé.' });
    if (/anglais|english|touris|[ée]tranger/i.test(texte)) options.push({ cle: 'multilingue', raison: 'Vous parlez d\'une clientèle étrangère.' });
    if (/pas (encore )?de logo|sans logo/i.test(texte)) options.push({ cle: 'logo', raison: 'Vous n\'avez pas encore de logo.' });
    var sections = [];
    if (vente) sections.push('produits');
    if (resto) sections.push('carte');
    if (visuel) sections.push('galerie');
    sections.push('zone');
    return {
      nom: nom, metier: metier, ville: ville, icone: icone, type: type, couleur: couleur,
      raison: vente ? 'Vous parlez de vendre en ligne : il faut un panier et le paiement.'
        : app ? 'Votre besoin ressemble à un outil métier : on en parle ensemble.'
        : resa ? 'La réservation en ligne est comprise dans le Site Complet.'
        : visibilite ? 'Pour être trouvé sur Google : une page par prestation et des textes rédigés pour le référencement.'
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
      pages: [],
      options: options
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

  /* ---------- Ce que la sélection du devis ajoute au site ---------- */
  function fonctions(S) {
    var f = S.f, a = function (g, k) { return S[g].indexOf(k) !== -1; };
    var g = T.montee[f];
    var villes = (T.formules[f].v || 0);
    if (g) S.montee.forEach(function (k) { if (g.opts[k] && g.opts[k].v) villes += g.opts[k].v; });
    S.plus.forEach(function (k) { if (T.plus[k] && T.plus[k].v) villes += T.plus[k].v; });
    var avance = f === 'complet' || f === 'ecommerce';
    return {
      pages5: a('montee', 'pages5'),
      redaction: a('montee', 'redaction') || f !== 'vitrine',      // textes rédigés pour Google dès le Site Pro
      prestations: f !== 'vitrine',                                // une page par prestation
      devisForm: f !== 'vitrine',                                  // formulaire de devis détaillé
      villes: villes,
      avis: avance, faq: avance, recrutement: avance, blog: avance || a('rec', 'articles'),
      resa: f === 'complet',
      boutique: f === 'ecommerce',
      assistant: a('rec', 'assistant') || !!(T.rec.assistant && T.rec.assistant.in && T.rec.assistant.in.indexOf(f) !== -1),
      simulateur: a('plus', 'simulateur'), agence: a('plus', 'agence'), multilingue: a('plus', 'multilingue'),
      articles: a('rec', 'articles'), reseaux: a('rec', 'reseaux'), seo: a('rec', 'seo'),
      logo: a('uni', 'logo'), shooting: a('uni', 'shooting'), gmb: a('uni', 'gmb')
    };
  }

  /* ---------- Dessin ---------- */
  var avant = {};

  function html(c, S) {
    var F = fonctions(S);
    var hl = SURLIGNE[c.couleur] || SURLIGNE.ocean;
    var sec = function (s) { return c.sections.indexOf(s) !== -1; };
    var o = function (cle, cond) { return cond ? ' data-o="' + cle + '"' : ''; };
    var nouveau = function (cle) { return avant[cle] === false ? ' ek-nouveau' : ''; };
    var metier = c.metier || 'Votre métier';

    var nav = ['Accueil', F.boutique ? 'Boutique' : (F.prestations ? 'Prestations ▾' : 'Services')];
    if (sec('carte')) nav.push('La carte');
    if (sec('galerie') || F.shooting) nav.push('Galerie');
    if (F.pages5) nav.push('Réalisations', 'Équipe');
    if (F.villes) nav.push('Zones');
    if (F.blog) nav.push(F.articles ? 'Conseils' : 'Actualités');
    if (F.recrutement) nav.push('Recrutement');
    nav.push('Contact');

    var h = '<div class="ek" style="--hl:' + hl + '">' +
      '<div class="ek-mot">✎ Esquisse : le vrai site se dessine avec vous</div>' +
      '<div class="ek-haut"><div class="ek-logo"><i>' + ico(c.icone) + '</i>' + esc(c.nom) +
      '<span class="ek-note cote' + nouveau('logo') + '">' + (F.logo ? '← logo créé pour vous' : '← votre logo') + '</span></div>' +
      '<div class="ek-nav">' + nav.map(function (n) { return '<span>' + esc(n) + '</span>'; }).join('') + '</div>' +
      '<div class="ek-actions">' +
      (F.multilingue ? '<span class="ek-langues' + nouveau('multilingue') + '">FR · EN</span>' : '') +
      (F.boutique ? '<span class="ek-panier">🧺 Panier</span>' : '') +
      '<span class="ek-bouton petit">' + esc(c.cta) + '</span></div></div>';

    h += '<div class="ek-hero"><div><div class="ek-kicker">' + esc(c.slogan) + '</div><h4>' + esc(c.titre) + '</h4><p>' + esc(c.intro) + '</p>' +
      '<span class="ek-bouton">' + esc(c.cta) + '</span><span class="ek-lien">En savoir plus →</span>' +
      '<span class="ek-note bloc' + nouveau('redaction') + '">' + (F.redaction ? 'textes rédigés pour Google ✓' : 'accroche à affiner ensemble ✎') + '</span></div>' + croquis(hl) + '</div>';

    if (F.boutique && c.produits.length) {
      h += '<section><h5>La boutique <span class="ek-note">vos produits, vos prix</span></h5><div class="ek-cartes">' +
        c.produits.map(function (p) { return '<div class="ek-boite"><div class="ek-img"></div><b>' + esc(p.nom) + '</b><small>' + esc(p.texte) + '</small><span class="ek-prix">Prix à définir</span><span class="ek-bouton petit">Ajouter au panier</span></div>'; }).join('') +
        '</div></section>';
    }
    h += '<section><h5>' + (F.boutique ? 'Nos engagements' : F.prestations ? 'Nos prestations <span class="ek-note">une page chacune</span>' : 'Nos services') + '</h5><div class="ek-cartes">' +
      c.services.map(function (s) { return '<div class="ek-boite"><span class="ek-ico">' + ico(s.icone) + '</span><b>' + esc(s.titre) + '</b><small>' + esc(s.texte) + '</small></div>'; }).join('') +
      '</div></section>';
    if (!F.boutique && sec('produits') && c.produits.length) {
      h += '<section><h5>Nos produits <span class="ek-note">vente en ligne : formule E-commerce</span></h5><div class="ek-cartes">' +
        c.produits.map(function (p) { return '<div class="ek-boite"><div class="ek-img"></div><b>' + esc(p.nom) + '</b><small>' + esc(p.texte) + '</small></div>'; }).join('') + '</div></section>';
    }
    if (F.resa) {
      h += '<section' + o('resa', 1) + ' class="' + nouveau('resa') + '"><h5>Réserver en ligne</h5><div class="ek-creneaux"><span class="ek-boite">Mar · 12:00</span><span class="ek-boite">Mar · 19:30</span><span class="ek-boite">Mer · 20:00</span></div><span class="ek-note bloc">créneaux libres en temps réel</span></section>';
    }
    if (sec('carte') && c.carte.length) {
      h += '<section><h5>La carte <span class="ek-note">vos plats, vos prix</span></h5><div class="ek-menu">' +
        c.carte.map(function (k) { return '<div><h6>' + esc(k.categorie) + '</h6><ul>' + k.plats.map(function (p) { return '<li>' + esc(p) + '</li>'; }).join('') + '</ul></div>'; }).join('') +
        '</div></section>';
    }
    if (F.simulateur || F.devisForm) {
      h += '<section class="' + nouveau('simulateur') + '"><h5>' + (F.simulateur ? 'Votre devis en 2 minutes' : 'Demander un devis') + '</h5><div class="ek-form">' +
        '<span class="ek-champ">Votre besoin ▾</span><span class="ek-champ">Code postal</span>' +
        (F.simulateur ? '<span class="ek-champ large">Prix calculé : … €  → devis PDF par e-mail</span>' : '<span class="ek-champ large">Décrivez votre demande</span>') +
        '</div><span class="ek-bouton">' + (F.simulateur ? 'Recevoir mon devis' : 'Envoyer ma demande') + '</span>' +
        (F.simulateur ? '<span class="ek-note bloc">comme le devis de cette page</span>' : '') + '</section>';
    }
    if (sec('galerie') || F.shooting) {
      var legendes = c.galerie.length ? c.galerie : ['Photo 1', 'Photo 2', 'Photo 3', 'Photo 4', 'Photo 5', 'Photo 6'];
      h += '<section class="' + nouveau('shooting') + '"><h5>En images <span class="ek-note">' + (F.shooting ? 'photos pro (shooting compris)' : 'vos vraies photos') + '</span></h5><div class="ek-gal">' +
        legendes.map(function (g) { return '<div><span>' + esc(g) + '</span></div>'; }).join('') + '</div></section>';
    }
    if (F.villes) {
      var noms = c.communes.slice(0);
      for (var i = noms.length; i < F.villes; i++) noms.push('Ville ' + (i + 1));
      h += '<section class="' + nouveau('villes') + '"><h5>Près de chez vous <span class="ek-note">' + F.villes + ' pages villes</span></h5><div class="ek-zone">' +
        noms.slice(0, F.villes).map(function (v) { return '<span>' + esc(metier) + ' à ' + esc(v) + '</span>'; }).join('') + '</div></section>';
    }
    if (F.agence) {
      h += '<section class="' + nouveau('agence') + '"><h5>Nos agences</h5><div class="ek-cartes"><div class="ek-boite"><b>' + esc(c.ville) + '</b><small>Adresse · horaires · carte</small></div><div class="ek-boite"><b>Seconde agence</b><small>Adresse · horaires · carte</small></div></div></section>';
    }
    if (F.avis) {
      h += '<section class="' + nouveau('avis') + '"><h5>Avis Google</h5><div class="ek-cartes"><div class="ek-boite"><b>★★★★★</b><small>Vos avis clients, repris de votre fiche Google.</small></div><div class="ek-boite"><b>★★★★★</b><small>Mis à jour automatiquement.</small></div></div></section>';
    }
    h += '<section><h5>À propos</h5><p style="margin:0;max-width:65ch">' + esc(c.apropos) + '</p>' +
      (sec('zone') && c.communes.length ? '<div class="ek-zone">' + c.communes.map(function (x) { return '<span>📍 ' + esc(x) + '</span>'; }).join('') + '</div>' : '') + '</section>';
    if (F.articles || F.blog) {
      h += '<section class="' + nouveau('articles') + '"><h5>' + (F.articles ? 'Le conseil du mois' : 'Actualités') + '</h5><div class="ek-cartes"><div class="ek-boite"><div class="ek-img"></div><b>' + (F.articles ? 'Un article rédigé chaque mois' : 'Vos nouvelles') + '</b><small>' + esc(metier) + ' : conseils et actualités.</small></div></div></section>';
    }
    if (F.faq) {
      h += '<section><h5>Questions fréquentes</h5><ul class="ek-faq">' +
        c.faq.map(function (x) { return '<li><b>' + esc(x.q) + '</b><span>' + esc(x.r) + '</span></li>'; }).join('') + '</ul></section>';
    }
    if (F.recrutement) {
      h += '<section><h5>On recrute</h5><div class="ek-form"><span class="ek-champ">Poste souhaité</span><span class="ek-champ">Déposer mon CV 📎</span></div></section>';
    }
    h += '<section><h5>Contact</h5><div class="ek-form"><span class="ek-champ">Votre nom</span><span class="ek-champ">Votre e-mail</span><span class="ek-champ large">Votre message</span></div><span class="ek-bouton">Envoyer</span></section>';
    h += '<div class="ek-bas"><span>© ' + esc(c.nom) + ' · ' + esc(c.ville) + '</span><span>' +
      (F.gmb ? '<b class="' + nouveau('gmb') + '">📍 Fiche Google</b> ' : '') +
      (F.reseaux ? '<b class="' + nouveau('reseaux') + '">ⓕ ⓘ ⓛ</b> ' : '') +
      (F.seo ? '<b class="' + nouveau('seo') + '">suivi Google mensuel</b> ' : '') +
      'Site réalisé par Pertec</span></div>';
    if (F.assistant) h += '<div class="ek-bulle' + nouveau('assistant') + '"><span>Bonjour ! Une question sur nos services ?</span><i>💬</i></div>';
    h += '</div>';

    // Ce qui vient d'apparaître (pour le surligner au prochain dessin) : on retient l'état
    avant = {};
    ['logo', 'multilingue', 'redaction', 'resa', 'simulateur', 'shooting', 'villes', 'agence', 'avis', 'articles', 'gmb', 'reseaux', 'seo', 'assistant'].forEach(function (k) {
      avant[k] = k === 'simulateur' ? !!F.simulateur : k === 'villes' ? !!F.villes : !!F[k];
    });
    return h;
  }

  /* Dessin seul, sans surlignage : utilisé par l'admin pour revoir l'esquisse d'un devis reçu. */
  window.pertecEsquisse = {
    dessiner: function (c, S, donnees) { T = donnees; avant = {}; return html(c, S); },
    generique: generique
  };

  /* ================= Page /devis : esquisse et devis reliés ================= */
  var D = window.pertecDevis;
  var racine = document.getElementById('esquisse');
  if (!D || !racine || !document.getElementById('e-form')) return;
  T = D.donnees;
  var E = {};
  try { E = JSON.parse(document.getElementById('esquisse-data').textContent); } catch (e) {}

  var $ = function (id) { return document.getElementById(id); };
  var form = $('e-form'), desc = $('e-desc'), btn = $('e-go'), statut = $('e-statut');
  var mini = $('e-mini-ecran'), grand = $('e-grand'), dialogue = $('e-dialogue');
  var C = null, Sdernier = null;

  // Vignette : l'esquisse en version ordinateur (1100 px), réduite à la largeur du cadre
  var LARGEUR = 1100;
  function echelle() {
    var ek = mini.firstElementChild;
    if (!ek || !mini.clientWidth) return 1;
    var k = mini.clientWidth / LARGEUR;
    ek.style.transform = 'scale(' + k + ')';
    return k;
  }
  if (window.ResizeObserver) new ResizeObserver(function () { echelle(); }).observe(mini);

  function dessiner(animer) {
    if (!C || !Sdernier) return;
    var defil = mini.scrollTop;
    var contenu = html(C, Sdernier);
    mini.innerHTML = contenu;
    mini.firstChild.classList.add('ek-fixe');
    var k = echelle();
    // Ce qui vient d'apparaître est amené dans la vignette ; sinon on reste où on était
    var neuf = animer ? null : mini.querySelector('.ek-nouveau:not(.ek-bulle)');
    mini.scrollTop = animer ? 0 : neuf ? Math.max(0, neuf.offsetTop * k - 24) : defil;
    if (dialogue.open) { grand.innerHTML = contenu; if (!animer) grand.firstChild.classList.add('ek-fixe'); }
    var slug = C.nom.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'votre-entreprise';
    $('e-adresse').textContent = $('e-mini-adresse').textContent = slug + '.fr';
  }

  // Sens 2 : le devis change, l'esquisse suit
  D.surChangement(function (S) {
    var premier = !Sdernier;
    Sdernier = S;
    if (!C) C = generique('', '', '');
    if (premier) { avant = {}; html(C, S); }  // état de départ, sans surlignage
    dessiner(premier);
  });

  /* ---------- Sens 1 : la description règle le devis ---------- */
  function conseiller(c, ia) {
    var cle = c.type, f = T.formules[cle];
    var opts = (c.options || []).filter(function (o) { return T.plus[o.cle] || T.rec[o.cle] || T.uni[o.cle] || (T.montee[cle] && T.montee[cle].opts[o.cle]); });
    var nomOpt = function (k) {
      var g = T.montee[cle];
      return (g && g.opts[k] && g.opts[k].label) || (T.plus[k] && T.plus[k].label) || (T.rec[k] && T.rec[k].label) || (T.uni[k] && T.uni[k].label) || k;
    };
    var box = $('e-conseil');
    if (f) {
      D.appliquer(cle, opts.map(function (o) { return o.cle; }));
      box.innerHTML = '<p class="e-conseil-titre">' + (ia ? 'Ce que je vous conseille' : 'Première suggestion') + ', déjà réglé dans le devis ci-dessous :</p><ul>' +
        '<li><b>' + esc(f.label) + '</b> : ' + esc(c.raison) + '</li>' +
        opts.map(function (o) { return '<li><b>' + esc(nomOpt(o.cle)) + '</b> : ' + esc(o.raison) + '</li>'; }).join('') +
        '</ul><p class="e-conseil-pied">Ajustez librement : l\'esquisse suit vos choix.' + (ia ? '' : ' Pour un conseil sur mesure, précisez votre projet dans le message du devis.') + '</p>';
    } else {
      box.innerHTML = '<p class="e-conseil-titre">Votre projet ressemble à un outil métier (planning, espace client…)</p>' +
        '<p class="e-conseil-pied">' + esc(c.raison) + ' <a href="/sur-mesure">Voir les outils sur mesure</a>. Le devis ci-dessous concerne le site internet qui l\'accompagne.</p>';
    }
    box.hidden = false;
  }

  function remplirFormulaire(texte, nom, ville) {
    var msg = $('d-message');
    if (msg && (!msg.value || msg.value === remplirFormulaire.dernier)) { msg.value = texte; remplirFormulaire.dernier = texte; }
    if (nom && $('d-entreprise') && !$('d-entreprise').value) $('d-entreprise').value = nom;
    if (ville && $('d-ville') && !$('d-ville').value) $('d-ville').value = ville;
  }

  function compter() { $('e-compte').textContent = desc.value.length; }
  desc.addEventListener('input', compter);
  Array.prototype.forEach.call(racine.querySelectorAll('[data-exemple]'), function (b) {
    b.addEventListener('click', function () { desc.value = b.getAttribute('data-exemple'); compter(); desc.focus(); });
  });

  var petit = window.matchMedia('(max-width: 900px)');
  var enCours = false;
  function lancer() {
    if (enCours) return;
    var texte = desc.value.trim(), nom = $('e-nom').value.trim(), ville = $('e-ville').value.trim();
    if (texte.length < 15) { statut.textContent = 'Décrivez votre projet en une ou deux phrases.'; desc.focus(); return; }
    var secours = generique(texte, nom, ville);
    var fin = function (c, ia, message) {
      C = c; avant = {};
      // Joint au devis envoyé : l'admin revoit la même esquisse (l'IA est revérifiée côté serveur)
      if ($('d-esquisse')) $('d-esquisse').value = JSON.stringify({ description: texte, nom: nom, ville: ville, donnees: c });
      conseiller(c, ia);            // règle le devis : l'esquisse se redessine via surChangement
      dessiner(true);
      remplirFormulaire(texte, nom, c.ville !== 'votre ville' ? (ville || c.ville) : ville);
      statut.textContent = message;
      enCours = false; btn.disabled = false; $('e-mini').classList.remove('e-occupe');
      if (window.pertecSuivi) window.pertecSuivi('Esquisse', (ia ? 'IA · ' : 'générique · ') + c.type);
      if (petit.matches) ouvrir();
    };
    if (!E.ia || !window.fetch) { fin(secours, false, 'Voici une première esquisse, et le devis réglé en conséquence.'); return; }
    enCours = true; btn.disabled = true; $('e-mini').classList.add('e-occupe');
    statut.textContent = 'Je dessine votre esquisse…';
    fetch('/esquisse.php', {
      method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin',
      body: JSON.stringify({ description: texte, nom: nom, ville: ville })
    }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, code: r.status, j: j }; }); })
      .then(function (r) {
        if (r.ok && r.j && r.j.esquisse) {
          fin(r.j.esquisse, true, 'Esquisse prête, et le devis est réglé en conséquence.');
        } else {
          fin(secours, false, r.code === 400 && r.j && r.j.erreur ? r.j.erreur
            : r.code === 429 ? 'Beaucoup d\'esquisses aujourd\'hui : voici une version simplifiée.'
            : 'Voici une version simplifiée de votre esquisse.');
        }
      })
      .catch(function () { fin(secours, false, 'Voici une version simplifiée de votre esquisse.'); });
  }
  form.addEventListener('submit', function (ev) { ev.preventDefault(); lancer(); });

  /* ---------- Vue agrandie ---------- */
  function ouvrir() {
    if (!dialogue.showModal) return;
    grand.innerHTML = mini.innerHTML;
    if (grand.firstElementChild) grand.firstElementChild.style.transform = '';
    if (!dialogue.open) dialogue.showModal();
    grand.scrollTop = 0;
  }
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-esquisse-ouvrir]')) { ouvrir(); return; }
    if (e.target.closest('[data-esquisse-fermer]') || e.target === dialogue) { dialogue.close(); return; }
    var v = e.target.closest('.e-vues button');
    if (v) {
      grand.setAttribute('data-vue', v.getAttribute('data-vue'));
      Array.prototype.forEach.call(dialogue.querySelectorAll('.e-vues button'), function (x) { x.setAttribute('aria-pressed', String(x === v)); });
    }
  });
  // Téléphone : vue téléphone d'office dans la vue agrandie
  if (petit.matches) grand.setAttribute('data-vue', 'mobile');

  // Arrivée depuis l'accueil (/devis-detaille?projet=…&go=1#esquisse) : on lance l'esquisse
  if (E.auto && desc.value.trim().length >= 15) {
    if (history.replaceState) history.replaceState(null, '', location.pathname + '#esquisse');
    lancer();
  }
})();
