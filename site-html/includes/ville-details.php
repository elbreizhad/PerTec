<?php
/**
 * Contenu détaillé des pages villes - Pertec.fr
 * Avant inclusion : $villeSlug (ex. 'bernay').
 * Textes volontairement factuels : pas de chiffres ni de références clients inventés.
 */

$villesDetails = [
    'dreux' => [
        'nom' => 'Dreux',
        'a' => 'à Dreux',
        'de' => 'de Dreux',
        'paragraphes' => [
            'Sous-préfecture de l\'Eure-et-Loir, Dreux se trouve à la limite de l\'Eure, sur les axes qui relient la Normandie à l\'Île-de-France. Son centre-ville commerçant, sa chapelle royale et son agglomération en font un bassin de vie où beaucoup d\'habitants travaillent d\'un côté de la frontière et consomment de l\'autre.',
            'Pour une entreprise du Drouais, la clientèle vient donc aussi bien de l\'Eure que de l\'Eure-et-Loir. Un site bien référencé sur « métier + Dreux » et sur les communes voisines vous rend visible des deux côtés.',
        ],
        'activites' => ['Artisans du bâtiment', 'Commerces du centre-ville', 'Restaurants', 'Garages et services auto', 'Professions de santé'],
        'deplacement' => 'Oui. Dreux est à environ 45 minutes d\'Évreux : je peux venir vous rencontrer sur place pour le premier rendez-vous, ou on échange en visio si c\'est plus simple pour vous.',
        'exemple' => 'plombier Dreux',
    ],
    'chartres' => [
        'nom' => 'Chartres',
        'a' => 'à Chartres',
        'de' => 'de Chartres',
        'paragraphes' => [
            'Préfecture de l\'Eure-et-Loir, Chartres est connue pour sa cathédrale inscrite au patrimoine mondial de l\'UNESCO, qui attire des visiteurs toute l\'année. La ville et sa métropole accueillent aussi de nombreuses entreprises, notamment dans la cosmétique, et un tissu dense de commerces et d\'artisans.',
            'Sur un marché de cette taille, il faut se démarquer sur sa spécialité et son quartier. Un site rapide, avec une page par service et un bon référencement local, vous aide à passer devant les annuaires et les enseignes nationales.',
        ],
        'activites' => ['Commerces et restaurants', 'Hébergements touristiques', 'Artisans', 'Entreprises et sous-traitants', 'Professions libérales'],
        'deplacement' => 'Oui. Chartres est à environ une heure d\'Évreux : je peux me déplacer pour le premier rendez-vous, et la suite se fait très bien en visio et par e-mail.',
        'exemple' => 'électricien Chartres',
    ],
    'bernay' => [
        'nom' => 'Bernay',
        'a' => 'à Bernay',
        'de' => 'de Bernay',
        'paragraphes' => [
            'Sous-préfecture de l\'Eure, Bernay vit au rythme de son centre-ville commerçant, de son marché et de ses nombreux artisans installés dans les communes alentour. Sa gare sur la ligne Paris-Caen en fait aussi un point de passage pour les visiteurs et les nouveaux habitants.',
            'Pour un artisan ou un commerçant du secteur, la concurrence en ligne se joue souvent entre quelques entreprises seulement. Un site clair, bien référencé sur « métier + Bernay », suffit souvent à passer devant.',
        ],
        'activites' => ['Artisans du bâtiment', 'Commerces du centre-ville', 'Restaurants et cafés', 'Gîtes et chambres d\'hôtes', 'Professions de santé'],
        'deplacement' => 'Oui. Bernay est dans l\'Eure, comme Évreux : je peux venir vous rencontrer sur place pour le premier rendez-vous, ou on échange en visio si c\'est plus simple pour vous.',
        'exemple' => 'plombier Bernay',
        'metiers' => [
            ['🔧', 'Artisans', 'Plombiers, électriciens, menuisiers', '/secteurs/artisan'],
            ['🏪', 'Commerces', 'Boutiques, fleuristes, épiceries', '/secteurs/commerces'],
            ['🍽️', 'Restaurants', 'Restaurants, cafés, traiteurs', '/secteurs/restaurant'],
            ['🏡', 'Gîtes et chambres d\'hôtes', 'Photos, tarifs, réservation', '/secteurs/gite'],
            ['⚖️', 'Professions libérales', 'Avocats, comptables, thérapeutes', '/secteurs/professions-liberales'],
            ['🛡️', 'Sécurité privée', 'Ma spécialité', '/secteurs/securite-privee'],
        ],
        'seo_existant' => true,
        'faq' => [
            ['Intervenez-vous à Brionne, Beaumont-le-Roger ou Serquigny ?', 'Oui. Je travaille avec les entreprises de tout le secteur de Bernay, de Brionne à Broglie, aux mêmes conditions et aux mêmes prix. Le premier rendez-vous peut se faire sur place ou en visio.'],
        ],
    ],
    'gisors' => [
        'nom' => 'Gisors',
        'a' => 'à Gisors',
        'de' => 'de Gisors',
        'paragraphes' => [
            'Au cœur du Vexin normand, Gisors est connue pour son château fort et attire des visiteurs toute l\'année. Proche du Val-d\'Oise et de l\'Oise, la ville compte aussi de nombreux habitants qui travaillent vers l\'Île-de-France et consomment localement.',
            'Les entreprises de Gisors touchent donc deux publics : la clientèle locale et les visiteurs de passage. Un site bien construit répond aux deux, avec les informations pratiques et une présentation qui donne envie.',
        ],
        'activites' => ['Commerces de proximité', 'Artisans du Vexin', 'Restaurants', 'Hébergements touristiques', 'Services aux particuliers'],
        'deplacement' => 'Oui. Gisors est dans l\'Eure : je peux venir vous rencontrer pour le premier rendez-vous, ou on échange en visio si vous préférez.',
        'exemple' => 'électricien Gisors',
    ],
    'le-havre' => [
        'nom' => 'Le Havre',
        'a' => 'au Havre',
        'de' => 'du Havre',
        'paragraphes' => [
            'Première ville de Normandie par sa population, Le Havre combine un grand port, un centre-ville reconstruit par Auguste Perret et inscrit au patrimoine mondial de l\'UNESCO, et un tissu dense de commerces et d\'artisans dans chaque quartier.',
            'Sur un marché aussi grand, être présent sur Google ne suffit pas : il faut se positionner sur son quartier et sa spécialité. Un site bien structuré, avec une page par service, vous aide à ressortir face aux enseignes nationales.',
        ],
        'activites' => ['Artisans et dépanneurs', 'Commerces de quartier', 'Restaurants et bars', 'Professions libérales', 'Entreprises de services'],
        'deplacement' => 'Le Havre est plus loin d\'Évreux : le premier échange se fait en visio, ce qui permet d\'avancer vite. Un rendez-vous sur place reste possible si le projet le demande.',
        'exemple' => 'menuisier Le Havre',
    ],
    'les-andelys' => [
        'nom' => 'Les Andelys',
        'a' => 'aux Andelys',
        'de' => 'des Andelys',
        'paragraphes' => [
            'Dominés par le Château Gaillard et bordés par la Seine, Les Andelys accueillent chaque année de nombreux visiteurs. La ville vit aussi de ses commerces, de ses artisans et des services aux habitants du canton.',
            'Pour un restaurant, un hébergement ou une boutique, une bonne partie de la clientèle cherche sur son téléphone avant de venir. Un site rapide, avec horaires, accès et photos, transforme ces recherches en visites.',
        ],
        'activites' => ['Restaurants et cafés', 'Hébergements touristiques', 'Commerces', 'Artisans', 'Activités de loisirs'],
        'deplacement' => 'Oui. Les Andelys sont dans l\'Eure : je peux venir vous rencontrer sur place, ou on échange en visio selon votre préférence.',
        'exemple' => 'restaurant Les Andelys',
    ],
    'pont-audemer' => [
        'nom' => 'Pont-Audemer',
        'a' => 'à Pont-Audemer',
        'de' => 'de Pont-Audemer',
        'paragraphes' => [
            'Surnommée la « Venise normande » pour ses canaux sur la Risle, Pont-Audemer est une ville commerçante et touristique, à proximité de l\'estuaire de la Seine et de la côte normande.',
            'Les visiteurs comme les habitants cherchent en ligne avant de se déplacer : horaires, carte, disponibilités. Un site à jour vous rend visible au bon moment, y compris auprès des touristes qui ne connaissent pas encore votre adresse.',
        ],
        'activites' => ['Restaurants et crêperies', 'Boutiques du centre', 'Hébergements', 'Artisans', 'Services à la personne'],
        'deplacement' => 'Oui, sur rendez-vous. Pont-Audemer est dans l\'Eure : on peut se rencontrer sur place ou démarrer en visio, comme vous préférez.',
        'exemple' => 'coiffeur Pont-Audemer',
    ],
    'val-de-reuil' => [
        'nom' => 'Val-de-Reuil',
        'a' => 'à Val-de-Reuil',
        'de' => 'de Val-de-Reuil',
        'paragraphes' => [
            'Ville nouvelle de l\'agglomération Seine-Eure, Val-de-Reuil accueille d\'importantes zones d\'activités, des entreprises industrielles, notamment pharmaceutiques, et de nombreuses PME de services et du bâtiment.',
            'Ici, beaucoup de clients sont des entreprises qui comparent leurs prestataires en ligne. Un site professionnel, qui présente clairement vos prestations, vos références et votre zone d\'intervention, rassure avant le premier appel.',
        ],
        'activites' => ['PME et entreprises de services', 'Artisans du bâtiment', 'Sous-traitants industriels', 'Commerces', 'Professions libérales'],
        'deplacement' => 'Oui. Val-de-Reuil est à proximité d\'Évreux : je peux venir vous rencontrer sur place, ou on échange en visio selon votre préférence.',
        'exemple' => 'entreprise nettoyage Val-de-Reuil',
    ],
    'louviers' => [
        'nom' => 'Louviers',
        'a' => 'à Louviers',
        'de' => 'de Louviers',
        'paragraphes' => [
            'Ancienne ville drapière au bord de l\'Eure, Louviers est aujourd\'hui le cœur commerçant de l\'agglomération Seine-Eure. Son centre-ville, ses artisans et ses entreprises de services travaillent avec toute l\'agglomération, de Val-de-Reuil à Pont-de-l\'Arche.',
            'Entre Rouen et Évreux, beaucoup de clients comparent plusieurs prestataires avant d\'appeler. Un site qui montre clairement vos services et votre zone d\'intervention fait souvent la différence.',
        ],
        'activites' => ['Artisans du bâtiment', 'Commerces du centre-ville', 'Restaurants', 'Professions libérales', 'Entreprises de services'],
        'deplacement' => 'Oui. Louviers est à une vingtaine de minutes d\'Évreux : je peux venir vous rencontrer sur place, ou on échange en visio selon votre préférence.',
        'exemple' => 'plombier Louviers',
        'metiers' => [
            ['🔧', 'Artisans', 'Plombiers, électriciens, maçons', '/secteurs/artisan'],
            ['🏪', 'Commerces', 'Boutiques du centre-ville', '/secteurs/commerces'],
            ['🍽️', 'Restaurants', 'Restaurants, traiteurs', '/secteurs/restaurant'],
            ['⚖️', 'Professions libérales', 'Avocats, comptables, kinés', '/secteurs/professions-liberales'],
            ['🛡️', 'Sécurité privée', 'Gardiennage, formation', '/secteurs/securite-privee'],
            ['⚙️', 'Outils sur mesure', 'Devis, plannings, espace client', '/sur-mesure'],
        ],
        'seo_existant' => true,
        'faq' => [
            ['Intervenez-vous à Val-de-Reuil et Pont-de-l\'Arche ?', 'Oui, dans toute l\'agglomération Seine-Eure, aux mêmes conditions et aux mêmes prix. Le premier rendez-vous peut se faire dans vos locaux ou en visio.'],
            ['Mes clients sont surtout des entreprises : un site est-il utile ?', 'Oui, peut-être même plus. Un acheteur compare plusieurs prestataires avant d\'appeler : il cherche vos prestations, votre zone d\'intervention, vos références et un moyen simple de demander un devis. Un site clair répond à ces questions avant le premier contact.'],
        ],
    ],
    'vernon' => [
        'nom' => 'Vernon',
        'a' => 'à Vernon',
        'de' => 'de Vernon',
        'paragraphes' => [
            'Au bord de la Seine et à deux pas de Giverny et de la maison de Claude Monet, Vernon accueille chaque année de nombreux visiteurs. Aux portes de l\'Île-de-France, la ville attire aussi de nouveaux habitants et des entreprises.',
            'Les commerces, restaurants et artisans de Vernon s\'adressent à la fois aux habitants et aux touristes. Un site à jour, avec horaires, accès et photos, capte ces deux clientèles au moment où elles cherchent.',
        ],
        'activites' => ['Restaurants et salons de thé', 'Commerces', 'Hébergements touristiques', 'Artisans', 'Professions libérales'],
        'deplacement' => 'Oui. Vernon est dans l\'Eure : je peux venir vous rencontrer sur place, ou on échange en visio selon votre préférence.',
        'exemple' => 'restaurant Vernon',
        'metiers' => [
            ['🔧', 'Artisans', 'Plombiers, électriciens, menuisiers', '/secteurs/artisan'],
            ['🏪', 'Commerces', 'Boutiques, fleuristes, épiceries', '/secteurs/commerces'],
            ['🍽️', 'Restaurants', 'Bistrots, salons de thé, traiteurs', '/secteurs/restaurant'],
            ['🏡', 'Gîtes et chambres d\'hôtes', 'Photos, tarifs, réservation', '/secteurs/gite'],
            ['⚖️', 'Professions libérales', 'Avocats, comptables, thérapeutes', '/secteurs/professions-liberales'],
            ['🛡️', 'Sécurité privée', 'Ma spécialité', '/secteurs/securite-privee'],
        ],
        'seo_existant' => true,
        'types' => [
            ['🏠', 'Site vitrine à Vernon', 'Pour un artisan, un cabinet ou un commerce : vos prestations, vos photos, votre zone et un moyen simple de vous joindre. Jusqu\'à {vitrine_pages} pages, {vitrine} €/mois tout compris. Pour une page par prestation, le Site Pro est à {pro} €/mois.'],
            ['📖', 'Site catalogue', 'Pour montrer vos produits sans les vendre en ligne : photos, descriptions, prix, et le client passe en boutique ou vous appelle. Utile pour un magasin du centre-ville ou un atelier d\'art proche de Giverny. Décrivez-moi votre gamme, je vous dis quelle formule convient.'],
            ['🛒', 'Site e-commerce', 'Pour vendre à distance ou proposer le retrait en boutique : paiement sécurisé, stocks et commandes. {ecommerce} €/mois. À choisir si vous expédiez, ou si vos visiteurs de passage veulent recommander une fois rentrés chez eux.'],
            ['🏛️', 'Site institutionnel', 'Pour une PME, une association ou une structure locale : organisation, équipe, actualités, documents, recrutement. Site Complet jusqu\'à {complet_pages} pages, {complet} €/mois.'],
            ['🛠️', 'Site professionnel sur mesure', 'Pour ce qu\'un site standard ne fait pas : espace client, devis calculé en ligne, planning. Développé selon votre façon de travailler, <a href="/sur-mesure" style="color: var(--primary); text-decoration: underline;">sur devis</a>.'],
            ['🔍', 'Référencement', 'Le référencement local de base est compris dans chaque site. Pour un site existant à Vernon, je pars de ce qui apparaît déjà sur Google : <a href="#referencement" style="color: var(--primary); text-decoration: underline;">voir la méthode</a>.'],
        ],
        'faq' => [
            ['Êtes-vous une agence web à Vernon ?', 'Non : je suis un indépendant basé à Évreux, et je travaille avec les entreprises de Vernon. Vous parlez directement à la personne qui crée le site, l\'optimise pour Google et s\'en occupe ensuite. Une agence se justifie pour un gros projet qui demande plusieurs métiers en même temps ; pour un site de TPE ou de PME, un seul interlocuteur suffit le plus souvent.'],
            ['Mon site peut-il être en anglais pour les visiteurs de Giverny ?', 'Oui. Une version anglaise des pages utiles (présentation, horaires, accès, réservation) est proposée en option à {multilingue} €/mois. C\'est particulièrement intéressant pour les hébergements, restaurants et commerces fréquentés par les touristes.'],
            ['Pouvez-vous améliorer le référencement d\'un site existant à Vernon ?', 'Oui. Je commence par regarder sur quelles recherches votre site apparaît déjà (Search Console) et ce qui manque : pages par service, titres, fiche Google, vitesse. Si le site est trop ancien, il est parfois plus simple et moins cher de repartir sur une base propre.'],
            ['Faites-vous aussi des sites sur mesure à Vernon ?', 'Oui. Quand un site standard ne suffit pas (espace client, devis calculé en ligne, planning, outil interne), je développe l\'outil qui correspond à votre façon de travailler, sur devis. Pour un site de présentation, les formules clé en main suffisent dans la grande majorité des cas.'],
        ],
    ],
    'rouen' => [
        'nom' => 'Rouen',
        'a' => 'à Rouen',
        'de' => 'de Rouen',
        'paragraphes' => [
            'Préfecture de la Normandie, Rouen concentre commerces, entreprises de services, professions libérales et artisans, dans la ville comme dans les communes de la métropole. Son centre historique et sa cathédrale attirent aussi de nombreux visiteurs.',
            'La concurrence en ligne y est plus forte que dans le reste de la région. Pour ressortir, il faut un site rapide, bien structuré, avec une page par service et des textes qui parlent de votre quartier et de votre métier.',
        ],
        'activites' => ['Artisans et dépanneurs', 'Commerces de quartier', 'Restaurants et bars', 'Professions libérales', 'PME de services'],
        'deplacement' => 'Rouen est à moins d\'une heure d\'Évreux : on peut se rencontrer sur place sur rendez-vous, ou démarrer en visio, ce qui est souvent le plus simple.',
        'exemple' => 'électricien Rouen',
    ],
];

