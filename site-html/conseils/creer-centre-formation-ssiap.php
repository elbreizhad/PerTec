<?php
require_once dirname(__DIR__) . '/includes/article.php';

$article = article_debut(
    'creer-centre-formation-ssiap',
    'Créer un centre de formation SSIAP ou APS : les étapes | Pertec',
    'Créer un centre de formation <span class="gradient-text">SSIAP ou APS</span> : les étapes',
    8
);
?>

        <p>Ouvrir un centre de formation aux métiers de la sécurité, c'est cumuler deux réglementations : celle de la formation professionnelle (déclaration d'activité, Qualiopi) et celle de la sécurité. Et dans la sécurité, tout dépend de ce que vous voulez enseigner : <strong>la sécurité incendie (SSIAP)</strong> relève d'un agrément de la préfecture, tandis que <strong>les formations d'agents de sécurité privée</strong> (APS, renouvellement de carte professionnelle…) relèvent d'une autorisation du CNAPS.</p>
        <p>J'ai créé le site de CFSSIS, centre de formation en sécurité incendie, sûreté et secourisme. Voici les étapes dans l'ordre, avec les références des textes. Ce guide donne les grandes lignes : pour vos dossiers, appuyez-vous sur les sites officiels et les services instructeurs.</p>

        <div class="article-answer glass">
          <p class="article-answer-label">Qui délivre quoi</p>
          <ul>
            <li><strong>Déclaration d'activité</strong> d'organisme de formation : auprès de la DREETS (code du travail).</li>
            <li><strong>Qualiopi</strong> : par un organisme certificateur accrédité, pour accéder aux financements publics et mutualisés.</li>
            <li><strong>Formations SSIAP 1, 2 et 3</strong> : agrément du préfet (arrêté du 2 mai 2005 modifié).</li>
            <li><strong>Formations aux activités privées de sécurité</strong> (APS, maintien et actualisation des compétences…) : agrément du dirigeant et autorisation d'exercice du CNAPS (articles L. 625-1 et suivants du Code de la sécurité intérieure).</li>
          </ul>
        </div>

        <h2>1. Définir son catalogue</h2>
        <p>Tout part de là, car chaque famille de formations a son propre régime :</p>
        <ul>
          <li><strong>sécurité incendie</strong> : SSIAP 1, 2 et 3, recyclages et remises à niveau ;</li>
          <li><strong>sécurité privée</strong> : formation d'agent de prévention et de sécurité, formations nécessaires au renouvellement de la carte professionnelle, et autres certifications du secteur ;</li>
          <li><strong>secourisme</strong> : SST, avec l'habilitation correspondante ;</li>
          <li><strong>formations complémentaires</strong> : habilitation électrique, gestes et postures, etc.</li>
        </ul>
        <p>Beaucoup de centres commencent par un ou deux blocs (par exemple SSIAP et SST) avant d'élargir. Votre catalogue détermine les agréments, les locaux, le matériel et les formateurs dont vous aurez besoin.</p>

        <h2>2. Créer la structure et déclarer l'activité</h2>
        <p>Après la création de la société, un organisme de formation doit déposer une déclaration d'activité auprès des services de l'État (DREETS), conformément aux articles L. 6351-1 et suivants du code du travail. Elle se fait en ligne, en principe après la signature de la première convention de formation. Le numéro de déclaration d'activité figurera sur vos conventions et votre site.</p>
        <p>Pour les formations de sécurité privée, le choix des dirigeants et associés compte dès cette étape : l'article L. 625-4 du Code de la sécurité intérieure interdit de diriger, gérer ou être associé d'un organisme qui dispense ces formations sans agrément.</p>

        <h2>3. L'agrément SSIAP de la préfecture</h2>
        <p>Pour dispenser les formations SSIAP, le centre doit être agréé par le préfet du département, en application de l'arrêté du 2 mai 2005 modifié relatif aux missions, à l'emploi et à la qualification du personnel permanent des services de sécurité incendie. Le dossier, déposé auprès de la préfecture (souvent le service interministériel de défense et de protection civiles), montre notamment :</p>
        <ul>
          <li>les formateurs, avec leurs qualifications et leur expérience ;</li>
          <li>les locaux et les moyens pédagogiques (salle, matériel de sécurité incendie, aire ou installation pour les exercices pratiques) ;</li>
          <li>les programmes et les modalités d'examen.</li>
        </ul>
        <p>L'agrément est limité dans le temps et doit être renouvelé. Plusieurs préfectures publient leur modèle de dossier et une démarche en ligne : récupérez celui de votre département, car les pièces demandées et les délais varient.</p>

        <h2>4. L'autorisation CNAPS pour les formations de sécurité privée</h2>
        <p>Si vous formez des agents de sécurité (aptitude professionnelle ou renouvellement de la carte professionnelle), vous êtes un « prestataire de formation » au sens de l'article L. 625-1 du Code de la sécurité intérieure. Deux autorisations sont nécessaires :</p>
        <ul>
          <li><strong>l'agrément du dirigeant</strong> (articles L. 625-4 et L. 625-5), avec des conditions de moralité et de nationalité proches de celles des dirigeants de sociétés de sécurité ;</li>
          <li><strong>l'autorisation d'exercice</strong> délivrée par le directeur du CNAPS (article L. 625-7), qui suppose une déclaration d'activité enregistrée, une certification et un dirigeant agréé. Elle est distincte pour chaque établissement.</li>
        </ul>
        <p>Les conditions matérielles et pédagogiques de ces formations sont fixées par voie réglementaire, et leur respect est contrôlé (article L. 625-2). Le CNAPS publie les démarches à jour : consultez-les avant de déposer.</p>
        <p>Le numéro d'autorisation doit ensuite apparaître sur tous vos documents, site compris (article R. 625-21), et votre dénomination doit éviter toute confusion avec un service public (article L. 625-3). Voir aussi <?= lien_conseil('mentions-obligatoires-site-societe-securite', 'les mentions obligatoires sur le site d\'un acteur de la sécurité') ?>.</p>

        <h2>5. Qualiopi pour accéder aux financements</h2>
        <p>Sans certification Qualiopi, vos formations ne peuvent pas être financées par les fonds publics ou mutualisés : compte personnel de formation, France Travail, OPCO. Pour un centre de formation sécurité, dont beaucoup de stagiaires sont des demandeurs d'emploi ou des salariés en reconversion, c'est presque indispensable. Prévoyez l'audit dans votre calendrier, et préparez les informations que le référentiel demande de rendre publiques (conditions d'accès, tarifs, délais, accessibilité, indicateurs de résultats) : le site internet est l'endroit naturel pour les publier.</p>

        <h2>6. Locaux, matériel et formateurs</h2>
        <p>C'est souvent le poste le plus lourd. Les exigences dépendent des formations : salle de cours, espace pour les mises en situation, matériel incendie, matériel de secourisme, parfois un accès à un établissement réel pour les visites. Les formateurs doivent avoir les qualifications exigées par chaque référentiel. Beaucoup de centres démarrent avec des formateurs indépendants avant de recruter.</p>

        <h2>7. Faire connaître le centre dès l'ouverture</h2>
        <p>Un centre agréé avec des sessions vides ne tient pas longtemps. Préparez avant l'ouverture :</p>
        <ul>
          <li>un site avec une page par formation, les prochaines sessions, le financement expliqué et une demande d'inscription simple ;</li>
          <li>une fiche Google pour apparaître sur « formation SSIAP » + votre ville ;</li>
          <li>des contacts avec les sociétés de sécurité, les établissements recevant du public et France Travail de votre secteur.</li>
        </ul>
        <p>La suite est dans <?= lien_conseil('remplir-sessions-formation-ssiap', 'comment remplir ses sessions de formation SSIAP et APS') ?>, et le contenu du site dans <a href="/conseils/site-internet-centre-formation-securite">le site d'un centre de formation SSIAP ou APS</a>.</p>

