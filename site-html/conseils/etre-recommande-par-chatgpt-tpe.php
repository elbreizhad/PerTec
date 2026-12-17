<?php
require_once dirname(__DIR__) . '/includes/article.php';

$article = article_debut(
    'etre-recommande-par-chatgpt-tpe',
    'Être recommandé par ChatGPT et Google quand on est une TPE | Pertec',
    'Être recommandé par ChatGPT <span class="gradient-text">quand on est une TPE</span>',
    7
);
?>

        <p>« Quel plombier à Évreux pour une fuite urgente ? », « une bonne société de gardiennage près de Rouen ? » : de plus en plus de gens posent ce genre de question à ChatGPT, ou lisent directement le résumé que Google affiche au-dessus des résultats. La question devient : comment faire partie des entreprises citées ?</p>
        <p>Soyons honnêtes : personne ne contrôle ce que répond une IA, et méfiez-vous de quiconque vous promet d'être « premier sur ChatGPT ». Mais on sait sur quoi ces outils s'appuient : ce qu'ils trouvent sur internet. Et ça, vous pouvez le travailler.</p>

        <div class="article-answer glass">
          <p class="article-answer-label">L'essentiel</p>
          <p>Les IA reprennent ce qu'elles trouvent sur vous : <strong>votre site</strong>, <strong>votre fiche Google</strong>, <strong>vos avis</strong> et <strong>ce que les autres disent de vous</strong>. Plus ces informations sont claires, précises et cohérentes, plus elles ont de chances d'être reprises.</p>
        </div>

        <h2>1. Une fiche Google complète et des avis</h2>
        <p>Pour une recherche locale, la fiche Google Business Profile reste la base : catégories exactes, zone d'intervention, horaires, photos, description, et surtout des avis récents avec vos réponses. Le résumé de Google s'appuie sur ses propres données, et les autres assistants consultent eux aussi les avis et annuaires visibles sur le web. Voir aussi <?= lien_conseil('obtenir-avis-google', 'comment obtenir des avis Google') ?>.</p>

        <h2>2. Un site qui répond aux questions</h2>
        <p>Une IA cherche des réponses précises. Un site qui dit seulement « qualité et professionnalisme » ne lui apprend rien. Un site qui dit clairement ce que vous faites, où, pour qui, en combien de temps et à partir de quel prix lui donne de quoi vous recommander.</p>
        <ul>
          <li><strong>Une page par prestation</strong>, avec des mots simples et des exemples concrets.</li>
          <li><strong>Votre zone écrite en toutes lettres</strong> : les villes que vous couvrez, avec une page par ville importante.</li>
          <li><strong>Une FAQ</strong> avec les vraies questions de vos clients, et des réponses directes.</li>
          <li><strong>Des faits vérifiables</strong> : années d'expérience, certifications, réalisations avec photos, prix « à partir de ».</li>
        </ul>

        <h2>3. Les mêmes informations partout</h2>
        <p>Même nom d'entreprise, même adresse, même téléphone, mêmes services : sur votre site, votre fiche Google, les annuaires (Pages Jaunes, annuaires de votre métier), vos réseaux sociaux. Des informations contradictoires sèment le doute, chez un client comme chez une IA.</p>

        <h2>4. Laisser les robots lire votre site</h2>
        <p>Certains sites bloquent sans le savoir les robots des moteurs de recherche et des IA (fichier robots.txt, protections trop strictes). Vérifiez que votre site est lisible : un site rapide, avec du vrai texte plutôt que des images de texte, est plus simple à comprendre pour tout le monde. Certains sites ajoutent aussi un fichier llms.txt qui résume l'entreprise pour les IA : c'est encore expérimental et rien ne garantit qu'il soit utilisé, mais il ne coûte presque rien.</p>

        <h2>5. Être cité ailleurs</h2>
        <p>Un article dans la presse locale, une mention sur le site d'un partenaire, d'une fédération professionnelle, d'une association que vous soutenez, d'un client satisfait : chaque citation sur un autre site renforce votre crédibilité, auprès de Google comme des IA.</p>

        <h2>6. Testez vous-même</h2>
        <p>Posez à ChatGPT et à Google les questions que poseraient vos clients (« meilleur électricien à Vernon », « qui fait des sites pour les sociétés de sécurité ? »). Notez qui est cité et quelles informations ressortent sur vous. Si une information est fausse ou absente, cherchez d'où elle vient et corrigez la source : votre site, votre fiche, un annuaire.</p>

        <h2>Ce qui ne marche pas</h2>
        <ul>
          <li><strong>Les promesses de « référencement ChatGPT garanti »</strong> : personne ne peut garantir ce que répond une IA.</li>
          <li><strong>Les faux avis</strong> : interdits, repérés, et dangereux pour votre fiche.</li>
          <li><strong>Les pages bourrées de mots-clés</strong> ou générées en masse : elles n'apportent rien, ni aux visiteurs ni aux moteurs.</li>
        </ul>

        <h2>Et le trafic venu des IA ?</h2>
        <p>Pour la plupart des petites entreprises, les visites qui viennent de ChatGPT ou d'autres assistants restent encore peu nombreuses par rapport à Google, mais elles augmentent. Bonne nouvelle : tout ce qui précède sert aussi votre référencement Google classique. Vous ne travaillez pas pour une mode, vous rendez simplement votre entreprise plus facile à comprendre et à recommander.</p>

        <h2>Questions fréquentes</h2>
<?php article_faq([
    ['Peut-on payer pour apparaître dans les réponses de ChatGPT ?', 'Non, pas dans les réponses classiques. Les entreprises citées le sont parce que l\'outil a trouvé des informations sur elles. Méfiez-vous des offres qui promettent le contraire.'],
    ['Mon site est ancien, est-ce un problème ?', 'Pas forcément, s\'il est clair, à jour et lisible sur téléphone. Le plus fréquent, c\'est un site qui ne dit pas assez précisément ce que fait l\'entreprise et où elle intervient : c\'est ce qu\'il faut corriger en premier.'],
    ['Combien de temps avant de voir un effet ?', 'Comme pour Google, comptez plusieurs semaines à plusieurs mois : le temps que les informations soient trouvées, comprises et reprises. La fiche Google et les avis sont souvent ce qui bouge le plus vite.'],
]); ?>

<?php
article_fin(
    'Un site clair pour Google, pour ses résumés et pour les IA',
    'Je crée des sites qui disent précisément ce que vous faites et où vous intervenez, reliés à votre fiche Google. Composez votre devis en ligne : le prix s\'affiche tout de suite.',
    [['/conseils/referencement-local-eure-normandie', 'Référencement local : apparaître sur Google'], ['/conseils/site-internet-ia-ou-professionnel', 'Faire son site avec l\'IA ou passer par un pro ?']]
);
