<?php
require_once dirname(__DIR__) . '/config/site.php';
require_once dirname(__DIR__) . '/includes/article.php';

$slug = 'faire-connaitre-entreprise-securite-privee';
$article = conseil($slug);

// Prix lus depuis la grille tarifaire (source unique)
$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$maintenance = $tarifs['maintenance']['mensuel'];
$vitrine = $formules['vitrine']['mensuel'];
$pro = $formules['pro']['mensuel'];
$complet = $formules['complet']['mensuel'];

$pageTitle = 'Trouver des clients pour sa société de sécurité privée | Pertec';
$pageDescription = $article['description'];
$canonicalUrl = '/conseils/' . $slug;
$activeMenu = 'conseils';
$ogData = ['type' => 'article', 'title' => $article['titre']];

$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $article['titre'],
    'description' => $article['description'],
    'datePublished' => $article['date'],
    'dateModified' => $article['modifie'],
    'inLanguage' => 'fr-FR',
    'mainEntityOfPage' => 'https://pertec.fr' . $canonicalUrl,
    'image' => 'https://pertec.fr/images/og-pertec.jpg',
    'author' => ['@type' => 'Person', 'name' => 'Fabien Perrin', 'url' => 'https://pertec.fr/a-propos'],
    'publisher' => ['@id' => 'https://pertec.fr/#entreprise', '@type' => 'ProfessionalService', 'name' => 'Pertec'],
    'about' => ['Sécurité privée', 'Référencement local', 'Prospection'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

$canaux = [
    ['Site internet et référencement', 'Être trouvé quand un client cherche « société de sécurité + ville ».', 'Durable, travaille 24h/24', 'Quelques mois pour monter'],
    ['Fiche Google Business Profile', 'Apparaître sur la carte Google et recueillir des avis.', 'Gratuit, très visible en local', 'Demande des avis réguliers'],
    ['Réseau et bouche-à-oreille', 'Syndics, gestionnaires, organisateurs, clubs d\'entreprises.', 'Contrats solides', 'Lent, dépend de votre temps'],
    ['Appels d\'offres', 'Marchés publics et privés de gardiennage ou d\'événementiel.', 'Gros volumes', 'Très concurrentiel, dossiers lourds'],
    ['Partenariats', 'Installateurs d\'alarme et de vidéo, entreprises de nettoyage, organisateurs d\'événements.', 'Clients déjà qualifiés', 'À entretenir'],
    ['LinkedIn', 'Montrer vos missions et votre sérieux aux décideurs.', 'Bon pour la crédibilité', 'Peu de demandes directes'],
];

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <article class="article">
    <header class="page-header article-header">
      <div class="container">
        <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <a href="/conseils/">Conseils</a> › <span><?= htmlspecialchars($article['categorie']) ?></span></nav>
        <h1 data-animate>Trouver des clients et développer <span class="gradient-text">son entreprise de sécurité privée</span></h1>
        <p class="article-meta" data-animate>Par <a href="/a-propos">Fabien Perrin</a>, créateur de sites à Évreux · <time datetime="<?= $article['date'] ?>"><?= date_longue_fr($article['date']) ?></time> · 8 min de lecture</p>
      </div>
    </header>

    <div class="container">
      <div class="article-prose">

        <p>Vous avez votre autorisation CNAPS, des agents de sécurité qualifiés, peut-être déjà quelques clients. La question suivante arrive vite : comment trouver les prochains ? Dans la sécurité privée, beaucoup d'entreprises vivent du bouche-à-oreille et des appels d'offres. Ça fonctionne, mais ça rend dépendant de quelques contrats et ça laisse passer tous les clients qui cherchent un prestataire sur Google.</p>
        <p>J'ai créé les sites de plusieurs entreprises du secteur (STS Sécurité, Vigiprestance, Solution Sécurité) et d'un centre de formation (CFSSIS). Voici les leviers qui marchent pour trouver des clients et développer une société de sécurité, et pourquoi le site internet en est le socle. Vous venez d'obtenir votre autorisation ? Commencez plutôt par <?= lien_conseil('trouver-clients-apres-autorisation-cnaps', 'le plan des premiers mois après l\'autorisation CNAPS') ?>.</p>

        <div class="article-answer glass">
          <p class="article-answer-label">La réponse courte</p>
          <p>Combinez <strong>un site internet bien référencé</strong> sur vos prestations et vos villes, <strong>une fiche Google</strong> avec des avis, et votre <strong>réseau local</strong>. Le site est la pièce centrale : c'est lui qui vous fait trouver par les clients qui ne vous connaissent pas encore, et c'est lui que consultent tous les autres (prospects du réseau, acheteurs d'appels d'offres) avant de vous faire confiance.</p>
        </div>

        <h2>Qui sont vos clients, et comment cherchent-ils ?</h2>
        <p>Avant de choisir un canal, il faut savoir qui vous voulez toucher. Une entreprise de sécurité privée travaille généralement pour :</p>
        <ul>
          <li><strong>des syndics et gestionnaires de biens</strong> (résidences, parkings, rondes) ;</li>
          <li><strong>des entreprises</strong> (entrepôts, sites industriels, sièges, chantiers) ;</li>
          <li><strong>des commerces</strong> (agents de sécurité en magasin, prévention des vols) ;</li>
          <li><strong>des organisateurs d'événements</strong> (salons, concerts, mariages, manifestations sportives) ;</li>
          <li><strong>des collectivités</strong>, souvent par appel d'offres.</li>
        </ul>
        <p>Quand ils ont un besoin, la plupart tapent leur question dans Google : « société de sécurité Rouen », « agent de sécurité événementiel Évreux », « gardiennage chantier Eure », « maître-chien parking ». Même ceux qui ont eu votre nom par recommandation vont vérifier votre site avant d'appeler. Si vous n'apparaissez pas, ou si votre site ne rassure pas, ils appellent le suivant.</p>

        <h2>Les 6 leviers pour se faire connaître</h2>
        <div class="article-table-wrap">
          <table class="article-table">
            <thead>
              <tr><th>Levier</th><th>À quoi il sert</th><th>Point fort</th><th>Limite</th></tr>
            </thead>
            <tbody>
