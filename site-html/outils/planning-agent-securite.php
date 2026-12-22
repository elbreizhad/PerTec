<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Planning agent de sécurité gratuit : générateur | Pertec';
$pageDescription = 'Créez gratuitement le planning de vos agents de sécurité : 2×12, 3×8, 24h/24. Repos de 11 h et heures par semaine vérifiés, export Excel et PDF.';
$canonicalUrl = '/outils/planning-agent-securite';
$activeMenu = 'outils';
$ogData = ['title' => 'Générateur gratuit de planning d\'agents de sécurité', 'description' => 'Planning 2×12, 3×8 ou 24h/24 en quelques secondes, règles de repos vérifiées, export Excel et PDF.'];
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebApplication',
            'name' => 'Générateur de planning d\'agents de sécurité',
            'url' => 'https://pertec.fr/outils/planning-agent-securite',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Tous (navigateur web)',
            'inLanguage' => 'fr-FR',
            'isAccessibleForFree' => true,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
            'description' => 'Outil gratuit en ligne pour créer le planning des agents de sécurité privée : cycles 2×12 h, 3×8 h, jour ou nuit, vérification des 11 h de repos, du plafond d\'heures hebdomadaire et du jour de repos, export Excel et PDF.',
            'featureList' => ['Cycles 2×12 h et 3×8 h', 'Couverture 24 h/24 multi-postes', 'Vérification des 11 h de repos', 'Plafond d\'heures par semaine', 'Congés, absences et formations', 'Modification à la main avec recalcul automatique', 'Heures de nuit, de dimanche et de jours fériés', 'Contrat et préférence jour ou nuit par agent', 'Envoi du planning par SMS ou WhatsApp', 'PDF mis en page pour l\'équipe et pour chaque agent', 'Export agenda (.ics) et Excel (CSV)', 'Sauvegarde automatique dans le navigateur'],
            'provider' => ['@id' => 'https://pertec.fr/#entreprise'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://pertec.fr/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Outils', 'item' => 'https://pertec.fr/outils/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Planning agent de sécurité', 'item' => 'https://pertec.fr/outils/planning-agent-securite'],
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
$extraScripts = '  <script src="' . asset('/js/pdf-outils.js') . '" data-avis="' . htmlspecialchars(GOOGLE_AVIS_URL) . '" defer></script>' . "\n" . '  <script src="' . asset('/js/planning-securite.js') . '" defer></script>' . "\n";

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="page-header outil-header">
    <div class="container">
      <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <a href="/outils/">Outils</a> › <span>Planning agent de sécurité</span></nav>
      <div class="hero-badge" data-animate><span class="dot"></span>Outil gratuit · sans inscription · développé par Pertec</div>
      <h1 data-animate>Planning agent de sécurité : <span class="gradient-text">générateur gratuit</span></h1>
      <p data-animate>Indiquez vos postes, votre cycle (2×12 h, 3×8 h, jour ou nuit) et vos agents : le planning se construit en une seconde, en respectant les 11 h de repos et votre plafond d'heures. Posez les congés d'un clic, récupérez les heures de nuit, de dimanche et de fériés pour la paie, et envoyez son planning à chaque agent par SMS ou dans son agenda.</p>
    </div>
  </section>

  <section class="outil-zone">
    <div class="container">
      <form id="pl-form" class="pl-form" novalidate>
        <fieldset>
          <legend>1 · Le site à couvrir</legend>
          <label>Nom du site ou du client <small>(facultatif)</small><input type="text" name="site" maxlength="60" placeholder="ex. Entrepôt Logistique Nord"></label>
          <label>Postes simultanés<input type="number" name="postes" min="1" max="6" value="1"></label>
          <label>Cycle de vacations
            <select name="cycle">
              <option value="2x12" selected>24 h/24 en 2 × 12 h (7h-19h / 19h-7h)</option>
              <option value="2x12b">24 h/24 en 2 × 12 h (6h-18h / 18h-6h)</option>
              <option value="3x8">24 h/24 en 3 × 8 h (6h-14h / 14h-22h / 22h-6h)</option>
              <option value="jour12">Jour seulement, 12 h (7h-19h)</option>
              <option value="nuit12">Nuit seulement, 12 h (19h-7h)</option>
              <option value="jour8">Journée, 8 h (8h-16h)</option>
              <option value="perso">Autres horaires (à préciser)</option>
            </select>
          </label>
          <p class="pl-explication" aria-live="polite"></p>
          <label class="pl-perso" hidden>Prise de poste<input type="time" name="persoDebut" value="08:00" step="900"></label>
          <label class="pl-perso" hidden>Fin de poste<input type="time" name="persoFin" value="18:00" step="900"></label>
          <div class="pl-jours" role="group" aria-label="Jours à couvrir">
            <span>Jours à couvrir</span>
            <?php foreach ([1 => 'Lun', 2 => 'Mar', 3 => 'Mer', 4 => 'Jeu', 5 => 'Ven', 6 => 'Sam', 0 => 'Dim'] as $n => $j): ?>
              <label><input type="checkbox" name="jour" value="<?= $n ?>" checked> <?= $j ?></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <fieldset>
          <legend>2 · Les agents et la période</legend>
          <label>Nombre d'agents<input type="number" name="nbAgents" min="1" max="30" value="5"></label>
          <label>Noms des agents <small>(un par ligne, facultatif)</small><textarea name="agents" rows="5" placeholder="Martin&#10;Durand ; 39&#10;Leroy ; nuit&#10;Petit ; 28 ; jour"></textarea><small class="pl-aide">Option après un point-virgule : heures du contrat (« ; 39 », 35 h par défaut) et « ; jour » ou « ; nuit » pour un agent qui ne fait que le jour ou la nuit.</small></label>
          <label>Premier jour<input type="date" name="debut"></label>
          <label>Durée
            <select name="semaines"><option value="1">1 semaine</option><option value="2">2 semaines</option><option value="4" selected>4 semaines</option><option value="8">8 semaines</option><option value="12">12 semaines</option></select>
          </label>
          <label>Plafond d'heures par semaine<input type="number" name="plafond" min="35" max="60" value="48"></label>
          <p class="pl-note">Rien n'est envoyé sur internet : votre dernier planning est gardé uniquement dans ce navigateur, pour le retrouver la prochaine fois.</p>
          <button type="submit" class="btn btn-primary">Générer le planning</button>
        </fieldset>
      </form>
      <div id="pl-resultat" class="pl-resultat" aria-live="polite" hidden></div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/outil-pro.php'; echo outil_pro_bloc('planning'); ?>

  <article class="outil-contenu">
    <div class="container">
      <div class="article-prose">
        <h2>Comment faire un planning d'agents de sécurité en 5 étapes</h2>
        <ol>
          <li><strong>Lister les besoins du site</strong> : nombre de postes à tenir en même temps, jours et heures de présence, qualifications exigées (SSIAP, agent cynophile, rondier…).</li>
          <li><strong>Choisir le cycle</strong> : 2 × 12 h pour une présence 24 h/24 avec peu de relèves, 3 × 8 h pour des vacations plus courtes, ou une vacation unique de jour ou de nuit.</li>
          <li><strong>Calculer le nombre d'agents</strong> : heures à couvrir par semaine divisées par les heures qu'un agent peut faire (voir plus bas).</li>
          <li><strong>Répartir en respectant les repos</strong> : 11 h minimum entre deux vacations, un jour de repos par semaine, plafond d'heures hebdomadaire.</li>
          <li><strong>Communiquer et ajuster</strong> : diffuser le planning à l'avance, puis gérer les absences et les remplacements.</li>
        </ol>
        <p>Le générateur ci-dessus fait les étapes 3 à 5 à votre place : il répartit les vacations en équilibrant les heures, les nuits et les week-ends, signale ce qu'il n'a pas pu couvrir, et prépare un message par agent.</p>

        <h2>Les règles à respecter pour un planning de sécurité privée</h2>
        <p>Les principales règles viennent du Code du travail et de la convention collective nationale des entreprises de prévention et de sécurité (IDCC 1351). Les plus courantes :</p>
        <ul>
          <li><strong>12 heures maximum par vacation</strong>, durée maximale prévue par la convention collective.</li>
          <li><strong>11 heures de repos consécutives</strong> au minimum entre deux vacations.</li>
          <li><strong>48 heures maximum sur une semaine</strong>, et 44 heures en moyenne sur 12 semaines consécutives.</li>
          <li><strong>Un repos hebdomadaire</strong> d'au moins 24 heures, qui s'ajoute aux 11 heures de repos quotidien.</li>
          <li><strong>Un planning communiqué à l'avance</strong> aux agents, avec des délais de prévenance en cas de modification fixés par la convention.</li>
        </ul>
        <p>Ces règles peuvent être précisées par un accord d'entreprise ou évoluer : vérifiez toujours la version en vigueur de la convention collective avant de diffuser un planning. Le générateur est une aide à l'organisation, pas un avis juridique.</p>

        <h2>Combien d'agents pour un poste 24 h/24 ?</h2>
        <p>Une semaine compte 168 heures. Pour tenir <strong>un seul poste jour et nuit, 7 jours sur 7</strong>, avec des agents qui font en moyenne 40 à 44 heures par semaine, il faut donc au moins <strong>4 à 5 agents</strong>, sans compter les congés, les formations et les absences. Deux postes simultanés demandent le double. C'est le calcul que le générateur affiche en repère au-dessus du planning.</p>

        <h2>Ce que le générateur fait pour vous</h2>
        <ul>
          <li><strong>Congés et absences en un clic</strong> : cliquez sur une case pour poser un congé, une absence, une formation ou un repos, ou pour imposer une vacation. Le reste du planning se réorganise autour, en respectant toujours les règles de repos.</li>
          <li><strong>Contrats et préférences</strong> : indiquez les heures du contrat de chaque agent (« Durand ; 39 ») et ceux qui ne font que le jour ou que la nuit (« Leroy ; nuit »). Les heures sont réparties en proportion.</li>
          <li><strong>Équité</strong> : les nuits et les week-ends sont répartis entre les agents, sans casser les séries de nuits.</li>
          <li><strong>Préparation de la paie</strong> : pour chaque agent, les heures totales, la moyenne par semaine, l'écart avec le contrat, les heures de nuit (21 h - 6 h), de dimanche et de jours fériés, qui sont repérés automatiquement.</li>
          <li><strong>Contrôle permanent</strong> : après chaque modification, les cases qui posent problème (repos trop court, trop de jours d'affilée, plafond dépassé) sont signalées en rouge, et une ligne indique les vacations non couvertes jour par jour.</li>
          <li><strong>Diffusion aux agents</strong> : copiez le planning d'un agent pour l'envoyer par SMS ou WhatsApp, ou téléchargez-le au format agenda (.ics) pour qu'il apparaisse sur son téléphone.</li>
          <li><strong>Sauvegarde automatique</strong> : votre dernier planning est gardé dans votre navigateur. Revenez demain, il sera toujours là.</li>
        </ul>

        <h2>2 × 12 h ou 3 × 8 h : quel cycle choisir ?</h2>
        <div class="article-table-wrap">
          <table class="article-table article-table-2col">
            <thead><tr><th>Cycle</th><th>Avantages et limites</th></tr></thead>
            <tbody>
              <tr><td><strong>2 × 12 h</strong></td><td>Deux relèves par jour seulement, moins de jours travaillés pour les agents. Vacations longues : à surveiller pour la vigilance, surtout de nuit.</td></tr>
              <tr><td><strong>3 × 8 h</strong></td><td>Vacations plus courtes, plus de relèves et plus de jours travaillés. Utile sur les sites où la vigilance doit rester maximale.</td></tr>
              <tr><td><strong>Jour ou nuit seule</strong></td><td>Pour les sites fermés une partie de la journée : gardiennage de nuit, accueil en journée, événementiel.</td></tr>
            </tbody>
          </table>
        </div>

        <h2>Planning Excel ou logiciel de planning ?</h2>
        <p>Un modèle Excel suffit tant que l'équipe est petite et stable. Dès que les sites, les absences et les remplacements se multiplient, un outil qui vérifie les règles et prévient les agents fait gagner des heures chaque mois. Le générateur vous donne un premier planning exportable dans Excel ; pour un outil adapté à votre organisation (plusieurs sites, qualifications, échanges entre agents, agenda sur téléphone), je développe des <a href="/sur-mesure">logiciels de planning sur mesure</a>, comme celui conçu pour un <a href="/conseils/planning-cabinet-infirmier">cabinet infirmier</a>.</p>

        <h2>Questions fréquentes</h2>
        <div class="faq-list">
<?php foreach ([
    ['Le générateur de planning est-il vraiment gratuit ?', 'Oui, entièrement gratuit et sans inscription. Le calcul se fait dans votre navigateur : les noms des agents ne sont jamais envoyés sur internet.'],
    ['Comment obtenir le planning en PDF ?', 'Cliquez sur « Télécharger le PDF » : vous obtenez un fichier A4 paysage en couleurs, avec le planning par période de 4 semaines, les jours fériés repérés et le récapitulatif des heures par agent. Chaque agent peut aussi recevoir son propre PDF, jour par jour.'],
    ['Comment exporter le planning vers Excel ?', 'Cliquez sur « Télécharger pour Excel » : vous obtenez un fichier CSV qui s\'ouvre directement dans Excel, LibreOffice ou Google Sheets, avec une ligne par agent et une colonne par jour.'],
    ['Que signifie « vacation non couverte » ?', 'C\'est une vacation que le générateur n\'a pu attribuer à aucun agent sans enfreindre une règle (repos de 11 h, plafond hebdomadaire, jour de repos). Ajoutez un agent, réduisez la couverture ou relevez le plafond si votre accord le permet.'],
    ['Comment poser un congé ou une absence ?', 'Une fois le planning généré, cliquez sur la case de l\'agent et du jour, puis choisissez Congé payé, Absence, Formation ou Repos imposé. Le planning est recalculé autour, et la case reste fixée même si vous régénérez.'],
    ['Comment envoyer son planning à chaque agent ?', 'Sous le planning, choisissez l\'agent puis « Copier le texte » pour le coller dans un SMS, WhatsApp ou un e-mail, ou « Ajouter à son agenda » pour obtenir un fichier .ics qui s\'ouvre dans l\'agenda du téléphone.'],
    ['Mon planning est-il sauvegardé ?', 'Oui, dans votre navigateur uniquement : en revenant sur la page depuis le même ordinateur, vous retrouvez votre dernier planning et vos modifications. Rien n\'est envoyé sur nos serveurs. Pour l\'archiver, exportez-le en Excel ou en PDF.'],
    ['Le générateur tient-il compte des qualifications SSIAP ou cynophiles ?', 'Pas encore : il répartit les vacations entre des agents interchangeables. Vous pouvez imposer à la main les vacations d\'un agent qualifié. Pour gérer les qualifications, plusieurs sites ou les remplacements, un outil sur mesure est plus adapté.'],
    ['Les règles utilisées sont-elles à jour ?', 'Elles reprennent les règles les plus courantes du Code du travail et de la convention collective de la prévention-sécurité. Elles peuvent être adaptées par accord d\'entreprise : vérifiez toujours le texte en vigueur.'],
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
