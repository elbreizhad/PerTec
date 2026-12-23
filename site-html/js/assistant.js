/**
 * Bulle de l'assistant IA - Pertec.fr
 * Le navigateur n'envoie que le nouveau message ; l'historique reste sur le serveur.
 * L'affichage de la conversation est gardé dans sessionStorage pour suivre
 * le visiteur de page en page.
 */
(function () {
  'use strict';

  var script = document.currentScript;
  var URL_API = script.getAttribute('data-url') || '/assistant.php';
  var URL_CONTACT = '/assistant-contact.php';
  var URL_FIL = '/assistant-fil.php';
  var CLE = 'pertec-assistant';
  var ACCUEIL = 'Bonjour ! Je suis l\'assistant IA de Pertec. Je réponds à vos questions sur les sites internet, les tarifs et la démarche. Pour un projet précis, Fabien vous répond lui-même sous 24 h.';
  var SUGGESTIONS = [
    'Combien coûte un site ?',
    'Location ou achat, quelle différence ?',
    'Vous faites des sites pour la sécurité privée ?',
    'Combien de temps pour créer mon site ?'
  ];

  var etat = lire() || { ouvert: false, echanges: [], fin: false };
  var enCours = false;

  function lire() {
    try { return JSON.parse(sessionStorage.getItem(CLE)); } catch (e) { return null; }
  }
  function garder() {
    try { sessionStorage.setItem(CLE, JSON.stringify(etat)); } catch (e) { /* navigation privée */ }
  }

  function el(tag, cls, texte) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (texte != null) n.textContent = texte;
    return n;
  }

  // Texte en clair avec liens cliquables (uniquement des adresses http/https)
  function texteAvecLiens(parent, texte) {
    var re = /https?:\/\/[^\s<>"')]+[^\s<>"').,;:!?]/g;
    var dernier = 0, m;
    while ((m = re.exec(texte))) {
      parent.appendChild(document.createTextNode(texte.slice(dernier, m.index)));
      var a = el('a', null, m[0].replace(/^https?:\/\/(www\.)?/, ''));
      a.href = m[0];
      if (!/^https?:\/\/(www\.)?pertec\.fr/.test(m[0])) { a.target = '_blank'; a.rel = 'noopener nofollow'; }
      parent.appendChild(a);
      dernier = m.index + m[0].length;
    }
    parent.appendChild(document.createTextNode(texte.slice(dernier)));
  }

  /* ---------- Construction de la bulle ---------- */

  var racine = el('div', 'pa');
  racine.innerHTML =
    '<button type="button" class="pa-lanceur" aria-expanded="false" aria-controls="pa-panneau">' +
    '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M21 12a8.5 8.5 0 0 1-12.4 7.6L3 21l1.4-5.1A8.5 8.5 0 1 1 21 12z"/></svg>' +
    '<span>Une question ?</span></button>' +
    '<div class="pa-teaser" hidden><button type="button" class="pa-teaser-txt">Bonjour ! Une question sur votre futur site ? <strong>Je réponds tout de suite.</strong></button>' +
    '<button type="button" class="pa-teaser-x" aria-label="Masquer">&times;</button></div>' +
    '<div class="pa-panneau" id="pa-panneau" role="dialog" aria-label="Assistant IA Pertec" hidden>' +
    '<div class="pa-tete"><div><strong>Assistant Pertec</strong><span class="pa-badge">IA</span></div>' +
    '<div class="pa-tete-actions"><button type="button" class="pa-nouveau" title="Nouvelle conversation">Recommencer</button>' +
    '<button type="button" class="pa-fermer" aria-label="Fermer">&times;</button></div></div>' +
    '<div class="pa-fil" aria-live="polite"></div>' +
    '<form class="pa-form"><label class="pa-sr" for="pa-saisie">Votre question</label>' +
    '<textarea id="pa-saisie" rows="1" maxlength="800" placeholder="Posez votre question…"></textarea>' +
    '<button type="submit" aria-label="Envoyer"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg></button></form>' +
    '<p class="pa-mention"><button type="button" class="pa-fabien-lien" data-pa-fabien>Parler à Fabien</button> · Réponses générées par une IA, elles peuvent contenir des erreurs. Pas de coordonnées dans la discussion : utilisez « Parler à Fabien ». ' +
    '<a href="/politique-confidentialite#assistant">En savoir plus</a></p>' +
    '</div>';
  document.body.appendChild(racine);
  document.body.classList.add('has-assistant');

  var lanceur = racine.querySelector('.pa-lanceur');
  var panneau = racine.querySelector('.pa-panneau');
  var fil = racine.querySelector('.pa-fil');
  var form = racine.querySelector('.pa-form');
  var saisie = racine.querySelector('#pa-saisie');

  function bulle(qui, texte) {
    var b = el('div', 'pa-msg ' + (qui === 'fabien' ? 'pa-assistant pa-de-fabien' : 'pa-' + qui));
    if (qui === 'fabien') b.appendChild(el('span', 'pa-qui', 'Fabien'));
    texteAvecLiens(b, texte);
    fil.appendChild(b);
    fil.scrollTop = fil.scrollHeight;
    return b;
  }

  /* ---------- Parler à Fabien ---------- */
  function boutonFabien() {
    var b = el('button', 'pa-fabien', 'Parler à Fabien');
    b.type = 'button';
    b.setAttribute('data-pa-fabien', '');
    fil.appendChild(b);
    return b;
  }

  function carteContact() {
    var c = el('form', 'pa-contact');
    c.noValidate = true;
    c.innerHTML =
      '<p class="pa-contact-titre">Fabien vous recontacte</p>' +
      '<p class="pa-contact-aide">Il reçoit votre demande tout de suite, avec cette discussion. Réponse sous 24 h ouvrées.</p>' +
      '<label for="pa-c-prenom">Prénom</label><input id="pa-c-prenom" name="prenom" autocomplete="given-name" maxlength="60" required>' +
      '<label for="pa-c-joindre">E-mail ou téléphone</label><input id="pa-c-joindre" name="joindre" autocomplete="email" maxlength="120" required>' +
      '<label for="pa-c-precision">Un mot pour Fabien <span>(facultatif)</span></label><textarea id="pa-c-precision" name="precision" rows="2" maxlength="600" placeholder="Ex. : plutôt l\'après-midi, par téléphone"></textarea>' +
      '<input class="pa-sr" name="site" tabindex="-1" autocomplete="off" aria-hidden="true">' +
      '<p class="pa-contact-erreur" role="alert" hidden></p>' +
      '<div class="pa-contact-actions"><button type="submit">Envoyer à Fabien</button><button type="button" class="pa-contact-annuler">Annuler</button></div>' +
      '<p class="pa-contact-rgpd">Vos coordonnées servent uniquement à vous recontacter. <a href="/politique-confidentialite#assistant">Confidentialité</a></p>';
    fil.appendChild(c);
    c.querySelector('.pa-contact-annuler').addEventListener('click', function () { etat.formulaire = false; garder(); afficherTout(); });
    c.addEventListener('submit', function (ev) { ev.preventDefault(); envoyerContact(c); });
    return c;
  }

  function ouvrirContact() {
    if (!etat.ouvert) ouvrir(true);
    etat.formulaire = true;
    garder();
    afficherTout();
    var c = fil.querySelector('.pa-contact');
    if (c) { c.scrollIntoView({ block: 'nearest' }); c.querySelector('input').focus({ preventScroll: true }); }
    if (window.pertecSuivi) window.pertecSuivi('Assistant', 'ouvre « Parler à Fabien »');
  }

  function envoyerContact(c) {
    var bouton = c.querySelector('[type=submit]'), erreur = c.querySelector('.pa-contact-erreur');
    var v = function (n) { return c.elements[n].value.trim(); };
    if (!v('prenom')) { erreur.textContent = 'Indiquez votre prénom.'; erreur.hidden = false; c.elements.prenom.focus(); return; }
    if (!v('joindre')) { erreur.textContent = 'Indiquez un e-mail ou un téléphone.'; erreur.hidden = false; c.elements.joindre.focus(); return; }
    bouton.disabled = true; bouton.textContent = 'Envoi…'; erreur.hidden = true;
    fetch(URL_CONTACT, {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ prenom: v('prenom'), joindre: v('joindre'), precision: v('precision'), site: c.elements.site.value, page: location.pathname })
    })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, d: d }; }); })
      .then(function (r) {
        if (r.ok && r.d.ok) {
          etat.formulaire = false;
          etat.contactEnvoye = true;
          etat.contactT = Date.now();
          etat.filVu = 0;
          planifier();
          etat.echanges.push({ qui: 'assistant', texte: r.d.message, type: 'envoye' });
          garder();
          afficherTout();
          if (window.pertecSuivi) window.pertecSuivi('Assistant', 'demande envoyée à Fabien');
        } else {
          erreur.textContent = r.d.erreur || 'L\'envoi a échoué. Réessayez, ou écrivez à contact@pertec.fr.';
          erreur.hidden = false;
          if (r.d.champ && c.elements[r.d.champ]) c.elements[r.d.champ].focus();
          bouton.disabled = false; bouton.textContent = 'Envoyer à Fabien';
        }
      })
      .catch(function () {
        erreur.textContent = 'La connexion a échoué. Réessayez, ou écrivez à contact@pertec.fr.';
        erreur.hidden = false; bouton.disabled = false; bouton.textContent = 'Envoyer à Fabien';
      });
  }

  /* ---------- Discussion en direct avec Fabien (il répond depuis Telegram) ---------- */
  var titre = racine.querySelector('.pa-tete strong');
  var badge = racine.querySelector('.pa-badge');
  var mention = racine.querySelector('.pa-mention');
  var MENTION_IA = mention.innerHTML;

  function modeFabien() { return !!etat.direct && !etat.forceIA; }

  function majMode() {
    var f = modeFabien();
    titre.textContent = f ? 'Fabien · Pertec' : 'Assistant Pertec';
    badge.textContent = f ? 'en direct' : 'IA';
    badge.classList.toggle('pa-badge-direct', f);
    saisie.placeholder = f ? 'Écrire à Fabien…' : 'Posez votre question…';
    if (f) {
      mention.innerHTML = 'Vous écrivez à Fabien, il vous répond ici. <button type="button" class="pa-fabien-lien" data-pa-ia>Revenir à l\'assistant IA</button>';
    } else if (etat.direct) {
      mention.innerHTML = 'Vous parlez à l\'assistant IA. <button type="button" class="pa-fabien-lien" data-pa-direct>Reprendre avec Fabien</button>';
    } else {
      mention.innerHTML = MENTION_IA;
    }
  }

  var minuteur = null;
  function planifier() {
    clearTimeout(minuteur);
    if (!etat.contactEnvoye || document.hidden) return;
    if (etat.contactT && Date.now() - etat.contactT > 6 * 3600 * 1000) return; // plus d'attente au-delà de 6 h
    minuteur = setTimeout(synchroniser, panneau.hidden ? 15000 : 4000);
  }

  // Ajoute les nouveaux messages de Fabien à la conversation affichée
  function fusionner(d) {
    if (!d || !d.fil) { if (d && d.fil === false) etat.contactEnvoye = false; return false; }
    var nouveaux = 0;
    for (var i = etat.filVu || 0; i < d.messages.length; i++) {
      if (d.messages[i].de === 'fabien') { etat.echanges.push({ qui: 'fabien', texte: d.messages[i].texte }); nouveaux++; }
    }
    etat.filVu = d.messages.length;
    if (nouveaux) etat.forceIA = false;
    etat.direct = !!d.direct;
    garder();
    return nouveaux;
  }

  function synchroniser() {
    fetch(URL_FIL, { credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        var nouveaux = fusionner(d);
        if (nouveaux) {
          if (panneau.hidden) {
            lanceur.classList.add('pa-notif');
            signalerBarre(true);
            lanceur.querySelector('span').textContent = 'Fabien vous a répondu';
          } else if (!enCours) {
            afficherTout();
          }
          if (window.pertecSuivi) window.pertecSuivi('Assistant', 'reçoit une réponse de Fabien');
        }
        majMode();
      })
      .catch(function () {})
      .then(planifier);
  }
  document.addEventListener('visibilitychange', function () { if (!document.hidden) synchroniser(); else clearTimeout(minuteur); });

  function envoyerFabien(texte) {
    enCours = true;
    etat.echanges.push({ qui: 'visiteur', texte: texte });
    garder();
    bulle('visiteur', texte);
    saisie.value = '';
    ajuster();
    fetch(URL_FIL, {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ texte: texte })
    })
      .then(function (r) { return r.json().catch(function () { return {}; }); })
      .then(function (d) {
        if (d.erreur || !d.fil) etat.echanges.push({ qui: 'assistant', texte: d.erreur || 'Le message n\'est pas parti. Écrivez à contact@pertec.fr.' });
        else fusionner(d);
      })
      .catch(function () { etat.echanges.push({ qui: 'assistant', texte: 'La connexion a échoué. Réessayez.' }); })
      .then(function () { enCours = false; garder(); afficherTout(); saisie.focus(); planifier(); });
  }

  function afficherTout() {
    majMode();
    fil.innerHTML = '';
    bulle('assistant', ACCUEIL);
    etat.echanges.forEach(function (e, i) {
      var b = bulle(e.qui, e.texte);
      if (e.type === 'envoye') b.classList.add('pa-ok');
      // Bouton proposé par l'assistant, seulement sous sa dernière réponse et avant tout envoi
      if (e.contact && !etat.contactEnvoye && !etat.formulaire && i === etat.echanges.length - 1) boutonFabien();
    });
    if (etat.formulaire) carteContact();
    if (!etat.echanges.length) {
      var zoneSugg = el('div', 'pa-suggestions');
      fil.appendChild(zoneSugg);
      SUGGESTIONS.forEach(function (s) {
        var b = el('button', 'pa-sugg', s);
        b.type = 'button';
        b.addEventListener('click', function () { envoyer(s); });
        zoneSugg.appendChild(b);
      });
    }
    form.hidden = !!etat.fin;
  }

  // Sur téléphone, le panneau occupe la partie visible de l'écran, au-dessus du clavier
  var tactile = window.matchMedia('(max-width: 560px)');
  var vv = window.visualViewport;
  function caler() {
    if (!vv || panneau.hidden || !tactile.matches) { panneau.style.removeProperty('--pa-h'); panneau.style.removeProperty('--pa-y'); return; }
    panneau.style.setProperty('--pa-h', vv.height + 'px');
    panneau.style.setProperty('--pa-y', vv.offsetTop + 'px');
    fil.scrollTop = fil.scrollHeight;
  }
  if (vv) { vv.addEventListener('resize', caler); vv.addEventListener('scroll', caler); }

  function ouvrir(oui) {
    etat.ouvert = oui;
    garder();
    panneau.hidden = !oui;
    lanceur.setAttribute('aria-expanded', oui ? 'true' : 'false');
    racine.classList.toggle('pa-ouvert', oui);
    document.documentElement.classList.toggle('pa-bloque', oui && tactile.matches);
    if (oui) {
      cacherTeaser(true);
      signalerBarre(false);
      if (lanceur.classList.contains('pa-notif')) {
        lanceur.classList.remove('pa-notif');
        lanceur.querySelector('span').textContent = 'Une question ?';
      }
      planifier();
      afficherTout();
      caler();
      // Pas de clavier d'office sur téléphone : le visiteur voit d'abord l'accueil et les suggestions
      if (!tactile.matches) setTimeout(function () { saisie.focus(); }, 50);
    } else {
      lanceur.focus({ preventScroll: true });
    }
  }

  // Petite bulle d'invitation, une fois par visite, si le visiteur n'a pas encore ouvert l'assistant
  var teaser = racine.querySelector('.pa-teaser');
  var CLE_TEASER = 'pertec-assistant-teaser';
  function cacherTeaser(definitif) {
    teaser.hidden = true;
    if (definitif) { try { sessionStorage.setItem(CLE_TEASER, '1'); } catch (e) {} }
  }
  var teaserPret = false;
  function montrerTeaser() {
    var discret = racine.classList.contains('pa-discret');
    if (teaserPret && panneau.hidden && !discret) { teaser.hidden = false; teaserPret = false; }
  }
  var dejaVu = false;
  try { dejaVu = sessionStorage.getItem(CLE_TEASER) === '1'; } catch (e) {}
  if (!dejaVu && !etat.ouvert && !etat.echanges.length) {
    setTimeout(function () { teaserPret = true; montrerTeaser(); }, 5000);
  }
  teaser.querySelector('.pa-teaser-txt').addEventListener('click', function () { ouvrir(true); });
  teaser.querySelector('.pa-teaser-x').addEventListener('click', function () { cacherTeaser(true); });

  // Barre fixe du téléphone : « Question IA » ouvre l'assistant (sans ce script, le lien mène à Contact)
  var barre = document.querySelector('[data-barre-question]');
  if (barre) {
    barre.setAttribute('href', '#assistant');
    barre.setAttribute('role', 'button');
    barre.addEventListener('click', function (e) { e.preventDefault(); ouvrir(true); });
  }
  function signalerBarre(oui) { if (barre) { barre.classList.toggle('barre-notif', oui); barre.querySelector('span').textContent = oui ? 'Réponse reçue' : 'Question IA'; } }

  // Boutons de la page qui ouvrent l'assistant (ex. « Essayez l'assistant » sur l'accueil)
  document.querySelectorAll('[data-ouvrir-assistant]').forEach(function (b) {
    b.hidden = false;
    b.addEventListener('click', function (e) { e.preventDefault(); ouvrir(true); });
  });
  // Tant qu'un de ces boutons est à l'écran, la bulle flottante s'efface (pas de doublon ni de chevauchement)
  var boutonsPage = document.querySelectorAll('[data-ouvrir-assistant]');
  if (boutonsPage.length && 'IntersectionObserver' in window) {
    var visibles = new Set();
    var obs = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (en) { if (en.isIntersecting) visibles.add(en.target); else visibles.delete(en.target); });
      racine.classList.toggle('pa-discret', visibles.size > 0 && panneau.hidden);
      if (visibles.size > 0 && !teaser.hidden) { teaser.hidden = true; teaserPret = true; }
      montrerTeaser();
    });
    boutonsPage.forEach(function (b) { obs.observe(b); });
  }

  function envoyer(texte) {
    texte = (texte || '').trim();
    if (!texte || enCours) return;
    if (modeFabien()) { envoyerFabien(texte); return; }
    enCours = true;
    etat.echanges.push({ qui: 'visiteur', texte: texte });
    garder();
    var sugg = fil.querySelector('.pa-suggestions');
    if (sugg) sugg.remove();
    bulle('visiteur', texte);
    saisie.value = '';
    ajuster();
    var attente = el('div', 'pa-msg pa-assistant pa-attente');
    attente.innerHTML = '<span></span><span></span><span></span>';
    attente.setAttribute('aria-label', 'L\'assistant écrit');
    fil.appendChild(attente);
    fil.scrollTop = fil.scrollHeight;

    fetch(URL_API, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message: texte, page: location.pathname })
    })
      .then(function (r) { return r.json().catch(function () { return {}; }); })
      .then(function (d) {
        var rep = d.reponse || d.erreur || 'Je n\'arrive pas à répondre pour le moment. Laissez vos coordonnées à Fabien, il vous recontacte.';
        etat.echanges.push({ qui: 'assistant', texte: rep, contact: !!d.contact || !d.reponse });
        if (d.fin) etat.fin = true;
      })
      .catch(function () {
        etat.echanges.push({ qui: 'assistant', texte: 'La connexion a échoué. Réessayez, ou laissez vos coordonnées à Fabien.', contact: true });
      })
      .then(function () {
        enCours = false;
        garder();
        afficherTout();
        if (!etat.fin) saisie.focus();
      });
  }

  function ajuster() {
    saisie.style.height = 'auto';
    saisie.style.height = Math.min(saisie.scrollHeight, 120) + 'px';
  }

  lanceur.addEventListener('click', function () { ouvrir(panneau.hidden); });
  racine.querySelector('.pa-fermer').addEventListener('click', function () { ouvrir(false); });
  racine.querySelector('.pa-nouveau').addEventListener('click', function () {
    if (enCours) return;
    fetch(URL_API, {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'nouveau' })
    }).catch(function () {});
    etat.echanges = [];
    etat.fin = false;
    etat.formulaire = false;
    etat.contactEnvoye = false;
    etat.direct = false;
    etat.forceIA = false;
    etat.filVu = 0;
    clearTimeout(minuteur);
    garder();
    afficherTout();
    saisie.focus();
  });
  racine.addEventListener('click', function (e) {
    if (e.target.closest('[data-pa-fabien]')) ouvrirContact();
    if (e.target.closest('[data-pa-ia]')) { etat.forceIA = true; garder(); majMode(); saisie.focus(); }
    if (e.target.closest('[data-pa-direct]')) { etat.forceIA = false; garder(); majMode(); saisie.focus(); }
  });
  // Liens de la page vers la mise en relation (ex. « Parler à Fabien » sur la page contact)
  document.querySelectorAll('[data-parler-fabien]').forEach(function (b) {
    b.addEventListener('click', function (e) { e.preventDefault(); ouvrirContact(); });
  });
  form.addEventListener('submit', function (e) { e.preventDefault(); envoyer(saisie.value); });
  saisie.addEventListener('input', ajuster);
  saisie.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); envoyer(saisie.value); }
  });
  panneau.addEventListener('keydown', function (e) { if (e.key === 'Escape') ouvrir(false); });

  if (etat.ouvert) ouvrir(true);
  majMode();
  // Discussion avec Fabien en cours : on reprend de page en page
  if (etat.contactEnvoye) synchroniser();
})();
