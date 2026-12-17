<?php
require_once dirname(__DIR__) . '/config/site.php';
require_once dirname(__DIR__) . '/includes/conseils.php';
$pageTitle = 'Modèle rapport de ronde gratuit (agent de sécurité) | Pertec';
$pageDescription = 'Modèle de rapport de ronde à remplir en ligne, même sur téléphone, puis télécharger en PDF : points de contrôle, heures, anomalies, photos. Gratuit, sans inscription.';
$canonicalUrl = '/outils/rapport-de-ronde';
$activeMenu = 'outils';
$ogData = ['title' => 'Modèle de rapport de ronde gratuit', 'description' => 'Rapport de ronde d\'agent de sécurité à remplir en ligne puis télécharger en PDF.'];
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
            'description' => 'Modèle gratuit de rapport de ronde pour agent de sécurité, à compléter dans le navigateur puis à télécharger en PDF.',
            'featureList' => ['Heure de passage en un toucher', 'Parcours enregistré par site', 'Anomalies mises en évidence', 'Photo par point de contrôle', 'Sauvegarde automatique', 'Envoi par e-mail, export Excel et PDF', 'Utilisable sur téléphone'],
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
$extraScripts = '  <script src="' . asset('/js/pdf-outils.js') . '" data-avis="' . htmlspecialchars(GOOGLE_AVIS_URL) . '" defer></script>' . "\n" . '  <script src="' . asset('/js/fiches.js') . '" defer></script>' . "\n";

$points = ['Accès principal / portail', 'Issues de secours', 'Parking', 'Locaux techniques', 'Quais / zone de stockage', 'Bureaux', 'Clôture / périmètre', 'Éclairage extérieur'];

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="page-header outil-header">
    <div class="container">
      <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <a href="/outils/">Outils</a> › <span>Rapport de ronde</span></nav>
      <div class="hero-badge" data-animate><span class="dot"></span>Modèle gratuit · à remplir en ligne · développé par Pertec</div>
      <h1 data-animate>Modèle de rapport de ronde <span class="gradient-text">à remplir et télécharger en PDF</span></h1>
      <p data-animate>Remplissez-le sur téléphone pendant la ronde : l'heure se met d'un toucher, les anomalies ressortent en rouge, une photo s'ajoute en un clic. Enregistrez le parcours de chaque site une fois pour toutes, puis envoyez le rapport par e-mail ou en PDF. Rien n'est envoyé sur internet.</p>
    </div>
  </section>

  <section class="outil-zone">
    <div class="container">
      <div class="fiche fiche-print" data-fiche="ronde">
        <div class="fiche-titre"><h2>Rapport de ronde</h2><span>N° <input type="text" style="width:6rem" aria-label="Numéro de rapport"></span></div>
        <div class="fiche-entete">
          <label>Société<input type="text" data-garder autocomplete="organization"></label>
          <label>Site / client<input type="text" data-champ="site" data-garder list="fiche-sites" placeholder="ex. Entrepôt Nord"><datalist id="fiche-sites"></datalist></label>
          <label>Agent(s)<input type="text" data-garder></label>
          <label>Date<input type="date" data-aujourdhui></label>
          <label>Début de ronde<input type="time"></label>
          <label>Fin de ronde<input type="time"></label>
        </div>
        <div class="fiche-table-wrap">
          <table class="fiche-table">
            <thead><tr><th class="c-heure">Heure</th><th>Point de contrôle</th><th class="c-court">Constat</th><th>Observations</th><th>Action / personne prévenue</th></tr></thead>
            <tbody>