$v = $villesDetails[$villeSlug] ?? null;
if ($v === null) {
    return;
}
$tarifsVille = require dirname(__DIR__) . '/config/tarifs.php';
$formulesVille = $tarifsVille['formule']['options'];
$engagementVille = $tarifsVille['formule']['engagement'];
$optionsVille = $tarifsVille['options_plus']['options'];
$faqVille = [
    ['Est-ce que vous vous déplacez ' . $v['a'] . ' ?', $v['deplacement']],
    ['Mon site apparaîtra-t-il sur « ' . $v['exemple'] . ' » ?', 'C\'est l\'objectif. Chaque page est rédigée et structurée pour votre métier et votre secteur, et reliée à votre fiche Google. Le référencement prend généralement quelques semaines à se mettre en place, et aucun prestataire sérieux ne peut garantir une première position.'],
    ['Combien coûte un site pour une entreprise ' . $v['de'] . ' ?', 'À partir de ' . $formulesVille['vitrine']['mensuel'] . ' €/mois tout compris pour un site vitrine : création, hébergement, nom de domaine, mises à jour et modifications. ' . $formulesVille['pro']['mensuel'] . ' €/mois pour un site pro, ' . $formulesVille['complet']['mensuel'] . ' €/mois pour un site complet, ' . $formulesVille['ecommerce']['mensuel'] . ' €/mois pour une boutique en ligne, avec un engagement de ' . $engagementVille . ' mois. Vous pouvez aussi acheter le site en une fois, à partir de ' . number_format($formulesVille['vitrine']['achat'], 0, ',', ' ') . ' €. Le tarif est le même partout.'],
    ['Je n\'ai pas le temps d\'écrire les textes, comment faire ?', 'Avec le ' . $formulesVille['vitrine']['label'] . ', vous fournissez vos textes et je les relis. À partir du ' . $formulesVille['pro']['label'] . ' (' . $formulesVille['pro']['mensuel'] . ' €/mois), je les rédige moi-même à partir d\'un échange : vous n\'avez qu\'à relire.'],
    ['Site catalogue ou boutique en ligne : quelle différence ?', 'Un catalogue présente vos produits avec photos, descriptions et prix, et le client vous contacte ou passe en magasin. Une boutique en ligne permet en plus de commander et de payer sur le site, avec gestion des stocks et des commandes. Le catalogue suffit souvent pour un commerce de proximité ; la boutique se justifie si vous expédiez ou si vous voulez vendre en dehors de vos horaires.'],
    ...array_map(fn($q) => [$q[0], str_replace('{multilingue}', (string) $optionsVille['multilingue']['mensuel'], $q[1])], $v['faq'] ?? []),
    ['Pourquoi un indépendant plutôt qu\'une agence ?', 'Vous avez un seul interlocuteur, du premier échange aux modifications après la mise en ligne. Et au bout des ' . $engagementVille . ' mois, vous êtes libre : vous continuez avec moi sans engagement, ou je vous transfère le site.'],
];
?>

  <section><div class="container">
    <div class="zone-card glass-strong" data-animate><div class="zone-content"><div>
      <h2 class="section-title" style="font-size: 1.75rem;">Les entreprises <span class="gradient-text"><?= htmlspecialchars($v['de']) ?></span> en ligne</h2>
