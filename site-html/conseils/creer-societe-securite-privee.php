<?php
require_once dirname(__DIR__) . '/includes/article.php';

$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$vitrine = $tarifs['formule']['options']['vitrine']['mensuel'];

$article = article_debut(
    'creer-societe-securite-privee',
    'Créer une société de sécurité privée : étapes et CNAPS | Pertec',
    'Créer une société de sécurité privée : <span class="gradient-text">les étapes et l\'autorisation CNAPS</span>',
    9
);
?>

        <p>Ouvrir une société de sécurité privée ne se fait pas comme ouvrir une entreprise de services ordinaire. L'activité est réglementée par le livre VI du Code de la sécurité intérieure, contrôlée par le CNAPS (Conseil national des activités privées de sécurité), et rien ne peut commencer tant que trois autorisations ne sont pas obtenues : celle du dirigeant, celle de l'entreprise, et celle de chaque agent.</p>
        <p>Je crée des sites pour des sociétés de sécurité, souvent au moment de leur lancement. Voici les étapes dans l'ordre, avec les références des textes. Ce guide donne les grandes lignes : pour votre dossier, référez-vous toujours au site du CNAPS et, si besoin, à un expert-comptable ou un avocat.</p>

        <div class="article-answer glass">
          <p class="article-answer-label">Les étapes en bref</p>
          <ol>
            <li>Choisir son activité (surveillance et gardiennage, protection des personnes…).</li>
            <li>Obtenir l'<strong>agrément du dirigeant</strong> auprès du CNAPS.</li>
            <li>Créer la société (statuts, dénomination, immatriculation).</li>
            <li>Souscrire une <strong>assurance responsabilité civile professionnelle</strong>.</li>
            <li>Obtenir l'<strong>autorisation d'exercice</strong> de l'entreprise auprès du CNAPS.</li>
            <li>Recruter des agents titulaires d'une <strong>carte professionnelle</strong> valide.</li>
            <li>Se rendre visible et trouver ses premiers clients.</li>
          </ol>
        </div>

        <h2>1. Choisir son activité</h2>
        <p>L'article L. 611-1 du Code de la sécurité intérieure liste les activités privées de sécurité : surveillance humaine et gardiennage (dont la surveillance par systèmes électroniques), transport de fonds, protection physique des personnes, protection des navires. La plupart des créations concernent la surveillance et le gardiennage : agents de prévention, rondes, sécurité incendie, sécurité événementielle, agents cynophiles.</p>
        <p>Point important : ces activités sont exclusives. L'article L. 612-2 interdit à une entreprise de surveillance et gardiennage de proposer d'autres prestations de services non liées à la surveillance ou au gardiennage. Pas question, par exemple, d'ajouter du nettoyage ou de l'accueil sans lien avec la sécurité dans la même société. Pensez-y au moment de rédiger l'objet social.</p>

        <h2>2. L'agrément du dirigeant</h2>
        <p>L'article L. 612-6 est clair : nul ne peut exercer à titre individuel, ni diriger, gérer ou être l'associé d'une société exerçant une activité de sécurité privée s'il n'est titulaire d'un agrément délivré par le CNAPS. Les conditions sont fixées par l'article L. 612-7 :</p>
        <ul>
          <li>nationalité française ou d'un État de l'Union européenne ou de l'Espace économique européen ;</li>
          <li>absence de condamnation inscrite au bulletin n° 2 du casier judiciaire ;</li>
          <li>absence de faillite personnelle ou d'interdiction de gérer ;</li>
          <li>ne pas exercer une activité incompatible, ni l'activité d'agent de recherches privées ;</li>
          <li>justifier d'une <strong>aptitude professionnelle</strong>, dans des conditions définies par décret ;</li>
          <li>une enquête administrative sur le comportement du demandeur.</li>
        </ul>
        <p>L'aptitude professionnelle du dirigeant se justifie par des titres ou certifications de dirigeant d'entreprise de sécurité reconnus. La liste à jour est publiée par le CNAPS : vérifiez-la avant de choisir une formation. Si vous comptez aussi travailler sur le terrain, il vous faudra en plus votre propre carte professionnelle d'agent.</p>

        <h2>3. Créer la société</h2>
        <p>Les formes les plus courantes sont la SARL (ou EURL) et la SAS (ou SASU). Le choix dépend de votre situation personnelle, de votre statut social et de vos projets d'associés : un expert-comptable vous aidera à trancher. Trois points propres au secteur :</p>
        <ul>
          <li><strong>la dénomination</strong> doit faire ressortir qu'il s'agit d'une personne de droit privé et éviter toute confusion avec un service public, notamment un service de police (article L. 612-3) : évitez les noms qui évoquent la police, la gendarmerie ou une administration ;</li>
          <li><strong>l'objet social</strong> doit respecter l'exclusivité de l'activité (voir plus haut) ;</li>
          <li><strong>les dirigeants et associés</strong> sont concernés par l'agrément : anticipez avant d'ouvrir le capital.</li>
        </ul>
        <p>Vérifiez aussi la disponibilité du nom de domaine en même temps que le nom de la société : c'est le moment le plus simple pour réserver une adresse cohérente.</p>

        <h2>4. L'assurance responsabilité civile professionnelle</h2>
        <p>L'article L. 612-5 impose aux entreprises de sécurité privée de justifier d'une assurance couvrant leur responsabilité professionnelle avant de commencer leur activité. Faites-vous établir plusieurs devis auprès d'assureurs qui connaissent le secteur : les garanties et les exclusions varient beaucoup selon les prestations (événementiel, cynophile, sécurité incendie).</p>

        <h2>5. L'autorisation d'exercice de l'entreprise</h2>
        <p>Une fois la société créée, elle doit obtenir une autorisation d'exercice auprès du CNAPS (article L. 612-9). Cette autorisation est <strong>distincte pour l'établissement principal et pour chaque établissement secondaire</strong> : si vous ouvrez une deuxième agence, il faudra une nouvelle autorisation, et un dirigeant agréé à sa tête.</p>
        <p>Le numéro d'autorisation doit ensuite figurer sur tous vos documents : devis, contrats, plaquettes, site internet, annonces, avec la mention de l'article L. 612-14. Tout est détaillé dans <?= lien_conseil('mentions-obligatoires-site-societe-securite', 'les mentions obligatoires du site d\'une société de sécurité') ?>.</p>
        <p>Les pièces à fournir, les délais d'instruction et la durée de validité sont précisés par le CNAPS : consultez son site pour la version en vigueur avant de déposer votre dossier.</p>

        <h2>6. Recruter des agents titulaires d'une carte professionnelle</h2>
        <p>Chaque agent que vous affectez à une mission doit détenir une carte professionnelle délivrée par le CNAPS, en cours de validité et correspondant à l'activité (articles L. 612-20 et suivants). Vous devez aussi déclarer vos salariés dans le téléservice du CNAPS et vérifier régulièrement la validité de leurs titres (article R. 631-15). Le recrutement est souvent le premier frein au développement : voir <?= lien_conseil('recruter-agents-de-securite', 'comment recruter des agents de sécurité rapidement') ?>.</p>
        <p>Pensez aussi à la convention collective des entreprises de prévention et de sécurité, qui encadre les salaires, les primes et l'organisation du temps de travail. Elle conditionne votre coût horaire, donc vos prix.</p>

