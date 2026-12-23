<?php
/**
 * Menu principal - Pertec.fr
 * Une seule source pour le menu ordinateur (panneaux) et le menu téléphone (accordéon) :
 * les deux contiennent les mêmes liens, écrits dans le HTML (lisibles par Google sans JavaScript).
 * Comportement : js/menu.js (survol, clic, clavier, recherche de secteur). Styles : css/menu.css.
 * Appelé par includes/header.php : [$menuBureau, $menuMobile] = pertec_menu($activeMenu ?? '');
 * Tout est dans une fonction pour ne pas écraser les variables de la page ($id, $url…).
 */
function pertec_menu(string $activeMenu): array {

$menuTarifs = require dirname(__DIR__) . '/config/tarifs.php';
$menuFormules = $menuTarifs['formule']['options'];

$menuIcones = [
    'site' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M3 9h18M8 21h8"/></svg>',
    'seo' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg>',
    'outil' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M7 14h4"/></svg>',
    'ia' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/><path d="M9 10h6"/></svg>',
    'code' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 8l-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/></svg>',
    'services' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4-4.5 2.4.9-5L4.8 8.3l5-.7z"/></svg>',
    'secteurs' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2M3 13h18"/></svg>',
    'tarifs' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12V4a1 1 0 011-1h8l9 9-9 9z"/><circle cx="8" cy="8" r="1.5"/></svg>',
    'realisations' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg>',
    'conseils' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 5h6a4 4 0 014 4v11a3 3 0 00-3-3H2zM22 5h-6a4 4 0 00-4 4v11a3 3 0 013-3h7z"/></svg>',
    'tel' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.4c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/></svg>',
    'contact' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>',
    'devis' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/></svg>',
];
$menuChevron = '<svg class="mm-chev" width="10" height="6" viewBox="0 0 10 6" fill="currentColor" aria-hidden="true"><path d="M1 1l4 4 4-4"/></svg>';

$menuServices = [
    ['/services', 'site', 'Site internet clé en main', 'Création, hébergement, nom de domaine et modifications, tout compris.'],
    ['/referencement', 'seo', 'Référencement et performance', 'Être trouvé sur Google et sur la carte, dans votre ville.'],
    ['/sur-mesure', 'outil', 'Outils métier sur mesure', 'Planning, espace client, devis automatique : ce que votre métier demande.'],
    ['/developpeur-full-stack-ia', 'code', 'Développeur full-stack IA', 'Applications web avec l\'IA intégrée : devis, tri des demandes, rédaction.'],
];

$menuSecurite = [
    ['/secteurs/securite-privee', 'Sites pour la sécurité privée', ''],
    ['/secteurs/societe-gardiennage', 'Société de gardiennage', ''],
    ['/secteurs/centre-formation-securite', 'Centre de formation SSIAP', ''],
    ['/outils/planning-agent-securite', 'Planning agents de sécurité', 'Gratuit'],
    ['/outils/rapport-de-ronde', 'Rapport de ronde', 'Gratuit'],
    ['/outils/main-courante', 'Main courante', 'Gratuit'],
];

$menuFamilles = [
    'Artisans et bâtiment' => ['artisan' => 'Artisans', 'plombier' => 'Plombiers'],
    'Commerce et restauration' => ['commerces' => 'Commerces', 'restaurant' => 'Restaurants', 'traiteur' => 'Traiteurs', 'coiffeur' => 'Coiffeurs'],
    'Santé et services' => ['professions-liberales' => 'Professions libérales', 'therapeute' => 'Thérapeutes', 'assistante-maternelle' => 'Assistantes maternelles', 'auto-ecole' => 'Auto-écoles', 'vtc-taxi' => 'VTC et taxis'],
    'Tourisme et vie locale' => ['gite' => 'Gîtes', 'agriculteur' => 'Agriculteurs', 'club-sportif' => 'Clubs sportifs', 'artiste' => 'Artistes', 'eglise' => 'Églises', 'pompes-funebres' => 'Pompes funèbres'],
];

// Réalisations réelles, mêmes libellés que /realisations
$menuRealisations = [
    ['cfssis', 'CFSSIS', 'Centre de formation sécurité'],
    ['solution-securite', 'Solution Sécurité', 'Sécurité privée'],
    ['sts-securite', 'STS Sécurité', 'Sécurité privée'],
    ['vigiprestance', 'Vigiprestance', 'Sécurité privée'],
    ['manou-bolomik', 'Manou Bolomik', 'Artiste, boutique en ligne'],
    ['il-manque-1', 'Il Manque 1', 'Application web sportive'],
];

// Résumé court de chaque formule pour le menu (le détail reste sur /tarifs)
$menuResumes = [
    'vitrine' => 'Jusqu\'à 6 pages, pour être présent et joignable.',
    'pro' => 'Une page par prestation, textes rédigés pour Google.',
    'complet' => 'Pages villes, avis, réservation, et l\'assistant IA inclus.',
    'ecommerce' => 'Boutique en ligne et paiement sécurisé.',
];

$menuActif = static fn(array $cles): string => in_array($activeMenu, $cles, true) ? ' active' : '';
$e = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES);
ob_start();
?>
        <nav class="nav mm" aria-label="Menu principal">
          <div class="mm-item">
            <a href="/services" class="nav-link mm-btn<?= $menuActif(['services', 'referencement', 'assistant-ia', 'sur-mesure', 'full-stack-ia']) ?>" aria-expanded="false" aria-controls="mm-services">Services <?= $menuChevron ?></a>
            <div class="mm-panel mm-p-services" id="mm-services">
              <div class="mm-cards">
