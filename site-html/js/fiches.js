/**
 * Modèles à remplir (rapport de ronde, main courante) - Pertec.fr
 * Tout reste dans le navigateur : sauvegarde automatique locale, rien n'est envoyé.
 *  - heure remplie d'un toucher, ligne « maintenant » ;
 *  - parcours de ronde enregistré par site et rechargé automatiquement ;
 *  - anomalies mises en évidence et comptées, photo par ligne ;
 *  - copie pour e-mail, export Excel, impression / PDF ;
 *  - affichage en cartes sur téléphone.
 */
(function () {
  'use strict';
  function pad(n) { return ('0' + n).slice(-2); }
  function maintenant() { var d = new Date(); return pad(d.getHours()) + ':' + pad(d.getMinutes()); }
  function aujourdhui() { var d = new Date(); return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function stocker(cle, val) { try { localStorage.setItem(cle, JSON.stringify(val)); return true; } catch (e) { return false; } }
  function relire(cle) { try { return JSON.parse(localStorage.getItem(cle) || 'null'); } catch (e) { return null; } }
  function champs(racine) { return Array.prototype.slice.call(racine.querySelectorAll('input, select, textarea')).filter(function (c) { return c.type !== 'file'; }); }
  function valeur(c) { return c.type === 'checkbox' ? c.checked : c.value; }
  function definir(c, v) { if (c.type === 'checkbox') c.checked = !!v; else if (v != null) c.value = v; }

  document.querySelectorAll('[data-fiche]').forEach(function (fiche) {
    var type = fiche.getAttribute('data-fiche') || 'fiche';
    var CLE = 'pertec-fiche-' + type;
    var CLE_PARCOURS = 'pertec-parcours-ronde';
    var corps = fiche.querySelector('tbody');
    var modele = corps.querySelector('tr').cloneNode(true);
    var entetes = Array.prototype.map.call(fiche.querySelectorAll('thead th'), function (th) { return th.textContent.trim(); });
    var info = fiche.querySelector('.fiche-info');
    var bilans = fiche.querySelectorAll('.fiche-bilan');
    var champSite = fiche.querySelector('[data-champ="site"]');
    var colonneEtat = fiche.querySelector('select[data-etat]') ? 'select[data-etat]' : null;

    function message(txt) { if (info) { info.textContent = txt; clearTimeout(message.t); message.t = setTimeout(function () { info.textContent = ''; }, 5000); } }

    /* ----- Lignes ----- */
    function preparer(tr) {
      Array.prototype.forEach.call(tr.children, function (td, i) { if (entetes[i]) td.setAttribute('data-label', entetes[i]); });
      if (!tr.querySelector('.fiche-suppr')) {
        var td = tr.lastElementChild;
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'fiche-suppr'; b.setAttribute('aria-label', 'Supprimer la ligne'); b.textContent = '×';
        td.appendChild(b);
      }
      majLigne(tr);
    }
    function nouvelleLigne(valeurs) {
      var tr = modele.cloneNode(true);
      champs(tr).forEach(function (c, i) {
        if (c.tagName === 'SELECT') c.selectedIndex = 0; else c.value = '';
        if (valeurs && i in valeurs) definir(c, valeurs[i]);
      });
      tr.querySelectorAll('.fiche-photo').forEach(function (x) { x.remove(); });
      corps.appendChild(tr);
      preparer(tr);
      return tr;
    }
    function majLigne(tr) {
      var etat = tr.querySelector('select[data-etat]');
      var v = etat ? etat.value : '';
      tr.classList.toggle('fiche-anomalie', /anomalie|incident|alarme/i.test(v));
      tr.classList.toggle('fiche-nonvu', /non vérifié/i.test(v));
      tr.querySelectorAll('textarea').forEach(ajuster);
    }
    function ajuster(t) { t.style.height = 'auto'; t.style.height = Math.min(t.scrollHeight + 2, 240) + 'px'; }

    function majBilan() {
      if (!bilans.length) return;
      var lignes = corps.rows.length, anomalies = corps.querySelectorAll('tr.fiche-anomalie').length, nonvus = corps.querySelectorAll('tr.fiche-nonvu').length;
      var remplies = Array.prototype.filter.call(corps.rows, function (tr) { var t = tr.querySelector('input[type=time]'); return t && t.value; }).length;
      var txt = type === 'ronde'
        ? lignes + ' point(s) · ' + remplies + ' pointé(s) · ' + anomalies + ' anomalie(s)' + (nonvus ? ' · ' + nonvus + ' non vérifié(s)' : '')
        : remplies + ' événement(s) horodaté(s) · ' + anomalies + ' alarme(s) / incident(s)';
      bilans.forEach(function (b) { b.textContent = txt; b.classList.toggle('alerte', anomalies > 0); });
    }

    /* ----- Sauvegarde locale ----- */
    var horsTableau = champs(fiche).filter(function (c) { return !corps.contains(c); });
    function etat() {
      return {
        entete: horsTableau.map(valeur),
        lignes: Array.prototype.map.call(corps.rows, function (tr) { return champs(tr).map(valeur); }),
        date: Date.now()
      };
    }
    var minuteur = null;
    function sauver() {
      clearTimeout(minuteur);
      minuteur = setTimeout(function () { stocker(CLE, etat()); }, 300);
    }
    function restaurer(e) {
      horsTableau.forEach(function (c, i) { definir(c, e.entete[i]); });
      corps.innerHTML = '';
      (e.lignes && e.lignes.length ? e.lignes : [[]]).forEach(function (l) { nouvelleLigne(l); });
    }

    /* ----- Parcours enregistré par site (rapport de ronde) ----- */
    function parcours() { return relire(CLE_PARCOURS) || {}; }
    function majListeSites() {
      var liste = document.getElementById('fiche-sites');
      if (!liste || !champSite) return;
      liste.innerHTML = Object.keys(parcours()).map(function (s) { var o = document.createElement('option'); o.value = s; return o.outerHTML; }).join('');
    }
    function enregistrerParcours() {
      var site = champSite && champSite.value.trim();
      if (!site) { message('Indiquez d\'abord le nom du site, en haut du rapport.'); if (champSite) champSite.focus(); return; }
      var points = Array.prototype.map.call(corps.rows, function (tr) { var c = tr.querySelector('[data-point]'); return c ? c.value.trim() : ''; }).filter(Boolean);
      var tout = parcours(); tout[site] = points;
      stocker(CLE_PARCOURS, tout);
      majListeSites();
      message('Parcours de « ' + site + ' » enregistré (' + points.length + ' points) : il sera proposé automatiquement à la prochaine ronde.');
    }
    function chargerParcours() {
      if (!champSite) return;
      var points = parcours()[champSite.value.trim()];
      if (!points || !points.length) return;
      var vierge = !Array.prototype.some.call(corps.rows, function (tr) {
        return champs(tr).some(function (c) { return !c.hasAttribute('data-point') && c.tagName !== 'SELECT' && c.value; });
      });
      if (!vierge) { message('Un parcours est enregistré pour ce site : videz le rapport pour le charger.'); return; }
      corps.innerHTML = '';
      points.forEach(function (pt) { var tr = nouvelleLigne(); var c = tr.querySelector('[data-point]'); if (c) c.value = pt; });
      majBilan(); sauver();
      message('Parcours du site chargé : ' + points.length + ' points de contrôle.');
    }

    /* ----- Exports ----- */
    function lignesTexte() {
      var l = [];
      var titre = fiche.querySelector('.fiche-titre h2').textContent;
      l.push(titre.toUpperCase());
      fiche.querySelectorAll('.fiche-entete label').forEach(function (lab) {
        var c = lab.querySelector('input, select, textarea');
        if (c && c.value) l.push(lab.firstChild.textContent.trim() + ' : ' + (c.type === 'date' ? c.value.split('-').reverse().join('/') : c.value));
      });
      l.push('');
      Array.prototype.forEach.call(corps.rows, function (tr) {
        var vals = champs(tr).map(function (c) { return c.value.trim(); });
        if (!vals.some(Boolean)) return;
        l.push('- ' + vals.filter(Boolean).join(' · '));
      });
      fiche.querySelectorAll('.fiche-pied label').forEach(function (lab) {
        var c = lab.querySelector('textarea, input');
        if (c && c.value.trim()) l.push('', lab.firstChild.textContent.trim() + ' : ' + c.value.trim());
      });
      if (bilans.length) l.push('', bilans[0].textContent);
      return l.join('\n');
    }
    function copier() {
      var texte = lignesTexte();
      function ok() { message('Copié : collez-le dans un e-mail, un SMS ou WhatsApp.'); }
      function secours() {
        var t = document.createElement('textarea'); t.value = texte; t.style.position = 'fixed'; t.style.opacity = '0';
        document.body.appendChild(t); t.select();
        try { document.execCommand('copy'); ok(); } catch (e) { message('Copie impossible sur ce navigateur.'); }
        t.remove();
      }
      if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(texte).then(ok, secours); else secours();
    }
    function email() {
      var site = champSite ? champSite.value.trim() : '';
      var sujet = fiche.querySelector('.fiche-titre h2').textContent + (site ? ' - ' + site : '');
      var corpsMail = lignesTexte();
      if (corpsMail.length > 1800) corpsMail = corpsMail.slice(0, 1800) + '\n[…] (texte complet : utilisez « Copier » ou le PDF)';
      window.location.href = 'mailto:?subject=' + encodeURIComponent(sujet) + '&body=' + encodeURIComponent(corpsMail);
    }
    function csv() {
      var lignes = [entetes.slice()];
      Array.prototype.forEach.call(corps.rows, function (tr) { var v = champs(tr).map(function (c) { return c.value; }); if (v.some(Boolean)) lignes.push(v); });
      var meta = horsTableau.filter(function (c) { return c.closest('.fiche-entete'); }).map(function (c) { return c.value; }).filter(Boolean).join(' · ');
      var texte = '﻿' + (meta ? '"' + meta.replace(/"/g, '""') + '"\r\n' : '') + lignes.map(function (l) { return l.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(';'); }).join('\r\n');
      var a = document.createElement('a');
      a.href = URL.createObjectURL(new Blob([texte], { type: 'text/csv;charset=utf-8' }));
      a.download = type + '-' + aujourdhui() + '.csv';
      document.body.appendChild(a); a.click(); a.remove();
    }

    /* ----- Photo (rapport de ronde) ----- */
    var entreePhoto = document.createElement('input');
    entreePhoto.type = 'file'; entreePhoto.accept = 'image/*'; entreePhoto.setAttribute('capture', 'environment'); entreePhoto.hidden = true;
    fiche.appendChild(entreePhoto);
    var lignePhoto = null;
    entreePhoto.addEventListener('change', function () {
      var f = entreePhoto.files && entreePhoto.files[0];
      if (!f || !lignePhoto) return;
      var img = new Image();
      img.onload = function () {
        var max = 900, k = Math.min(1, max / Math.max(img.width, img.height));
        var cv = document.createElement('canvas'); cv.width = Math.round(img.width * k); cv.height = Math.round(img.height * k);
        cv.getContext('2d').drawImage(img, 0, 0, cv.width, cv.height);
        var fig = document.createElement('figure'); fig.className = 'fiche-photo';
        var im = document.createElement('img'); im.src = cv.toDataURL('image/jpeg', 0.8); im.alt = 'Photo jointe';
        var x = document.createElement('button'); x.type = 'button'; x.className = 'fiche-photo-suppr'; x.textContent = 'Retirer';
        fig.appendChild(im); fig.appendChild(x);
        var cible = lignePhoto.querySelector('[data-photo-cible]') || lignePhoto.cells[lignePhoto.cells.length - 2];
        cible.appendChild(fig);
        URL.revokeObjectURL(img.src);
        message('Photo ajoutée. Elle apparaît à l\'impression et dans le PDF (elle n\'est pas gardée si vous fermez la page).');
      };
      img.src = URL.createObjectURL(f);
      entreePhoto.value = '';
    });

    /* ----- Événements ----- */
    fiche.addEventListener('click', function (ev) {
      var t = ev.target;
      if (t.matches('input[type=time]') && !t.value) { t.value = maintenant(); majBilan(); sauver(); }
      var b = t.closest('button');
      if (!b) return;
      if (b.classList.contains('fiche-suppr')) {
        var tr = b.closest('tr');
        if (corps.rows.length > 1) tr.remove(); else champs(tr).forEach(function (c) { if (c.tagName === 'SELECT') c.selectedIndex = 0; else c.value = ''; });
        majBilan(); sauver(); return;
      }
      if (b.classList.contains('fiche-photo-btn')) { lignePhoto = b.closest('tr'); entreePhoto.click(); return; }
      if (b.classList.contains('fiche-photo-suppr')) { b.closest('figure').remove(); return; }
      if (b.hasAttribute('data-fiche-ajout')) { var n = nouvelleLigne(); var c0 = n.querySelector('[data-point], textarea'); if (c0) c0.focus(); majBilan(); sauver(); }
      else if (b.hasAttribute('data-fiche-maintenant')) {
        var l = nouvelleLigne(); var h = l.querySelector('input[type=time]'); if (h) h.value = maintenant();
        var d = l.querySelector('textarea'); if (d) d.focus();
        majBilan(); sauver();
      }
      else if (b.hasAttribute('data-fiche-imprimer')) window.print();
      else if (b.hasAttribute('data-fiche-copier')) copier();
      else if (b.hasAttribute('data-fiche-email')) email();
      else if (b.hasAttribute('data-fiche-csv')) csv();
      else if (b.hasAttribute('data-fiche-parcours')) enregistrerParcours();
      else if (b.hasAttribute('data-fiche-vider')) {
        if (!window.confirm('Commencer un nouveau document ? La société, le site et l\'agent sont conservés, le reste est effacé.')) return;
        corps.innerHTML = '';
        fiche.querySelectorAll('.fiche-photo').forEach(function (x) { x.remove(); });
        horsTableau.forEach(function (c) { if (!c.hasAttribute('data-garder')) { if (c.tagName === 'SELECT') c.selectedIndex = 0; else c.value = ''; } });
        var dt = fiche.querySelector('input[type=date][data-aujourdhui]'); if (dt) dt.value = aujourdhui();
        var pts = champSite && parcours()[champSite.value.trim()];
        if (pts && pts.length) pts.forEach(function (pt) { var tr = nouvelleLigne(); tr.querySelector('[data-point]').value = pt; });
        else for (var k = 0; k < 6; k++) nouvelleLigne();
        majBilan(); sauver();
        message(pts && pts.length ? 'Nouveau rapport, avec le parcours du site.' : 'Nouveau document prêt.');
      }
    });
    fiche.addEventListener('input', function (ev) {
      if (ev.target.tagName === 'TEXTAREA') ajuster(ev.target);
      sauver();
    });
    fiche.addEventListener('change', function (ev) {
      var tr = ev.target.closest('tbody tr');
      if (tr) majLigne(tr);
      if (ev.target === champSite) chargerParcours();
      majBilan(); sauver();
    });

    /* ----- Démarrage ----- */
    Array.prototype.forEach.call(corps.rows, preparer);
    var sauvegarde = relire(CLE);
    if (sauvegarde && sauvegarde.lignes) {
      restaurer(sauvegarde);
      var quand = new Date(sauvegarde.date || Date.now());
      message('Document en cours retrouvé (dernière saisie le ' + quand.toLocaleDateString('fr-FR') + ' à ' + pad(quand.getHours()) + 'h' + pad(quand.getMinutes()) + ').');
    }
    var date = fiche.querySelector('input[type=date][data-aujourdhui]');
    if (date && !date.value) date.value = aujourdhui();
    majListeSites();
    majBilan();
  });
})();
