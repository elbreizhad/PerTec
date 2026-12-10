<?php
require_once dirname(__DIR__) . '/config/site.php';
require_once dirname(__DIR__) . '/includes/conseils.php';
$pageTitle = 'Modèle rapport de ronde gratuit (agent de sécurité) | Pertec';
$pageDescription = 'Modèle de rapport de ronde à remplir en ligne puis imprimer ou enregistrer en PDF : points de contrôle, heures, anomalies, actions. Gratuit, sans inscription.';
$canonicalUrl = '/outils/rapport-de-ronde';
$activeMenu = 'outils';
$ogData = ['title' => 'Modèle de rapport de ronde gratuit', 'description' => 'Rapport de ronde d\'agent de sécurité à remplir en ligne, imprimer ou enregistrer en PDF.'];
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebApplication',
            'name' => 'Modèle de rapport de ronde à remplir',
            'url' => 'https://pertec.fr/outils/rapport-de-ronde',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Tous (navigateur web)',
            'inLanguage' => 'fr-FR',
            'isAccessibleForFree' => true,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
            'description' => 'Modèle gratuit de rapport de ronde pour agent de sécurité, à compléter dans le navigateur puis à imprimer ou enregistrer en PDF.',
            'provider' => ['@id' => 'https://pertec.fr/#entreprise'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://pertec.fr/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Outils', 'item' => 'https://pertec.fr/outils/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Rapport de ronde', 'item' => 'https://pertec.fr/outils/rapport-de-ronde'],
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
$extraScripts = '  <script src="' . asset('/js/fiches.js') . '" defer></script>' . "\n";

$points = ['Accès principal / portail', 'Issues de secours', 'Parking', 'Locaux techniques', 'Quais / zone de stockage', 'Bureaux', 'Clôture / périmètre', 'Éclairage extérieur'];

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="page-header outil-header">
    <div class="container">
      <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <a href="/outils/">Outils</a> › <span>Rapport de ronde</span></nav>
      <div class="hero-badge" data-animate><span class="dot"></span>Modèle gratuit · à remplir en ligne</div>
      <h1 data-animate>Modèle de rapport de ronde <span class="gradient-text">à remplir et imprimer</span></h1>
      <p data-animate>Complétez le rapport directement sur cette page, ajoutez autant de points de contrôle que nécessaire, puis imprimez-le ou enregistrez-le en PDF. Rien n'est envoyé ni enregistré : tout reste dans votre navigateur.</p>
    </div>
  </section>

  <section class="outil-zone">
    <div class="container">
      <div class="fiche fiche-print" data-fiche>
        <div class="fiche-titre"><h2>Rapport de ronde</h2><span>N° <input type="text" style="width:6rem" aria-label="Numéro de rapport"></span></div>
        <div class="fiche-entete">
          <label>Société<input type="text"></label>
          <label>Site / client<input type="text"></label>
          <label>Agent(s)<input type="text"></label>
          <label>Date<input type="date" data-aujourdhui></label>
          <label>Début de ronde<input type="time"></label>
          <label>Fin de ronde<input type="time"></label>
        </div>
        <div class="fiche-table-wrap">
          <table class="fiche-table">
            <thead><tr><th class="c-heure">Heure</th><th>Point de contrôle</th><th class="c-court">Constat</th><th>Observations</th><th>Action / personne prévenue</th></tr></thead>
            <tbody>
<?php foreach ($points as $i => $p): ?>
              <tr><td><input type="time" aria-label="Heure"></td><td><input type="text" value="<?= htmlspecialchars($p) ?>" aria-label="Point de contrôle"></td><td><select aria-label="Constat"><option>RAS</option><option>Anomalie</option><option>Non vérifié</option></select></td><td><textarea rows="1" aria-label="Observations"></textarea></td><td><textarea rows="1" aria-label="Action"></textarea></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="fiche-pied">
          <label>Synthèse / consignes transmises<textarea></textarea></label>
          <label>Signature de l'agent<textarea></textarea></label>
        </div>
        <div class="fiche-actions">
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-ajout>+ Ajouter un point</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-retrait>− Retirer la dernière ligne</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-vider>Vider</button>
          <button type="button" class="btn btn-primary btn-sm" data-fiche-imprimer>Imprimer / enregistrer en PDF</button>
        </div>
      </div>
    </div>
  </section>

  <article class="outil-contenu">
    <div class="container">
      <div class="article-prose">
        <h2>À quoi sert un rapport de ronde ?</h2>
        <p>Le rapport de ronde garde une trace de chaque passage de l'agent de sécurité : quels points ont été contrôlés, à quelle heure, ce qui a été constaté et ce qui a été fait. Pour le client, c'est la preuve que la prestation a été réalisée. Pour la société de sécurité, c'est un document utile en cas de litige, d'incident ou d'audit, et un appui concret pour répondre à un <?= lien_conseil('repondre-appel-offre-gardiennage', 'appel d\'offres de gardiennage') ?>.</p>

        <h2>Ce qu'un bon rapport de ronde doit contenir</h2>
        <ul>
          <li><strong>L'identification</strong> : société, site, nom de l'agent, date, heures de début et de fin de ronde.</li>
          <li><strong>Le parcours</strong> : la liste des points de contrôle, dans l'ordre de passage, avec l'heure de chaque passage.</li>
          <li><strong>Les constats</strong> : RAS ou anomalie (porte ouverte, éclairage défaillant, fuite, intrusion, véhicule suspect…).</li>
          <li><strong>Les actions</strong> : ce que l'agent a fait, qui a été prévenu (client, astreinte, forces de l'ordre) et à quelle heure.</li>
          <li><strong>La signature</strong> de l'agent, et éventuellement le visa du chef de poste.</li>
        </ul>
        <p>Les éléments exacts dépendent de votre contrat et des consignes du client : reprenez-les tels qu'ils figurent dans le cahier des consignes du site.</p>

        <h2>Comment utiliser ce modèle</h2>
        <ol>
          <li>Remplacez les points de contrôle proposés par ceux de votre site, et ajoutez des lignes si besoin.</li>
          <li>Remplissez le rapport pendant ou juste après la ronde, en notant l'heure réelle de passage.</li>
          <li>Cliquez sur « Imprimer / enregistrer en PDF » et choisissez « Enregistrer au format PDF » pour l'archiver ou l'envoyer au client.</li>
        </ol>
        <p>Pour consigner tous les événements de la vacation (prise de poste, appels, visiteurs, incidents), utilisez le <a href="/outils/main-courante">modèle de main courante</a>. Pour organiser les vacations de vos agents, essayez le <a href="/outils/planning-agent-securite">générateur de planning gratuit</a>.</p>

        <h2>Rapport papier, PDF ou application de ronde ?</h2>
        <p>Le modèle papier ou PDF convient très bien pour démarrer ou pour un petit nombre de sites. Quand les sites se multiplient, une application de ronde (pointage par QR code ou NFC, photos, envoi automatique au client) évite les ressaisies et rassure les donneurs d'ordre. Je développe ce type d'<a href="/sur-mesure">outil sur mesure</a> pour les sociétés de sécurité.</p>

        <h2>Questions fréquentes</h2>
        <div class="faq-list">
