<?php
/**
 * Pertec - Page Tarifs
 * Deux modes : location (abonnement 24 mois) ou achat (paiement unique + maintenance)
 */

$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$engagement = $tarifs['formule']['engagement'];
$maintenance = $tarifs['maintenance'];
$euros = fn(int $n) => number_format($n, 0, ',', ' ');

$pageTitle = 'Tarifs création site internet | Dès ' . $formules['vitrine']['mensuel'] . ' €/mois ou à l\'achat | Pertec';
$pageDescription = 'Site internet en location dès ' . $formules['vitrine']['mensuel'] . ' €/mois ou à l\'achat dès ' . $euros($formules['vitrine']['achat']) . ' €. Site vitrine, pro, complet ou e-commerce. Hébergement, maintenance et modifications compris.';
$canonicalUrl = '/tarifs';
$activeMenu = 'tarifs';

require_once __DIR__ . '/includes/header.php';
?>

  <section class="page-header">
    <div class="container">
      <div class="hero-badge glass" data-animate>
        <span class="dot"></span>
        Tarifs transparents
      </div>
      <h1 data-animate>Votre site internet <span class="gradient-text">en location ou à l'achat</span></h1>
      <p data-animate>Payez chaque mois sans rien avancer, ou achetez votre site en une fois. Même site, même qualité, vous choisissez.</p>
    </div>
  </section>

  <!-- Grille tarifaire -->
  <section>
    <div class="container">
      <div class="pricing-grid cols-4">
        <?php foreach ($formules as $id => $formule): ?>
        <div class="pricing-card glass<?= $formule['badge'] ? ' pricing-featured' : '' ?>" data-animate>
          <?php if ($formule['badge']): ?>
          <div class="pricing-badge"><?= htmlspecialchars($formule['badge']) ?></div>
          <?php endif; ?>
          <h3 class="pricing-title"><?= htmlspecialchars($formule['label']) ?></h3>
          <p class="pricing-desc"><?= htmlspecialchars($formule['description']) ?></p>
          <div class="pricing-price">
            <span class="pricing-amount"><?= $formule['mensuel'] ?></span>
            <span class="pricing-unit">€/mois</span>
          </div>
          <p class="pricing-engagement">Location, engagement <?= $engagement ?> mois</p>
          <p class="pricing-achat">ou <strong><?= $euros($formule['achat']) ?> €</strong> à l'achat<br>+ maintenance <?= $maintenance['mensuel'] ?> €/mois</p>
          <a href="/contact" class="btn <?= $formule['badge'] ? 'btn-primary' : 'btn-secondary' ?>">Demander un devis</a>
        </div>
        <?php endforeach; ?>
      </div>

      <p class="pricing-note" data-animate>
        <small style="color: var(--gray-500);"><?= htmlspecialchars($tarifs['config']['tva_mention']) ?></small>
      </p>
    </div>
  </section>

  <!-- Location ou achat -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Location ou achat : <span class="gradient-text">que choisir ?</span></h2>
      </div>

      <div class="modes-grid">
        <div class="mode-card glass" data-animate>
          <h3>🔄 Location</h3>
          <p>Vous ne sortez rien au départ. Tout est compris dans le loyer mensuel.</p>
          <ul>
            <li>Engagement de <?= $engagement ?> mois</li>
            <li>Hébergement, nom de domaine, sécurité, sauvegardes</li>
            <li>Modifications illimitées, faites sous 48 h</li>
            <li><?= htmlspecialchars($tarifs['location']['apres']) ?></li>
          </ul>
        </div>
        <div class="mode-card glass" data-animate>
          <h3>💰 Achat</h3>
          <p>Vous payez votre site une fois, il vous appartient dès sa mise en ligne.</p>
          <ul>
            <li>Paiement unique, à partir de <?= $euros($formules['vitrine']['achat']) ?> €</li>
            <li>Maintenance <?= $maintenance['mensuel'] ?> €/mois, <?= $maintenance['minimum'] ?> mois minimum : <?= htmlspecialchars(lcfirst($maintenance['description'])) ?></li>
            <li>Ensuite, maintenance résiliable avec un mois de préavis : vous récupérez alors les fichiers de votre site</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Comparateur -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Comparez les <span class="gradient-text">formules</span></h2>
      </div>

      <div class="comparateur-wrapper" data-animate>
        <table class="comparateur">
          <thead>
            <tr>
              <th></th>
              <?php foreach ($formules as $id => $formule): ?>
              <th class="<?= $formule['badge'] ? 'col-featured' : '' ?>">
                <?= htmlspecialchars($formule['label']) ?>
                <span class="comparateur-price"><?= $formule['mensuel'] ?>€/mois</span>
                <small><?= $euros($formule['achat']) ?> € à l'achat</small>
              </th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($tarifs['comparatif'] as $feature => $values): ?>
            <tr>
              <td class="feature-name"><?= htmlspecialchars($feature) ?></td>
              <?php foreach (array_keys($formules) as $plan): ?>
              <td class="<?= $formules[$plan]['badge'] ? 'col-featured' : '' ?>">
                <?php
                $val = $values[$plan];
                if ($val === true) {
                    echo '<svg class="check-icon" width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>';
                } elseif ($val === false) {
                    echo '<span class="no-feature">—</span>';
                } else {
                    echo '<span class="feature-text">' . htmlspecialchars($val) . '</span>';
                }
                ?>
              </td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Ce qui est inclus -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Tout est <span class="gradient-text">inclus</span></h2>
        <p class="section-subtitle" data-animate>Dans chaque formule, sans supplément.</p>
      </div>

      <div class="inclus-grid">
        <?php foreach ($tarifs['inclus'] as $item): ?>
        <div class="inclus-item glass" data-animate>
          <svg width="20" height="20" viewBox="0 0 20 20" fill="var(--primary)">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span><?= htmlspecialchars($item) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Options de montée en gamme -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Compléter le <span class="gradient-text">Site Vitrine ou le Site Pro</span></h2>
        <p class="section-subtitle" data-animate>Besoin d'un seul élément de la formule du dessus ? Ajoutez-le à la carte. Au-delà de deux ou trois options, la formule du dessus revient moins cher.</p>
      </div>

      <div class="comparateur-wrapper" data-animate>
        <table class="comparateur options-table">
          <thead>
            <tr><th>Option</th><th>Location</th><th>Achat</th></tr>
          </thead>
          <tbody>
            <?php foreach ($tarifs['options_montee']['groupes'] as $base => $groupe):
                $vers = $formules[$groupe['vers']];
            ?>
            <tr class="options-total"><td colspan="3"><?= htmlspecialchars($groupe['label']) ?> (<?= $formules[$base]['mensuel'] ?> €/mois)</td></tr>
            <?php foreach ($groupe['options'] as $opt): ?>
            <tr>
              <td><?= htmlspecialchars($opt['label']) ?><small><?= htmlspecialchars($opt['description']) ?></small></td>
              <td>+ <?= $opt['mensuel'] ?> €/mois</td>
              <td>+ <?= $euros($opt['achat']) ?> €</td>
            </tr>
            <?php endforeach; ?>
            <tr>
              <td colspan="3"><small>Toutes ces options sont comprises dans le <?= htmlspecialchars($vers['label']) ?>, à <?= $vers['mensuel'] ?> €/mois ou <?= $euros($vers['achat']) ?> € à l'achat.</small></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Options mensuelles -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Options <span class="gradient-text">mensuelles</span></h2>
        <p class="section-subtitle" data-animate>Des services récurrents, en location comme à l'achat.</p>
      </div>

      <div class="features-grid">
        <?php foreach ($tarifs['options_recurrentes']['options'] as $id => $opt): ?>
        <div class="feature-card glass" data-animate>
          <h3><?= htmlspecialchars($opt['label']) ?></h3>
          <p><?= htmlspecialchars($opt['description']) ?></p>
          <p class="option-pour"><em><?= htmlspecialchars($opt['pour']) ?></em></p>
          <p class="option-price">+ <?= $opt['mensuel'] ?> €/mois</p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Pour aller plus loin -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Pour aller <span class="gradient-text">plus loin</span></h2>
        <p class="section-subtitle" data-animate>Pour les entreprises qui couvrent plusieurs villes, plusieurs agences ou plusieurs langues.</p>
      </div>

      <div class="features-grid">
        <?php foreach ($tarifs['options_plus']['options'] as $id => $opt): ?>
        <div class="feature-card glass" data-animate>
          <h3><?= htmlspecialchars($opt['label']) ?></h3>
          <p><?= htmlspecialchars($opt['description']) ?></p>
          <p class="option-price">+ <?= $opt['mensuel'] ?> €/mois <small>ou <?= $euros($opt['achat']) ?> € à l'achat</small></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Prestations ponctuelles -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Prestations <span class="gradient-text">ponctuelles</span></h2>
        <p class="section-subtitle" data-animate>Pour compléter votre site, payées une fois.</p>
      </div>

      <div class="features-grid">
        <?php foreach ($tarifs['options_uniques']['options'] as $id => $opt): ?>
        <div class="feature-card glass" data-animate>
          <h3><?= htmlspecialchars($opt['label']) ?></h3>
          <p><?= htmlspecialchars($opt['description']) ?></p>
          <p class="option-price"><?= $opt['prix'] ?> €<?= isset($opt['unite']) ? ' <small>' . htmlspecialchars($opt['unite']) . '</small>' : '' ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Comment ça marche -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Comment ça <span class="gradient-text">fonctionne</span></h2>
      </div>

      <div class="zone-card glass-strong" data-animate>
        <div class="how-it-works">
          <div class="how-step">
            <div class="how-number">1</div>
            <div>
              <h4>On échange</h4>
              <p>Vous me décrivez votre projet, je vous envoie un devis personnalisé sous 24h, en location et à l'achat.</p>
            </div>
          </div>
          <div class="how-step">
            <div class="how-number">2</div>
            <div>
              <h4>Je crée votre site</h4>
              <p>Design, rédaction, développement. Vous validez chaque étape. Mise en ligne sous 3-4 semaines.</p>
            </div>
          </div>
          <div class="how-step">
            <div class="how-number">3</div>
            <div>
              <h4>Vous payez</h4>
              <p>En location : prélèvement mensuel, engagement <?= $engagement ?> mois. À l'achat : paiement du site, puis maintenance mensuelle (<?= $maintenance['minimum'] ?> mois minimum).</p>
            </div>
          </div>
          <div class="how-step">
            <div class="how-number">4</div>
            <div>
              <h4>Je reste votre contact</h4>
              <p>Hébergement, sécurité, mises à jour et modifications : je m'en occupe tant que vous restez avec moi.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section>
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Questions <span class="gradient-text">fréquentes</span></h2>
      </div>

      <div class="faq-list">
        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Location ou achat : lequel est le plus avantageux ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>La location ne demande aucune avance et comprend les modifications illimitées : <?= $formules['vitrine']['mensuel'] ?> €/mois au lieu de <?= $euros($formules['vitrine']['achat']) ?> € d'un coup pour un Site Vitrine. L'achat demande un investissement au départ mais revient moins cher si vous gardez votre site plusieurs années. Je vous chiffre les deux dans le devis.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Que se passe-t-il après <?= $engagement ?> mois de location ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p><?= htmlspecialchars($tarifs['location']['apres']) ?> Vous gardez tout ce qui était compris : hébergement, sécurité et modifications illimitées.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Pourquoi une maintenance avec l'achat ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>Un site sans maintenance se dégrade : failles de sécurité, certificat qui expire, sauvegardes absentes, perte de positions sur Google. La maintenance (<?= $maintenance['mensuel'] ?> €/mois, <?= $maintenance['minimum'] ?> mois minimum) comprend l'hébergement et le nom de domaine, que vous devriez de toute façon payer ailleurs. Ensuite, elle est résiliable avec un mois de préavis.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Puis-je résilier la location avant <?= $engagement ?> mois ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>L'engagement de <?= $engagement ?> mois couvre le coût de création du site. Une résiliation anticipée implique le paiement des mensualités restantes.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Quelle formule choisir ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p><strong><?= htmlspecialchars($formules['vitrine']['label']) ?></strong> (<?= $formules['vitrine']['mensuel'] ?> €/mois) : jusqu'à 5 pages, pour présenter votre activité.<br>
            <strong><?= htmlspecialchars($formules['pro']['label']) ?></strong> (<?= $formules['pro']['mensuel'] ?> €/mois) : jusqu'à 10 pages, une page par prestation et des textes rédigés pour Google.<br>
            <strong><?= htmlspecialchars($formules['complet']['label']) ?></strong> (<?= $formules['complet']['mensuel'] ?> €/mois) : jusqu'à 15 pages, avec zones d'intervention, recrutement, avis Google et FAQ. Le bon choix si vous couvrez plusieurs villes ou recrutez régulièrement.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Les modifications sont-elles vraiment incluses ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>En location, oui, illimitées : changement de texte, ajout de photos, mise à jour des tarifs... Je m'en occupe sous 48h. À l'achat, la maintenance comprend 2 h de modifications par mois. Seules les refontes complètes ou ajouts de fonctionnalités majeures sont en supplément.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Qui héberge mon site ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>Votre site est hébergé par mes soins sur une infrastructure performante et sécurisée. Vous n'avez rien à gérer : sauvegardes, mises à jour et sécurité sont inclus.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Le site m'appartient-il ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>À l'achat, oui, dès sa mise en ligne. En location, il vous est transféré gratuitement si vous résiliez après les <?= $engagement ?> mois d'engagement : vous récupérez l'intégralité des fichiers pour les confier à l'hébergeur de votre choix.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-box glass-strong" data-animate>
        <h2 class="section-title">Prêt à <span class="gradient-text">démarrer</span> ?</h2>
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et personnalisé sous 24h.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/contact" class="btn btn-primary">Demander un devis gratuit</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
