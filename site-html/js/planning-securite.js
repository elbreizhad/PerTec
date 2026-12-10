/**
 * Générateur de planning d'agents de sécurité - Pertec.fr
 * Tout le calcul se fait dans le navigateur : aucune donnée n'est envoyée.
 *
 * Règles vérifiées (réglables pour l'heure de plafond hebdomadaire) :
 *  - 11 h de repos au minimum entre deux vacations ;
 *  - 12 h au maximum par vacation ;
 *  - plafond d'heures par semaine (48 h par défaut) ;
 *  - au moins un jour sans travail sur 7 jours glissants.
 */
(function () {
  var form = document.getElementById('pl-form');
  if (!form) return;

  var CYCLES = {
    '2x12': [{ code: 'J', nom: 'Jour', debut: 7, duree: 12 }, { code: 'N', nom: 'Nuit', debut: 19, duree: 12 }],
    '3x8': [{ code: 'M', nom: 'Matin', debut: 6, duree: 8 }, { code: 'A', nom: 'Après-midi', debut: 14, duree: 8 }, { code: 'N', nom: 'Nuit', debut: 22, duree: 8 }],
    'jour12': [{ code: 'J', nom: 'Jour', debut: 7, duree: 12 }],
    'nuit12': [{ code: 'N', nom: 'Nuit', debut: 19, duree: 12 }],
    'jour8': [{ code: 'J', nom: 'Journée', debut: 8, duree: 8 }]
  };
  var JOURS = ['Dim.', 'Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.'];
  var REPOS_MIN = 11, VACATION_MAX = 12, JOURS_CONSECUTIFS_MAX = 6;
  var resultat = document.getElementById('pl-resultat');
  var dernier = null;

  function lire() {
    var f = new FormData(form);
    var agents = String(f.get('agents') || '').split('\n').map(function (s) { return s.trim(); }).filter(Boolean).slice(0, 30);
    var nb = Math.max(1, Math.min(30, parseInt(f.get('nbAgents'), 10) || 5));
    while (agents.length < nb) agents.push('Agent ' + (agents.length + 1));
    agents = agents.slice(0, nb);
    var jours = [];
    form.querySelectorAll('input[name="jour"]:checked').forEach(function (c) { jours.push(parseInt(c.value, 10)); });
    var cycle = CYCLES[f.get('cycle')] ? f.get('cycle') : '2x12';
    var vacations = CYCLES[cycle].map(function (v) { return Object.assign({}, v); });
    if (f.get('cycle') === 'perso') {
      var deb = parseFloat(f.get('persoDebut')), dur = parseFloat(f.get('persoDuree'));
      vacations = [{ code: 'V', nom: 'Vacation', debut: isNaN(deb) ? 8 : deb, duree: isNaN(dur) ? 8 : dur }];
    }
    return {
      site: String(f.get('site') || '').trim().slice(0, 60),
      postes: Math.max(1, Math.min(6, parseInt(f.get('postes'), 10) || 1)),
      cycle: f.get('cycle'),
      vacations: vacations,
      jours: jours.length ? jours : [0, 1, 2, 3, 4, 5, 6],
      debut: f.get('debut') || new Date().toISOString().slice(0, 10),
      semaines: Math.max(1, Math.min(8, parseInt(f.get('semaines'), 10) || 4)),
      plafond: Math.max(35, Math.min(60, parseInt(f.get('plafond'), 10) || 48)),
      agents: agents
    };
  }

  function generer(p) {
    var depart = new Date(p.debut + 'T00:00:00');
    var nbJours = p.semaines * 7;
    var etats = p.agents.map(function (nom) {
      return { nom: nom, finDerniere: -Infinity, heures: 0, heuresSemaine: {}, joursTravailles: {}, dernierCode: null, nuits: 0 };
    });
    var grille = p.agents.map(function () { return new Array(nbJours).fill(null).map(function () { return []; }); });
    var manques = [];
    var alertes = [];

    p.vacations.forEach(function (v) {
      if (v.duree > VACATION_MAX) alertes.push('La vacation « ' + v.nom + ' » dure ' + v.duree + ' h : la convention collective de la prévention-sécurité la limite à 12 h.');
    });

    for (var d = 0; d < nbJours; d++) {
      var date = new Date(depart.getTime() + d * 86400000);
      if (p.jours.indexOf(date.getDay()) === -1) continue;
      var semaine = Math.floor(d / 7);
      p.vacations.forEach(function (v) {
        var debutH = d * 24 + v.debut;
        var finH = debutH + v.duree;
        for (var poste = 0; poste < p.postes; poste++) {
          var candidats = etats.map(function (e, i) { return { e: e, i: i }; }).filter(function (c) {
            var e = c.e;
            if (debutH - e.finDerniere < REPOS_MIN) return false;
            if ((e.heuresSemaine[semaine] || 0) + v.duree > p.plafond) return false;
            var suite = 0;
            for (var k = 1; k <= JOURS_CONSECUTIFS_MAX; k++) { if (e.joursTravailles[d - k]) suite++; else break; }
            if (suite >= JOURS_CONSECUTIFS_MAX && !e.joursTravailles[d]) return false;
            return true;
          });
          candidats.sort(function (a, b) {
            var ha = a.e.heuresSemaine[semaine] || 0, hb = b.e.heuresSemaine[semaine] || 0;
            if (ha !== hb) return ha - hb;
            var ca = a.e.dernierCode === v.code ? -1 : 0, cb = b.e.dernierCode === v.code ? -1 : 0;
            if (ca !== cb) return ca - cb;
            return a.e.heures - b.e.heures;
          });
          if (!candidats.length) {
            manques.push({ date: date, vacation: v, poste: poste + 1 });
            continue;
          }
          var choisi = candidats[0];
          var e = choisi.e;
          e.finDerniere = finH;
          e.heures += v.duree;
          e.heuresSemaine[semaine] = (e.heuresSemaine[semaine] || 0) + v.duree;
          e.joursTravailles[d] = true;
          e.dernierCode = v.code;
          if (v.code === 'N') e.nuits++;
          grille[choisi.i][d].push(v);
        }
      });
    }

    var heuresBesoin = 0;
    p.jours.forEach(function () { p.vacations.forEach(function (v) { heuresBesoin += v.duree * p.postes; }); });
    var minAgents = Math.ceil(heuresBesoin / Math.min(p.plafond, 44));
    return { p: p, depart: depart, nbJours: nbJours, etats: etats, grille: grille, manques: manques, alertes: alertes, heuresBesoin: heuresBesoin, minAgents: minAgents };
  }

  function h(n) { return (Math.round(n * 10) / 10).toString().replace('.', ',') + ' h'; }
  function heure(x) { x = ((x % 24) + 24) % 24; return (x < 10 ? '0' : '') + Math.floor(x) + 'h' + (x % 1 ? '30' : ''); }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  function afficher(r) {
    var p = r.p;
    var html = '';
    var ok = !r.manques.length && !r.alertes.length;
    html += '<div class="pl-bilan ' + (ok ? 'pl-ok' : 'pl-ko') + '">';
    html += ok ? '<strong>Planning complet.</strong> Toutes les vacations sont couvertes en respectant les règles vérifiées.'
               : '<strong>' + r.manques.length + ' vacation(s) non couverte(s).</strong> Ajoutez un agent ou réduisez la couverture : avec ces règles, il faut au moins <strong>' + r.minAgents + ' agents</strong>.';
    html += '</div>';
    r.alertes.forEach(function (a) { html += '<p class="pl-alerte">' + esc(a) + '</p>'; });
    html += '<p class="pl-resume">' + h(r.heuresBesoin) + ' à couvrir par semaine · repère : au moins ' + r.minAgents + ' agents à temps plein pour ce besoin.</p>';

    html += '<div class="pl-table-wrap"><table class="pl-table"><caption>' + (p.site ? 'Planning · ' + esc(p.site) : 'Planning des agents') + ' · à partir du ' + r.depart.toLocaleDateString('fr-FR') + '</caption><thead><tr><th scope="col">Agent</th>';
    for (var d = 0; d < r.nbJours; d++) {
      var date = new Date(r.depart.getTime() + d * 86400000);
      html += '<th scope="col" class="' + (date.getDay() === 0 || date.getDay() === 6 ? 'we' : '') + (d % 7 === 0 && d ? ' sem' : '') + '">' + JOURS[date.getDay()] + '<br>' + date.getDate() + '/' + (date.getMonth() + 1) + '</th>';
    }
    html += '<th scope="col">Total</th></tr></thead><tbody>';
    r.etats.forEach(function (e, i) {
      html += '<tr><th scope="row">' + esc(e.nom) + '</th>';
      for (var d2 = 0; d2 < r.nbJours; d2++) {
        var cases = r.grille[i][d2];
        var cls = (d2 % 7 === 0 && d2 ? 'sem ' : '');
        if (!cases.length) { html += '<td class="' + cls + 'repos">·</td>'; continue; }
        html += '<td class="' + cls + 'v v-' + cases[0].code + '" title="' + esc(cases.map(function (v) { return v.nom + ' ' + heure(v.debut) + '-' + heure(v.debut + v.duree); }).join(', ')) + '">' + cases.map(function (v) { return v.code; }).join('+') + '</td>';
      }
      html += '<td class="tot">' + h(e.heures) + '</td></tr>';
    });
    html += '</tbody></table></div>';

    html += '<p class="pl-legende">' + p.vacations.map(function (v) { return '<span class="v v-' + v.code + '">' + v.code + '</span> ' + esc(v.nom) + ' ' + heure(v.debut) + '–' + heure(v.debut + v.duree); }).join(' · ') + ' · <span class="repos">·</span> repos</p>';

    if (r.manques.length) {
      html += '<details class="pl-manques"><summary>Voir les vacations non couvertes</summary><ul>';
      r.manques.slice(0, 40).forEach(function (m) { html += '<li>' + m.date.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }) + ' · ' + esc(m.vacation.nom) + ' · poste ' + m.poste + '</li>'; });
      html += '</ul></details>';
    }
    html += '<div class="pl-actions"><button type="button" class="btn btn-primary" id="pl-csv">Télécharger pour Excel</button><button type="button" class="btn btn-secondary" id="pl-print">Imprimer ou PDF</button></div>';
    resultat.innerHTML = html;
    resultat.hidden = false;
    document.getElementById('pl-csv').addEventListener('click', exporter);
    document.getElementById('pl-print').addEventListener('click', function () { window.print(); });
  }

  function exporter() {
    if (!dernier) return;
    var r = dernier, lignes = [];
    var entete = ['Agent'];
    for (var d = 0; d < r.nbJours; d++) {
      var date = new Date(r.depart.getTime() + d * 86400000);
      entete.push(JOURS[date.getDay()] + ' ' + date.toLocaleDateString('fr-FR'));
    }
    entete.push('Total heures');
    lignes.push(entete);
    r.etats.forEach(function (e, i) {
      var l = [e.nom];
      for (var d2 = 0; d2 < r.nbJours; d2++) {
        l.push(r.grille[i][d2].map(function (v) { return v.nom + ' ' + heure(v.debut) + '-' + heure(v.debut + v.duree); }).join(' + ') || 'Repos');
      }
      l.push(String(e.heures).replace('.', ','));
      lignes.push(l);
    });
    var csv = '﻿' + lignes.map(function (l) { return l.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(';'); }).join('\r\n');
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
    a.download = 'planning-agents-securite.csv';
    document.body.appendChild(a); a.click(); a.remove();
  }

  // Champs « personnalisé » affichés seulement si besoin
  function majPerso() {
    var perso = form.querySelector('select[name="cycle"]').value === 'perso';
    form.querySelectorAll('.pl-perso').forEach(function (el) { el.hidden = !perso; });
  }
  form.querySelector('select[name="cycle"]').addEventListener('change', majPerso);

  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    dernier = generer(lire());
    afficher(dernier);
    resultat.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

  var champDate = form.querySelector('input[name="debut"]');
  if (!champDate.value) {
    var lundi = new Date(); lundi.setDate(lundi.getDate() + ((8 - lundi.getDay()) % 7 || 7));
    champDate.value = lundi.toISOString().slice(0, 10);
  }
  majPerso();
})();
