/**
 * Devis guidé (/devis) - Pertec.fr
 * 5 questions -> formule conseillée (même logique que includes/conseil.php) -> prise de contact légère.
 */
(function () {
  'use strict';
  var data = JSON.parse(document.getElementById('db-data').textContent);
  var Q = data.questions, F = data.formules, R = data.raisons, IA = data.ia;
  var carte = document.getElementById('db');
  var form = document.getElementById('db-form');
  var CLE = 'pertec-devis-beta';

  var S = { step: -1, r: { but: [] }, way: 'conseil', sent: false };
  try { var g = JSON.parse(sessionStorage.getItem(CLE) || 'null'); if (g && g.r) S = g; } catch (e) {}
  function garder() { try { sessionStorage.setItem(CLE, JSON.stringify(S)); } catch (e) {} }

  var ICO = {
    search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    doc: '<path d="M6 3h9l4 4v14H6z"/><path d="M9 12h7M9 16h5"/>',
    cal: '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>',
    cart: '<path d="M3 4h2l2.5 11h10L20 8H7"/><circle cx="9" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/>',
    chat: '<path d="M8 10h8M8 14h5M21 12a8.5 8.5 0 0 1-12.4 7.6L3 21l1.4-5.1A8.5 8.5 0 1 1 21 12z"/>',
    q: '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6M12 17h.01"/>',
    pin: '<path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>',
    map: '<path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2z"/><path d="M9 4v14M15 6v14"/>',
    globe: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
    one: '<rect x="5" y="5" width="14" height="14" rx="3"/>',
    few: '<rect x="3" y="7" width="8" height="8" rx="2"/><rect x="13" y="7" width="8" height="8" rx="2"/>',
    many: '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
    plus: '<path d="M12 4v16M4 12h16"/>',
    redo: '<path d="M20 11a8 8 0 1 0-2.3 5.7M20 4v7h-7"/>',
    month: '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M8 14h2M12 14h2"/>',
    euro: '<path d="M17 6.5A7 7 0 1 0 17 17.5M4 10h9M4 14h9"/>',
    phone: '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
    tune: '<path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/>'
  };
  function ico(n) { return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (ICO[n] || '') + '</svg>'; }
  function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function eur(n) { return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '\u202f'); }

  // Même règles que conseil_calculer() en PHP
  function calculer(r) {
    var but = r.but || [], a = function (k) { return but.indexOf(k) !== -1; };
    var ordre = ['vitrine', 'pro', 'complet', 'ecommerce'], niveau = 0, raisons = [];
    function monte(f, k) { niveau = Math.max(niveau, ordre.indexOf(f)); raisons.push(k); }
    if (a('vente')) monte('ecommerce', 'vente');
    if (a('rdv')) monte('complet', a('vente') ? 'rdv_ecom' : 'rdv');
    if (r.zone === 'villes') monte('complet', 'villes');
    if (r.services === 'beaucoup') monte('complet', 'beaucoup');
    if (a('devis')) monte('pro', 'devis');
    if (r.services === 'moyen') monte('pro', 'moyen');
    if (a('trouve') && !raisons.length) raisons.push('trouve');
    var f = ordre[niveau], iaOpt = false;
    if (a('ia')) {
      if (IA['in'].indexOf(f) !== -1) raisons.push('ia_inclus');
      else if (F[f].m + IA.m > F.complet.m) { f = 'complet'; raisons.push('ia_complet'); }
      else { iaOpt = true; raisons.push('ia_option'); }
    }
    if (!raisons.length) raisons.push('defaut');
    if (r.existant === 'creation' && R.creation) raisons.push('creation');
    if (r.existant === 'oui') raisons.push('existant');
    if (r.paie === 'nsp') raisons.push('paie_nsp');
    var alt = null;
    if (f === 'complet' && !a('rdv') && !a('ia') && r.zone !== 'villes' && r.services !== 'beaucoup') alt = 'pro';
    if (f === 'pro' && !a('devis') && !a('ia')) alt = 'vitrine';
    return { f: f, ia: iaOpt, raisons: raisons, alt: alt };
  }

  function prog() {
    var h = '<div class="db-prog" role="progressbar" aria-valuemin="1" aria-valuemax="' + Q.length + '" aria-valuenow="' + Math.min(S.step + 1, Q.length) + '" aria-label="Progression">';
    for (var i = 0; i < Q.length; i++) h += '<b class="' + (i <= S.step ? 'on' : '') + '"></b>';
    return h + '</div>';
  }
  function haut() { var y = carte.getBoundingClientRect().top; if (y < 70 || y > innerHeight * 0.6) carte.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
  function focusTitre() { var t = carte.querySelector('.db-q'); if (t) { t.setAttribute('tabindex', '-1'); t.focus({ preventScroll: true }); } }

  // Le formulaire est déplacé dans la carte ; on le sort avant chaque redessin pour ne pas le détruire
  function rangerForm() { if (carte.contains(form)) { form.hidden = true; document.querySelector('.db').appendChild(form); } }

  function render(focus) {
    garder();
    if (S.step === -1) return accueil();
    if (S.step === 'appel') return appel(focus);
    if (S.step < Q.length) return question(focus);
    return resultat(focus);
  }

  function accueil() {
    rangerForm();
    carte.innerHTML = '<p class="db-q">Votre prix tout de suite</p><p class="db-aide">Il s\'affiche à l\'écran, sans attendre et sans donner vos coordonnées.</p>' +
      '<div class="db-entrees">' +
      '<button type="button" class="db-entree db-principal" data-go="guide"><span class="db-ic">' + ico('q') + '</span><span><strong>Aidez-moi à choisir</strong><small>5 questions simples, et votre prix s\'affiche avec la formule conseillée.</small></span><span class="db-fl" aria-hidden="true">→</span></button>' +
      '<a class="db-entree" href="/devis-detaille"><span class="db-ic">' + ico('tune') + '</span><span><strong>Je sais ce que je veux</strong><small>Prix en direct, puis devis PDF reçu aussitôt par e-mail.</small></span><span class="db-fl" aria-hidden="true">→</span></a>' +
      '<button type="button" class="db-entree" data-go="appel"><span class="db-ic">' + ico('phone') + '</span><span><strong>Je préfère en parler</strong><small>Je vous rappelle, ou écrivez-moi un message. Réponse sous 24 h ouvrées.</small></span><span class="db-fl" aria-hidden="true">→</span></button>' +
      '</div>';
    carte.querySelector('[data-go=guide]').onclick = function () { S.step = 0; render(true); haut(); };
    carte.querySelector('[data-go=appel]').onclick = function () { S.step = 'appel'; S.way = 'rappel'; S.sent = false; render(true); haut(); };
  }

  function question(focus) {
    rangerForm();
    var q = Q[S.step], v = S.r[q.k];
    var h = prog() + '<p class="db-etape">Question ' + (S.step + 1) + ' sur ' + Q.length + ' · votre prix ' + (S.step === Q.length - 1 ? 'juste après' : 'à la fin') + '</p><p class="db-q">' + esc(q.q) + '</p>' + (q.h ? '<p class="db-aide">' + esc(q.h) + '</p>' : '') + '<div class="db-opts">';
    Object.keys(q.o).forEach(function (id) {
      var o = q.o[id], on = q.multi ? (v || []).indexOf(id) !== -1 : v === id;
      h += '<button type="button" class="db-opt" data-id="' + id + '" aria-pressed="' + on + '"><span class="db-ic">' + ico(o[0]) + '</span><span><strong>' + esc(o[1]) + '</strong>' + (o[2] ? '<small>' + esc(o[2]) + '</small>' : '') + '</span></button>';
    });
    h += '</div><div class="db-nav"><button type="button" class="db-lien" id="db-retour">← Retour</button>' +
      (q.multi ? '<button type="button" class="btn btn-primary" id="db-suite"' + ((v || []).length ? '' : ' disabled') + '>Continuer</button>' : '') + '</div>';
    carte.innerHTML = h;
    carte.querySelectorAll('.db-opt').forEach(function (b) {
      b.onclick = function () {
        var id = b.dataset.id;
        if (q.multi) {
          var arr = (S.r[q.k] || []).slice();
          if (id === 'nsp') arr = arr.indexOf('nsp') !== -1 ? [] : ['nsp'];
          else { arr = arr.filter(function (x) { return x !== 'nsp'; }); arr = arr.indexOf(id) !== -1 ? arr.filter(function (x) { return x !== id; }) : arr.concat(id); }
          S.r[q.k] = arr; render(false);
          var nb = carte.querySelector('[data-id="' + id + '"]'); if (nb) nb.focus();
        } else { S.r[q.k] = id; S.step++; render(true); haut(); }
      };
    });
    document.getElementById('db-retour').onclick = function () { S.step--; render(true); };
    var s = document.getElementById('db-suite'); if (s) s.onclick = function () { S.step++; render(true); haut(); };
    if (focus) focusTitre();
  }

  function prixHtml(c) {
    var f = F[c.f];
    if (S.r.paie === 'achat') {
      var mt = c.f === 'ecommerce' ? data.maint.mE : data.maint.m;
      return '<p class="db-prix">' + eur(f.a) + ' €<small> une fois</small></p><p class="db-sous">Puis maintenance dès ' + mt + ' €/mois, ' + data.maint.min + ' mois minimum' + (c.ia ? ' · assistant IA ' + IA.m + ' €/mois' : '') + '</p>';
    }
    return '<p class="db-prix">' + (f.m + (c.ia ? IA.m : 0)) + ' €<small>/mois tout compris</small></p><p class="db-sous">Location, engagement ' + data.engagement + ' mois, puis sans engagement' + (S.r.paie === 'nsp' ? ' · ou ' + eur(f.a) + ' € à l\'achat' : '') + '</p>';
  }

  function resultat(focus) {
    rangerForm();
    var c = calculer(S.r), f = F[c.f];
    var pages = 'Jusqu\'à ' + f.p + ' pages' + (f.v ? ' + ' + f.v + ' pages villes' : '') + (c.f === 'ecommerce' ? ' + boutique' : '');
    var lien = '/devis-detaille?f=' + c.f + (c.ia ? '&rec=assistant' : '') + (S.r.paie === 'achat' ? '&mode=achat' : S.r.paie && S.r.paie !== 'nsp' ? '&mode=location' : '');
    var ways = [['conseil', 'Recevoir ce conseil par e-mail'], ['rappel', 'Être rappelé'], ['message', 'Écrire un message']];
    if (data.assistant) ways.push(['ia', 'Poser une question']);
    var h = prog() + '<span class="db-tag">Votre prix et mon conseil</span>' +
      '<div class="db-res-h"><p class="db-q db-formule">' + esc(f.n) + (c.ia ? ' + assistant IA' : '') + '</p>' + prixHtml(c) + '</div>' +
      '<p class="db-sous">' + pages + '</p>' +
      '<ul class="db-pourquoi">' + c.raisons.map(function (k) { return '<li>' + esc(R[k]) + '</li>'; }).join('') + '</ul>' +
      '<ul class="db-inclus"><li>Création sur mesure</li><li>Hébergement</li><li>Nom de domaine</li><li>Modifications' + (S.r.paie === 'achat' ? '' : ' illimitées') + '</li><li>100/100 PageSpeed garanti</li></ul>' +
      (c.alt ? '<p class="db-alt">Budget serré ? Le <strong>' + esc(F[c.alt].n) + '</strong> à ' + F[c.alt].m + ' €/mois fait déjà l\'essentiel. On peut commencer par là et monter plus tard.</p>' : '') +
      '<div class="db-pdf"><a class="btn btn-primary" href="' + lien + '">Recevoir mon devis PDF</a><small>Vérifiez les options, laissez votre e-mail : votre devis numéroté arrive aussitôt.</small></div>' +
      '<div class="db-garder"><p class="db-garder-t">Vous préférez en parler d\'abord ?</p><p class="db-sous">Choisissez ce qui vous arrange, rien n\'est engageant. Je vous recontacte sous 24 h ouvrées.</p>' +
      '<div class="db-ways" role="group" aria-label="Comment garder le contact">' + ways.map(function (w) { return '<button type="button" class="db-way" data-w="' + w[0] + '" aria-pressed="' + (S.way === w[0]) + '">' + w[1] + '</button>'; }).join('') + '</div>' +
      '<div id="db-way"></div></div>' +
      '<details class="db-lexique"><summary>Les mots techniques, en clair</summary><dl>' +
      '<dt>Hébergement</dt><dd>L\'ordinateur, toujours allumé, où votre site est stocké pour être visible jour et nuit. Compris.</dd>' +
      '<dt>Nom de domaine</dt><dd>Votre adresse sur internet, comme « mon-entreprise.fr ». Compris.</dd>' +
      '<dt>Référencement</dt><dd>Tout ce qui aide Google à vous montrer quand quelqu\'un cherche votre métier près de chez lui.</dd>' +
      '<dt>Pages villes</dt><dd>Une page par ville que vous couvrez, pour ressortir sur « votre métier + cette ville ».</dd>' +
      '<dt>PageSpeed</dt><dd>L\'outil de Google qui note la vitesse et la qualité d\'un site sur 100. <a href="/referencement#garantie">La garantie</a>.</dd>' +
      '</dl></details>' +
      '<div class="db-nav"><button type="button" class="db-lien" id="db-refaire">Refaire le questionnaire</button></div>';
    carte.innerHTML = h;
    carte.querySelectorAll('.db-way').forEach(function (b) { b.onclick = function () { S.way = b.dataset.w; S.sent = false; garder(); resultat(false); var nb = carte.querySelector('[data-w="' + S.way + '"]'); if (nb) nb.focus(); }; });
    document.getElementById('db-refaire').onclick = function () { S = { step: 0, r: { but: [] }, way: 'conseil', sent: false }; render(true); haut(); };
    contact(document.getElementById('db-way'), c);
    if (focus) focusTitre();
  }

  function appel(focus) {
    rangerForm();
    if (S.way !== 'rappel' && S.way !== 'message') S.way = 'rappel';
    carte.innerHTML = '<p class="db-q">On en parle ?</p><p class="db-aide">Comme vous préférez : je vous rappelle, ou vous m\'écrivez quelques mots. Réponse sous 24 h ouvrées, sans engagement.</p>' +
      '<div class="db-ways" role="group" aria-label="Comment en parler">' +
      [['rappel', 'Être rappelé'], ['message', 'Écrire un message']].map(function (w) { return '<button type="button" class="db-way" data-w="' + w[0] + '" aria-pressed="' + (S.way === w[0]) + '">' + w[1] + '</button>'; }).join('') +
      '</div><div id="db-way"></div><div class="db-nav"><button type="button" class="db-lien" id="db-retour">← Retour</button></div>';
    carte.querySelectorAll('.db-way').forEach(function (b) { b.onclick = function () { S.way = b.dataset.w; S.sent = false; garder(); appel(false); var nb = carte.querySelector('[data-w="' + S.way + '"]'); if (nb) nb.focus(); }; });
    document.getElementById('db-retour').onclick = function () { S.step = -1; render(true); };
    contact(document.getElementById('db-way'), null);
    if (focus) focusTitre();
  }

  function contact(box, c) {
    if (S.sent) { box.innerHTML = '<div class="db-ok" tabindex="-1">' + esc(S.sentMsg || 'C\'est noté, merci ! Je vous recontacte sous 24 h ouvrées.') + '</div>'; return; }
    if (S.way === 'ia') {
      box.innerHTML = '<p class="db-sous">L\'assistant répond tout de suite, 24 h/24. Votre conseil est déjà écrit dans la question : envoyez-la telle quelle ou modifiez-la.</p><button type="button" class="btn btn-primary" id="db-ia">Ouvrir l\'assistant</button>';
      document.getElementById('db-ia').onclick = function () {
        var lanceur = document.querySelector('.pa-lanceur');
        if (!lanceur) { location.href = '/contact'; return; }
        if (lanceur.getAttribute('aria-expanded') !== 'true') lanceur.click();
        var saisie = document.getElementById('pa-saisie');
        if (saisie && c) { saisie.value = 'On me conseille le ' + F[c.f].n + (c.ia ? ' avec l\'assistant IA' : '') + '. J\'ai une question : '; saisie.focus(); }
      };
      return;
    }
    var mode = S.way === 'rappel' || S.way === 'message' ? S.way : 'conseil';
    document.getElementById('db-mode').value = mode;
    document.getElementById('db-reponses').value = JSON.stringify(S.r);
    form.querySelectorAll('[data-pour]').forEach(function (l) {
      l.hidden = l.dataset.pour.split(' ').indexOf(mode) === -1;
      var i = l.querySelector('input, textarea');
      if (i && l.dataset.requis !== undefined) i.required = !l.hidden && l.dataset.requis.split(' ').indexOf(mode) !== -1;
    });
    document.getElementById('db-envoyer').textContent = { conseil: 'Recevoir mon conseil', rappel: 'Être rappelé', message: 'Envoyer mon message' }[mode];
    document.getElementById('db-erreur').hidden = true;
    box.appendChild(form);
    form.hidden = false;
  }

  form.addEventListener('input', function () { document.getElementById('db-erreur').hidden = true; });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var err = document.getElementById('db-erreur');
    var manque = Array.prototype.filter.call(form.querySelectorAll('[required]'), function (i) { return !i.value.trim() || (i.type === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(i.value.trim())); });
    if (manque.length) { err.textContent = manque[0].type === 'email' && manque[0].value ? 'Cette adresse e-mail semble incomplète.' : 'Il manque : ' + manque[0].closest('label').firstChild.textContent.replace('(facultatif)', '').trim().toLowerCase() + '.'; err.hidden = false; manque[0].focus(); return; }
    var bouton = document.getElementById('db-envoyer'), texte = bouton.textContent;
    bouton.disabled = true; bouton.textContent = 'Envoi…'; err.hidden = true;
    fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
      .then(function (r) { return r.json().catch(function () { return { success: false }; }); })
      .then(function (d) {
        if (!d.success) throw new Error(d.message || 'L\'envoi a échoué.');
        S.sent = true; S.sentMsg = d.message; garder();
        var box = document.getElementById('db-way');
        document.querySelector('.db').appendChild(form); form.hidden = true;
        contact(box, null);
        var ok = box.querySelector('.db-ok'); if (ok) ok.focus();
      })
      .catch(function (x) { err.textContent = (x && !(x instanceof TypeError) && x.message) || 'L\'envoi a échoué. Réessayez, ou écrivez à contact@pertec.fr.'; err.hidden = false; })
      .then(function () { bouton.disabled = false; bouton.textContent = texte; });
  });

  render(false);
})();