<?php article_outil('📅', 'Pour chiffrer vos premiers contrats, mon <a href="/outils/planning-agent-securite">générateur gratuit de planning d\'agents de sécurité</a> montre combien d\'agents demande un poste 24 h/24 en 2×12 h ou 3×8 h, avec les heures de nuit, de dimanche et de jours fériés. Sans inscription, avec export PDF et Excel.'); ?>

        <h2>7. Se rendre visible dès l'autorisation obtenue</h2>
        <p>Une fois autorisé, le plus dur commence : trouver des clients. Un donneur d'ordre qui reçoit votre premier devis va chercher votre nom sur Google. S'il ne trouve rien, ou une page vide, il hésitera. Préparez donc pendant l'instruction de vos dossiers :</p>
        <ul>
          <li>un site internet avec vos prestations, votre zone d'intervention, votre numéro d'autorisation et un formulaire de devis ;</li>
          <li>une fiche Google Business Profile ;</li>
          <li>une plaquette et des modèles de documents propres : devis, contrat, <a href="/outils/rapport-de-ronde">rapport de ronde</a>, <a href="/outils/main-courante">main courante</a>.</li>
        </ul>
        <p>La suite est détaillée dans <?= lien_conseil('trouver-clients-apres-autorisation-cnaps', 'le plan pour trouver ses premiers clients après l\'autorisation CNAPS') ?>.</p>

        <h2>Les erreurs qui retardent un lancement</h2>
        <ul>
          <li>Commencer des missions avant d'avoir l'autorisation d'exercice : c'est une infraction pénale.</li>
          <li>Choisir un nom ou un logo qui évoque la police : refus ou obligation de tout refaire.</li>
          <li>Ajouter des activités hors sécurité dans l'objet social.</li>
          <li>Faire entrer au capital un associé qui ne remplit pas les conditions de l'agrément.</li>
          <li>Fixer ses premiers prix sans calculer le coût horaire réel d'un agent.</li>
        </ul>

        <p>Les articles cités sont ceux du Code de la sécurité intérieure en vigueur à la date de publication. La réglementation évolue : vérifiez les démarches à jour sur le site du CNAPS avant de déposer vos dossiers.</p>

        <h2>Questions fréquentes</h2>
<?php article_faq([
    ['Faut-il un diplôme pour créer une société de sécurité privée ?', 'Le dirigeant doit obtenir un agrément du CNAPS, qui suppose notamment de justifier d\'une aptitude professionnelle (article L. 612-7 du Code de la sécurité intérieure). Celle-ci se justifie par des titres ou certifications de dirigeant reconnus, dont la liste est publiée par le CNAPS.'],
    ['Combien d\'autorisations faut-il ?', 'Trois niveaux : l\'agrément du dirigeant, l\'autorisation d\'exercice de l\'entreprise (une par établissement), et la carte professionnelle de chaque agent.'],
    ['Peut-on proposer du nettoyage en plus de la sécurité ?', 'Pas dans la même société pour une activité de surveillance et gardiennage : l\'article L. 612-2 la rend exclusive de toute autre prestation de services non liée à la surveillance ou au gardiennage.'],
    ['Quand créer son site internet ?', 'Pendant l\'instruction des dossiers, pour qu\'il soit en ligne dès l\'autorisation obtenue, avec le numéro d\'autorisation et la mention obligatoire. Un site vitrine démarre à ' . $vitrine . ' €/mois chez Pertec.'],
]); ?>

<?php
article_fin(
    'Votre site prêt le jour de l\'autorisation',
    'Je prépare le site de votre future société de sécurité pendant l\'instruction de vos dossiers : il est en ligne dès que vous avez votre numéro. Devis gratuit et immédiat en ligne.',
    [['/conseils/trouver-clients-apres-autorisation-cnaps', 'Trouver ses premiers clients après l\'autorisation CNAPS'], ['/conseils/mentions-obligatoires-site-societe-securite', 'Mentions obligatoires du site d\'une société de sécurité'], ['/secteurs/securite-privee', 'Création de site pour société de sécurité']]
);
