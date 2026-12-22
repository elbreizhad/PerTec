<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Main courante sécurité : modèle gratuit à remplir | Pertec';
$pageDescription = 'Modèle de main courante pour agent de sécurité à remplir en ligne : prise de service, rondes, appels, visiteurs, incidents. Impression et PDF, gratuit.';
$canonicalUrl = '/outils/main-courante';
$activeMenu = 'outils';
$ogData = ['title' => 'Modèle de main courante gratuit', 'description' => 'Main courante d\'agent de sécurité à remplir en ligne puis télécharger en PDF.'];
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebApplication',
            'name' => 'Modèle de main courante de sécurité à remplir',
            'url' => 'https://pertec.fr/outils/main-courante',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Tous (navigateur web)',
            'inLanguage' => 'fr-FR',
            'isAccessibleForFree' => true,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
            'description' => 'Modèle gratuit de main courante pour agent de sécurité, à compléter dans le navigateur puis à télécharger en PDF.',
            'featureList' => ['Événement horodaté en un bouton', 'Alarmes et incidents mis en évidence', 'Sauvegarde automatique', 'Envoi par e-mail, export Excel et PDF', 'Utilisable sur téléphone'],
            'provider' => ['@id' => 'https://pertec.fr/#entreprise'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://pertec.fr/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Outils', 'item' => 'https://pertec.fr/outils/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Main courante', 'item' => 'https://pertec.fr/outils/main-courante'],
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
$extraScripts = '  <script src="' . asset('/js/pdf-outils.js') . '" data-avis="' . htmlspecialchars(GOOGLE_AVIS_URL) . '" defer></script>' . "\n" . '  <script src="' . asset('/js/fiches.js') . '" defer></script>' . "\n";

$evenements = [['', 'Prise de service', 'Prise de poste, passation des consignes avec l\'équipe précédente'], ['', 'Ronde', ''], ['', 'Appel', ''], ['', 'Visiteur', ''], ['', '', ''], ['', '', ''], ['', '', ''], ['', 'Fin de service', 'Passation des consignes à l\'équipe suivante']];
$natures = ['', 'Prise de service', 'Ronde', 'Appel', 'Visiteur', 'Livraison', 'Alarme', 'Incident', 'Intervention', 'Consigne', 'Fin de service'];

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="page-header outil-header">
    <div class="container">
      <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <a href="/outils/">Outils</a> › <span>Main courante</span></nav>
      <div class="hero-badge" data-animate><span class="dot"></span>Modèle gratuit · à remplir en ligne · développé par Pertec</div>
      <h1 data-animate>Main courante de sécurité : <span class="gradient-text">modèle à remplir</span></h1>
      <p data-animate>Le journal de vacation de vos agents, utilisable sur téléphone : un bouton ajoute un événement à l'heure actuelle, les alarmes et incidents ressortent en rouge, et tout est sauvegardé en continu. En fin de vacation, envoyez-la par e-mail ou en PDF. Rien n'est envoyé sur internet.</p>
    </div>
  </section>

  <section class="outil-zone">
    <div class="container">
      <div class="fiche fiche-print" data-fiche="main-courante">
        <div class="fiche-titre"><h2>Main courante</h2><span>Page <input type="text" style="width:4rem" aria-label="Numéro de page"></span></div>
        <div class="fiche-entete">
          <label>Société<input type="text" data-garder autocomplete="organization"></label>
          <label>Site / poste<input type="text" data-champ="site" data-garder></label>
          <label>Date<input type="date" data-aujourdhui></label>
          <label>Agent(s) en service<input type="text" data-garder></label>
          <label>Vacation<input type="text" placeholder="ex. 19h - 7h"></label>
          <label>Chef de poste<input type="text"></label>
        </div>
        <div class="fiche-rapide"><button type="button" class="btn btn-primary btn-sm" data-fiche-maintenant>+ Événement maintenant</button><span class="fiche-bilan" aria-live="polite"></span></div>
        <div class="fiche-table-wrap">
          <table class="fiche-table">
            <thead><tr><th class="c-heure">Heure</th><th class="c-court">Nature</th><th>Description de l'événement</th><th>Suite donnée</th><th class="c-init">Visa</th></tr></thead>
            <tbody>
<?php foreach ($evenements as [$h, $nat, $desc]): ?>
              <tr><td><input type="time" aria-label="Heure"></td><td><select aria-label="Nature" data-etat><?php foreach ($natures as $n): ?><option<?= $n === $nat ? ' selected' : '' ?>><?= htmlspecialchars($n) ?></option><?php endforeach; ?></select></td><td><textarea rows="1" aria-label="Description"><?= htmlspecialchars($desc) ?></textarea></td><td><textarea rows="1" aria-label="Suite donnée"></textarea></td><td><input type="text" aria-label="Visa"></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="fiche-pied">
          <label>Consignes particulières / passation<textarea></textarea></label>
          <label>Visa du chef de poste<textarea></textarea></label>
        </div>
        <p class="fiche-bilan" aria-live="polite"></p>
        <p class="fiche-astuce">« Événement maintenant » ajoute une ligne à l'heure actuelle. Touchez une case « Heure » vide pour l'horodater. Tout est enregistré automatiquement dans ce navigateur.</p>
        <div class="fiche-actions">
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-maintenant>+ Événement maintenant</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-ajout>+ Ligne vide</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-copier>Copier (e-mail, SMS)</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-email>Envoyer par e-mail</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-csv>Excel</button>
          <button type="button" class="btn btn-secondary btn-sm" data-fiche-vider>Nouvelle vacation</button>
          <button type="button" class="btn btn-primary btn-sm" data-fiche-pdf>Télécharger le PDF</button>
        </div>
        <p class="fiche-info" aria-live="polite"></p>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/outil-pro.php'; echo outil_pro_bloc('main-courante'); ?>

  <article class="outil-contenu">
    <div class="container">
      <div class="article-prose">
        <h2>Qu'est-ce qu'une main courante en sécurité privée ?</h2>
        <p>La main courante est le journal de bord du poste de sécurité. L'agent y inscrit, dans l'ordre chronologique et au fil de l'eau, tout ce qui se passe pendant sa vacation : prise de service, rondes, appels reçus, visiteurs, livraisons, alarmes, incidents et passation des consignes. Elle permet de reconstituer précisément le déroulement d'une nuit ou d'une journée, et sert souvent de référence en cas d'incident ou de litige avec le client.</p>
        <p>À ne pas confondre avec la « main courante » déposée au commissariat : ici, il s'agit du registre interne tenu par les agents sur le site.</p>

        <h2>Que noter dans la main courante ?</h2>
        <ul>
          <li><strong>La prise et la fin de service</strong>, avec la passation des consignes et du matériel (clés, badges, radio).</li>
          <li><strong>Chaque ronde</strong>, avec un renvoi vers le <a href="/outils/rapport-de-ronde">rapport de ronde</a> si une anomalie a été constatée.</li>
          <li><strong>Les appels et les visiteurs</strong> : heure, interlocuteur, motif.</li>
          <li><strong>Les alarmes et incidents</strong> : ce qui s'est passé, qui a été prévenu, à quelle heure, et ce qui a été fait.</li>
          <li><strong>Les consignes reçues</strong> du client ou de l'encadrement pendant la vacation.</li>
        </ul>

        <h2>Les bonnes pratiques de rédaction</h2>
        <ol>
          <li>Écrire au moment des faits, en notant l'heure réelle, sans laisser de ligne vide entre deux événements.</li>
          <li>Rester factuel : ce qui a été vu, entendu et fait, sans jugement ni supposition.</li>
          <li>Ne pas effacer : en cas d'erreur, barrer proprement et réécrire, puis viser.</li>
          <li>Faire viser la page par le chef de poste ou l'agent suivant lors de la relève.</li>
        </ol>
        <p>La durée de conservation et la forme exacte (registre papier relié, fichier, application) dépendent de votre contrat et des exigences du client : vérifiez-les dans le cahier des consignes du site.</p>

        <h2>Main courante papier ou électronique ?</h2>
        <p>Ce modèle convient pour tenir une main courante numérique simple, téléchargée en PDF à chaque vacation, ou pour obtenir des pages vierges à imprimer. Pour plusieurs sites, une main courante électronique partagée (horodatage automatique, photos, consultation par le client) fait gagner du temps et renforce la confiance. Je développe ce type d'<a href="/sur-mesure">outil sur mesure</a>, et le <a href="/outils/planning-agent-securite">générateur de planning d'agents</a> est déjà disponible gratuitement.</p>

        <h2>Questions fréquentes</h2>
        <div class="faq-list">
<?php foreach ([
    ['Le modèle de main courante est-il gratuit ?', 'Oui, gratuit et sans inscription. Vous pouvez la remplir en ligne et la télécharger en PDF, ou obtenir des pages vierges.'],
    ['Que se passe-t-il si je ferme la page ?', 'Rien n\'est perdu : la main courante est enregistrée en continu dans votre navigateur et réapparaît quand vous revenez sur la page depuis le même appareil. Rien n\'est envoyé sur internet. Pour l\'archiver, envoyez-la par e-mail ou enregistrez-la en PDF.'],
    ['Peut-on la remplir sur un téléphone ?', 'Oui. Sur téléphone, chaque événement s\'affiche comme une fiche facile à remplir, et le bouton « Événement maintenant » ajoute une ligne à l\'heure actuelle.'],
    ['Peut-on imprimer une main courante vierge ?', 'Oui : cliquez sur « Nouvelle vacation », puis « Télécharger le PDF » sans remplir de ligne. Vous obtenez une page A4 avec des lignes vides, prête à être imprimée et remplie à la main.'],
    ['Quelle différence avec le rapport de ronde ?', 'La main courante est le journal de toute la vacation. Le rapport de ronde détaille un passage précis sur les points de contrôle du site.'],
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
            <a href="/devis" class="btn btn-secondary">Mon devis en 2 minutes</a>
          </div>
        </div>
      </div>
    </div>
  </article>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
