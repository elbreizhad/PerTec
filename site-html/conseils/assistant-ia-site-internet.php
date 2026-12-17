<?php
require_once dirname(__DIR__) . '/includes/article.php';

$article = article_debut(
    'assistant-ia-site-internet',
    'Assistant IA (chatbot) sur son site : utile pour une TPE ? | Pertec',
    'Un assistant IA sur son site internet : <span class="gradient-text">utile pour trouver des clients ?</span>',
    7
);
$ia = (require dirname(__DIR__) . '/config/tarifs.php')['options_recurrentes']['options']['assistant'];
?>

        <p>Dimanche soir, 22 h 40. Quelqu'un tombe sur votre site, il a une question précise : « Vous intervenez à Louviers ? », « C'est possible pour la semaine prochaine ? ». Vous ne décrochez pas à cette heure-là, et c'est normal. Lui veut une réponse maintenant. S'il ne la trouve pas en quelques secondes, il ouvre le site suivant.</p>
        <p>C'est exactement le moment où un assistant IA (on parle aussi d'agent IA ou de chatbot IA) peut faire la différence. Mais ce n'est pas une baguette magique : sur certains sites, il ne sert à rien. Voici comment savoir si c'est utile pour vous, et comment éviter qu'il fasse fuir vos clients au lieu de les attirer.</p>

        <div class="article-answer glass">
          <p class="article-answer-label">La réponse courte</p>
          <p>Un assistant IA est utile quand vos visiteurs <strong>posent souvent les mêmes questions</strong>, <strong>hésitent à appeler</strong> ou arrivent <strong>en dehors de vos horaires</strong>. Il doit répondre uniquement avec vos informations, dire qu'il est une IA et amener le visiteur vers votre devis ou votre contact. Sans visiteurs sur le site, il n'apportera rien : la visibilité sur Google passe avant.</p>
        </div>

