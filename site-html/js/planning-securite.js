/**
 * Générateur de planning d'agents de sécurité - Pertec.fr
 * Tout se passe dans le navigateur : aucune donnée n'est envoyée.
 * Le dernier planning est gardé dans ce navigateur (localStorage).
 *
 * Règles vérifiées :
 *  - 11 h de repos au minimum entre deux vacations ;
 *  - 12 h au maximum par vacation ;
 *  - plafond d'heures par semaine (48 h par défaut) ;
 *  - 6 jours travaillés d'affilée au maximum.
 *
 * Modifications à la main : un clic sur une case pose un congé, une absence,
 * une formation, un repos ou impose une vacation (« verrou »). Le reste du
 * planning est recalculé autour des verrous.
 */
(function () {
  'use strict';
  var form = document.getElementById('pl-form');
  if (!form) return;

  var CYCLES = {
    '2x12': [{ code: 'J', nom: 'Jour', debut: 7, duree: 12 }, { code: 'N', nom: 'Nuit', debut: 19, duree: 12 }],
    '3x8': [{ code: 'M', nom: 'Matin', debut: 6, duree: 8 }, { code: 'A', nom: 'Après-midi', debut: 14, duree: 8 }, { code: 'N', nom: 'Nuit', debut: 22, duree: 8 }],
    '2x12b': [{ code: 'J', nom: 'Jour', debut: 6, duree: 12 }, { code: 'N', nom: 'Nuit', debut: 18, duree: 12 }],
    'jour12': [{ code: 'J', nom: 'Jour', debut: 7, duree: 12 }],
    'nuit12': [{ code: 'N', nom: 'Nuit', debut: 19, duree: 12 }],
    'jour8': [{ code: 'J', nom: 'Journée', debut: 8, duree: 8 }]
  };
  var ABSENCES = {
    R: { court: 'R', nom: 'Repos imposé' },
    CP: { court: 'CP', nom: 'Congé payé' },
    ABS: { court: 'AB', nom: 'Absence / maladie' },
    F: { court: 'F', nom: 'Formation' }
  };
  var JOURS = ['Dim.', 'Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.'];
  var REPOS_MIN = 11, VACATION_MAX = 12, JOURS_CONSECUTIFS_MAX = 6, CONTRAT_DEFAUT = 35, MOYENNE_REPERE = 44;
  var CLE = 'pertec-planning-securite-v2';

  var resultat = document.getElementById('pl-resultat');
  var verrous = {};   // "nom|AAAA-MM-JJ" -> code de vacation ou d'absence
  var dernier = null;
  var restaure = false;

  /* ---------- Outils ---------- */
  function jourN(depart, n) { return new Date(depart.getFullYear(), depart.getMonth(), depart.getDate() + n); }
  function iso(d) { return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); }
  function h(n) { return (Math.round(n * 10) / 10).toString().replace('.', ',') + ' h'; }
  function heure(x) {
    x = ((x % 24) + 24) % 24;
    var m = Math.round((x % 1) * 60);
    return (x < 10 ? '0' : '') + Math.floor(x) + 'h' + (m ? ('0' + m).slice(-2) : '');
  }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function court(d) { return JOURS[d.getDay()] + ' ' + d.getDate() + '/' + (d.getMonth() + 1); }
  function stocker(cle, val) { try { localStorage.setItem(cle, JSON.stringify(val)); } catch (e) { /* navigation privée */ } }
  function relire(cle) { try { return JSON.parse(localStorage.getItem(cle) || 'null'); } catch (e) { return null; } }
  function slug(s) { return String(s).toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); }

  // Jours fériés en France métropolitaine
  var cacheFeries = {};
  function feries(annee) {
    if (cacheFeries[annee]) return cacheFeries[annee];
    var a = annee % 19, b = Math.floor(annee / 100), c = annee % 100, d = Math.floor(b / 4), e = b % 4,
        f = Math.floor((b + 8) / 25), g = Math.floor((b - f + 1) / 3), hh = (19 * a + b - d - g + 15) % 30,
        i = Math.floor(c / 4), k = c % 4, l = (32 + 2 * e + 2 * i - hh - k) % 7, m = Math.floor((a + 11 * hh + 22 * l) / 451),
        mois = Math.floor((hh + l - 7 * m + 114) / 31), jour = ((hh + l - 7 * m + 114) % 31) + 1;
    var paques = new Date(annee, mois - 1, jour);
    var liste = {};
    function ajout(dt, nom) { liste[iso(dt)] = nom; }
    ajout(new Date(annee, 0, 1), 'Jour de l\'an');
    ajout(jourN(paques, 1), 'Lundi de Pâques');
    ajout(new Date(annee, 4, 1), 'Fête du travail');
    ajout(new Date(annee, 4, 8), 'Victoire 1945');
    ajout(jourN(paques, 39), 'Ascension');
    ajout(jourN(paques, 50), 'Lundi de Pentecôte');
    ajout(new Date(annee, 6, 14), 'Fête nationale');
    ajout(new Date(annee, 7, 15), 'Assomption');
    ajout(new Date(annee, 10, 1), 'Toussaint');
    ajout(new Date(annee, 10, 11), 'Armistice');
    ajout(new Date(annee, 11, 25), 'Noël');
    return (cacheFeries[annee] = liste);
  }
  function ferie(d) { return feries(d.getFullYear())[iso(d)] || null; }
  function chevauche(s, e, a, b) { return Math.max(0, Math.min(e, b) - Math.max(s, a)); }

  /* ---------- Lecture du formulaire ---------- */
  function lireAgents(texte, nb) {
    var agents = String(texte || '').split('\n').map(function (l) { return l.trim(); }).filter(Boolean).slice(0, 30).map(function (l) {
      var morceaux = l.split(/[;\t]/).map(function (s) { return s.trim(); });
      var a = { nom: (morceaux[0] || 'Agent').slice(0, 40), contrat: 0, pref: '' };
      morceaux.slice(1).forEach(function (m) {
        var n = parseFloat(m.replace(',', '.'));
        if (!isNaN(n) && n >= 10 && n <= 60) a.contrat = n;
        else if (/^nuit/i.test(m)) a.pref = 'nuit';
        else if (/^jour/i.test(m)) a.pref = 'jour';
      });
      return a;
    });
    var vus = {};
    agents.forEach(function (a) { var base = a.nom, k = 2; while (vus[a.nom]) a.nom = base + ' (' + (k++) + ')'; vus[a.nom] = true; });
    while (agents.length < nb) agents.push({ nom: 'Agent ' + (agents.length + 1), contrat: 0, pref: '' });
    return agents.slice(0, nb);
  }

  function enHeures(v, defaut) {
    var m = /^(\d{1,2}):(\d{2})/.exec(String(v || ''));
    return m ? Math.min(23.75, +m[1] + +m[2] / 60) : defaut;
  }

  function lire() {
    var f = new FormData(form);
    var nb = Math.max(1, Math.min(30, parseInt(f.get('nbAgents'), 10) || 5));
    var jours = [];
    form.querySelectorAll('input[name="jour"]:checked').forEach(function (c) { jours.push(parseInt(c.value, 10)); });
    var cycle = String(f.get('cycle'));
    var vacations = (CYCLES[cycle] || CYCLES['2x12']).map(function (v) { return Object.assign({}, v); });
    if (cycle === 'perso') {
      var deb = enHeures(f.get('persoDebut'), 8), fin = enHeures(f.get('persoFin'), 18);
      var dur = fin - deb; if (dur <= 0) dur += 24;
      var nuit = deb >= 18 || deb < 4;
      vacations = [{ code: nuit ? 'N' : 'V', nom: nuit ? 'Nuit' : 'Vacation', debut: deb, duree: dur }];
    }
    return {
      site: String(f.get('site') || '').trim().slice(0, 60),
      postes: Math.max(1, Math.min(6, parseInt(f.get('postes'), 10) || 1)),
      cycle: cycle,
      vacations: vacations,
      jours: jours.length ? jours : [0, 1, 2, 3, 4, 5, 6],
      debut: /^\d{4}-\d{2}-\d{2}$/.test(f.get('debut')) ? f.get('debut') : iso(new Date()),
      semaines: Math.max(1, Math.min(12, parseInt(f.get('semaines'), 10) || 4)),
      plafond: Math.max(35, Math.min(60, parseInt(f.get('plafond'), 10) || 48)),
      agents: lireAgents(f.get('agents'), nb)
    };
  }

  /* ---------- Génération ---------- */
  function generer(p) {
    var morceaux = p.debut.split('-').map(Number);
    var depart = new Date(morceaux[0], morceaux[1] - 1, morceaux[2]);
    var nbJours = p.semaines * 7;
    var dates = [];
    for (var n = 0; n < nbJours; n++) dates.push(jourN(depart, n));
    var parCode = {};
    p.vacations.forEach(function (v) { parCode[v.code] = v; });

    var etats = p.agents.map(function (a) {
      return { nom: a.nom, contrat: a.contrat || CONTRAT_DEFAUT, contratDonne: !!a.contrat, pref: a.pref, vacs: [], heures: 0, heuresSemaine: {}, joursTravailles: {}, dernierCode: null, nuits: 0, weekends: {}, absences: {} };
    });
    var grille = p.agents.map(function () { var l = []; for (var d = 0; d < nbJours; d++) l.push({ vacs: [], abs: null, lock: false }); return l; });
    var alertes = [];
    p.vacations.forEach(function (v) {
      if (v.duree > VACATION_MAX) alertes.push('La vacation « ' + v.nom + ' » dure ' + h(v.duree) + ' : la convention collective de la prévention-sécurité la limite en principe à 12 h.');
    });

    function poser(i, d, v, verrou) {
      var e = etats[i], s = d * 24 + v.debut;
      e.vacs.push({ s: s, f: s + v.duree, d: d, code: v.code });
      e.heures += v.duree;
      var sem = Math.floor(d / 7);
      e.heuresSemaine[sem] = (e.heuresSemaine[sem] || 0) + v.duree;
      e.joursTravailles[d] = true;
      e.dernierCode = v.code;
      if (v.code === 'N') e.nuits++;
      var j = dates[d].getDay();
      if (j === 0 || j === 6) e.weekends[sem] = true;
      grille[i][d].vacs.push(v);
      if (verrou) grille[i][d].lock = true;
    }

    // 1. Les verrous : absences et vacations imposées
    var imposees = {};
    etats.forEach(function (e, i) {
      for (var d = 0; d < nbJours; d++) {
        var code = verrous[e.nom + '|' + iso(dates[d])];
        if (!code) continue;
        if (ABSENCES[code]) { e.absences[d] = code; grille[i][d].abs = code; grille[i][d].lock = true; }
        else if (parCode[code]) { poser(i, d, parCode[code], true); imposees[d + '|' + code] = (imposees[d + '|' + code] || 0) + 1; }
      }
    });
    etats.forEach(function (e) { e.dernierCode = null; });

    // 2. Répartition automatique, jour par jour
    var manques = [], couverture = [];
    for (var d = 0; d < nbJours; d++) {
      couverture.push(0);
      if (p.jours.indexOf(dates[d].getDay()) === -1) continue;
      var sem = Math.floor(d / 7), jsem = dates[d].getDay(), weekend = jsem === 0 || jsem === 6;
      p.vacations.forEach(function (v) {
        var debutH = d * 24 + v.debut, finH = debutH + v.duree;
        var deja = imposees[d + '|' + v.code] || 0;
        for (var poste = deja; poste < p.postes; poste++) {
          var candidats = [];
          etats.forEach(function (e, i) {
            if (grille[i][d].lock) return;
            if (e.pref === 'nuit' && v.code !== 'N') return;
            if (e.pref === 'jour' && v.code === 'N') return;
            if ((e.heuresSemaine[sem] || 0) + v.duree > p.plafond) return;
            for (var k = 0; k < e.vacs.length; k++) {
              var w = e.vacs[k];
              if (w.s < finH + REPOS_MIN && w.f > debutH - REPOS_MIN) return;
            }
            if (!e.joursTravailles[d]) {
              var suite = 0;
              for (var q = 1; q <= JOURS_CONSECUTIFS_MAX; q++) { if (e.joursTravailles[d - q]) suite++; else break; }
              if (suite >= JOURS_CONSECUTIFS_MAX) return;
            }
            candidats.push({ e: e, i: i });
          });
          if (!candidats.length) {
            manques.push({ date: dates[d], vacation: v, poste: poste + 1 });
            couverture[d]++;
            continue;
          }
          // Tri : d'abord les moins chargés cette semaine (par tranches, au prorata du contrat),
          // puis l'équité des nuits et des week-ends, puis le total, puis la continuité du rythme.
          candidats.sort(function (a, b) {
            var ra = Math.floor((a.e.heuresSemaine[sem] || 0) / a.e.contrat * 3), rb = Math.floor((b.e.heuresSemaine[sem] || 0) / b.e.contrat * 3);
            if (ra !== rb) return ra - rb;
            if (v.code === 'N') {
              var na = a.e.nuits / a.e.contrat, nb = b.e.nuits / b.e.contrat;
              if (Math.abs(na - nb) > 0.001) return na - nb;
            }
            if (weekend) {
              var wa = Object.keys(a.e.weekends).length - (a.e.weekends[sem] ? 0.5 : 0), wb = Object.keys(b.e.weekends).length - (b.e.weekends[sem] ? 0.5 : 0);
              if (wa !== wb) return wa - wb;
            }
            var ta = a.e.heures / a.e.contrat, tb = b.e.heures / b.e.contrat;
            if (Math.abs(ta - tb) > 0.05) return ta - tb;
            var ca = a.e.dernierCode === v.code ? -1 : 0, cb = b.e.dernierCode === v.code ? -1 : 0;
            if (ca !== cb) return ca - cb;
            return ta - tb;
          });
          poser(candidats[0].i, d, v, false);
        }
      });
    }

    // 3. Contrôle final (utile surtout après des modifications à la main)
    var problemes = [], casesKo = {};
    etats.forEach(function (e, i) {
      var vs = e.vacs.slice().sort(function (a, b) { return a.s - b.s; });
      for (var k = 1; k < vs.length; k++) {
        var ecart = vs[k].s - vs[k - 1].f;
        if (ecart < REPOS_MIN) {
          problemes.push(e.nom + ' · ' + court(dates[vs[k].d]) + ' : ' + (ecart < 0 ? 'deux vacations se chevauchent' : 'seulement ' + h(ecart) + ' de repos avant la vacation'));
          casesKo[i + '|' + vs[k].d] = true;
        }
      }
      Object.keys(e.heuresSemaine).forEach(function (s) {
        if (e.heuresSemaine[s] > p.plafond) problemes.push(e.nom + ' · semaine ' + (+s + 1) + ' : ' + h(e.heuresSemaine[s]) + ' (plafond ' + p.plafond + ' h)');
      });
      var suite = 0;
      for (var dd = 0; dd < nbJours; dd++) {
        suite = e.joursTravailles[dd] ? suite + 1 : 0;
        if (suite === JOURS_CONSECUTIFS_MAX + 1) { problemes.push(e.nom + ' · ' + court(dates[dd]) + ' : plus de ' + JOURS_CONSECUTIFS_MAX + ' jours travaillés d\'affilée'); casesKo[i + '|' + dd] = true; }
      }
    });

    // 4. Récapitulatif pour la paie : nuit (21h-6h), dimanche, jours fériés
    etats.forEach(function (e) {
      var nuit = 0, dim = 0, fer = 0;
      e.vacs.forEach(function (w) {
        for (var k = w.d - 1; k <= w.d + 1; k++) {
          nuit += chevauche(w.s, w.f, k * 24 + 21, k * 24 + 30);
          if (k < 0) continue;
          var dt = jourN(depart, k);
          if (dt.getDay() === 0) dim += chevauche(w.s, w.f, k * 24, k * 24 + 24);
          if (ferie(dt)) fer += chevauche(w.s, w.f, k * 24, k * 24 + 24);
        }
      });
      e.hNuit = nuit; e.hDim = dim; e.hFerie = fer;
      e.nbAbs = { CP: 0, ABS: 0, F: 0, R: 0 };
      Object.keys(e.absences).forEach(function (x) { e.nbAbs[e.absences[x]]++; });
    });

    var heuresBesoin = 0;
    p.jours.forEach(function () { p.vacations.forEach(function (v) { heuresBesoin += v.duree * p.postes; }); });
    var minAgents = Math.ceil(heuresBesoin / Math.min(p.plafond, MOYENNE_REPERE));
    return { p: p, depart: depart, dates: dates, nbJours: nbJours, etats: etats, grille: grille, manques: manques, couverture: couverture, alertes: alertes, problemes: problemes, casesKo: casesKo, heuresBesoin: heuresBesoin, minAgents: minAgents };
  }

  /* ---------- Affichage ---------- */
  function libelleVac(v) { return v.nom + ' ' + heure(v.debut) + '-' + heure(v.debut + v.duree); }

  function afficher(r) {
    var p = r.p, html = '';
    var nbVerrous = Object.keys(verrous).length;
    if (restaure) {
      html += '<p class="pl-restaure">Votre dernier planning a été retrouvé dans ce navigateur. <button type="button" class="pl-lien" data-act="nouveau">Repartir de zéro</button></p>';
      restaure = false;
    }
    var ok = !r.manques.length && !r.problemes.length;
    html += '<div class="pl-bilan ' + (ok ? 'pl-ok' : 'pl-ko') + '">';
    if (ok) html += '<strong>Planning complet.</strong> Toutes les vacations sont couvertes en respectant les règles vérifiées.';
    else {
      if (r.manques.length) html += '<strong>' + r.manques.length + ' vacation(s) non couverte(s).</strong> Ajoutez un agent, retirez une absence ou réduisez la couverture (repère : au moins <strong>' + r.minAgents + ' agents</strong> pour ce besoin, hors congés). ';
      if (r.problemes.length) html += '<strong>' + r.problemes.length + ' point(s) à vérifier</strong> après vos modifications.';
    }
    html += '</div>';
    r.alertes.forEach(function (a) { html += '<p class="pl-alerte">' + esc(a) + '</p>'; });
    if (r.problemes.length) {
      html += '<details class="pl-manques" open><summary>Points à vérifier</summary><ul>' + r.problemes.slice(0, 30).map(function (x) { return '<li>' + esc(x) + '</li>'; }).join('') + '</ul></details>';
    }
    html += '<p class="pl-resume">' + h(r.heuresBesoin) + ' à couvrir par semaine · repère : au moins ' + r.minAgents + ' agents à temps plein.</p>';
    html += '<p class="pl-astuce"><span><strong>Astuce :</strong> cliquez sur une case pour poser un congé, une absence, une formation ou imposer une vacation. Le reste du planning s\'adapte tout seul.</span>' +
            ' <label class="pl-auto"><input type="checkbox" id="pl-auto"' + (relire(CLE + '-auto') === false ? '' : ' checked') + '> Réorganiser le reste automatiquement</label></p>';

    html += '<div class="pl-table-wrap"><table class="pl-table"><caption>' + (p.site ? 'Planning · ' + esc(p.site) : 'Planning des agents') + ' · du ' + r.depart.toLocaleDateString('fr-FR') + ' au ' + r.dates[r.nbJours - 1].toLocaleDateString('fr-FR') + '</caption><thead><tr><th scope="col">Agent</th>';
    for (var d = 0; d < r.nbJours; d++) {
      var dt = r.dates[d], fe = ferie(dt);
      var cls = (dt.getDay() === 0 || dt.getDay() === 6 ? 'we' : '') + (d % 7 === 0 && d ? ' sem' : '') + (fe ? ' fer' : '');
      html += '<th scope="col" class="' + cls + '"' + (fe ? ' title="' + esc(fe) + '"' : '') + '>' + JOURS[dt.getDay()] + '<br>' + dt.getDate() + '/' + (dt.getMonth() + 1) + (fe ? '<br><small>férié</small>' : '') + '</th>';
    }
    html += '<th scope="col">Total</th></tr></thead><tbody>';
    r.etats.forEach(function (e, i) {
      html += '<tr><th scope="row">' + esc(e.nom) + (e.pref ? ' <small>(' + e.pref + ')</small>' : '') + '</th>';
      for (var d2 = 0; d2 < r.nbJours; d2++) {
        var c = r.grille[i][d2];
        var cl = (d2 % 7 === 0 && d2 ? 'sem ' : '') + (c.lock ? 'lock ' : '') + (r.casesKo[i + '|' + d2] ? 'pl-viol ' : '');
        var attrs = ' data-a="' + i + '" data-d="' + d2 + '" tabindex="0"';
        if (c.abs) html += '<td class="' + cl + 'v v-abs v-' + c.abs + '" title="' + esc(ABSENCES[c.abs].nom) + '"' + attrs + '>' + ABSENCES[c.abs].court + '</td>';
        else if (c.vacs.length) html += '<td class="' + cl + 'v v-' + c.vacs[0].code + '" title="' + esc(c.vacs.map(libelleVac).join(', ')) + '"' + attrs + '>' + c.vacs.map(function (v) { return v.code; }).join('+') + '</td>';
        else html += '<td class="' + cl + 'repos" title="Repos"' + attrs + '>·</td>';
      }
      html += '<td class="tot">' + h(e.heures) + '</td></tr>';
    });
    html += '<tr class="pl-couv"><th scope="row">Manque</th>';
    for (var d3 = 0; d3 < r.nbJours; d3++) {
      var m = r.couverture[d3];
      html += '<td class="' + (d3 % 7 === 0 && d3 ? 'sem ' : '') + (m ? 'ko' : 'ok') + '">' + (m ? m : '✓') + '</td>';
    }
    html += '<td></td></tr></tbody></table></div>';

    html += '<p class="pl-legende">' + p.vacations.map(function (v) { return '<span class="v v-' + v.code + '">' + v.code + '</span> ' + esc(libelleVac(v)); }).join(' · ') +
            ' · <span class="v v-abs">CP</span> congé · <span class="v v-abs">AB</span> absence · <span class="v v-abs">F</span> formation · <span class="v v-abs">R</span> repos imposé · <span class="lock-ex">◆</span> modifié à la main</p>';

    if (r.manques.length) {
      html += '<details class="pl-manques"><summary>Voir les vacations non couvertes</summary><ul>';
      r.manques.slice(0, 60).forEach(function (x) { html += '<li>' + x.date.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }) + ' · ' + esc(x.vacation.nom) + ' · poste ' + x.poste + '</li>'; });
      html += '</ul></details>';
    }

    html += '<h3 class="pl-titre">Récapitulatif par agent</h3><div class="pl-table-wrap"><table class="pl-recap"><thead><tr><th>Agent</th><th>Heures</th><th>Moyenne / sem.</th><th>Contrat</th><th>Nuit (21h-6h)</th><th>Dimanche</th><th>Férié</th><th>Nuits</th><th>Week-ends</th><th>Congés / abs.</th></tr></thead><tbody>';
    r.etats.forEach(function (e) {
      var moy = e.heures / p.semaines, ecart = moy - e.contrat;
      var absTxt = [e.nbAbs.CP ? e.nbAbs.CP + ' CP' : '', e.nbAbs.ABS ? e.nbAbs.ABS + ' abs.' : '', e.nbAbs.F ? e.nbAbs.F + ' form.' : ''].filter(Boolean).join(', ') || '–';
      html += '<tr><th scope="row">' + esc(e.nom) + '</th><td>' + h(e.heures) + '</td><td class="' + (moy > MOYENNE_REPERE ? 'ko' : '') + '">' + h(moy) + '</td><td>' + h(e.contrat) + (e.contratDonne ? '' : '*') +
              (Math.abs(ecart) >= 0.5 ? ' <small class="' + (ecart > 0 ? 'plus' : 'moins') + '">' + (ecart > 0 ? '+' : '') + h(ecart) + '/sem.</small>' : '') + '</td><td>' + h(e.hNuit) + '</td><td>' + h(e.hDim) + '</td><td>' + h(e.hFerie) + '</td><td>' + e.nuits + '</td><td>' + Object.keys(e.weekends).length + '</td><td>' + absTxt + '</td></tr>';
    });
    html += '</tbody></table></div><p class="pl-note-recap">* Contrat de 35 h par défaut : précisez-le dans la liste des agents (ex. « Martin ; 39 »). Heures de nuit comptées entre 21 h et 6 h ; repère de ' + MOYENNE_REPERE + ' h en moyenne par semaine sur 12 semaines. Les définitions exactes (nuit, majorations, jours fériés) dépendent de votre convention et de vos accords : vérifiez-les avant la paie.</p>';

    html += '<div class="pl-agent"><h3 class="pl-titre">Envoyer son planning à chaque agent</h3><div class="pl-agent-ligne"><select id="pl-agent-choix" aria-label="Agent">' +
            r.etats.map(function (e, i) { return '<option value="' + i + '">' + esc(e.nom) + '</option>'; }).join('') + '</select>' +
            '<button type="button" class="btn btn-secondary btn-sm" data-act="copier">Copier le texte (SMS, WhatsApp)</button>' +
            (navigator.share ? '<button type="button" class="btn btn-secondary btn-sm" data-act="partager">Partager</button>' : '') +
            '<button type="button" class="btn btn-secondary btn-sm" data-act="pdf-agent">PDF de l\'agent</button>' +
            '<button type="button" class="btn btn-secondary btn-sm" data-act="ics">Ajouter à son agenda (.ics)</button></div><p class="pl-copie" aria-live="polite"></p></div>';

    html += '<div class="pl-actions"><button type="button" class="btn btn-primary" data-act="pdf">Télécharger le PDF</button><button type="button" class="btn btn-secondary" data-act="csv">Télécharger pour Excel</button>' +
            (nbVerrous ? '<button type="button" class="btn btn-secondary" data-act="effacer">Annuler mes modifications (' + nbVerrous + ')</button>' : '') + '</div>';

    resultat.innerHTML = html;
    resultat.hidden = false;
  }

  /* ---------- Modification d'une case ---------- */
  var pop = document.createElement('div');
  pop.className = 'pl-pop';
  pop.hidden = true;
  pop.setAttribute('role', 'dialog');
  pop.setAttribute('aria-label', 'Modifier la case');
  document.body.appendChild(pop);
  var cible = null;

  function ouvrirPop(td) {
    if (!dernier) return;
    var i = +td.dataset.a, d = +td.dataset.d, e = dernier.etats[i], dt = dernier.dates[d];
    cible = { nom: e.nom, date: iso(dt), td: td };
    var actuel = verrous[e.nom + '|' + cible.date];
    var b = '<p class="pl-pop-titre">' + esc(e.nom) + ' · ' + dt.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }) + '</p><div class="pl-pop-btns">';
    dernier.p.vacations.forEach(function (v) { b += '<button type="button" data-code="' + v.code + '" class="v v-' + v.code + (actuel === v.code ? ' actif' : '') + '">' + esc(v.nom) + '</button>'; });
    Object.keys(ABSENCES).forEach(function (k) { b += '<button type="button" data-code="' + k + '" class="v v-abs' + (actuel === k ? ' actif' : '') + '">' + esc(ABSENCES[k].nom) + '</button>'; });
    b += '</div>' + (actuel ? '<button type="button" data-code="" class="pl-lien">Rendre automatique</button>' : '') + '<button type="button" class="pl-pop-fermer" aria-label="Fermer">×</button>';
    pop.innerHTML = b;
    pop.hidden = false;
    var rc = td.getBoundingClientRect();
    var largeur = Math.min(300, window.innerWidth - 20);
    pop.style.width = largeur + 'px';
    pop.style.left = Math.max(10, Math.min(window.scrollX + rc.left - largeur / 2 + rc.width / 2, window.scrollX + window.innerWidth - largeur - 10)) + 'px';
    pop.style.top = (window.scrollY + rc.bottom + 6) + 'px';
    var premier = pop.querySelector('button[data-code]');
    if (premier) premier.focus();
  }
  function fermerPop() {
    if (pop.hidden) return;
    pop.hidden = true;
    if (cible && cible.td && document.body.contains(cible.td)) cible.td.focus();
    cible = null;
  }

  pop.addEventListener('click', function (ev) {
    if (ev.target.closest('.pl-pop-fermer')) { fermerPop(); return; }
    var bt = ev.target.closest('button[data-code]');
    if (!bt || !cible) return;
    var auto = document.getElementById('pl-auto');
    if (auto && !auto.checked) figer();
    var cle = cible.nom + '|' + cible.date;
    if (bt.dataset.code) verrous[cle] = bt.dataset.code; else delete verrous[cle];
    var pos = { a: cible.td.dataset.a, d: cible.td.dataset.d };
    pop.hidden = true; cible = null;
    calculer(false);
    var td = resultat.querySelector('td[data-a="' + pos.a + '"][data-d="' + pos.d + '"]');
    if (td) td.focus({ preventScroll: true });
  });
  document.addEventListener('click', function (ev) { if (!pop.hidden && !pop.contains(ev.target) && !ev.target.closest('.pl-table td[data-a]')) fermerPop(); });
  document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') fermerPop(); });

  // Fige toutes les cases actuelles : la modification suivante ne déplace rien d'autre
  function figer() {
    if (!dernier) return;
    dernier.etats.forEach(function (e, i) {
      for (var d = 0; d < dernier.nbJours; d++) {
        var cle = e.nom + '|' + iso(dernier.dates[d]);
        if (verrous[cle]) continue;
        var c = dernier.grille[i][d];
        verrous[cle] = c.vacs.length ? c.vacs[0].code : 'R';
      }
    });
  }

  /* ---------- Exports ---------- */
  function telecharger(nom, contenu, type) {
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([contenu], { type: type }));
    a.download = nom;
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 2000);
  }
  function nomFichier(base) { return base + (dernier.p.site ? '-' + slug(dernier.p.site) : ''); }

  function exporterCsv() {
    var r = dernier, lignes = [];
    var entete = ['Agent'];
    for (var d = 0; d < r.nbJours; d++) entete.push(JOURS[r.dates[d].getDay()] + ' ' + r.dates[d].toLocaleDateString('fr-FR') + (ferie(r.dates[d]) ? ' (férié)' : ''));
    lignes.push(entete.concat(['Total heures', 'Heures de nuit', 'Heures dimanche', 'Heures férié', 'Nuits', 'Congés']));
    r.etats.forEach(function (e, i) {
      var l = [e.nom];
      for (var d2 = 0; d2 < r.nbJours; d2++) {
        var c = r.grille[i][d2];
        l.push(c.abs ? ABSENCES[c.abs].nom : (c.vacs.map(libelleVac).join(' + ') || 'Repos'));
      }
      [e.heures, e.hNuit, e.hDim, e.hFerie].forEach(function (x) { l.push(String(Math.round(x * 10) / 10).replace('.', ',')); });
      l.push(e.nuits, e.nbAbs.CP);
      lignes.push(l);
    });
    var csv = '﻿' + lignes.map(function (l) { return l.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(';'); }).join('\r\n');
    telecharger(nomFichier('planning-agents') + '.csv', csv, 'text/csv;charset=utf-8');
  }

  function texteAgent(i) {
    var r = dernier, e = r.etats[i];
    var l = ['Planning ' + (r.p.site ? r.p.site + ' ' : '') + '· ' + e.nom, 'Du ' + r.depart.toLocaleDateString('fr-FR') + ' au ' + r.dates[r.nbJours - 1].toLocaleDateString('fr-FR'), ''];
    var travaille = 0;
    for (var d = 0; d < r.nbJours; d++) {
      var c = r.grille[i][d];
      if (d % 7 === 0 && d && l[l.length - 1] !== '') l.push('');
      if (c.abs && c.abs !== 'R') l.push(court(r.dates[d]) + ' : ' + ABSENCES[c.abs].nom);
      else if (c.vacs.length) { travaille++; l.push(court(r.dates[d]) + ' : ' + c.vacs.map(libelleVac).join(' + ')); }
    }
    if (!travaille) l.push('Aucune vacation sur la période.');
    l.push('', 'Total : ' + h(e.heures));
    return l.join('\n');
  }

  function exporterIcs(i) {
    var r = dernier, e = r.etats[i];
    function f(dt) { return dt.getFullYear() + ('0' + (dt.getMonth() + 1)).slice(-2) + ('0' + dt.getDate()).slice(-2) + 'T' + ('0' + dt.getHours()).slice(-2) + ('0' + dt.getMinutes()).slice(-2) + '00'; }
    var now = new Date(), stamp = now.getUTCFullYear() + ('0' + (now.getUTCMonth() + 1)).slice(-2) + ('0' + now.getUTCDate()).slice(-2) + 'T000000Z';
    var lignes = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Pertec//Planning agents de securite//FR', 'CALSCALE:GREGORIAN'];
    for (var d = 0; d < r.nbJours; d++) {
      r.grille[i][d].vacs.forEach(function (v) {
        var deb = new Date(r.depart.getFullYear(), r.depart.getMonth(), r.depart.getDate() + d, 0, Math.round(v.debut * 60));
        var fin = new Date(r.depart.getFullYear(), r.depart.getMonth(), r.depart.getDate() + d, 0, Math.round((v.debut + v.duree) * 60));
        lignes.push('BEGIN:VEVENT', 'UID:' + iso(deb) + '-' + v.code + '-' + slug(e.nom) + '@pertec.fr', 'DTSTAMP:' + stamp,
          'DTSTART:' + f(deb), 'DTEND:' + f(fin), 'SUMMARY:' + ('Vacation ' + v.nom + (r.p.site ? ' - ' + r.p.site : '')).replace(/[,;\\]/g, ' '), 'END:VEVENT');
      });
    }
    lignes.push('END:VCALENDAR');
    telecharger(nomFichier('planning-' + slug(e.nom)) + '.ics', lignes.join('\r\n'), 'text/calendar;charset=utf-8');
  }

  /* ---------- PDF ---------- */
  var COUL_PDF = {
    J: [[79, 70, 229], [255, 255, 255]], M: [[79, 70, 229], [255, 255, 255]], A: [[124, 58, 237], [255, 255, 255]],
    N: [[16, 16, 24], [255, 255, 255]], V: [[14, 116, 144], [255, 255, 255]],
    CP: [[217, 242, 228], [20, 83, 45]], ABS: [[253, 226, 226], [127, 29, 29]], F: [[254, 243, 199], [120, 53, 15]], R: [[236, 234, 228], [85, 86, 95]]
  };
  function periodeTexte(r) { return 'du ' + r.depart.toLocaleDateString('fr-FR') + ' au ' + r.dates[r.nbJours - 1].toLocaleDateString('fr-FR'); }
  function editeLe() { return 'Édité le ' + new Date().toLocaleDateString('fr-FR'); }

  function pdfPlanning(jsPDF) {
    var P = window.PertecPDF, r = dernier, p = r.p, C = P.couleurs;
    var doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
    var H = doc.internal.pageSize.getHeight(), Lp = doc.internal.pageSize.getWidth();
    var titre = 'Planning des agents' + (p.site ? ' · ' + p.site : '');
    var sous = periodeTexte(r) + ' · ' + p.vacations.map(libelleVac).join(' / ') + ' · ' + p.postes + ' poste(s)';
    var parPage = r.nbJours <= 28 ? r.nbJours : 28;
    var nbPages = Math.ceil(r.nbJours / parPage);

    for (var k = 0; k < nbPages; k++) {
      if (k) doc.addPage();
      var y = P.entete(doc, titre, sous + (nbPages > 1 ? ' · partie ' + (k + 1) + '/' + nbPages : ''), editeLe());
      if (k === 0) {
        var ok = !r.manques.length && !r.problemes.length;
        doc.setFont('helvetica', 'bold'); doc.setFontSize(9.5); doc.setTextColor.apply(doc, ok ? C.vert : C.rouge);
        doc.text(P.t(ok ? 'Planning complet : toutes les vacations sont couvertes en respectant les règles vérifiées.'
          : [r.manques.length ? r.manques.length + ' vacation(s) non couverte(s)' : '', r.problemes.length ? r.problemes.length + ' point(s) à vérifier' : ''].filter(Boolean).join(' · ')), 12, y);
        y += 4;
      }
      var d0 = k * parPage, d1 = Math.min(r.nbJours, d0 + parPage), n = d1 - d0;
      var fs = n > 21 ? 7 : n > 14 ? 8 : 9;
      var head = [{ content: 'Agent', styles: { halign: 'left' } }];
      for (var d = d0; d < d1; d++) {
        var dt = r.dates[d], fe = ferie(dt), we = dt.getDay() === 0 || dt.getDay() === 6;
        head.push({ content: P.t(JOURS[dt.getDay()] + '\n' + dt.getDate() + '/' + (dt.getMonth() + 1) + (fe ? '\nférié' : '')),
          styles: { fillColor: fe ? [255, 237, 213] : we ? [234, 232, 255] : C.fond, textColor: fe ? [154, 52, 18] : we ? C.primaire : C.encre } });
      }
      head.push('Heures');
      var body = r.etats.map(function (e, i) {
        var ligne = [P.t(e.nom + (e.pref ? ' (' + e.pref + ')' : ''))], heures = 0;
        for (var d2 = d0; d2 < d1; d2++) {
          var c = r.grille[i][d2], code = c.abs || (c.vacs[0] && c.vacs[0].code), cl = code && COUL_PDF[code];
          c.vacs.forEach(function (v) { heures += v.duree; });
          var txt = c.abs ? ABSENCES[c.abs].court : c.vacs.map(function (v) { return v.code; }).join('+');
          ligne.push(cl ? { content: txt, styles: { fillColor: cl[0], textColor: cl[1], fontStyle: 'bold' } } : { content: '', styles: {} });
        }
        ligne.push({ content: h(heures), styles: { fontStyle: 'bold' } });
        return ligne;
      });
      var manque = [{ content: 'Manque', styles: { fontStyle: 'bold', fontSize: fs - 1 } }];
      for (var d3 = d0; d3 < d1; d3++) {
        var m = r.couverture[d3];
        manque.push(m ? { content: String(m), styles: { fillColor: C.rougeFond, textColor: C.rouge, fontStyle: 'bold' } } : { content: '', styles: {} });
      }
      manque.push('');
      manque = manque.map(function (c) { c = typeof c === 'object' ? c : { content: c, styles: {} }; c.styles.minCellHeight = 6; return c; });
      if (r.couverture.slice(d0, d1).some(Boolean)) body.push(manque);
      var dispo = H - y - 30, hLigne = Math.max(7, Math.min(12, dispo / (r.etats.length + 3)));
      var colonnes = {}; colonnes[0] = { halign: 'left', cellWidth: 36, fontStyle: 'bold' }; colonnes[n + 1] = { cellWidth: 15 };
      doc.autoTable({
        startY: y, head: [head], body: body, theme: 'grid', margin: { left: 12, right: 12, bottom: 14 },
        styles: { font: 'helvetica', fontSize: fs, halign: 'center', valign: 'middle', cellPadding: 0.8, minCellHeight: hLigne, lineColor: C.ligne, lineWidth: 0.15, textColor: C.encre },
        headStyles: { fontStyle: 'bold', fontSize: fs - 0.5, lineColor: C.ligne, lineWidth: 0.15, fillColor: C.fond, textColor: C.encre, minCellHeight: 9 },
        columnStyles: colonnes,
        didDrawCell: function (data) {
          // Trait plus marqué au début de chaque semaine
          var idx = data.column.index;
          if (idx >= 1 && idx <= n && (d0 + idx - 1) % 7 === 0 && d0 + idx - 1 > 0) {
            doc.setDrawColor(120, 120, 130); doc.setLineWidth(0.5);
            doc.line(data.cell.x, data.cell.y, data.cell.x, data.cell.y + data.cell.height);
          }
        }
      });
      var yl = doc.lastAutoTable.finalY + 5;
      if (yl < H - 16) {
        doc.setFont('helvetica', 'normal'); doc.setFontSize(7.5); doc.setTextColor.apply(doc, C.gris);
        var leg = p.vacations.map(function (v) { return v.code + ' = ' + libelleVac(v); }).join('   ') + '   CP = congé   AB = absence   F = formation   R = repos imposé';
        doc.text(P.t(leg), 12, yl);
      }
    }

    // Récapitulatif par agent
    doc.addPage();
    var y2 = P.entete(doc, 'Récapitulatif par agent', (p.site ? p.site + ' · ' : '') + periodeTexte(r) + ' · ' + p.semaines + ' semaine(s)', editeLe());
    doc.autoTable({
      startY: y2, theme: 'striped', margin: { left: 12, right: 12, bottom: 14 },
      head: [['Agent', 'Heures', 'Moyenne / sem.', 'Contrat', 'Écart / sem.', 'Nuit 21h-6h', 'Dimanche', 'Férié', 'Nuits', 'Week-ends', 'Congés', 'Absences', 'Formation']],
      body: r.etats.map(function (e) {
        var moy = e.heures / p.semaines, ec = moy - e.contrat;
        return [P.t(e.nom), h(e.heures), { content: h(moy), styles: moy > MOYENNE_REPERE ? { textColor: C.rouge, fontStyle: 'bold' } : {} }, h(e.contrat) + (e.contratDonne ? '' : '*'),
          (ec > 0 ? '+' : '') + h(ec), h(e.hNuit), h(e.hDim), h(e.hFerie), String(e.nuits), String(Object.keys(e.weekends).length), String(e.nbAbs.CP || '-'), String(e.nbAbs.ABS || '-'), String(e.nbAbs.F || '-')];
      }),
      styles: { font: 'helvetica', fontSize: 9, halign: 'right', cellPadding: 2, textColor: C.encre },
      headStyles: { fillColor: C.encre, textColor: 255, fontStyle: 'bold', halign: 'right' },
      alternateRowStyles: { fillColor: [248, 247, 244] },
      columnStyles: { 0: { halign: 'left', fontStyle: 'bold' } },
      didParseCell: function (data) { if (data.section === 'head' && data.column.index === 0) data.cell.styles.halign = 'left'; }
    });
    var y3 = doc.lastAutoTable.finalY + 6;
    doc.setFont('helvetica', 'normal'); doc.setFontSize(7.5); doc.setTextColor.apply(doc, C.gris);
    var note = '* Contrat de 35 h par défaut. Heures de nuit comptées entre 21 h et 6 h ; repère de ' + MOYENNE_REPERE + ' h en moyenne par semaine sur 12 semaines. Les définitions exactes (nuit, majorations, jours fériés) dépendent de votre convention collective et de vos accords : vérifiez-les avant la paie.';
    doc.text(doc.splitTextToSize(P.t(note), Lp - 24), 12, y3);
    y3 += 12;
    var aVoir = r.problemes.concat(r.manques.slice(0, 40).map(function (x) { return 'Non couvert : ' + x.date.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }) + ' · ' + x.vacation.nom + ' · poste ' + x.poste; }));
    if (aVoir.length) {
      doc.autoTable({ startY: y3, theme: 'plain', margin: { left: 12, right: 12, bottom: 14 }, head: [['Points à vérifier']], body: aVoir.map(function (x) { return [P.t(x)]; }),
        styles: { font: 'helvetica', fontSize: 8.5, cellPadding: 1.2, textColor: C.encre }, headStyles: { textColor: C.rouge, fontStyle: 'bold', fontSize: 10 } });
    }
    P.pieds(doc, 'Planning' + (p.site ? ' · ' + p.site : '') + ' · ' + periodeTexte(r));
    doc.save(P.nomFichier('planning ' + (p.site || 'agents') + ' ' + iso(r.depart)));
  }

  function pdfAgent(jsPDF, i) {
    var P = window.PertecPDF, r = dernier, p = r.p, e = r.etats[i], C = P.couleurs;
    var doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
    var y = P.entete(doc, 'Planning de ' + e.nom, (p.site ? p.site + ' · ' : '') + periodeTexte(r), editeLe());
    var body = [];
    for (var d = 0; d < r.nbJours; d++) {
      if (d % 7 === 0) body.push([{ content: P.t('Semaine du ' + r.dates[d].toLocaleDateString('fr-FR')), colSpan: 4, styles: { fillColor: C.fond, fontStyle: 'bold', textColor: C.gris, fontSize: 8.5 } }]);
      var c = r.grille[i][d], dt = r.dates[d], fe = ferie(dt);
      var jourTxt = P.t(dt.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }) + (fe ? ' (férié)' : ''));
      if (c.abs && c.abs !== 'R') {
        var ca = COUL_PDF[c.abs];
        body.push([jourTxt, { content: P.t(ABSENCES[c.abs].nom), colSpan: 3, styles: { fillColor: ca[0], textColor: ca[1], fontStyle: 'bold' } }]);
      } else if (c.vacs.length) {
        c.vacs.forEach(function (v) {
          var cv = COUL_PDF[v.code] || COUL_PDF.J;
          body.push([jourTxt, { content: P.t(v.nom), styles: { fillColor: cv[0], textColor: cv[1], fontStyle: 'bold', halign: 'center' } }, P.t(heure(v.debut) + ' - ' + heure(v.debut + v.duree)), h(v.duree)]);
        });
      } else {
        body.push([{ content: jourTxt, styles: { textColor: C.clair, fontSize: 8, cellPadding: 0.9 } }, { content: 'Repos', colSpan: 3, styles: { textColor: C.clair, fontSize: 8, cellPadding: 0.9 } }]);
      }
    }
    doc.autoTable({
      startY: y, theme: 'grid', margin: { left: 12, right: 12, bottom: 14 }, head: [['Jour', 'Vacation', 'Horaires', 'Durée']], body: body, rowPageBreak: 'avoid',
      styles: { font: 'helvetica', fontSize: 9.5, cellPadding: 1.8, lineColor: C.ligne, lineWidth: 0.15, textColor: C.encre },
      headStyles: { fillColor: C.encre, textColor: 255, fontStyle: 'bold' },
      columnStyles: { 0: { cellWidth: 62 }, 1: { cellWidth: 40 }, 3: { cellWidth: 20, halign: 'right' } }
    });
    var y2 = doc.lastAutoTable.finalY + 6;
    if (y2 > doc.internal.pageSize.getHeight() - 40) { doc.addPage(); y2 = 20; }
    y2 = P.grille(doc, y2, [['Total sur la période', h(e.heures)], ['Moyenne par semaine', h(e.heures / p.semaines)], ['Nuits', String(e.nuits)],
      ['Heures de nuit (21h-6h)', h(e.hNuit)], ['Heures le dimanche', h(e.hDim)], ['Heures les jours fériés', h(e.hFerie)]], 3);
    P.pieds(doc, 'Planning de ' + e.nom + (p.site ? ' · ' + p.site : '') + ' · ' + periodeTexte(r));
    doc.save(P.nomFichier('planning ' + e.nom + ' ' + iso(r.depart)));
  }

  function copier(texte, message) {
    var zone = resultat.querySelector('.pl-copie');
    function ok() { if (zone) zone.textContent = message; }
    function secours() {
      var t = document.createElement('textarea'); t.value = texte; t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.appendChild(t); t.select();
      try { document.execCommand('copy'); ok(); } catch (e) { if (zone) zone.textContent = 'Copie impossible : sélectionnez le texte à la main.'; }
      t.remove();
    }
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(texte).then(ok, secours); else secours();
  }

  resultat.addEventListener('click', function (ev) {
    var td = ev.target.closest('.pl-table td[data-a]');
    if (td) { ouvrirPop(td); return; }
    var bt = ev.target.closest('[data-act]');
    if (!bt || !dernier) return;
    var choix = resultat.querySelector('#pl-agent-choix'), i = choix ? +choix.value : 0;
    switch (bt.dataset.act) {
      case 'csv': exporterCsv(); suivre('Téléchargement Excel', 'planning'); window.PertecPDF.avis('Votre fichier Excel est téléchargé'); break;
      case 'pdf': window.PertecPDF.fabriquer(bt, pdfPlanning); break;
      case 'pdf-agent': window.PertecPDF.fabriquer(bt, function (jsPDF) { pdfAgent(jsPDF, i); }); break;
      case 'ics': exporterIcs(i); suivre('Téléchargement agenda', 'planning agent'); window.PertecPDF.avis('Le planning est prêt pour l\'agenda'); break;
      case 'copier': suivre('Planning agent copié'); copier(texteAgent(i), 'Planning de ' + dernier.etats[i].nom + ' copié : collez-le dans un SMS, WhatsApp ou un e-mail.'); break;
      case 'partager': suivre('Planning agent partagé'); navigator.share({ title: 'Planning ' + dernier.etats[i].nom, text: texteAgent(i) }).catch(function () {}); break;
      case 'effacer': verrous = {}; calculer(false); break;
      case 'nouveau':
        verrous = {}; dernier = null;
        try { localStorage.removeItem(CLE); } catch (e) { /* rien */ }
        resultat.hidden = true; resultat.innerHTML = '';
        form.scrollIntoView({ behavior: 'smooth' });
        break;
    }
  });
  resultat.addEventListener('keydown', function (ev) {
    var td = ev.target.closest && ev.target.closest('.pl-table td[data-a]');
    if (td && (ev.key === 'Enter' || ev.key === ' ')) { ev.preventDefault(); ouvrirPop(td); }
  });
  resultat.addEventListener('change', function (ev) { if (ev.target.id === 'pl-auto') stocker(CLE + '-auto', ev.target.checked); });

  /* ---------- Sauvegarde locale ---------- */
  function etatFormulaire() {
    var o = {};
    Array.prototype.forEach.call(form.elements, function (el) {
      if (!el.name) return;
      if (el.type === 'checkbox') { o[el.name] = o[el.name] || []; if (el.checked) o[el.name].push(el.value); }
      else o[el.name] = el.value;
    });
    return o;
  }
  function appliquerFormulaire(o) {
    Array.prototype.forEach.call(form.elements, function (el) {
      if (!el.name || !(el.name in o)) return;
      if (el.type === 'checkbox') el.checked = o[el.name].indexOf(el.value) !== -1;
      else el.value = o[el.name];
    });
  }
  function sauver(genere) { stocker(CLE, { form: etatFormulaire(), verrous: verrous, genere: genere }); }

  function suivre(nom, detail) { if (window.pertecSuivi) window.pertecSuivi(nom, detail); }
  function calculer(defiler) {
    dernier = generer(lire());
    afficher(dernier);
    if (defiler) {
      suivre('Planning généré', dernier.p.cycle + ' · ' + dernier.etats.length + ' agents · ' + dernier.p.postes + ' poste(s) · ' + Math.round(dernier.nbJours / 7) + ' sem.');
      if (dernier.manques.length || dernier.problemes.length) suivre('Planning incomplet', dernier.manques.length + ' non couvertes · ' + dernier.problemes.length + ' points');
    }
    sauver(true);
    if (defiler) resultat.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function majPerso() {
    var perso = form.querySelector('select[name="cycle"]').value === 'perso';
    form.querySelectorAll('.pl-perso').forEach(function (el) { el.hidden = !perso; });
    expliquer();
  }
  // Explication en clair du cycle choisi
  function expliquer() {
    var zone = form.querySelector('.pl-explication');
    if (!zone) return;
    var p = lire(), v = p.vacations;
    var parJour = v.reduce(function (t, x) { return t + x.duree; }, 0);
    var txt;
    if (v.length > 1) {
      txt = 'Chaque jour est découpé en ' + v.length + ' vacations : ' + v.map(function (x) { return x.nom.toLowerCase() + ' de ' + heure(x.debut) + ' à ' + heure(x.debut + x.duree); }).join(', ') +
            '. Chaque poste demande donc ' + v.length + ' agents différents par jour (' + h(parJour) + ' de présence).';
    } else {
      txt = 'Une seule vacation par jour, de ' + heure(v[0].debut) + ' à ' + heure(v[0].debut + v[0].duree) + ' (' + h(v[0].duree) + ')' +
            (v[0].debut + v[0].duree > 24 ? ', à cheval sur deux jours' : '') + '. Le site n\'est pas gardé le reste du temps.';
      if (p.cycle === 'perso') txt += ' Indiquez ci-dessous l\'heure de prise et de fin de poste.';
      if (v[0].duree > VACATION_MAX) txt += ' Attention : plus de 12 h.';
    }
    zone.textContent = txt;
  }
  form.querySelector('select[name="cycle"]').addEventListener('change', majPerso);
  form.addEventListener('input', function (ev) { if (ev.target.name === 'persoDebut' || ev.target.name === 'persoFin') expliquer(); sauver(!!dernier); });
  form.addEventListener('change', function () { sauver(!!dernier); });
  form.addEventListener('submit', function (ev) { ev.preventDefault(); calculer(true); });

  var sauvegarde = relire(CLE);
  if (sauvegarde && sauvegarde.form) {
    appliquerFormulaire(sauvegarde.form);
    verrous = sauvegarde.verrous || {};
  }
  var champDate = form.querySelector('input[name="debut"]');
  if (!champDate.value) {
    var lundi = new Date(); lundi.setDate(lundi.getDate() + ((8 - lundi.getDay()) % 7 || 7));
    champDate.value = iso(lundi);
  }
  majPerso();
  if (sauvegarde && sauvegarde.genere) { restaure = true; calculer(false); }
})();
