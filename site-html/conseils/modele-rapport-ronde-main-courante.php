<?php
require_once dirname(__DIR__) . '/includes/article.php';

$article = article_debut(
    'modele-rapport-ronde-main-courante',
    'Modèle rapport de ronde et main courante gratuits | Pertec',
    'Rapport de ronde et main courante : <span class="gradient-text">modèles gratuits et bonnes pratiques</span>',
    7
);
?>

        <p>Dans une société de sécurité privée, ce sont souvent deux documents très simples qui font la différence aux yeux du client : le <strong>rapport de ronde</strong> et la <strong>main courante</strong>. Bien tenus, ils prouvent que la prestation est réalisée, ils protègent l'agent et l'entreprise en cas d'incident, et ils rassurent un donneur d'ordre qui ne voit jamais ce qui se passe la nuit sur son site.</p>

        <div class="article-answer glass">
          <p class="article-answer-label">Modèles gratuits</p>
          <p>Deux modèles à remplir en ligne puis imprimer ou enregistrer en PDF, sans inscription : le <a href="/outils/rapport-de-ronde">modèle de rapport de ronde</a> et le <a href="/outils/main-courante">modèle de main courante</a>.</p>
        </div>

        <h2>Rapport de ronde ou main courante : quelle différence ?</h2>
        <div class="article-table-wrap">
          <table class="article-table article-table-2col">
            <thead><tr><th>Document</th><th>À quoi il sert</th></tr></thead>
            <tbody>
              <tr><td><strong>Rapport de ronde</strong></td><td>Décrit un passage précis : les points de contrôle visités, l'heure de chaque passage, ce qui a été constaté (RAS ou anomalie) et l'action menée.</td></tr>
              <tr><td><strong>Main courante</strong></td><td>Journal chronologique de toute la vacation : prise de service, rondes, appels, visiteurs, alarmes, incidents, consignes et passation.</td></tr>
            </tbody>
          </table>
        </div>
        <p>Les deux se complètent : la main courante indique « 02h10 : ronde n° 3, anomalie constatée, voir rapport », et le rapport de ronde détaille l'anomalie.</p>

        <h2>Ce que doit contenir un rapport de ronde</h2>
        <ul>
          <li>La société, le site, le nom de l'agent, la date, l'heure de début et de fin.</li>
          <li>La liste des points de contrôle dans l'ordre du parcours, avec l'heure de passage.</li>
          <li>Le constat pour chaque point, et le détail de chaque anomalie.</li>
          <li>Les actions menées et les personnes prévenues, avec l'heure.</li>
          <li>La signature de l'agent.</li>
        </ul>

        <h2>Ce qu'on note dans la main courante</h2>
        <ul>
          <li>La prise de service et la passation (consignes, clés, badges, matériel).</li>
          <li>Chaque ronde, avec un renvoi vers le rapport si besoin.</li>
          <li>Les appels, les visiteurs, les livraisons.</li>
          <li>Les alarmes, les incidents et leurs suites.</li>
          <li>Les consignes reçues pendant la vacation et la fin de service.</li>
        </ul>

        <h2>Rédiger pour que le document serve vraiment</h2>
        <p>Un rapport n'est utile que s'il peut être relu par quelqu'un qui n'était pas là. Quelques règles simples :</p>
        <ul>
          <li><strong>Noter l'heure réelle</strong>, au moment des faits, pas en fin de vacation de mémoire.</li>
          <li><strong>Rester factuel</strong> : ce qui a été vu, entendu et fait. « Porte de l'issue de secours n° 2 trouvée ouverte, refermée à 01h45, responsable d'astreinte prévenu à 01h50 » plutôt que « problème de porte ».</li>
          <li><strong>Pas de jugement ni de supposition</strong> sur les personnes.</li>
          <li><strong>Ne rien effacer</strong> : en cas d'erreur, barrer proprement et réécrire.</li>
          <li><strong>Faire viser</strong> lors de la relève ou par le chef de poste.</li>
        </ul>
        <p>Les exigences précises (forme du registre, durée de conservation, transmission au client) dépendent de votre contrat et du cahier des consignes du site : reprenez-les dans vos modèles.</p>

        <h2>Papier, PDF ou application ?</h2>
        <p>Le papier reste courant, surtout sur les petits sites. Un modèle PDF rempli puis archivé à chaque vacation est un bon intermédiaire : lisible, facile à transmettre au client, classé par date. Quand les sites se multiplient, une application de main courante et de ronde (horodatage automatique, pointage par QR code ou NFC, photos, envoi au client) supprime les ressaisies et montre au donneur d'ordre une entreprise organisée. C'est aussi un argument fort pour <?= lien_conseil('repondre-appel-offre-gardiennage', 'répondre à un appel d\'offres de gardiennage') ?>.</p>
        <p>Je développe ce type d'<a href="/sur-mesure">outil sur mesure</a> pour les entreprises de sécurité. En attendant, le <a href="/outils/planning-agent-securite">générateur de planning d'agents de sécurité</a> est disponible gratuitement.</p>

        <h2>Questions fréquentes</h2>
<?php article_faq([
    ['Les modèles de rapport de ronde et de main courante sont-ils gratuits ?', 'Oui, gratuits et sans inscription. Ils se remplissent dans le navigateur, rien n\'est envoyé sur internet, tout est sauvegardé sur votre appareil, puis ils s\'impriment ou s\'enregistrent en PDF.'],
    ['Peut-on imprimer des pages vierges ?', 'Oui : videz le modèle, ajoutez le nombre de lignes voulu, puis imprimez. Vous obtenez des pages A4 paysage à remplir à la main.'],
    ['Le client peut-il demander à consulter la main courante ?', 'Cela dépend du contrat. Beaucoup de donneurs d\'ordre demandent un accès ou une transmission régulière des rapports : prévoyez-le dans vos documents et votre organisation.'],
]); ?>

<?php
article_fin(
    'Des outils numériques pour vos agents',
    'Main courante partagée, application de ronde, planning multi-sites : je développe des outils adaptés à votre organisation, et le site qui va avec.',
    [['/outils/rapport-de-ronde', 'Modèle de rapport de ronde'], ['/outils/main-courante', 'Modèle de main courante'], ['/conseils/repondre-appel-offre-gardiennage', 'Répondre à un appel d\'offres de gardiennage']]
);
