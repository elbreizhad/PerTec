<?php
require_once dirname(__DIR__) . '/config/site.php';

$slug = 'prix-site-internet-artisan';
require_once dirname(__DIR__) . '/includes/conseils.php';
$article = conseil($slug);

// Prix Pertec lus depuis la grille tarifaire (source unique)
$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$engagement = $tarifs['formule']['engagement']; // 24 mois
$maintenance = $tarifs['maintenance']['mensuel'];
$vitrine = $formules['vitrine']['mensuel'];
$pro = $formules['pro']['mensuel'];
$complet = $formules['complet']['mensuel'];
$ecommerce = $formules['ecommerce']['mensuel'];
// Coût total sur 3 ans en location : 24 mois d'engagement puis 12 mois au même tarif
$achat = $formules['vitrine']['achat'];
$euros = fn(int $n) => number_format($n, 0, ',', ' ');
$total3ans = fn(int $mensuel) => number_format($mensuel * 36, 0, ',', ' ');

// Titre et description pour Google : reprennent les deux formulations réellement cherchées
// (« prix site internet artisan », « combien coûte… », « … pas cher ») et donnent
// les ordres de grandeur de « La réponse courte » pour que l'extrait réponde déjà à la question.
$pageTitle = 'Prix site internet artisan 2026 : pas cher, pro ou agence';
$pageDescription = 'Combien coûte un site internet d\'artisan ? De 15 €/mois à faire soi-même à 8 000 € en agence. Prix par métier, solutions pas chères et coût sur 3 ans.';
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
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <article class="article">
    <header class="page-header article-header">
      <div class="container">
        <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <a href="/conseils/">Conseils</a> › <span><?= htmlspecialchars($article['categorie']) ?></span></nav>
        <h1 data-animate>Combien coûte un site internet <span class="gradient-text">pour un artisan</span> en 2026 ?</h1>
        <p class="article-meta" data-animate>Par <a href="/a-propos">Fabien Perrin</a>, créateur de sites à Évreux · <time datetime="<?= $article['date'] ?>"><?= date_longue_fr($article['date']) ?></time> · 7 min de lecture</p>
      </div>
    </header>

    <div class="container">
      <div class="article-prose">

        <figure class="article-figure">
          <img src="/images/conseils/prix-site-artisan.webp" width="800" height="534" decoding="async" alt="Artisan électricien au travail sur un tableau électrique">
          <figcaption>Pour un artisan, le bon site est celui qui rapporte des demandes de devis, pas forcément le moins cher.</figcaption>
        </figure>

        <div class="article-answer glass">
          <p class="article-answer-label">La réponse courte</p>
          <p>Pour un site vitrine d'artisan fait par un professionnel, comptez généralement <strong>entre 50 € et 150 € par mois</strong> tout compris (hébergement, domaine, maintenance), avec un engagement de 12 à 24 mois. Les créateurs de sites (Wix, Jimdo) sont moins chers mais vous faites tout vous-même. Les agences facturent 2 500 € à 8 000 € à la création.</p>
          <p>Le bon chiffre à regarder n'est pas le prix mensuel, mais <strong>le coût total sur 3 ans</strong>, et ce que le site vous rapporte en demandes de devis.</p>
        </div>

        <h2>Les 4 façons d'avoir un site, et leur vrai coût</h2>
        <p>Les montants ci-dessous sont des ordres de grandeur couramment pratiqués en France. Chaque prestataire a ses tarifs, mais ces fourchettes permettent de savoir si un devis est dans la norme.</p>

        <div class="article-table-wrap">
          <table class="article-table article-table-prix">
            <thead>
              <tr><th>Solution</th><th>À la création</th><th>Mensuel</th><th>Sur 3 ans (environ)</th><th>Qui fait le travail ?</th></tr>
            </thead>
            <tbody>
              <tr><td><strong>Créateur de site</strong> (Wix, Jimdo, Squarespace…)</td><td>0 €</td><td>15 à 35 €/mois</td><td>550 à 1 300 €</td><td>Vous : textes, photos, mise en page, référencement</td></tr>
              <tr><td><strong>Indépendant avec abonnement</strong> (comme Pertec)</td><td>0 €</td><td><?= $vitrine ?> à <?= $complet ?> €/mois sur 24 mois</td><td><?= $total3ans($vitrine) ?> à <?= $total3ans($complet) ?> €</td><td>Un professionnel, site transférable à vous en fin d'engagement</td></tr>
              <tr><td><strong>Indépendant achat direct</strong></td><td>500 à 2 500 €</td><td>0 à 50 €/mois</td><td>800 à 4 000 €</td><td>Un professionnel, vous êtes propriétaire dès le départ</td></tr>
              <tr><td><strong>Agence web</strong></td><td>2 500 à 8 000 € et plus</td><td>50 à 150 €/mois</td><td>4 000 à 13 000 €</td><td>Une équipe, plus de process</td></tr>
            </tbody>
          </table>
        </div>

        <figure class="article-figure">
          <img src="/images/conseils/prix-site-cout-3-ans.webp" width="1400" height="610" loading="lazy" decoding="async" alt="Graphique du coût d'un site vitrine sur 3 ans : créateur de site 550 à 1 300 €, indépendant 800 à 4 000 €, location 3 000 à 7 000 €, agence 4 000 à 13 000 €">
          <figcaption>Sur 3 ans, les locations longues proposées par démarchage (36 à 48 mois) coûtent souvent le plus cher, surtout quand le site ne vous revient jamais : comparez toujours le coût total et ce que vous récupérez à la fin.</figcaption>
        </figure>

        <h3>Le créateur de site : pas cher, mais pas gratuit</h3>
        <p>Les outils comme Wix ou Jimdo sont faciles à prendre en main et conviennent si vous aimez faire les choses vous-même. Le coût caché, c'est votre temps : rédiger les textes, choisir les photos, régler le référencement et tout mettre à jour prend souvent plusieurs dizaines d'heures, le soir après les chantiers. Et un site fait rapidement ressort rarement bien sur Google face à des concurrents mieux préparés. Même question avec les sites générés par l'IA : <a href="/conseils/site-internet-ia-ou-professionnel">faire son site avec l'IA ou passer par un pro ?</a></p>

        <h3>L'abonnement avec engagement : comparer les conditions</h3>
        <p>De plus en plus d'indépendants (dont Pertec) proposent un site sans frais de création, contre un abonnement mensuel avec engagement. L'avantage : un investissement initial nul et un coût prévisible. Mais attention aux conditions ! Certains démarcheurs proposent des engagements de 3 ou 4 ans avec résiliation coûteuse, et vous ne récupérez jamais le site. Avant de signer, posez trois questions : quelle est la durée d'engagement, à qui appartient le nom de domaine, et que récupérez-vous si vous arrêtez ? Chez Pertec, l'engagement est de 24 mois et le site vous est transféré à la fin si vous le souhaitez.</p>

        <h3>L'indépendant : le bon compromis pour la plupart des artisans</h3>
        <p>Un indépendant crée le site pour vous, avec un prix fixé à l'avance, et reste votre contact pour les modifications. C'est généralement la formule la plus équilibrée pour un artisan : un vrai site professionnel, sans les frais de structure d'une agence. Vérifiez simplement que le nom de domaine sera bien à votre nom et que les frais mensuels sont clairs.</p>

        <h3>L'agence : utile pour les projets plus lourds</h3>
        <p>Une agence se justifie pour un site avec beaucoup de pages, une boutique en ligne importante, ou une entreprise avec plusieurs services et un vrai budget marketing. Pour un artisan qui veut être trouvé dans sa ville et recevoir des demandes de devis, c'est souvent plus que nécessaire.</p>

        <h2 id="pas-cher">Site internet artisan pas cher : que peut-on avoir ?</h2>
        <p>Un petit budget ne veut pas dire renoncer à être en ligne. Voici les options, de la moins chère à la plus complète, avec ce qu'il faut accepter en échange :</p>
        <ul>
          <li><strong>La fiche Google seule : gratuite.</strong> Avec vos horaires, vos photos de chantiers et vos avis, elle suffit pour apparaître sur la carte. C'est la première chose à faire, même si vous prenez un site ensuite. Sa limite : peu de place pour détailler vos prestations.</li>
          <li><strong>Le site à faire soi-même : 15 à 35 €/mois.</strong> Le moins cher si vous avez du temps et que l'informatique ne vous rebute pas. Vous écrivez les textes et vous réglez tout.</li>
          <li><strong>Le site en location chez un indépendant : dès <?= $vitrine ?> €/mois chez Pertec.</strong> Rien à avancer, je crée le site et je m'en occupe ; vous fournissez les textes et je les relis. En échange, vous vous engagez sur <?= $engagement ?> mois, soit <?= $euros($vitrine * $engagement) ?> € au minimum.</li>
          <li><strong>Le même site à l'achat : <?= $euros($achat) ?> € chez Pertec</strong>, plus <?= $maintenance ?> €/mois de maintenance. Il faut avancer la somme, mais sur 3 ans vous payez <?= $euros($achat + 36 * $maintenance) ?> € au lieu de <?= $total3ans($vitrine) ?> € en location. Les modifications sont alors facturées à part.</li>
        </ul>
        <p><strong>Où économiser sans risque ?</strong> Commencez avec peu de pages, prenez vos photos vous-même et écrivez un premier jet des textes. <strong>Où ne pas rogner ?</strong> Sur le nom de domaine à votre nom, l'affichage sur téléphone et les textes qui disent ce que vous faites et dans quelles communes.</p>

        <h2>Prix d'un site internet selon votre métier</h2>
        <p>Le métier change surtout ce que le site doit faire, donc le nombre de pages et les options utiles. Voici ce qui convient le plus souvent, avec mes tarifs :</p>
        <div class="article-table-wrap">
          <table class="article-table">
            <thead>
              <tr><th>Métier</th><th>Ce qui compte sur le site</th><th>Formule adaptée</th></tr>
            </thead>
            <tbody>
              <tr><td><strong>Plombier, chauffagiste</strong></td><td>Dépannage, zone d'intervention, numéro cliquable, demande de devis</td><td>Site Vitrine (<?= $vitrine ?> €/mois), ou Site Pro (<?= $pro ?> €/mois) pour une page par service</td></tr>
              <tr><td><strong>Électricien</strong></td><td>Services (rénovation, mise aux normes, dépannage), qualifications</td><td>Site Vitrine (<?= $vitrine ?> €/mois)</td></tr>
              <tr><td><strong>Menuisier, maçon, couvreur</strong></td><td>Photos de réalisations, types de travaux, zone</td><td>Site Vitrine (<?= $vitrine ?> €/mois) avec galerie de chantiers</td></tr>
              <tr><td><strong>Coiffeur, esthéticienne</strong></td><td>Prestations et tarifs, prise de rendez-vous en ligne</td><td>Site Complet (<?= $complet ?> €/mois) avec réservation en ligne</td></tr>
              <tr><td><strong>Artisan multi-services ou multi-sites</strong></td><td>Une page par service ou par ville pour être trouvé partout</td><td>Site Complet (<?= $complet ?> €/mois) jusqu'à 15 pages, avec pages villes</td></tr>
            </tbody>
          </table>
        </div>
        <p>Ces tarifs incluent l'hébergement, le nom de domaine, les mises à jour de sécurité et vos modifications pendant la durée de l'engagement (24 mois). Après cette période, l'abonnement continue au même tarif sans engagement, ou le site vous est transféré. Vous pouvez aussi acheter votre site en une fois : voir <a href="/tarifs">les tarifs à l'achat</a>.</p>

        <h3>Prix d'un site internet de plombier ou chauffagiste</h3>
        <p>Vos clients cherchent souvent dans l'urgence : « fuite d'eau », « chaudière en panne », « plombier » suivi du nom de leur ville. Le site doit afficher le numéro en grand, cliquable sur téléphone, dire clairement dans quelles communes vous intervenez et séparer dépannage et installation (chauffe-eau, salle de bains, pompe à chaleur). Un site vitrine de 6 pages suffit dans la plupart des cas : <strong><?= $vitrine ?> €/mois</strong>. Si vous êtes RGE, une page dédiée aux aides à la rénovation attire des demandes à plus forte valeur.</p>

        <h3>Prix d'un site internet d'électricien</h3>
        <p>Un électricien a intérêt à présenter chaque type d'intervention sur sa propre page : rénovation électrique, mise aux normes, dépannage, borne de recharge, domotique. Chacune correspond à une recherche différente sur Google. Ajoutez vos qualifications et quelques chantiers en photo. Comptez un site vitrine à <strong><?= $vitrine ?> €/mois</strong>, le site pro à <strong><?= $pro ?> €/mois</strong> pour une page par service, ou le site complet à <strong><?= $complet ?> €/mois</strong> pour ajouter une page par ville.</p>

        <h3>Prix d'un site internet de menuisier, ébéniste ou charpentier</h3>
        <p>Pour un menuisier, ce sont les photos qui vendent : cuisines, escaliers, dressings, fenêtres, agencements sur mesure. Le site doit surtout mettre en valeur une galerie de réalisations bien classée et permettre de demander un devis avec une photo ou des dimensions. Un site vitrine avec galerie (<strong><?= $vitrine ?> €/mois</strong>) convient pour démarrer ; le site pro (<strong><?= $pro ?> €/mois</strong>) permet une page par spécialité.</p>

        <h3>Prix d'un site internet de carreleur, maçon ou peintre</h3>
        <p>Ces métiers se choisissent sur la qualité des finitions : des photos avant et après, le type de chantiers acceptés (neuf, rénovation, extérieur), la zone et les délais. Les clients comparent souvent deux ou trois artisans avant d'appeler : un site clair avec des exemples récents fait la différence. Un site vitrine à <strong><?= $vitrine ?> €/mois</strong> couvre l'essentiel.</p>

        <h3>Prix d'un site internet de couvreur</h3>
        <p>La toiture est un achat de confiance, souvent déclenché par une urgence (fuite, tempête) ou un projet de rénovation. Mettez en avant le dépannage, l'entretien et le démoussage, la rénovation complète, vos assurances et garanties, et des photos de toits terminés. Là aussi, le site vitrine (<strong><?= $vitrine ?> €/mois</strong>) suffit le plus souvent ; pour une page par prestation, comptez le site pro (<strong><?= $pro ?> €/mois</strong>).</p>

        <h2>Ce qui fait varier le prix</h2>
        <p>Deux sites « vitrine » peuvent avoir des prix très différents. Voici ce qui pèse vraiment :</p>
        <ul>
          <li><strong>Le nombre de pages.</strong> Une page unique bien faite suffit pour démarrer. Un site avec une page par service ou par ville vous rend plus visible sur Google, mais demande plus de travail.</li>
          <li><strong>La rédaction des textes.</strong> Si vous fournissez vos textes, le prix baisse. Si le prestataire les écrit pour vous, comptez quelques centaines d'euros de plus, et c'est souvent ce qui fait la différence sur Google.</li>
          <li><strong>Les fonctionnalités.</strong> Formulaire de demande de devis détaillé, prise de rendez-vous en ligne, galerie de chantiers, avis clients : chaque ajout a un coût.</li>
          <li><strong>Le logo et les photos.</strong> Si vous partez de zéro, il faudra peut-être créer un logo simple et prévoir de bonnes photos de vos réalisations.</li>
          <li><strong>Le référencement local.</strong> Être trouvé sur « plombier + votre ville » demande des pages bien construites et une fiche Google reliée au site.</li>
          <li><strong>Le délai.</strong> Un site en ligne en 10 jours au lieu de 3 à 4 semaines coûte généralement plus cher.</li>
        </ul>

        <h2>Les coûts qu'on oublie</h2>
        <p>Le prix de création n'est qu'une partie de l'addition. Pensez à demander ce qui est inclus pour :</p>
        <ul>
          <li><strong>Le nom de domaine</strong> (votre-entreprise.fr) : environ 10 à 20 € par an.</li>
          <li><strong>L'hébergement</strong> : de quelques euros à une vingtaine d'euros par mois selon la qualité.</li>
          <li><strong>La maintenance et la sécurité</strong> : mises à jour, sauvegardes, certificat SSL (le cadenas dans le navigateur).</li>
          <li><strong>Les modifications</strong> : changer un horaire, ajouter une photo, mettre à jour un tarif. Certains prestataires les facturent à l'unité.</li>
          <li><strong>Votre temps</strong>, surtout si vous faites le site vous-même.</li>
        </ul>

        <h2>Les 4 pièges à éviter</h2>
        <ol>
          <li><strong>Le nom de domaine qui n'est pas à votre nom.</strong> Si vous changez de prestataire, vous risquez de perdre l'adresse de votre site et tout son historique sur Google.</li>
          <li><strong>L'engagement long sans porte de sortie.</strong> Lisez les conditions de résiliation avant de signer.</li>
          <li><strong>Le site joli mais invisible.</strong> Un beau site que personne ne trouve sur Google ne rapporte rien. Demandez comment le site sera référencé sur votre ville et votre métier.</li>
          <li><strong>Le prix « à partir de » qui grimpe.</strong> Demandez un devis détaillé avec ce qui est inclus et ce qui ne l'est pas.</li>
        </ol>

        <h2>Combien investir pour que ce soit rentable ?</h2>
        <p>Prenez votre panier moyen : le montant d'un chantier ou d'une intervention type. Si votre site vous apporte un ou deux clients de plus par an, combien cela représente-t-il ? Pour beaucoup d'artisans, un seul chantier couvre le coût du site sur plusieurs années. C'est ce calcul qui compte, plus que le prix affiché.</p>

        <h2>Et chez Pertec, combien ça coûte ?</h2>
        <p>Mes prix sont affichés et identiques pour tous les clients. Formule abonnement sur 24 mois, tout compris :</p>
        <div class="article-prices">
          <div class="article-price glass"><span><?= htmlspecialchars($formules['vitrine']['label']) ?></span><strong><?= $vitrine ?> €/mois</strong><small>jusqu'à 6 pages · soit <?= $total3ans($vitrine) ?> € sur 3 ans</small></div>
          <div class="article-price glass"><span><?= htmlspecialchars($formules['pro']['label']) ?></span><strong><?= $pro ?> €/mois</strong><small>jusqu'à 10 pages · soit <?= $total3ans($pro) ?> € sur 3 ans</small></div>
          <div class="article-price glass"><span><?= htmlspecialchars($formules['complet']['label']) ?></span><strong><?= $complet ?> €/mois</strong><small>jusqu'à 15 pages + pages villes · soit <?= $total3ans($complet) ?> € sur 3 ans</small></div>
          <div class="article-price glass"><span><?= htmlspecialchars($formules['ecommerce']['label']) ?></span><strong><?= $ecommerce ?> €/mois</strong><small>boutique en ligne · soit <?= $total3ans($ecommerce) ?> € sur 3 ans</small></div>
        </div>
        <p>L'abonnement inclut l'hébergement, le nom de domaine, les mises à jour, les sauvegardes et vos modifications faites sous 48 h. Après les 24 mois, l'abonnement continue au même tarif sans engagement, ou le site vous est transféré. Le site peut aussi être acheté en une fois, à partir de <strong><?= number_format($formules['vitrine']['achat'], 0, ',', ' ') ?> €</strong> plus une maintenance dès <?= $maintenance ?> €/mois. Pour votre cas précis, le <a href="/devis-detaille">devis détaillé</a> fait le calcul en location et à l'achat et vous l'envoie par e-mail.</p>
        <p>Pour comparer les formules, voyez <a href="/tarifs">la page Tarifs</a> ; pour un prix précis, décrivez-moi votre projet et je vous réponds sous 24 h, ou <a href="/devis">faites votre devis en ligne en 2 minutes</a>.</p>

        <h2>Questions fréquentes</h2>
        <div class="faq-list article-faq">
          <div class="faq-item glass">
            <button class="faq-question"><span>Quel est le site internet le moins cher pour un artisan ?</span><span>+</span></button>
            <div class="faq-answer"><p>Pour commencer, une fiche Google bien remplie est gratuite. Ensuite, un créateur de site coûte environ 15 à 35 € par mois, si vous le faites vous-même. Pour un site fait par un professionnel sans rien avancer, la formule la moins chère chez Pertec est à <?= $vitrine ?> € par mois, avec un engagement de <?= $engagement ?> mois.</p></div>
          </div>
          <div class="faq-item glass">
            <button class="faq-question"><span>Un site à moins de 300 € est-il une bonne affaire ?</span><span>+</span></button>
            <div class="faq-answer"><p>Ça dépend de ce qui est inclus. À ce prix, il s'agit souvent d'un modèle peu personnalisé, sans rédaction ni travail de référencement. Ça peut suffire pour exister en ligne, mais rarement pour recevoir des demandes de devis.</p></div>
          </div>
          <div class="faq-item glass">
            <button class="faq-question"><span>Peut-on payer un site en plusieurs fois ?</span><span>+</span></button>
            <div class="faq-answer"><p>Beaucoup d'indépendants acceptent un acompte à la commande puis le solde à la mise en ligne, voire un paiement en plusieurs fois. Demandez-le simplement au moment du devis.</p></div>
          </div>
          <div class="faq-item glass">
            <button class="faq-question"><span>Un site internet est-il une dépense déductible ?</span><span>+</span></button>
            <div class="faq-answer"><p>Pour une entreprise, la création d'un site est une dépense professionnelle. Son traitement exact (charge ou immobilisation) dépend de votre régime et du montant : votre comptable vous dira comment l'enregistrer.</p></div>
          </div>
        </div>

        <div class="article-cta glass-strong">
          <h2>Combien coûterait votre site ?</h2>
          <p>Quatre formules tout compris, à partir de <?= $vitrine ?> €/mois, en location ou à l'achat. Décrivez votre projet : devis gratuit et immédiat en ligne.</p>
          <div class="hero-buttons">
            <a href="/devis" class="btn btn-primary">Mon devis en 2 minutes</a>
            <a href="/tarifs" class="btn btn-secondary">Voir les formules</a>
          </div>
        </div>

        <p class="article-related">À lire aussi : <a href="/secteurs/artisan">Site internet pour artisans</a> · <a href="/realisations">Exemples de sites réalisés</a></p>
      </div>
    </div>
  </article>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