<?php foreach ($v['paragraphes'] as $paragraphe): ?>
      <p style="color: var(--gray-400); margin-bottom: 1rem;"><?= htmlspecialchars($paragraphe) ?></p>
<?php endforeach; ?>
    </div><div>
      <p style="color: var(--gray-400); margin-bottom: 1rem; font-weight: 600;">Je crée des sites pour :</p>
      <div class="villes-tags">
<?php foreach ($v['activites'] as $activite): ?>
        <span class="ville-tag"><?= htmlspecialchars($activite) ?></span>
<?php endforeach; ?>
      </div>
    </div></div></div>
  </div></section>
<?php if (!empty($v['metiers'])): ?>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Un site adapté à <span class="gradient-text">votre métier</span></h2><p class="section-subtitle" data-animate>Chaque métier a ses clients et ses questions. Voyez ce qu'un bon site doit contenir pour le vôtre.</p></div>
    <div class="advantages" data-animate>
<?php foreach ($v['metiers'] as [$icone, $label, $detail, $url]): ?>
      <a href="<?= $url ?>" class="advantage-item glass" style="text-decoration: none;"><span><?= $icone ?></span><div><strong><?= htmlspecialchars($label) ?></strong> · <?= htmlspecialchars($detail) ?></div></a>
<?php endforeach; ?>
    </div>
    <p class="v2-note" data-animate><a href="/secteurs/" style="text-decoration: underline;">Tous les secteurs</a></p>
  </div></section>
