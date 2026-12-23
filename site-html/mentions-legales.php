<?php
$pageTitle = 'Mentions Légales | Pertec';
$pageDescription = 'Mentions légales du site Pertec.fr - Création de sites internet.';
$canonicalUrl = '/mentions-legales';
$activeMenu = '';

require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate>
        <span class="dot"></span>
        Légal
      </div>
      <h1 data-animate>Mentions <span class="gradient-text">légales</span></h1>
      <p data-animate>Informations légales concernant le site Pertec.fr</p>
    </div>
  </section>

  <!-- Legal Content -->
  <section>
    <div class="container">
      <div class="legal-content">
        <div class="legal-section glass" data-animate>
          <h2>Éditeur du site</h2>
          <p>Le site <strong>pertec.fr</strong> est édité par :</p>
          <p>
            <strong>Pertec</strong><br>
            Créateur de sites internet<br>
            Adresse : Évreux, 27000, France<br>
            Téléphone : <a href="tel:<?= PERTEC_TEL_INTL ?>"><?= PERTEC_TEL ?></a><br>
            Email : contact@pertec.fr
          </p>
          <p>
            <strong>Statut juridique :</strong> Micro-entreprise<br>
            <strong>SIRET :</strong> 831 395 736 00018<br>
            <strong>Numéro de TVA :</strong> Non assujetti (article 293 B du CGI)
          </p>
          <p>
            <strong>Directeur de la publication :</strong> Fabien Perrin
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Hébergement</h2>
          <p>Le site pertec.fr est hébergé par :</p>
          <p>
            <strong>PlanetHoster</strong><br>
            Adresse : 4416 Louis B. Mayer, Laval, Québec H7P 0G1, Canada<br>
            Site web : <a href="https://www.planethoster.com" target="_blank" rel="noopener">www.planethoster.com</a>
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Propriété intellectuelle</h2>
          <p>
            L'ensemble du contenu de ce site (textes, images, graphismes, logo, icônes, sons, logiciels, etc.) est la propriété exclusive de Pertec, à l'exception des marques, logos ou contenus appartenant à d'autres sociétés partenaires ou auteurs.
          </p>
          <p>
            Toute reproduction, distribution, modification, adaptation, retransmission ou publication, même partielle, de ces différents éléments est strictement interdite sans l'accord écrit de Pertec.
          </p>
          <p>
            Cette représentation ou reproduction, par quelque procédé que ce soit, constitue une contrefaçon sanctionnée par les articles L.335-2 et suivants du Code de la propriété intellectuelle.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Limitation de responsabilité</h2>
          <p>
            Les informations contenues sur ce site sont aussi précises que possible et le site est périodiquement remis à jour, mais peut toutefois contenir des inexactitudes, des omissions ou des lacunes.
          </p>
          <p>
            Si vous constatez une lacune, erreur ou ce qui paraît être un dysfonctionnement, merci de bien vouloir le signaler par email à contact@pertec.fr en décrivant le problème de la manière la plus précise possible.
          </p>
          <p>
            Pertec ne pourra être tenu responsable des dommages directs et indirects causés au matériel de l'utilisateur, lors de l'accès au site pertec.fr, et résultant soit de l'utilisation d'un matériel ne répondant pas aux spécifications indiquées, soit de l'apparition d'un bug ou d'une incompatibilité.
          </p>
          <p>
            Pertec ne pourra également être tenu responsable des dommages indirects consécutifs à l'utilisation du site pertec.fr.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Liens hypertextes</h2>
          <p>
            Le site pertec.fr peut contenir des liens hypertextes vers d'autres sites présents sur le réseau Internet. Les liens vers ces autres ressources vous font quitter le site pertec.fr.
          </p>
          <p>
            Pertec décline toute responsabilité quant au contenu de ces sites et ne saurait être tenu responsable des dommages ou préjudices constatés à la suite de la consultation de ces sites externes.
          </p>
        </div>

        <div class="legal-section glass" data-animate>
          <h2>Droit applicable</h2>
          <p>
            Les présentes mentions légales sont régies par le droit français. En cas de litige, les tribunaux français seront seuls compétents.
          </p>
          <p>
            Pour toute question relative aux présentes mentions légales, vous pouvez nous contacter à l'adresse contact@pertec.fr.
          </p>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
