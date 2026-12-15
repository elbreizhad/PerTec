/**
 * Simulateur de prix (/simulateur)
 * Les montants viennent de config/tarifs.php, passés dans #simu-data.
 */
(function () {
  'use strict';
  var source = document.getElementById('simu-data');
  if (!source) return;
  var T = JSON.parse(source.textContent);

  var CLE = 'pertec-simulateur';
  var DEF = { mode: 'location', f: 'complet', maint: 'essentielle', hebPerso: false, montee: [], plus: [], rec: [], uni: [] };
  var S = charger();

  function copie(o) { return JSON.parse(JSON.stringify(o)); }
  function charger() {
    try {
      var s = JSON.parse(localStorage.getItem(CLE));
      if (s && T.formules[s.f] && T.maint[s.maint]) {
        var o = copie(DEF);
        Object.keys(o).forEach(function (k) { if (k in s) o[k] = s[k]; });
        ['montee', 'plus', 'rec', 'uni'].forEach(function (g) { if (!Array.isArray(o[g])) o[g] = []; });
        o.plus = o.plus.filter(function (k) { return T.plus[k]; });
        o.rec = o.rec.filter(function (k) { return T.rec[k]; });
        o.uni = o.uni.filter(function (k) { return T.uni[k]; });
        return o;
      }
    } catch (e) {}
    return copie(DEF);
  }
  function sauver() { try { localStorage.setItem(CLE, JSON.stringify(S)); } catch (e) {} }

  var $ = function (id) { return document.getElementById(id); };
  var eur = function (n) { return n.toLocaleString('fr-FR') + ' €'; };
  var esc = function (t) { return String(t).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var loc = function () { return S.mode === 'location'; };
  var entrees = function (o) { return Object.keys(o).map(function (k) { return [k, o[k]]; }); };
  var maintPrix = function (m) { return (S.f === 'ecommerce' ? m.mE : m.m) - (S.hebPerso ? T.sansHeb : 0); };

  function opt(groupe, cle, o, prix) {
    var on = S[groupe].indexOf(cle) !== -1;
    return '<label class="simu-opt"><input type="checkbox" id="o-' + groupe + '-' + cle + '" data-g="' + groupe + '" data-k="' + cle + '"' + (on ? ' checked' : '') + '>' +
      '<span><b>' + esc(o.label) + '</b><em>' + esc(o.d) + '</em></span><span class="p">' + prix + '</span></label>';
  }

  function rendre() {
    document.querySelectorAll('[data-mode]').forEach(function (b) { b.setAttribute('aria-pressed', String(b.dataset.mode === S.mode)); });
    $('modenote').textContent = loc()
      ? 'Un abonnement tout compris (hébergement, domaine, maintenance, modifications illimitées). Engagement ' + T.engagement + ' mois, puis même tarif sans engagement. Le site vous est transféré gratuitement si vous partez.'
      : 'Vous payez le site une fois (' + T.acompte + ' % à la commande, le solde à la mise en ligne), puis une maintenance au choix, ' + T.maintMin + ' mois minimum. Ensuite, elle devient sans engagement.';
    $('maint-box').hidden = loc();

    document.querySelectorAll('[data-hp]').forEach(function (b) { b.setAttribute('aria-pressed', String((b.dataset.hp === '1') === S.hebPerso)); });
    $('hpnote').textContent = S.hebPerso
      ? 'Vous gardez votre hébergeur et votre nom de domaine (et leur facture). Je travaille sur votre hébergement avec un accès que vous me donnez : ' + T.sansHeb + ' € de moins par mois.'
      : 'Hébergement, nom de domaine et HTTPS sont compris dans la maintenance : vous n\'avez rien d\'autre à payer.';
    $('maint').innerHTML = entrees(T.maint).map(function (e) {
      var k = e[0], m = e[1];
      return '<button type="button" class="simu-choix" role="radio" id="mt-' + k + '" data-mt="' + k + '" aria-checked="' + (S.maint === k) + '">' +
        '<b>' + esc(m.label) + '</b><span class="px">' + maintPrix(m) + ' €<small> /mois</small></span><p>' + esc(S.hebPerso ? m.dP : m.d) + '</p></button>';
    }).join('');

    $('formules').innerHTML = entrees(T.formules).map(function (e) {
      var k = e[0], f = e[1];
      return '<button type="button" class="simu-choix" role="radio" id="f-' + k + '" data-f="' + k + '" aria-checked="' + (S.f === k) + '">' +
        (f.badge ? '<span class="simu-badge">' + esc(f.badge) + '</span>' : '') +
        '<b>' + esc(f.label) + '</b><span class="px">' + (loc() ? f.m + ' €<small> /mois</small>' : eur(f.a)) + '</span><p>' + esc(f.d) + '</p></button>';
    }).join('');

    var g = T.montee[S.f];
    $('montee-sec').hidden = !g;
    if (g) {
      $('montee-titre').textContent = 'Compléter le ' + T.formules[S.f].label;
      $('montee').innerHTML = entrees(g.opts).map(function (e) { return opt('montee', e[0], e[1], loc() ? '+' + e[1].m + ' €/mois' : '+' + eur(e[1].a)); }).join('');
    }
    $('plus').innerHTML = entrees(T.plus).map(function (e) { return opt('plus', e[0], e[1], loc() ? '+' + e[1].m + ' €/mois' : '+' + eur(e[1].a)); }).join('');
    $('rec').innerHTML = entrees(T.rec).map(function (e) { return opt('rec', e[0], e[1], '+' + e[1].m + ' €/mois'); }).join('');
    $('uni').innerHTML = entrees(T.uni).map(function (e) { return opt('uni', e[0], e[1], eur(e[1].p)); }).join('');
    [['n-plus', 'plus'], ['n-rec', 'rec'], ['n-uni', 'uni']].forEach(function (p) {
      var n = S[p[1]].length;
      $(p[0]).textContent = n ? n + ' choisie' + (n > 1 ? 's' : '') : '';
    });
    total();
  }

  function calc() {
    var f = T.formules[S.f], g = T.montee[S.f];
    var mo = g ? S.montee.filter(function (k) { return g.opts[k]; }).map(function (k) { return g.opts[k]; }) : [];
    var pl = S.plus.map(function (k) { return T.plus[k]; });
    var rec = S.rec.reduce(function (s, k) { return s + T.rec[k].m; }, 0);
    var uni = S.uni.reduce(function (s, k) { return s + T.uni[k].p; }, 0);
    var somme = function (arr, p) { return arr.reduce(function (s, o) { return s + o[p]; }, 0); };
    var locM = f.m + somme(mo, 'm') + somme(pl, 'm') + rec;
    var achat = f.a + somme(mo, 'a') + somme(pl, 'a');
    var mt = T.maint[S.maint], mtP = maintPrix(mt);
    var achM = mtP + rec;
    return { f: f, g: g, mo: mo, pl: pl, rec: rec, uni: uni, locM: locM, achat: achat, achM: achM, mt: mt, mtP: mtP,
      loc3: locM * 36 + uni, ach3: achat + achM * 36 + uni };
  }

  function total() {
    var c = calc();
    var li = function (a, b) { return '<li><span>' + esc(a) + '</span><span>' + b + '</span></li>'; };
    var lignes = '';
    if (loc()) {
      $('r-label').textContent = 'Votre abonnement';
      $('r-big').innerHTML = eur(c.locM) + '<small> /mois</small>';
      $('r-sub').textContent = c.uni ? '+ ' + eur(c.uni) + ' une seule fois · engagement ' + T.engagement + ' mois' : 'Engagement ' + T.engagement + ' mois, puis sans engagement';
      lignes += li(c.f.label, c.f.m + ' €/mois');
      c.mo.forEach(function (o) { lignes += li(o.label, '+' + o.m + ' €'); });
      c.pl.forEach(function (o) { lignes += li(o.label, '+' + o.m + ' €'); });
      S.rec.forEach(function (k) { lignes += li(T.rec[k].label, '+' + T.rec[k].m + ' €'); });
    } else {
      $('r-label').textContent = 'À la création';
      $('r-big').textContent = eur(c.achat + c.uni);
      $('r-sub').textContent = 'puis ' + eur(c.achM) + '/mois (maintenance ' + c.mt.label + (c.rec ? ' et options' : '') + '), ' + T.maintMin + ' mois minimum' + (S.hebPerso ? ', hors coût de votre hébergement' : '');
      lignes += li(c.f.label, eur(c.f.a));
      c.mo.forEach(function (o) { lignes += li(o.label, '+' + eur(o.a)); });
      c.pl.forEach(function (o) { lignes += li(o.label, '+' + eur(o.a)); });
      lignes += li('Maintenance ' + c.mt.label + (S.hebPerso ? ' (sans hébergement)' : ''), c.mtP + ' €/mois');
      S.rec.forEach(function (k) { lignes += li(T.rec[k].label, '+' + T.rec[k].m + ' €/mois'); });
    }
    S.uni.forEach(function (k) { lignes += li(T.uni[k].label, eur(T.uni[k].p)); });
    $('r-lines').innerHTML = lignes;

    var max = Math.max(c.loc3, c.ach3);
    [['b-loc', c.loc3, loc()], ['b-ach', c.ach3, !loc()]].forEach(function (b) {
      var el = $(b[0]);
      el.classList.toggle('on', b[2]);
      el.querySelector('i').style.width = (b[1] / max * 100) + '%';
      el.querySelector('b').textContent = eur(b[1]);
    });
    var ecart = c.locM - c.achM, mois = ecart > 0 ? Math.ceil(c.achat / ecart) : 0;
    var notes = [S.maint === 'essentielle' ? 'modifications en plus, alors qu\'elles sont illimitées en location' : '', S.hebPerso ? 'sans compter votre hébergement' : ''].filter(Boolean).join(', ');
    var note = notes ? ' (' + notes + ')' : '';
    $('verdict').textContent = !mois || mois > 72
      ? 'Avec ces options, la location reste la solution la plus simple et la moins chère.'
      : mois <= 36
        ? 'L\'achat devient moins cher que la location au bout de ' + mois + ' mois' + note + '. La location évite d\'avancer la somme.'
        : 'L\'achat ne devient moins cher qu\'au bout de ' + mois + ' mois' + note + ' : sur 3 ans, la location reste plus avantageuse.';

    // Suggestion : quand les compléments coûtent autant que la formule du dessus
    var n = $('nudge');
    n.hidden = true;
    if (c.g && c.mo.length) {
      var up = T.formules[c.g.vers];
      var cur = loc() ? c.f.m + c.mo.reduce(function (s, o) { return s + o.m; }, 0) : c.f.a + c.mo.reduce(function (s, o) { return s + o.a; }, 0);
      var upP = loc() ? up.m : up.a;
      if (cur >= upP) {
        var px = function (v) { return loc() ? v + ' €/mois' : eur(v); };
        n.innerHTML = '<span>Le <b>' + esc(up.label) + '</b> inclut tout ça, et plus, pour ' + px(upP) + (cur > upP ? ' (' + px(cur - upP) + ' de moins)' : '') + '.</span>' +
          '<button type="button" data-up="' + c.g.vers + '">Passer au ' + esc(up.label) + '</button>';
        n.hidden = false;
      }
    }

    // Le lien de devis emporte la sélection
    var sel = [c.f.label, loc() ? 'location' : 'achat (maintenance ' + c.mt.label + (S.hebPerso ? ', sans hébergement' : '') + ')']
      .concat(c.mo.map(function (o) { return o.label; }), c.pl.map(function (o) { return o.label; }),
        S.rec.map(function (k) { return T.rec[k].label; }), S.uni.map(function (k) { return T.uni[k].label; }));
    var montant = loc() ? eur(c.locM) + '/mois' : eur(c.achat + c.uni) + ' puis ' + eur(c.achM) + '/mois';
    $('cta').href = '/contact?simulation=' + encodeURIComponent(sel.join(' · ') + ' · estimation ' + montant);
    sauver();
  }

  function selectFormule(k) { if (S.f !== k) { S.f = k; S.montee = []; } }

  document.addEventListener('click', function (e) {
    var m = e.target.closest('[data-mode]'); if (m) { S.mode = m.dataset.mode; rendre(); return; }
    var h = e.target.closest('[data-hp]'); if (h) { S.hebPerso = h.dataset.hp === '1'; rendre(); $(S.hebPerso ? 'hp-oui' : 'hp-non').focus(); return; }
    var t = e.target.closest('[data-mt]'); if (t) { S.maint = t.dataset.mt; rendre(); $('mt-' + S.maint).focus(); return; }
    var f = e.target.closest('[data-f]'); if (f) { selectFormule(f.dataset.f); rendre(); $('f-' + S.f).focus(); return; }
    var u = e.target.closest('[data-up]');
    if (u) {
      selectFormule(u.dataset.up); rendre();
      var reduit = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      $('f-' + S.f).scrollIntoView({ block: 'center', behavior: reduit ? 'auto' : 'smooth' });
      $('f-' + S.f).focus({ preventScroll: true });
      return;
    }
    if (e.target.id === 'reset') { S = copie(DEF); rendre(); }
  });
  document.addEventListener('change', function (e) {
    var i = e.target; if (!i.dataset || !i.dataset.g) return;
    var a = S[i.dataset.g];
    if (i.checked) { if (a.indexOf(i.dataset.k) === -1) a.push(i.dataset.k); }
    else S[i.dataset.g] = a.filter(function (k) { return k !== i.dataset.k; });
    var id = i.id; rendre(); var el = $(id); if (el) el.focus();
  });
  // Flèches du clavier dans les groupes de choix
  function fleches(conteneur, cles, cle, appliquer, prefixe) {
    $(conteneur).addEventListener('keydown', function (e) {
      var d = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key]; if (!d) return;
      e.preventDefault();
      var liste = cles(), i = liste.indexOf(cle());
      appliquer(liste[(i + d + liste.length) % liste.length]); rendre(); $(prefixe + cle()).focus();
    });
  }
  fleches('formules', function () { return Object.keys(T.formules); }, function () { return S.f; }, selectFormule, 'f-');
  fleches('maint', function () { return Object.keys(T.maint); }, function () { return S.maint; }, function (k) { S.maint = k; }, 'mt-');

  rendre();
})();
