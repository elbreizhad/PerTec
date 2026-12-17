/**
 * Menu principal - Pertec.fr
 * Panneaux ouverts au survol (souris) ou au premier clic (tactile, clavier) ; un clic sur
 * l'entrée déjà ouverte suit le lien. Échap ou un clic ailleurs referme.
 * Recherche de secteur dans le panneau Secteurs. Sans JavaScript, les entrées restent des liens.
 */
(() => {
  const items = [...document.querySelectorAll('.mm-item')];
  if (!items.length) return;
  const survol = matchMedia('(hover: hover) and (pointer: fine)');
  let ouvert = null, minuteur = null;

  const fermer = () => {
    if (!ouvert) return;
    ouvert.classList.remove('open');
    ouvert.querySelector('.mm-btn').setAttribute('aria-expanded', 'false');
    ouvert = null;
  };
  const ouvrir = (item) => {
    if (ouvert === item) return;
    fermer();
    item.classList.add('open');
    item.querySelector('.mm-btn').setAttribute('aria-expanded', 'true');
    ouvert = item;
  };

  items.forEach((item) => {
    const btn = item.querySelector('.mm-btn');
    item.addEventListener('mouseenter', () => {
      if (!survol.matches) return;
      clearTimeout(minuteur);
      minuteur = setTimeout(() => ouvrir(item), ouvert ? 0 : 90);
    });
    item.addEventListener('mouseleave', () => {
      if (!survol.matches) return;
      clearTimeout(minuteur);
      minuteur = setTimeout(() => { if (ouvert === item && !item.contains(document.activeElement)) fermer(); }, 220);
    });
    btn.addEventListener('click', (e) => {
      // Premier clic (tactile, clavier) : ouvre le panneau. S'il est déjà ouvert
      // (au survol de la souris, ou par un premier clic), le lien est suivi.
      if (ouvert !== item) { e.preventDefault(); ouvrir(item); }
    });
    btn.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown' || e.key === ' ') {
        e.preventDefault();
        ouvrir(item);
        const premier = item.querySelector('.mm-panel a, .mm-panel input:not([hidden])');
        if (premier) premier.focus();
      }
    });
    item.addEventListener('focusout', (e) => {
      if (!item.contains(e.relatedTarget) && ouvert === item) fermer();
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && ouvert) {
      const btn = ouvert.querySelector('.mm-btn');
      fermer();
      btn.focus();
    }
  });
  document.addEventListener('click', (e) => {
    if (ouvert && !ouvert.contains(e.target)) fermer();
  });

  // Recherche de secteur
  const recherche = document.querySelector('.mm-recherche');
  const champ = document.getElementById('mm-q');
  if (recherche && champ) {
    recherche.hidden = false;
    const familles = [...document.querySelectorAll('.mm-famille')];
    const vide = document.querySelector('.mm-vide');
    const norm = (s) => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    const liens = familles.flatMap((f) => [...f.querySelectorAll('a')]);
    liens.forEach((a) => { a.dataset.nom = a.textContent; });
    champ.addEventListener('input', () => {
      const q = norm(champ.value.trim());
      let total = 0;
      familles.forEach((f) => {
        let n = 0;
        f.querySelectorAll('a').forEach((a) => {
          const nom = a.dataset.nom;
          const i = norm(nom).indexOf(q);
          const voir = !q || i >= 0;
          a.hidden = !voir;
          a.textContent = nom;
          if (q && i >= 0) {
            const m = document.createElement('mark');
            m.textContent = nom.slice(i, i + q.length);
            a.replaceChildren(nom.slice(0, i), m, nom.slice(i + q.length));
          }
          if (voir) n++;
        });
        f.hidden = n === 0;
        total += n;
      });
      if (vide) vide.hidden = total > 0;
    });
  }
})();