<?php foreach ($menuServices as [$url, $icone, $titre, $texte]): ?>
                <a class="mm-card" href="<?= $url ?>"><span class="mm-ico"><?= $menuIcones[$icone] ?></span><span><strong><?= $e($titre) ?></strong><span><?= $e($texte) ?></span></span></a>
<?php endforeach; ?>
              </div>
              <a class="mm-ia" href="/assistant-ia">
                <span class="mm-ia-tag">Nouveau</span>
                <span class="mm-ico mm-ico-ia"><?= $menuIcones['ia'] ?></span>
                <strong>Assistant IA 24 h/24</strong>
                <span>Votre site répond aux questions de vos visiteurs le soir et le week-end, à partir de vos informations, et les oriente vers votre devis.</span>
                <span class="mm-ia-chat" aria-hidden="true"><i>Vous intervenez à Vernon samedi ?</i><b>Oui, le samedi matin. Je vous propose de demander un devis ici.</b></span>
                <span class="mm-ia-pied">Exemple d'échange · inclus dans le <?= $e($menuFormules['complet']['label']) ?>, option sur les autres formules</span>
                <span class="mm-lien mm-lien-clair">Découvrir l'assistant →</span>
              </a>
            </div>
          </div>

          <div class="mm-item">
            <a href="/secteurs/" class="nav-link mm-btn<?= $menuActif(['secteurs', 'securite', 'outils']) ?>" aria-expanded="false" aria-controls="mm-secteurs">Secteurs <?= $menuChevron ?></a>
            <div class="mm-panel mm-p-secteurs" id="mm-secteurs">
              <div class="mm-secu">
                <span class="mm-secu-tag">Ma spécialité</span>
                <strong>Sécurité privée</strong>
                <span>Gardiennage, agences, centres de formation : partout en France.</span>
                <ul>
<?php foreach ($menuSecurite as [$url, $titre, $note]): ?>
                  <li><a href="<?= $url ?>"><?= $e($titre) ?><?php if ($note): ?><em><?= $note ?></em><?php endif; ?></a></li>