<?php article_outil('🧰', 'Vos stagiaires deviendront agents de sécurité : faites-leur découvrir les outils du métier. Mon <a href="/outils/rapport-de-ronde">rapport de ronde</a> et ma <a href="/outils/main-courante">main courante</a> gratuits, à remplir en ligne et télécharger en PDF, servent très bien de support pour les exercices de rédaction.'); ?>

        <p>Les textes cités sont ceux en vigueur à la date de publication de cet article. Pour votre dossier, vérifiez toujours la version à jour auprès de la préfecture, du CNAPS et de la DREETS.</p>

        <h2>Questions fréquentes</h2>
<?php article_faq([
    ['Qui délivre l\'agrément d\'un centre de formation SSIAP ?', 'Le préfet du département, en application de l\'arrêté du 2 mai 2005 modifié. Le dossier est généralement instruit par le service de la préfecture chargé de la protection civile.'],
    ['Faut-il une autorisation du CNAPS pour former au SSIAP ?', 'Le SSIAP relève de l\'agrément préfectoral. L\'autorisation du CNAPS concerne les formations aux activités privées de sécurité, comme celles d\'agent de prévention et de sécurité ou le renouvellement de la carte professionnelle (article L. 625-1 du Code de la sécurité intérieure).'],
    ['Qualiopi est-il obligatoire ?', 'Il est indispensable pour que vos formations soient financées par le CPF, France Travail ou les OPCO. Sans lui, seuls les financements privés directs restent possibles.'],
    ['Quand créer le site du centre ?', 'Pendant les démarches d\'agrément, pour qu\'il soit en ligne à l\'ouverture avec le catalogue, les sessions et les numéros d\'agrément et d\'autorisation.'],
]); ?>

<?php
article_fin(
    'Le site de votre centre, prêt à l\'ouverture',
    'J\'ai créé le site de CFSSIS, centre de formation sécurité. Envoyez-moi votre futur catalogue : je vous propose une structure et un devis sous 24 h.',
    [['/secteurs/centre-formation-securite', 'Site internet pour centre de formation sécurité'], ['/conseils/site-internet-centre-formation-securite', 'Le site d\'un centre de formation SSIAP ou APS'], ['/conseils/remplir-sessions-formation-ssiap', 'Remplir ses sessions de formation SSIAP']]
);