<?php foreach ($canaux as [$canal, $role, $fort, $limite]): ?>
              <tr><td><strong><?= htmlspecialchars($canal) ?></strong></td><td><?= htmlspecialchars($role) ?></td><td><?= htmlspecialchars($fort) ?></td><td><?= htmlspecialchars($limite) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p>Ces leviers se complètent, mais ils ont un point commun : tous finissent par envoyer le prospect sur votre site. Le partenaire qui vous recommande, l'acheteur qui lit votre dossier, le décideur qui voit votre publication LinkedIn : chacun va taper votre nom dans Google. Le site est l'endroit où se décide la confiance.</p>

        <figure class="article-figure">
          <img src="/images/conseils/securite-tous-les-chemins.webp" width="1400" height="720" loading="lazy" decoding="async" alt="Schéma : recherche Google, fiche Google, recommandation, appel d'offres, partenaires et LinkedIn mènent tous au site internet, puis à la demande de devis">
          <figcaption>Quel que soit le levier, le prospect passe par votre site avant de demander un devis.</figcaption>
        </figure>

        <h2>Pourquoi le site internet est le socle</h2>
        <h3>Il vous fait trouver par des clients qui ne vous connaissent pas</h3>
        <p>Le réseau et les recommandations vous apportent des clients qui ont déjà entendu parler de vous. Le référencement sur Google vous amène tous les autres : le gestionnaire d'entrepôt qui vient d'arriver dans la région, l'organisateur d'un salon qui cherche une équipe pour le mois prochain, le commerçant qui a subi des vols. C'est la seule façon de toucher ces clients sans démarchage.</p>

        <h3>Il travaille pendant que vous êtes sur le terrain</h3>
        <p>Vos journées et vos nuits se passent sur les missions, pas devant un ordinateur. Un site bien construit reçoit des demandes de devis à toute heure, avec les bonnes informations (type de site, dates, nombre d'agents), et vous les traitez quand vous le pouvez.</p>

        <h3>Il prouve que vous êtes en règle</h3>
        <p>Votre numéro d'autorisation CNAPS, vos prestations précises, votre zone d'intervention, vos références : un site professionnel rassure un donneur d'ordre en quelques secondes. Le détail de ce qu'il doit contenir est dans <a href="/conseils/site-internet-entreprise-securite-privee">ce que doit contenir le site d'une entreprise de sécurité</a>.</p>

        <h3>Il vous aide aussi à recruter</h3>
        <p>Trouver des agents de sécurité qualifiés est un défi permanent. Une page recrutement claire sur votre site attire des candidatures, et un site sérieux donne envie aux bons profils de vous rejoindre plutôt qu'un concurrent. Voir aussi <?= lien_conseil('recruter-agents-de-securite', 'comment recruter des agents de sécurité rapidement') ?>.</p>

        <h2>Le référencement (SEO) d'une entreprise de sécurité, concrètement</h2>
        <p>Avoir un site ne suffit pas : il faut qu'il apparaisse sur les bonnes recherches. Voici ce qui fonctionne pour une entreprise de sécurité privée.</p>
        <ol>
          <li><strong>Une page par prestation.</strong> « Gardiennage », « rondes et intervention », « sécurité événementielle », « agent SSIAP », « maître-chien » : chacune correspond à des recherches différentes. Une page dédiée, avec un vrai texte, a beaucoup plus de chances d'apparaître qu'une simple liste sur la page d'accueil.</li>
          <li><strong>Des pages pour vos villes et départements.</strong> Les clients cherchent avec le nom de leur ville. Une page « Société de sécurité à Rouen » ou « Gardiennage dans l'Eure », avec un contenu propre à chaque secteur (pas un copier-coller), vous positionne localement.</li>
          <li><strong>Une fiche Google reliée au site.</strong> Sur une recherche locale, Google affiche d'abord une carte avec trois entreprises. Votre fiche Google, complète et reliée à votre site, est votre ticket d'entrée. Les avis de vos clients comptent beaucoup dans ce classement.</li>
          <li><strong>Des textes écrits pour vos clients.</strong> Expliquez ce que vous faites, pour qui, avec quels agents et quelles qualifications. Google classe les pages qui répondent vraiment aux questions, pas celles qui répètent des mots-clés.</li>
          <li><strong>Un site rapide et lisible sur téléphone.</strong> Beaucoup de demandes de sécurité sont urgentes et faites depuis un mobile. Un site lent ou mal affiché sur téléphone perd ces visiteurs, et Google le sait.</li>
          <li><strong>Des liens depuis d'autres sites.</strong> Partenaires, fédérations professionnelles, annuaires sérieux, clubs d'entreprises locaux : chaque lien vers votre site renforce sa crédibilité aux yeux de Google.</li>
          <li><strong>Un suivi régulier.</strong> Google Search Console, un outil gratuit, montre sur quelles recherches vous apparaissez. On ajuste les pages en fonction, on ajoute une prestation ou une ville quand vous vous développez.</li>
        </ol>
        <p>Le référencement prend du temps : comptez généralement quelques semaines à quelques mois pour voir les premières positions, selon la concurrence dans votre zone. Aucun prestataire sérieux ne peut vous promettre la première place. En revanche, une fois en place, il vous apporte des demandes chaque mois, sans payer à chaque clic comme avec la publicité.</p>

        <h2>Refaire un site qui n'apporte rien</h2>
        <p>Beaucoup de sociétés de sécurité ont déjà un site, souvent une seule page créée au lancement. La refonte d'un site de société de sécurité ne veut pas forcément dire tout jeter : on garde le nom de domaine et ce qui fonctionne, on ajoute une page par prestation et par ville, les mentions CNAPS, un formulaire de devis adapté, et on redirige les anciennes adresses pour ne pas perdre ce que Google connaît déjà.</p>

        <h2>Et la publicité Google ?</h2>
        <p>Les annonces Google Ads donnent une visibilité immédiate, utile pour lancer une activité ou une nouvelle prestation. Mais chaque clic se paie, et la visibilité s'arrête le jour où vous arrêtez de payer. Elles complètent un site bien référencé, elles ne le remplacent pas. Et elles renvoient de toute façon vers votre site : s'il ne convainc pas, l'argent est perdu.</p>

        <h2>Un plan d'action sur 3 mois</h2>
        <ol>
          <li><strong>Mois 1 : les bases.</strong> Site professionnel avec une page par prestation, votre zone d'intervention et votre numéro CNAPS. Fiche Google complète et reliée au site. Demande d'avis à vos clients actuels.</li>
          <li><strong>Mois 2 : le local.</strong> Pages pour vos principales villes ou départements. Inscription dans quelques annuaires professionnels sérieux. Liens depuis vos partenaires.</li>
          <li><strong>Mois 3 : mesurer et ajuster.</strong> Search Console pour voir les recherches qui vous amènent des visites, ajustement des pages, ajout d'un article ou d'une prestation selon les demandes reçues.</li>
        </ol>

        <h2>Développer l'entreprise : décrocher des contrats plus gros</h2>
        <p>Une fois les premiers clients trouvés, le développement passe par des contrats plus réguliers et plus importants : sites multiples, appels d'offres, grands comptes. Ces donneurs d'ordre regardent votre organisation autant que votre prix : qui planifie les agents, comment les rondes sont tracées, comment l'incident est remonté au client.</p>
        <p>C'est pour ça que j'ai créé des outils gratuits pour les sociétés de sécurité, utilisables sans inscription :</p>
        <ul>
          <li>le <a href="/outils/planning-agent-securite">générateur de planning d'agents de sécurité</a> (2×12 h, 3×8 h, repos de 11 h vérifiés, export PDF et Excel), pour chiffrer un poste et montrer un planning type dans un mémoire technique ;</li>
          <li>le <a href="/outils/rapport-de-ronde">rapport de ronde</a> et la <a href="/outils/main-courante">main courante</a>, à remplir en ligne et télécharger en PDF, pour montrer au client des comptes rendus propres.</li>
        </ul>
        <p>Pour la méthode complète : <?= lien_conseil('repondre-appel-offre-gardiennage', 'répondre à un appel d\'offres de gardiennage') ?>.</p>

        <h2>Ce que je propose aux entreprises de sécurité</h2>
        <p>Je crée des sites pour les entreprises de sécurité privée et les centres de formation, en tenant compte des spécificités du secteur : mentions CNAPS, une page par prestation, pages locales, formulaire de devis adapté, page recrutement, fiche Google reliée. Les textes sont écrits pour être trouvés sur Google et pour rassurer vos clients. Je suis développeur web : je code moi-même les sites, et je peux aller plus loin avec un <a href="/sur-mesure">outil sur mesure</a> (planning, main courante numérique, espace client).</p>
        <p>Pour une entreprise de sécurité, comptez <strong><?= $vitrine ?> €/mois</strong> pour un Site Vitrine (jusqu'à 5 pages), <strong><?= $pro ?> €/mois</strong> pour un Site Pro (jusqu'à 10 pages, une page par prestation) ou <strong><?= $complet ?> €/mois</strong> pour un Site Complet (jusqu'à 15 pages, avec zones d'intervention et page recrutement). Engagement de 24 mois, tout compris : hébergement, nom de domaine, mises à jour et modifications. Après cette période, l'abonnement continue au même tarif sans engagement, ou le site vous est transféré. Le site peut aussi être acheté en une fois, <a href="/tarifs">voir les tarifs</a>. Vous pouvez voir <a href="/secteurs/securite-privee">les sites déjà réalisés dans la sécurité</a>.</p>

        <h2>Questions fréquentes</h2>
        <div class="faq-list article-faq">
          <div class="faq-item glass">
            <button class="faq-question"><span>J'ai déjà un site, mais il ne m'apporte aucun client. Que faire ?</span><span>+</span></button>
            <div class="faq-answer"><p>C'est fréquent : un site qui présente l'entreprise sur une seule page, sans prestation détaillée ni ville, apparaît rarement sur Google. Souvent, il suffit de le restructurer (une page par prestation, des pages locales, une fiche Google reliée) sans tout refaire. Je peux regarder votre site et vous dire ce qui bloque.</p></div>
          </div>
          <div class="faq-item glass">
            <button class="faq-question"><span>Les annuaires en ligne suffisent-ils ?</span><span>+</span></button>
            <div class="faq-answer"><p>Ils aident, surtout pour les liens vers votre site, mais vous y êtes listé à côté de tous vos concurrents. Votre site est le seul endroit où le client ne voit que vous.</p></div>
          </div>
          <div class="faq-item glass">
            <button class="faq-question"><span>Combien de temps avant d'avoir des demandes ?</span><span>+</span></button>
            <div class="faq-answer"><p>La fiche Google peut apporter des appels assez vite si elle est bien remplie et reçoit des avis. Le référencement du site prend généralement quelques semaines à quelques mois, selon la concurrence dans votre zone et le nombre de prestations et de villes visées.</p></div>
          </div>
        </div>

<?php article_signature('Sécurité privée'); ?>

        <div class="article-cta glass-strong">
          <h2>Faire connaître votre entreprise de sécurité</h2>
          <p>Décrivez votre activité et votre zone : je vous réponds sous 24 h avec une proposition de site pensé pour le référencement.</p>
          <div class="hero-buttons">
            <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
            <a href="/secteurs/securite-privee" class="btn btn-secondary">Voir l'offre sécurité privée</a>
          </div>
        </div>

        <p class="article-related">À lire aussi : <a href="/conseils/site-internet-entreprise-securite-privee">Que mettre sur le site d'une entreprise de sécurité : la checklist</a> · <a href="/secteurs/societe-gardiennage">Site internet pour société de gardiennage</a> · <a href="/outils/">Outils gratuits pour la sécurité privée</a></p>
      </div>
    </div>
  </article>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