<?php foreach ([
    ['Le modèle de rapport de ronde est-il gratuit ?', 'Oui, gratuit et sans inscription. Vous pouvez le remplir en ligne et l\'imprimer autant de fois que nécessaire.'],
    ['Mes informations sont-elles enregistrées ?', 'Non. Le rapport se remplit dans votre navigateur : rien n\'est envoyé à un serveur. Pensez à l\'imprimer ou à l\'enregistrer en PDF avant de fermer la page.'],
    ['Comment obtenir le rapport en PDF ?', 'Cliquez sur « Imprimer / enregistrer en PDF », puis choisissez « Enregistrer au format PDF » comme imprimante. Le rapport est mis en page en A4 paysage.'],
    ['Quelle différence entre rapport de ronde et main courante ?', 'Le rapport de ronde décrit un passage précis sur des points de contrôle. La main courante est le journal chronologique de toute la vacation : prises de service, rondes, appels, visiteurs, incidents.'],
] as [$q, $r]): ?>
          <div class="faq-item glass">
            <button class="faq-question"><span><?= htmlspecialchars($q) ?></span><span>+</span></button>
            <div class="faq-answer"><p><?= htmlspecialchars($r) ?></p></div>
          </div>
<?php endforeach; ?>
        </div>

        <div class="article-cta glass-strong">
          <h2>Vous dirigez une société de sécurité ?</h2>
          <p>Un site qui inspire confiance aux donneurs d'ordre, et des outils numériques adaptés à vos sites : je m'occupe des deux.</p>
          <div class="hero-buttons">
            <a href="/secteurs/securite-privee" class="btn btn-primary">Sites pour la sécurité privée</a>
            <a href="/outils/" class="btn btn-secondary">Les autres outils</a>
          </div>
        </div>
      </div>
    </div>
  </article>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
