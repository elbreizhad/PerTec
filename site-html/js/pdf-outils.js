/**
 * Outils PDF communs (générateur de planning, rapport de ronde, main courante) - Pertec.fr
 * jsPDF est chargé seulement au premier clic sur « Télécharger le PDF ».
 * Le PDF est construit dans le navigateur : rien n'est envoyé.
 */
(function () {
  'use strict';
  var SCRIPTS = ['/js/vendor/jspdf-2.5.1.umd.min.js', '/js/vendor/jspdf-autotable-3.8.2.min.js'];
  var chargement = null;
  var AVIS = (document.currentScript && document.currentScript.getAttribute('data-avis')) || '';
  var CLE_AVIS = 'pertec-avis';
  var RELANCE_JOURS = 21;
  function suivre(nom, detail) { if (window.pertecSuivi) window.pertecSuivi(nom, detail); }

  /** Après un téléchargement réussi, ajoute sous l'outil un lien vers le devis en ligne (une fois par page). */
  function proposerDevis() {
    var zone = document.querySelector('.outil-zone .container');
    if (!zone || zone.querySelector('.outil-devis')) return;
    var lien = document.createElement('a');
    lien.className = 'simu-banniere outil-devis';
    lien.href = '/devis';
    lien.innerHTML =
      '<span><strong>Vous dirigez une société de sécurité ?</strong>' +
      'Je crée aussi des sites internet pour votre métier. Votre devis en ligne en 2 minutes, gratuit et sans engagement.</span>' +
      '<span class="simu-banniere-fleche" aria-hidden="true">→</span>';
    zone.appendChild(lien);
    suivre('Devis après outil : proposé');
  }

  /**
   * Après un téléchargement réussi, propose (discrètement, une fois) de laisser un avis Google.
   * Jamais si l'avis a été laissé ; de nouveau 3 semaines après « Plus tard ».
   */
  function proposerAvis(quoi) {
    proposerDevis();
    if (!AVIS || document.querySelector('.avis-toast')) return;
    var etat = {};
    try { etat = JSON.parse(localStorage.getItem(CLE_AVIS) || '{}') || {}; } catch (e) { etat = {}; }
    if (etat.fait) return;
    if (etat.plusTard && Date.now() - etat.plusTard < RELANCE_JOURS * 864e5) return;
    function memoriser(v) { try { localStorage.setItem(CLE_AVIS, JSON.stringify(v)); } catch (e) { /* rien */ } }

    var boite = document.createElement('div');
    boite.className = 'avis-toast';
    boite.setAttribute('role', 'status');
    boite.innerHTML =
      '<button type="button" class="avis-fermer" aria-label="Fermer">×</button>' +
      '<p class="avis-titre">✅ ' + (quoi || 'Votre fichier est prêt') + '</p>' +
      '<p>Cet outil vous fait gagner du temps ? Un avis Google m\'aide beaucoup à le faire connaître et à l\'améliorer. Merci !</p>' +
      '<p class="avis-signature">Fabien, développeur de l\'outil · Pertec</p>' +
      '<div class="avis-actions">' +
        '<a class="btn btn-primary" href="' + AVIS + '" target="_blank" rel="noopener">★ Laisser un avis</a>' +
        '<button type="button" class="btn btn-secondary avis-plus-tard">Plus tard</button>' +
      '</div>';
    function fermer() { boite.classList.remove('visible'); setTimeout(function () { boite.remove(); }, 250); }
    boite.querySelector('a').addEventListener('click', function () { memoriser({ fait: Date.now() }); suivre('Avis Google : clic'); fermer(); });
    boite.querySelector('.avis-plus-tard').addEventListener('click', function () { memoriser({ plusTard: Date.now() }); suivre('Avis Google : plus tard'); fermer(); });
    boite.querySelector('.avis-fermer').addEventListener('click', function () { memoriser({ plusTard: Date.now() }); suivre('Avis Google : fermé'); fermer(); });
    suivre('Avis Google : proposé');
    document.body.appendChild(boite);
    setTimeout(function () { boite.classList.add('visible'); }, 600);
  }

  function script(src) {
    return new Promise(function (ok, ko) {
      var s = document.createElement('script');
      s.src = src; s.async = false;
      s.onload = ok; s.onerror = function () { ko(new Error('Chargement impossible : ' + src)); };
      document.head.appendChild(s);
    });
  }

  var COULEURS = {
    encre: [16, 16, 24], gris: [96, 100, 115], clair: [150, 154, 166], ligne: [222, 222, 228],
    fond: [244, 243, 239], primaire: [79, 70, 229], rouge: [185, 28, 28], rougeFond: [254, 236, 236], vert: [21, 128, 61]
  };

  // Les polices standard du PDF couvrent le jeu WinAnsi : on remplace le reste.
  function t(s) {
    return String(s == null ? '' : s)
      .replace(/[   ]/g, ' ')
      .replace(/[‘’]/g, '\'').replace(/[“”]/g, '"')
      .replace(/✓/g, 'OK').replace(/[→➔]/g, '->')
      .replace(/[^\x09\x0a\x0d\x20-\x7e -ÿŒœŠšŸŽžƒˆ˜–—‚„†‡•…‰‹›€™]/g, '');
  }

  function charger() {
    if (window.jspdf && window.jspdf.jsPDF && window.jspdf.jsPDF.API.autoTable) return Promise.resolve(window.jspdf.jsPDF);
    if (!chargement) {
      chargement = script(SCRIPTS[0]).then(function () { return script(SCRIPTS[1]); }).then(function () { return window.jspdf.jsPDF; });
      chargement.catch(function () { chargement = null; });
    }
    return chargement;
  }

  /** En-tête : bandeau, titre, sous-titre ; renvoie la position y sous l'en-tête. */
  function entete(doc, titre, sousTitre, droite) {
    var L = doc.internal.pageSize.getWidth(), m = 12;
    doc.setFillColor.apply(doc, COULEURS.primaire); doc.rect(0, 0, L, 2.2, 'F');
    doc.setFont('helvetica', 'bold'); doc.setFontSize(17); doc.setTextColor.apply(doc, COULEURS.encre);
    doc.text(t(titre), m, 14);
    if (droite) { doc.setFontSize(10); doc.setFont('helvetica', 'normal'); doc.setTextColor.apply(doc, COULEURS.gris); doc.text(t(droite), L - m, 14, { align: 'right' }); }
    var y = 14;
    if (sousTitre) { doc.setFont('helvetica', 'normal'); doc.setFontSize(9.5); doc.setTextColor.apply(doc, COULEURS.gris); doc.text(t(sousTitre), m, 20); y = 20; }
    doc.setDrawColor.apply(doc, COULEURS.encre); doc.setLineWidth(0.5); doc.line(m, y + 3, L - m, y + 3);
    return y + 8;
  }

  /** Pied de page sur toutes les pages : rappel du document, numéro de page. */
  function pieds(doc, rappel) {
    var n = doc.getNumberOfPages(), L = doc.internal.pageSize.getWidth(), H = doc.internal.pageSize.getHeight(), m = 12;
    for (var i = 1; i <= n; i++) {
      doc.setPage(i);
      doc.setDrawColor.apply(doc, COULEURS.ligne); doc.setLineWidth(0.2); doc.line(m, H - 10, L - m, H - 10);
      doc.setFont('helvetica', 'normal'); doc.setFontSize(7.5); doc.setTextColor.apply(doc, COULEURS.clair);
      doc.text(t(rappel), m, H - 6);
      doc.text('Page ' + i + ' / ' + n + '  ·  pertec.fr', L - m, H - 6, { align: 'right' });
    }
  }

  /** Grille d'informations « LIBELLÉ / valeur » sur n colonnes ; renvoie la position y suivante. */
  function grille(doc, y, items, colonnes) {
    var L = doc.internal.pageSize.getWidth(), m = 12, larg = (L - 2 * m) / colonnes;
    items.forEach(function (it, i) {
      var x = m + (i % colonnes) * larg, yy = y + Math.floor(i / colonnes) * 12;
      doc.setFont('helvetica', 'bold'); doc.setFontSize(6.8); doc.setTextColor.apply(doc, COULEURS.gris);
      doc.text(t(it[0]).toUpperCase(), x, yy);
      doc.setFont('helvetica', 'normal'); doc.setFontSize(10); doc.setTextColor.apply(doc, COULEURS.encre);
      doc.text(doc.splitTextToSize(t(it[1] || ' '), larg - 4)[0], x, yy + 5);
      doc.setDrawColor.apply(doc, COULEURS.ligne); doc.setLineWidth(0.2); doc.line(x, yy + 6.8, x + larg - 4, yy + 6.8);
    });
    return y + Math.ceil(items.length / colonnes) * 12 + 1;
  }

  function nomFichier(base) {
    return String(base).toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') + '.pdf';
  }

  /** Lance une fabrication de PDF avec retour visuel sur le bouton. */
  function fabriquer(bouton, fn) {
    var texte = bouton ? bouton.textContent : '';
    if (bouton) { bouton.disabled = true; bouton.textContent = 'Préparation du PDF…'; }
    var reussi = false;
    return charger().then(function (jsPDF) { return fn(jsPDF); }).then(function () { reussi = true; suivre('Téléchargement PDF', texte); }).catch(function (e) {
      suivre('PDF impossible', e && e.message);
      window.alert('Le PDF n\'a pas pu être créé. Vérifiez votre connexion puis réessayez.');
      if (window.console) console.error(e);
    }).then(function () {
      if (bouton) { bouton.disabled = false; bouton.textContent = texte; }
      if (reussi) proposerAvis('Votre PDF est téléchargé');
    });
  }

  window.PertecPDF = { charger: charger, entete: entete, pieds: pieds, grille: grille, t: t, couleurs: COULEURS, nomFichier: nomFichier, fabriquer: fabriquer, avis: proposerAvis };
})();