<?php article_figure('/images/conseils/assistant-ia-conversation.webp', 1400, 700, 'Exemple de conversation avec un assistant IA sur le site d\'une société de gardiennage : le visiteur demande une surveillance de chantier, l\'assistant répond et l\'oriente vers le devis en ligne', 'Exemple de conversation : l\'assistant répond, rassure et oriente vers le devis.'); ?>

        <h2>Assistant IA, chatbot, FAQ : quelle différence ?</h2>
        <ul>
          <li><strong>La FAQ</strong> : des questions-réponses écrites à l'avance. Utile, mais le visiteur doit trouver la bonne question lui-même.</li>
          <li><strong>Le chatbot classique</strong> : des menus et des boutons (« Tapez 1 pour… »). Dès que la question sort du scénario prévu, il bloque, et c'est souvent agaçant.</li>
          <li><strong>L'assistant IA</strong> : le visiteur écrit sa question avec ses mots, même approximatifs, et reçoit une vraie réponse rédigée. Il s'appuie sur une intelligence artificielle et sur les informations de votre entreprise : prestations, zone, horaires, tarifs publiés, façon de travailler.</li>
        </ul>
        <p>L'assistant ne remplace ni votre formulaire ni votre téléphone : il fait le lien entre la question du visiteur et la prise de contact.</p>

        <h2>Quand il amène vraiment des clients</h2>
        <h3>Vos clients cherchent quand vous n'êtes pas disponible</h3>
        <p>Le soir, le week-end, pendant une intervention ou un rendez-vous : si une partie de vos visiteurs arrive à ces moments-là, l'assistant leur répond au lieu de les laisser repartir avec leur question.</p>

        <h3>Le premier contact est délicat</h3>
        <p>Pour certains métiers, appeler demande un effort : un détective privé, un avocat, un thérapeute. Écrire une question dans une fenêtre de discussion est plus simple que téléphoner à un inconnu. L'assistant explique comment se passe un premier rendez-vous, ce qui est possible ou non, et propose la suite.</p>

        <h3>Les demandes de devis sont mal remplies</h3>
        <p>Une société de gardiennage a besoin des dates, des horaires, du type de site. Un artisan, de la ville et de la nature des travaux. L'assistant explique au visiteur ce qu'il faut préciser avant d'envoyer sa demande : vous recevez des demandes plus complètes, et vous perdez moins de temps en allers-retours.</p>

        <h3>Vous répondez sans cesse aux mêmes questions</h3>
        <p>Zone couverte, délais, documents à prévoir, moyens de paiement : si vous répétez les mêmes réponses au téléphone, l'assistant peut les donner à votre place, à toute heure.</p>

        <h2>Quand il ne sert à rien</h2>
        <ul>
          <li><strong>Votre site a très peu de visites</strong> : un assistant ne fait pas venir les visiteurs, il s'occupe de ceux qui sont déjà là. Commencez par le <a href="/conseils/referencement-local-eure-normandie">référencement local</a> et votre fiche Google.</li>
          <li><strong>Vos clients vous appellent en urgence</strong> : pour une fuite d'eau ou une serrure bloquée, un gros bouton « Appeler » vaut mieux qu'une discussion.</li>
          <li><strong>Vos informations ne sont pas à jour</strong> : l'assistant répond avec ce qu'on lui donne. Des tarifs ou une zone périmés, et il répétera des erreurs.</li>
        </ul>

        <h2>Les 5 règles pour qu'il ne fasse pas fuir vos clients</h2>
        <h3>1. Il répond uniquement avec vos informations</h3>
        <p>Une IA générale peut inventer une réponse plausible mais fausse : un prix, un délai, une garantie que vous n'offrez pas. L'assistant doit être limité à vos informations et avoir la consigne de dire « je ne sais pas » plutôt que d'improviser. C'est le point le plus important.</p>

        <h3>2. Il dit clairement qu'il est une IA</h3>
        <p>Le règlement européen sur l'intelligence artificielle prévoit que les personnes soient informées lorsqu'elles échangent avec une IA. C'est aussi une question de confiance : un visiteur qui découvre après coup qu'il parlait à une machine se sent trompé.</p>

        <h3>3. Il amène vers une action</h3>
        <p>Un assistant qui discute sans fin ne rapporte rien. Dès que le projet est concret, il doit proposer la suite : devis en ligne, formulaire de contact ou numéro de téléphone, avec le lien.</p>

        <h3>4. Il ne collecte pas de données sensibles</h3>
        <p>Les coordonnées et les détails du projet ont leur place dans votre formulaire, pas dans la discussion. La bulle doit le rappeler, et votre politique de confidentialité doit expliquer où partent les messages et combien de temps ils sont gardés (RGPD).</p>

        <h3>5. Vous relisez les conversations</h3>
        <p>C'est la mine d'or que peu de gens exploitent : les questions que vos clients posent vraiment, avec leurs mots. Elles montrent ce qui manque sur votre site, ce qui les fait hésiter, et quelles pages ajouter pour Google.</p>

        <h2>Combien ça coûte ?</h2>
        <p>Il existe deux façons de faire :</p>
        <ul>
          <li><strong>Un outil de chatbot à installer soi-même</strong> : abonnement mensuel, souvent facturé selon le nombre de conversations. Il faut le paramétrer, lui donner vos informations, le surveiller et le mettre à jour.</li>
          <li><strong>Un assistant intégré par votre prestataire</strong> : préparé pour votre métier, relié à votre site et suivi pour vous.</li>
        </ul>
        <p>L'IA elle-même est facturée au volume de texte échangé. Pour un site de TPE, avec des réponses courtes, ce coût reste généralement modeste ; c'est surtout le temps de préparation et de suivi qui compte.</p>
        <p>Chez Pertec, l'<a href="/assistant-ia"><?= htmlspecialchars($ia['label']) ?></a> est une option à <?= $ia['mensuel'] ?> €/mois, IA comprise, et il est inclus dans le Site Complet. Vous pouvez d'ailleurs l'essayer : c'est la bulle « Une question ? » en bas de ce site, quand elle est en ligne.</p>

        <h2>Comment savoir si ça marche</h2>
        <p>Laissez-lui deux ou trois mois, puis regardez :</p>
        <ul>
          <li><strong>le nombre de conversations</strong> : est-ce que les visiteurs s'en servent ?</li>
          <li><strong>les questions posées</strong> : reviennent-elles toujours sur le même sujet ? Ajoutez la réponse sur le site ;</li>
          <li><strong>les demandes de devis et de contact</strong> : comparez avec les mois précédents, en gardant en tête les variations de saison ;</li>
          <li><strong>les réponses de l'assistant</strong> : relisez-en quelques-unes chaque mois et corrigez ses informations si besoin.</li>
        </ul>
        <p>Méfiez-vous des promesses chiffrées du type « +X % de clients garantis » : le résultat dépend de votre métier, de vos visiteurs et de la qualité des informations données à l'assistant.</p>

        <h2>Questions fréquentes</h2>
<?php article_faq([
    ['Un assistant IA peut-il remplacer un standard téléphonique ?', 'Non. Il répond aux questions écrites sur votre site et oriente vers vous, mais il ne prend pas d\'engagement, ne signe rien et ne remplace pas un échange avec vous. Il complète le téléphone et le formulaire, surtout en dehors de vos horaires.'],
    ['Est-ce que l\'assistant améliore mon référencement sur Google ?', 'Pas directement : Google ne classe pas un site parce qu\'il a un chatbot. En revanche, les questions posées à l\'assistant vous montrent ce que cherchent vos clients, et c\'est une excellente source d\'idées de pages et d\'articles, qui eux comptent pour Google.'],
    ['Peut-on l\'ajouter à un site existant ?', 'Techniquement, oui, sur la plupart des sites. Chez Pertec, il est prévu pour les sites que je crée et héberge ; pour un autre site, écrivez-moi et je vous dis ce qui est possible selon l\'outil utilisé.'],
]); ?>

<?php
article_fin(
    'Un assistant IA qui répond à vos clients, prêt à l\'emploi',
    'Je le prépare pour votre métier à partir de vos informations, je le teste, puis je le mets en ligne sur votre site. Vous relisez les conversations quand vous voulez. Option à ' . $ia['mensuel'] . ' €/mois, incluse dans le Site Complet.',
    [['/assistant-ia', 'L\'assistant IA en détail'], ['/conseils/site-internet-ia-ou-professionnel', 'Faire son site avec l\'IA ou un professionnel ?']]
);