<?php endif; ?>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Quel site pour votre entreprise <span class="gradient-text"><?= htmlspecialchars($v['a']) ?></span> ?</h2><p class="section-subtitle" data-animate>Création et référencement, tout est inclus. Les prix sont les mêmes partout.</p></div>
<?php if (!empty($v['types'])): $prixVille = ['{vitrine}' => $formulesVille['vitrine']['mensuel'], '{pro}' => $formulesVille['pro']['mensuel'], '{complet}' => $formulesVille['complet']['mensuel'], '{ecommerce}' => $formulesVille['ecommerce']['mensuel'], '{vitrine_pages}' => $formulesVille['vitrine']['pages'], '{complet_pages}' => $formulesVille['complet']['pages']]; ?>
    <div class="features-grid">
<?php foreach ($v['types'] as [$icone, $titreType, $texteType]): ?>
      <div class="feature-card glass" data-animate><div class="feature-icon"><?= $icone ?></div><h3><?= htmlspecialchars($titreType) ?></h3><p><?= strtr($texteType, $prixVille) ?></p></div>
<?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="features-grid features-grid-4">
      <div class="feature-card glass" data-animate><div class="feature-icon">🏠</div><h3>Site vitrine</h3><p>Présenter votre activité, vos services et vos coordonnées, et recevoir des demandes de devis. Jusqu'à <?= $formulesVille['vitrine']['pages'] ?> pages pour <?= $formulesVille['vitrine']['mensuel'] ?> €/mois, tout compris.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🛒</div><h3>Site e-commerce ou catalogue</h3><p>Montrer vos produits, avec ou sans vente en ligne : catalogue consultable, click &amp; collect ou boutique complète, à partir de <?= $formulesVille['ecommerce']['mensuel'] ?> €/mois pour la boutique.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🏛️</div><h3>Site institutionnel</h3><p>Pour une PME, une association ou une structure qui doit présenter son organisation, ses équipes et ses actualités. <?= htmlspecialchars($formulesVille['complet']['label']) ?>, jusqu'à <?= $formulesVille['complet']['pages'] ?> pages : <?= $formulesVille['complet']['mensuel'] ?> €/mois.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">🔍</div><h3>Référencement local</h3><p>Pages pensées pour « votre métier <?= htmlspecialchars($v['a']) ?> », fiche Google reliée au site, suivi des recherches qui vous amènent des visites. Inclus dans chaque site. <a href="/referencement" style="color: var(--primary); text-decoration: underline;">En savoir plus</a></p></div>
    </div>