<?php foreach ($points as $i => $p): ?>
              <tr><td><input type="time" aria-label="Heure"></td><td><input type="text" value="<?= htmlspecialchars($p) ?>" aria-label="Point de contrôle" data-point></td><td><select aria-label="Constat" data-etat><option>RAS</option><option>Anomalie</option><option>Non vérifié</option></select></td><td data-photo-cible><textarea rows="1" aria-label="Observations"></textarea><button type="button" class="fiche-photo-btn">📷 Photo</button></td><td><textarea rows="1" aria-label="Action"></textarea></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="fiche-pied">
          <label>Synthèse / consignes transmises<textarea></textarea></label>
          <label>Signature de l'agent<textarea></textarea></label>
        </div>
        <p class="fiche-bilan" aria-live="polite"></p>
        <p class="fiche-astuce">Touchez une case « Heure » vide pour y mettre l'heure actuelle. Tout est enregistré automatiquement dans ce navigateur.</p>
        <div class="fiche-actions">
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-ajout>+ Ajouter un point</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-parcours>Enregistrer le parcours de ce site</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-copier>Copier (e-mail, SMS)</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-email>Envoyer par e-mail</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-csv>Excel</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-vider>Nouveau rapport</button>
          <button type="button" class="btn btn-primary btn-sm" data-fiche-pdf>Télécharger le PDF</button>
        </div>
        <p class="fiche-info" aria-live="polite"></p>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/outil-pro.php'; echo outil_pro_bloc('ronde'); ?>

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
          <li>Indiquez le site, remplacez les points de contrôle proposés par ceux de votre parcours, puis cliquez sur « Enregistrer le parcours de ce site » : il sera rechargé automatiquement à chaque ronde.</li>
          <li>Pendant la ronde, touchez la case « Heure » à chaque point : l'heure actuelle s'inscrit. Choisissez « Anomalie » si besoin, décrivez-la et ajoutez une photo.</li>
          <li>En fin de ronde, envoyez le rapport par e-mail, copiez-le dans un message, ou téléchargez-le en PDF pour l'archiver ou l'envoyer au client.</li>
        </ol>
        <p>Pour consigner tous les événements de la vacation (prise de poste, appels, visiteurs, incidents), utilisez le <a href="/outils/main-courante">modèle de main courante</a>. Pour organiser les vacations de vos agents, essayez le <a href="/outils/planning-agent-securite">générateur de planning gratuit</a>.</p>

        <h2>Rapport papier, PDF ou application de ronde ?</h2>
        <p>Le modèle papier ou PDF convient très bien pour démarrer ou pour un petit nombre de sites. Quand les sites se multiplient, une application de ronde (pointage par QR code ou NFC, photos, envoi automatique au client) évite les ressaisies et rassure les donneurs d'ordre. Je développe ce type d'<a href="/sur-mesure">outil sur mesure</a> pour les sociétés de sécurité.</p>

        <h2>Questions fréquentes</h2>
        <div class="faq-list">
<?php foreach ([
    ['Le modèle de rapport de ronde est-il gratuit ?', 'Oui, gratuit et sans inscription. Vous pouvez le remplir en ligne et le télécharger en PDF autant de fois que nécessaire.'],
    ['Que se passe-t-il si je ferme la page ?', 'Rien n\'est perdu : le rapport est enregistré en continu dans votre navigateur et réapparaît quand vous revenez sur la page depuis le même appareil. Rien n\'est envoyé sur internet. Seules les photos ne sont pas conservées : imprimez ou enregistrez le PDF avant de fermer.'],
    ['Comment ne pas retaper les points de contrôle à chaque ronde ?', 'Saisissez le nom du site et ses points de contrôle, puis cliquez sur « Enregistrer le parcours de ce site ». À la prochaine ronde, choisissez le site : son parcours se charge tout seul. Vous pouvez enregistrer autant de sites que nécessaire.'],
    ['Comment obtenir le rapport en PDF ?', 'Cliquez sur « Télécharger le PDF » : le fichier est créé directement sur votre appareil, mis en page en A4, avec les anomalies en évidence, la synthèse, la signature et les photos jointes. Il est prêt à être envoyé au client ou archivé.'],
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
          <p>Cet outil est développé par Pertec : je suis développeur web à Évreux. Je crée des sites qui rassurent les donneurs d'ordre (déjà 4 dans la sécurité privée) et des outils sur mesure pour votre organisation.</p>
          <div class="hero-buttons">
            <a href="/secteurs/securite-privee" class="btn btn-primary">Sites pour la sécurité privée</a>
            <a href="/outils/" class="btn btn-secondary">Les autres outils</a>
          </div>
        </div>
      </div>
    </div>
  </article>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