<?php endforeach; ?>
                </ul>
              </div>
              <div class="mm-metiers">
                <label class="mm-recherche" hidden>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg>
                  <input type="search" id="mm-q" placeholder="Votre métier : coiffeur, gîte, plombier…" aria-label="Chercher un secteur" autocomplete="off">
                </label>
                <div class="mm-familles">
<?php foreach ($menuFamilles as $famille => $metiers): ?>
                  <div class="mm-famille">
                    <span class="mm-famille-nom"><?= $e($famille) ?></span>
<?php foreach ($metiers as $slug => $nom): ?>
                    <a href="/secteurs/<?= $slug ?>"><?= $e($nom) ?></a>
<?php endforeach; ?>
                  </div>
<?php endforeach; ?>
                </div>
                <p class="mm-vide" hidden>Votre métier n'est pas dans la liste ? Je crée des sites pour tous les secteurs. <a class="mm-lien" href="/contact">Parlons-en →</a></p>
                <a class="mm-lien" href="/secteurs/">Tous les secteurs →</a>
              </div>
            </div>
          </div>

          <div class="mm-item">
            <a href="/realisations" class="nav-link mm-btn<?= $menuActif(['realisations']) ?>" aria-expanded="false" aria-controls="mm-realisations">Réalisations <?= $menuChevron ?></a>
            <div class="mm-panel mm-p-realisations" id="mm-realisations">
              <div class="mm-reals">
<?php foreach ($menuRealisations as [$ancre, $nom, $type]): ?>
                <a class="mm-real" href="/realisations#<?= $ancre ?>"><strong><?= $e($nom) ?></strong><span><?= $e($type) ?></span></a>
<?php endforeach; ?>
              </div>
              <div class="mm-pied"><a class="mm-lien" href="/realisations">Voir toutes les réalisations →</a><span>Sites réalisés et en ligne</span></div>
            </div>
          </div>

          <div class="mm-item">
            <a href="/tarifs" class="nav-link mm-btn<?= $menuActif(['tarifs', 'devis']) ?>" aria-expanded="false" aria-controls="mm-tarifs">Tarifs <?= $menuChevron ?></a>
            <div class="mm-panel mm-p-tarifs" id="mm-tarifs">
              <div class="mm-prix">
<?php foreach ($menuFormules as $id => $f): ?>
                <a class="mm-formule<?= $f['badge'] ? ' mm-reco' : '' ?>" href="/devis-detaille?f=<?= $id ?>"><?php if ($f['badge']): ?><em><?= $e($f['badge']) ?></em><?php endif; ?><strong><?= $e($f['label']) ?></strong><b><?= $f['mensuel'] ?> €<small>/mois</small></b><span><?= $e($menuResumes[$id] ?? '') ?></span></a>
<?php endforeach; ?>
              </div>
              <div class="mm-pied"><span>Location, engagement <?= $menuTarifs['formule']['engagement'] ?> mois, ou achat en une fois. <?= $e($menuTarifs['config']['tva_mention']) ?>.</span><a class="mm-lien" href="/tarifs">Tous les tarifs et options →</a><a class="mm-lien" href="/pack-creation">Pack Création →</a></div>
            </div>
          </div>

          <a href="/conseils/" class="nav-link<?= $menuActif(['conseils']) ?>">Conseils</a>
        </nav>

        <a href="/contact" class="mm-contact<?= $menuActif(['contact']) ?>">Contact</a>
        <a href="/devis" class="btn btn-primary header-cta<?= $activeMenu === 'devis' ? ' active' : '' ?>">Devis immédiat</a>
<?php
$bureau = ob_get_clean();
// Menu téléphone : mêmes liens, en accordéon (<details> natif, une section ouverte à la fois)
ob_start();
?>
  <div class="mobile-menu mmm" id="menu-mobile">
    <details name="mmm" class="mmm-sec">
      <summary><span class="mmm-tete"><span class="mmm-ico"><?= $menuIcones['services'] ?></span><span><strong>Services</strong><small>Sites, référencement, outils, IA</small></span></span> <?= $menuChevron ?></summary>