<?php endif; ?>
    <p class="v2-note" data-animate>Besoin de plus qu'un site (espace client, devis calculé en ligne, planning) ? Je développe aussi des <a href="/sur-mesure" style="text-decoration: underline;">outils sur mesure</a>. Tous les prix sont sur la page <a href="/tarifs" style="text-decoration: underline;">Tarifs</a>.</p>
  </div></section>
<?php if (!empty($v['seo_existant'])): ?>

  <section id="referencement" style="scroll-margin-top: 80px;"><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Déjà un site ? <span class="gradient-text">Référencement <?= htmlspecialchars($v['a']) ?></span></h2><p class="section-subtitle" data-animate>Votre site existe mais n'apparaît pas sur Google ? On peut partir de l'existant avant de tout refaire.</p></div>
    <div class="v2-steps v2-steps-3">
      <div class="v2-step" data-animate><h3>Le point de départ</h3><p>Je regarde sur quelles recherches votre site apparaît déjà (Search Console), à quelle position, et ce que les concurrents qui passent devant vous font mieux.</p></div>
      <div class="v2-step" data-animate><h3>Les corrections</h3><p>Titres et descriptions, une page par service, textes qui citent les communes où vous travaillez, vitesse sur téléphone, fiche Google reliée au site.</p></div>
      <div class="v2-step" data-animate><h3>Le suivi</h3><p>On suit les impressions et les clics dans le temps : le référencement se juge sur plusieurs semaines, pas en quelques jours.</p></div>
    </div>
    <p class="v2-note" data-animate>Certains sites, trop anciens ou faits avec un outil qui bloque ces réglages, ne valent pas la peine d'être corrigés : je vous le dis franchement, et repartir sur une base propre est alors souvent plus simple. <a href="/referencement" style="text-decoration: underline;">Le référencement en détail</a></p>
  </div></section>
