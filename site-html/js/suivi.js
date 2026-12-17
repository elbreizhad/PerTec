/**
 * Suivi des parcours - Pertec.fr
 * Envoie au site (et à personne d'autre) : chargement de la page, clics sur les
 * liens et boutons, défilement maximal, dernière section lue, temps passé,
 * temps de chargement, actions dans les outils, erreurs et clics répétés
 * (signe d'un élément qui ne réagit pas). Aucun cookie, aucun contenu saisi.
 */
(function () {
  var script = document.currentScript;
  var pv = script && script.getAttribute('data-pv');
  // Les outils appellent window.pertecSuivi(nom, détail) : sans suivi, l'appel ne fait rien.
  window.pertecSuivi = function () {};
  if (!pv || navigator.doNotTrack === '1' || navigator.globalPrivacyControl) return;

  var url = '/suivi.php';
  function envoyer(e) {
    e.p = pv;
    var corps = JSON.stringify(e);
    if (!(navigator.sendBeacon && navigator.sendBeacon(url, corps))) {
      fetch(url, { method: 'POST', body: corps, keepalive: true }).catch(function () {});
    }
  }

  envoyer({ k: 'js', w: window.innerWidth, wd: navigator.webdriver ? 1 : 0 });

  // Actions qui comptent dans les outils (planning généré, PDF téléchargé, avis…)
  var nbActions = 0;
  window.pertecSuivi = function (nom, detail) {
    if (!nom || ++nbActions > 40) return;
    envoyer({ k: 'action', x: String(nom).slice(0, 60), y: detail == null ? '' : String(detail).slice(0, 60) });
  };
  // Liens marqués data-suivi="Nom : détail" : comptés comme actions (ex. démo du devis en ligne)
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest && ev.target.closest('[data-suivi]');
    if (!a) return;
    var p = a.getAttribute('data-suivi').split(' : ');
    window.pertecSuivi(p[0], p[1] || null);
  });

  // Erreurs JavaScript : quelque chose ne marche pas pour ce visiteur
  var nbErreurs = 0;
  // Bruit connu, pas un bug du site : robots qui ouvrent les liens des e-mails pour les analyser
  // (Outlook / Microsoft Safe Links : « Object Not Found Matching Id:… MethodName:… »)
  var BRUIT = /Object Not Found Matching Id|Non-Error promise rejection captured/;
  function erreur(message, fichier, ligne) {
    if (BRUIT.test(String(message))) return;
    if (++nbErreurs > 3) return;
    fichier = String(fichier || '');
    if (fichier && fichier.indexOf(location.host) === -1) return; // extensions, scripts tiers
    var nomFichier = fichier.split('?')[0].split('/').pop();
    if (!/\.js$/.test(nomFichier)) nomFichier = 'page';
    envoyer({ k: 'erreur', x: String(message || 'Erreur').slice(0, 120), y: (nomFichier + (ligne ? ':' + ligne : '')).slice(0, 60) });
  }
  window.addEventListener('error', function (ev) { if (ev.message) erreur(ev.message, ev.filename, ev.lineno); });
  window.addEventListener('unhandledrejection', function (ev) {
    var r = ev.reason; erreur('Promesse rejetée : ' + (r && r.message ? r.message : r), location.href, 0);
  });

  // Clics répétés au même endroit (3 en moins d'une seconde) : élément qui ne réagit pas
  var rafale = [], rages = [];
  document.addEventListener('click', function (ev) {
    var t = Date.now();
    rafale = rafale.filter(function (c) { return t - c.t < 1000 && Math.abs(c.x - ev.clientX) < 30 && Math.abs(c.y - ev.clientY) < 30; });
    rafale.push({ t: t, x: ev.clientX, y: ev.clientY });
    if (rafale.length < 3) return;
    rafale = [];
    var el = ev.target, texte = (el.innerText || '').replace(/\s+/g, ' ').trim();
    var nom = (el.getAttribute && (el.getAttribute('aria-label') || el.getAttribute('alt'))) || (texte && texte.length <= 60 ? texte : '') ||
      (el.tagName.toLowerCase() + (typeof el.className === 'string' && el.className ? '.' + el.className.trim().split(/\s+/)[0] : '') + (texte ? ' « ' + texte.slice(0, 30) + '… »' : ''));
    nom = nom.slice(0, 60);
    if (rages.indexOf(nom) !== -1 || rages.length >= 5) return;
    rages.push(nom);
    var lien = el.closest && el.closest('a, button');
    envoyer({ k: 'rage', x: nom, y: lien ? lien.tagName.toLowerCase() : el.tagName.toLowerCase() });
  }, true);

  // Dernière section atteinte (titre h2) : là où le visiteur décroche
  var derniereSection = '', rangSection = -1;
  if ('IntersectionObserver' in window) {
    var titres = Array.prototype.slice.call(document.querySelectorAll('main h2, .article-prose h2, section h2')).filter(function (h, i, t) { return t.indexOf(h) === i; });
    var obs = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (e) {
        if (!e.isIntersecting) return;
        var i = titres.indexOf(e.target);
        if (i > rangSection) { rangSection = i; derniereSection = (e.target.innerText || '').replace(/\s+/g, ' ').trim().slice(0, 60); }
      });
    });
    titres.forEach(function (h) { obs.observe(h); });
  }

  function chargement() {
    var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
    if (!nav) return 0;
    return Math.round(nav.loadEventEnd || nav.domContentLoadedEventEnd || 0);
  }

  // Clics sur les liens, boutons et choix de formulaire
  var dernierClic = 0;
  document.addEventListener('click', function (ev) {
    var el = ev.target.closest && ev.target.closest('a, button, label, summary, [data-track], input[type=radio], input[type=checkbox]');
    if (!el || Date.now() - dernierClic < 300) return;
    dernierClic = Date.now();

    var texte = el.getAttribute('data-track') || el.getAttribute('aria-label') || el.innerText || el.value || el.title || '';
    if (!texte && el.querySelector('img')) texte = el.querySelector('img').alt || 'image';
    var href = '';
    if (el.tagName === 'A') {
      var lien = el.getAttribute('href') || '';
      if (/^(tel|mailto):/i.test(lien)) {
        href = lien.split(':')[0].toLowerCase() + ':';
      } else if (el.host && el.host !== location.host) {
        href = el.host;
      } else {
        href = el.pathname + el.hash;
      }
    } else if (el.form && el.type === 'submit') {
      // Seuls les formulaires qui envoient une demande comptent comme prise de contact
      href = /handler|estimation/.test(el.form.getAttribute('action') || '') ? 'formulaire' : 'outil';
    }
    envoyer({ k: 'clic', x: texte.replace(/\s+/g, ' ').trim().slice(0, 80), h: href });
  }, true);

  // Début de saisie dans un formulaire (le contenu n'est jamais envoyé)
  var formsCommences = [];
  document.addEventListener('focusin', function (ev) {
    var champ = ev.target;
    if (!champ.form || !/^(INPUT|TEXTAREA|SELECT)$/.test(champ.tagName) || champ.type === 'hidden') return;
    var nom = champ.form.id || champ.form.getAttribute('action') || 'formulaire';
    if (formsCommences.indexOf(nom) !== -1) return;
    formsCommences.push(nom);
    envoyer({ k: 'saisie', x: nom.slice(0, 60) });
  });

  // Défilement maximal et temps passé page visible
  var maxScroll = 0;
  var actif = 0;
  var depuis = document.visibilityState === 'visible' ? Date.now() : 0;
  function mesurer() {
    var h = document.documentElement.scrollHeight - window.innerHeight;
    var pct = h > 0 ? Math.round(window.scrollY / h * 100) : 100;
    if (pct > maxScroll) maxScroll = Math.min(100, pct);
  }
  window.addEventListener('scroll', mesurer, { passive: true });
  mesurer();

  var envoye = false;
  function terminer() {
    if (depuis) { actif += Date.now() - depuis; depuis = 0; }
    if (envoye) return;
    envoye = true;
    // Temps écoulé depuis le dernier envoi : les envois s'additionnent côté admin
    envoyer({ k: 'fin', sc: maxScroll, du: Math.round(actif / 1000), se: derniereSection, ch: chargement() });
    actif = 0;
  }
  document.addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'hidden') {
      terminer();
    } else {
      depuis = Date.now();
      envoye = false;
    }
  });
  window.addEventListener('pagehide', terminer);
})();
