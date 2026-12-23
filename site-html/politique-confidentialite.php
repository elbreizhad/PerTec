<?php
$pageTitle = 'Politique de Confidentialité | Pertec';
$pageDescription = 'Politique de confidentialité et protection des données personnelles du site Pertec.fr - Conformité RGPD.';
$canonicalUrl = '/politique-confidentialite';
$activeMenu = '';

require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate>
        <span class="dot"></span>
        RGPD
      </div>
      <h1 data-animate>Politique de <span class="gradient-text">confidentialité</span></h1>
      <p data-animate>Protection de vos données personnelles - Conformité RGPD</p>
    </div>
  </section>

  <!-- Legal Content -->
  <section>
    <div class="container">
      <div class="legal-content">
        <div class="legal-section glass" data-animate>
          <h2>Introduction</h2>
          <p>
            La présente politique de confidentialité a pour objet d'informer les utilisateurs du site pertec.fr sur la manière dont leurs données personnelles sont collectées et traitées.
          </p>
          <p>
            Pertec s'engage à respecter la réglementation en vigueur applicable au traitement de données à caractère personnel et, en particulier, le Règlement (UE) 2016/679 du Parlement européen et du Conseil du 27 avril 2016 (RGPD).
          </p>
          <p>
            En utilisant ce site, vous acceptez les termes de cette politique de confidentialité.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Données collectées</h2>
          <p>
            Nous collectons les données personnelles suivantes lorsque vous utilisez notre site :
          </p>
          <ul>
            <li><strong>Données d'identification :</strong> nom, prénom, adresse email, numéro de téléphone</li>
            <li><strong>Données professionnelles :</strong> nom de l'entreprise, activité, ville</li>
            <li><strong>Données de navigation :</strong> adresse IP, type de navigateur, pages visitées, durée de visite</li>
            <li><strong>Données de communication :</strong> contenu des messages envoyés via le formulaire de contact</li>
          </ul>
          <p>
            Ces données sont collectées lorsque vous remplissez le formulaire de contact, demandez un devis ou vous inscrivez à notre newsletter.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Finalité du traitement</h2>
          <p>
            Les données personnelles collectées sont utilisées pour :
          </p>
          <ul>
            <li>Répondre à vos demandes de contact et de devis</li>
            <li>Vous fournir les services demandés</li>
            <li>Vous envoyer des informations commerciales (avec votre consentement)</li>
            <li>Améliorer nos services et l'expérience utilisateur du site</li>
            <li>Établir des statistiques de fréquentation</li>
            <li>Respecter nos obligations légales</li>
          </ul>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Durée de conservation</h2>
          <p>
            Vos données personnelles sont conservées pendant une durée qui n'excède pas la durée nécessaire aux finalités pour lesquelles elles sont collectées :
          </p>
          <ul>
            <li><strong>Données de contact :</strong> 3 ans à compter du dernier contact</li>
            <li><strong>Données clients :</strong> durée de la relation commerciale + 5 ans (obligations légales)</li>
            <li><strong>Données de navigation :</strong> 13 mois maximum</li>
            <li><strong>Newsletter :</strong> jusqu'à votre désinscription</li>
          </ul>
          <p>
            À l'expiration de ces délais, vos données sont supprimées ou anonymisées.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Cookies</h2>
          <p>
            Notre site utilise uniquement des cookies strictement nécessaires au fonctionnement du site. Un cookie est un petit fichier texte stocké sur votre appareil.
          </p>
          <p><strong>Cookies utilisés :</strong></p>
          <ul>
            <li><strong>Cookies de session :</strong> nécessaires au fonctionnement des formulaires (protection CSRF, anti-spam Cloudflare Turnstile)</li>
          </ul>
          <p>
            Nous n'utilisons pas de cookies de pistage publicitaire ni de cookies d'analyse d'audience. Les cookies de session sont automatiquement supprimés à la fermeture de votre navigateur.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Mesure d'audience</h2>
          <p>
            Pour améliorer le site, nous mesurons comment il est utilisé, directement sur notre serveur, sans cookie de mesure et sans outil tiers : pages consultées dans l'ordre, liens et boutons cliqués, défilement, dernière section lue et temps passé sur chaque page, temps de chargement, site ou campagne de provenance (par exemple « Google »), type d'appareil et de navigateur, le fait qu'un formulaire ait été commencé ou envoyé, l'utilisation des outils gratuits (par exemple « planning généré », « PDF téléchargé ») et les erreurs techniques rencontrées. Le contenu de ce que vous saisissez, dans les formulaires comme dans les outils, n'est jamais enregistré.
          </p>
          <p>
            Votre adresse IP n'est pas enregistrée. Pour regrouper les pages d'une même visite, une empreinte chiffrée est calculée à partir de l'adresse IP et du navigateur avec une clé qui change chaque jour : elle ne permet pas de vous identifier ni de relier vos visites d'un jour à l'autre. Ces données servent uniquement à des statistiques consultées par l'éditeur du site, ne sont transmises à personne et sont effacées au bout de 90 jours. Cette mesure entre dans le cadre de l'exemption de consentement prévue par la CNIL.
          </p>
          <p>
            Vous pouvez vous y opposer à tout moment : le réglage « Ne pas me suivre » (Do Not Track ou Global Privacy Control) de votre navigateur est respecté, ou cliquez ci-dessous (un petit cookie retient votre choix pendant 13 mois).
          </p>
          <p>
            <button type="button" class="btn btn-secondary" id="suivi-opposition">Ne plus mesurer ma navigation</button>
            <span id="suivi-opposition-etat" role="status" style="margin-left: 0.75rem;"></span>
          </p>
          <script>
            (function () {
              var bouton = document.getElementById('suivi-opposition');
              var etat = document.getElementById('suivi-opposition-etat');
              function afficher() {
                var refuse = /(^|; )pertec_nosuivi=1/.test(document.cookie);
                bouton.textContent = refuse ? 'Accepter à nouveau la mesure' : 'Ne plus mesurer ma navigation';
                etat.textContent = refuse ? 'Votre navigation n\'est plus mesurée sur ce navigateur.' : '';
              }
              bouton.addEventListener('click', function () {
                var refuse = /(^|; )pertec_nosuivi=1/.test(document.cookie);
                document.cookie = 'pertec_nosuivi=' + (refuse ? '; max-age=0' : '1; max-age=' + 13 * 30 * 86400) + '; path=/; SameSite=Lax; Secure';
                afficher();
              });
              afficher();
            })();
          </script>
        </div>

        <div class="legal-section glass" data-animate id="assistant">
          <h2>Assistant IA</h2>
          <p>
            La bulle « Une question ? » ouvre un assistant conversationnel : c'est une intelligence artificielle (Claude, de la société Anthropic), pas une personne. Il répond à partir des informations publiées sur ce site et peut se tromper : seuls un devis ou un échange avec Fabien Perrin engagent Pertec.
          </p>
          <p>
            Les messages que vous y écrivez sont envoyés à Anthropic, qui les traite pour générer la réponse, pour le compte de Pertec. Ils sont aussi conservés par Pertec pendant 6 mois, sans votre adresse IP, pour vérifier la qualité des réponses et améliorer le site. Un cookie de session garde la conversation en cours ; il disparaît à la fermeture du navigateur. Merci de ne pas y écrire d'informations personnelles ou sensibles : pour être recontacté, utilisez le bouton « Parler à Fabien » ou le <a href="/contact">formulaire de contact</a>. Base légale : l'intérêt légitime de Pertec à répondre aux questions des visiteurs. Pour faire supprimer une conversation, écrivez à <strong>contact@pertec.fr</strong>.
          </p>
          <p>
            Le bouton « Parler à Fabien » de l'assistant vous permet de laisser votre prénom, un e-mail ou un numéro de téléphone et, si vous le souhaitez, un mot. Ces informations, avec la conversation en cours et la page consultée, sont envoyées par e-mail à Fabien Perrin et rangées avec les messages du formulaire de contact, pour vous recontacter au sujet de votre demande et pour rien d'autre. Une alerte reprenant votre prénom, votre moyen de contact, votre mot et votre dernière question lui est aussi envoyée sur son téléphone par la messagerie Telegram. Fabien peut vous répondre depuis Telegram : sa réponse s'affiche dans la bulle de l'assistant, et les messages que vous lui écrivez ensuite lui sont transmis par la même messagerie. Si vous avez quitté le site et laissé un e-mail, sa réponse vous est envoyée par e-mail. Ces échanges sont conservés avec votre demande. Base légale : votre demande d'être recontacté. Durée de conservation : la même que pour les demandes de contact (voir ci-dessus).
          </p>
          <p>
            L'esquisse de site de la page Devis fonctionne de la même façon : la description de votre projet (et le nom et la ville, si vous les indiquez) est envoyée à Anthropic pour rédiger les textes de l'esquisse, puis conservée par Pertec pendant 6 mois, sans votre adresse IP, pour comprendre les projets des visiteurs et améliorer le service. Les textes de l'esquisse sont des propositions générées automatiquement, à valider ensemble.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Prospection commerciale</h2>
          <p>
            Pertec peut écrire à des entreprises pour leur présenter ses services. Les informations utilisées sont celles de l'entreprise publiées dans l'annuaire officiel des entreprises (nom, commune, activité, date de création) et une adresse e-mail professionnelle. Base légale : l'intérêt légitime de Pertec à faire connaître ses services aux professionnels.
          </p>
          <p>
            Les liens vers pertec.fr contenus dans ces e-mails sont personnels : une visite arrivée par ce lien est rattachée à l'entreprise destinataire (pages consultées, date). Certains e-mails contiennent aussi une petite image qui indique s'ils ont été ouverts. Ces informations ne servent qu'à adapter le suivi commercial, ne sont transmises à personne et sont supprimées sur simple demande.
          </p>
          <p>
            Pour ne plus être contacté, il suffit de répondre « stop » à l'e-mail reçu ou d'écrire à <strong>contact@pertec.fr</strong> : plus aucun message ne vous sera envoyé.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Vos droits</h2>
          <p>
            Conformément au RGPD, vous disposez des droits suivants concernant vos données personnelles :
          </p>
          <ul>
            <li><strong>Droit d'accès :</strong> obtenir la confirmation que vos données sont traitées et en recevoir une copie</li>
            <li><strong>Droit de rectification :</strong> demander la correction de données inexactes ou incomplètes</li>
            <li><strong>Droit à l'effacement :</strong> demander la suppression de vos données dans certains cas</li>
            <li><strong>Droit à la limitation :</strong> demander la limitation du traitement de vos données</li>
            <li><strong>Droit à la portabilité :</strong> recevoir vos données dans un format structuré et lisible</li>
            <li><strong>Droit d'opposition :</strong> vous opposer au traitement de vos données</li>
            <li><strong>Droit de retrait du consentement :</strong> retirer votre consentement à tout moment</li>
          </ul>
          <p>
            Pour exercer ces droits, contactez-nous à l'adresse : <strong>contact@pertec.fr</strong>
          </p>
          <p>
            Vous disposez également du droit d'introduire une réclamation auprès de la CNIL (Commission Nationale de l'Informatique et des Libertés).
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Sécurité des données</h2>
          <p>
            Nous mettons en œuvre toutes les mesures techniques et organisationnelles appropriées pour assurer la sécurité de vos données personnelles :
          </p>
          <ul>
            <li>Chiffrement SSL des données transmises</li>
            <li>Accès restreint aux données personnelles</li>
            <li>Sauvegardes régulières et sécurisées</li>
            <li>Mise à jour régulière des systèmes de sécurité</li>
          </ul>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Contact</h2>
          <p>
            Pour toute question concernant cette politique de confidentialité ou pour exercer vos droits, vous pouvez nous contacter :
          </p>
          <p>
            <strong>Par email :</strong> contact@pertec.fr<br>
            <strong>Par téléphone :</strong> <a href="tel:<?= PERTEC_TEL_INTL ?>"><?= PERTEC_TEL ?></a><br>
            <strong>Par courrier :</strong> Pertec - Évreux, 27000, France
          </p>
          <p>
            <strong>Dernière mise à jour :</strong> <?= date('F Y') ?>
          </p>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