<?php endif; ?>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Comment <span class="gradient-text">ça se passe</span></h2><p class="section-subtitle" data-animate>Un site en ligne en 3 à 4 semaines, sans que vous ayez à vous en occuper.</p></div>
    <div class="features-grid">
      <div class="feature-card glass" data-animate><div class="feature-icon">1</div><h3>On échange</h3><p>30 minutes pour comprendre votre activité, vos clients et votre secteur autour <?= htmlspecialchars($v['de']) ?>.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">2</div><h3>Je construis</h3><p>Design, pages, référencement local : je prépare le site. Vous m'envoyez vos textes et vos photos, ou je rédige les textes à partir du <?= htmlspecialchars($formulesVille['pro']['label']) ?>.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">3</div><h3>Vous validez</h3><p>Vous relisez, vous demandez les changements, je les fais. Rien n'est publié sans votre accord.</p></div>
      <div class="feature-card glass" data-animate><div class="feature-icon">4</div><h3>Mise en ligne</h3><p>Nom de domaine, hébergement, fiche Google reliée. Ensuite, je reste votre contact pour les modifications.</p></div>
    </div>
  </div></section>

  <section><div class="container">
    <div class="section-header"><h2 class="section-title" data-animate>Questions <span class="gradient-text">fréquentes</span></h2></div>
    <div class="faq-list">
<?php foreach ($faqVille as [$question, $reponse]): ?>
      <div class="faq-item glass" data-animate>
        <button class="faq-question"><span><?= htmlspecialchars($question) ?></span><span>+</span></button>
        <div class="faq-answer"><p><?= htmlspecialchars($reponse) ?></p></div>
      </div>
<?php endforeach; ?>
    </div>
  </div></section>