<?php foreach ($menuServices as [$url, $icone, $titre, $texte]): ?>
      <a class="mmm-lien mmm-lien-ico" href="<?= $url ?>"><span class="mmm-ico mmm-ico-s"><?= $menuIcones[$icone] ?></span><span><strong><?= $e($titre) ?></strong><span><?= $e($texte) ?></span></span></a>
<?php endforeach; ?>
      <a class="mmm-ia" href="/assistant-ia"><span class="mmm-ia-ico"><?= $menuIcones['ia'] ?></span><small>Nouveau</small><strong>Assistant IA 24 h/24</strong><span>Répond à vos visiteurs le soir et le week-end. Inclus dans le <?= $e($menuFormules['complet']['label']) ?>.</span></a>
    </details>
    <details name="mmm" class="mmm-sec">
      <summary><span class="mmm-tete"><span class="mmm-ico"><?= $menuIcones['secteurs'] ?></span><span><strong>Secteurs</strong><small>Votre métier, ma spécialité sécurité</small></span></span> <?= $menuChevron ?></summary>
      <div class="mmm-secu">
        <small>Ma spécialité</small>
<?php foreach ($menuSecurite as [$url, $titre, $note]): ?>
        <a href="<?= $url ?>"><?= $e($titre) ?><?php if ($note): ?> <em><?= $note ?></em><?php endif; ?></a>
<?php endforeach; ?>
      </div>
<?php foreach ($menuFamilles as $famille => $metiers): ?>
      <div class="mmm-puces"><span><?= $e($famille) ?></span>
<?php foreach ($metiers as $slug => $nom): ?>
        <a href="/secteurs/<?= $slug ?>"><?= $e($nom) ?></a>
<?php endforeach; ?>
      </div>
<?php endforeach; ?>
      <a class="mmm-tous" href="/secteurs/">Tous les secteurs →</a>
    </details>
    <details name="mmm" class="mmm-sec">
      <summary><span class="mmm-tete"><span class="mmm-ico"><?= $menuIcones['tarifs'] ?></span><span><strong>Tarifs</strong><small>Dès <?= $menuFormules['vitrine']['mensuel'] ?> €/mois, tout compris</small></span></span> <?= $menuChevron ?></summary>
<?php foreach ($menuFormules as $id => $f): ?>
      <a class="mmm-lien" href="/devis-detaille?f=<?= $id ?>"><strong><?= $e($f['label']) ?> · <?= $f['mensuel'] ?> €/mois</strong><span><?= $e($menuResumes[$id] ?? '') ?></span></a>
<?php endforeach; ?>
      <a class="mmm-tous" href="/tarifs">Tous les tarifs et options →</a>
    </details>
    <a class="mmm-seul" href="/realisations"><span class="mmm-tete"><span class="mmm-ico"><?= $menuIcones['realisations'] ?></span><span><strong>Réalisations</strong><small>Des sites en ligne, à visiter</small></span></span></a>
    <a class="mmm-seul" href="/conseils/"><span class="mmm-tete"><span class="mmm-ico"><?= $menuIcones['conseils'] ?></span><span><strong>Conseils</strong><small>Prix, Google, avis : les réponses</small></span></span></a>
    <a class="mmm-tel" href="tel:<?= PERTEC_TEL_INTL ?>"><?= $menuIcones['tel'] ?>Appeler le <?= PERTEC_TEL ?></a>
    <div class="mmm-bas">
      <a class="mmm-b2" href="/contact"><?= $menuIcones['contact'] ?>Contact</a>
      <a class="btn btn-primary" href="/devis"><?= $menuIcones['devis'] ?>Devis immédiat</a>
    </div>
  </div>
<?php
return [$bureau, ob_get_clean()];
}
