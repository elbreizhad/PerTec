<?php
/**
 * Pertec - Page Tarifs
 * Deux modes : location (abonnement 24 mois) ou achat (paiement unique + maintenance)
 */

$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];
$engagement = $tarifs['formule']['engagement'];
$maintenance = $tarifs['maintenance'];
$niveaux = $maintenance['niveaux'];
$acompte = $tarifs['achat']['acompte'];
$euros = fn(int $n) => number_format($n, 0, ',', ' ');

$pageTitle = 'Tarifs création site internet : dès ' . $formules['vitrine']['mensuel'] . ' €/mois | Pertec';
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
      <div class="hero-buttons" style="margin-top: 1.75rem;" data-animate>
        <a href="/devis" class="btn btn-primary">Mon devis en 2 minutes</a>
        <a href="#comparatif" class="btn btn-secondary">Comparer les formules</a>
      </div>
      <p style="margin-top: 1rem; font-size: 1rem;">Une question ? <a href="tel:<?= PERTEC_TEL_INTL ?>" style="font-weight: 600; white-space: nowrap;"><?= PERTEC_TEL ?></a></p>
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
          <h2 class="pricing-title"><?= htmlspecialchars($formule['label']) ?></h2>
          <p class="pricing-desc"><?= htmlspecialchars($formule['description']) ?></p>
          <div class="pricing-price">
            <span class="pricing-amount"><?= $formule['mensuel'] ?></span>
            <span class="pricing-unit">€/mois</span>
          </div>
          <p class="pricing-engagement">Location, engagement <?= $engagement ?> mois</p>
          <p class="pricing-achat">ou <strong><?= $euros($formule['achat']) ?> €</strong> à l'achat<br>+ maintenance dès <?= $id === 'ecommerce' ? $niveaux['essentielle']['ecommerce'] : $maintenance['mensuel'] ?> €/mois</p>
          <a href="/devis-detaille?f=<?= $id ?>" class="btn <?= $formule['badge'] ? 'btn-primary' : 'btn-secondary' ?>">Mon devis gratuit immédiat</a>
        </div>
        <?php endforeach; ?>
      </div>

      <p class="pricing-note" data-animate>
        <small style="color: var(--gray-500);"><?= htmlspecialchars($tarifs['config']['tva_mention']) ?></small>
      </p>

      <a class="simu-banniere" href="/devis-detaille" data-animate>
        <span class="simu-banniere-ico" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h2M14 11h2M8 15h2M14 15h2M8 19h8"/></svg></span>
        <span><strong>Faites votre devis en ligne</strong>Formule, options, location ou achat : le prix se calcule en direct et le devis détaillé vous est envoyé par e-mail.</span>
        <span class="simu-banniere-fleche" aria-hidden="true">→</span>
      </a>
      <a class="simu-banniere pack-banniere" href="/pack-creation" data-suivi="Pack Création : tarifs" data-animate>
        <span class="simu-banniere-ico" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 14.4 7.2 16.9l.9-5.4L4.2 7.7l5.4-.8z"/><path d="M8 21h8"/></svg></span>
        <span><strong>Entreprise créée depuis moins de <?= $tarifs['pack_creation']['age_max_mois'] ?> mois ?</strong>Pack Création : logo et fiche Google offerts, rien à avancer au démarrage.</span>
        <span class="simu-banniere-fleche" aria-hidden="true">→</span>
      </a>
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
            <li>Paiement unique, à partir de <?= $euros($formules['vitrine']['achat']) ?> € : <?= $acompte ?> % à la commande, le solde à la mise en ligne</li>
            <li>Maintenance au choix, <?= $maintenance['minimum'] ?> mois minimum : <strong><?= htmlspecialchars($niveaux['essentielle']['label']) ?></strong> à <?= $niveaux['essentielle']['mensuel'] ?> €/mois (<?= htmlspecialchars(lcfirst($maintenance['description'])) ?> Modifications à <?= $maintenance['heure'] ?> €/h) ou <strong><?= htmlspecialchars($niveaux['serenite']['label']) ?></strong> à <?= $niveaux['serenite']['mensuel'] ?> €/mois (avec 1 h de modifications par mois). E-commerce : <?= $niveaux['essentielle']['ecommerce'] ?> € ou <?= $niveaux['serenite']['ecommerce'] ?> €/mois</li>
            <li>Vous avez déjà un hébergeur ? La maintenance se fait aussi sur votre hébergement, <?= $maintenance['sans_hebergement'] ?> € de moins par mois</li>
            <li>Ensuite, maintenance résiliable avec un mois de préavis : vous récupérez alors les fichiers de votre site</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Comparateur -->
  <section id="comparatif" style="scroll-margin-top: 80px;">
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
                <span class="comparateur-price"><?= $formule['mensuel'] ?> €/mois</span>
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
      <p class="v2-note" data-animate><strong>Dans chaque formule, sans supplément :</strong> <?= htmlspecialchars(implode(' · ', $tarifs['inclus'])) ?>. <?= htmlspecialchars($tarifs['config']['pages_hors']) ?></p>
    </div>
  </section>

  <section>
    <div class="container">
      <a class="simu-banniere" href="/devis" style="margin-top: 0;" data-animate>
        <span class="simu-banniere-ico" aria-hidden="true">?</span>
        <span><strong>Vous hésitez entre deux formules ?</strong>Répondez à quelques questions : vous repartez avec un devis adapté, en 2 minutes et sans engagement.</span>
        <span class="simu-banniere-fleche" aria-hidden="true">→</span>
      </a>
    </div>
  </section>

  <!-- Options : un seul tableau, par famille -->
  <section id="options" style="scroll-margin-top: 80px;">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title" data-animate>Les <span class="gradient-text">options</span></h2>
        <p class="section-subtitle" data-animate>Tout est facultatif : la formule suffit pour démarrer. Le <a href="/devis-detaille" style="text-decoration: underline;">devis détaillé</a> calcule le total pour vous.</p>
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

            <tr class="options-total"><td colspan="3"><?= htmlspecialchars($tarifs['options_recurrentes']['label']) ?></td></tr>
            <?php foreach ($tarifs['options_recurrentes']['options'] as $id => $opt):
                $inclusDans = !empty($opt['inclus']) ? implode(' et ', array_map(fn($k) => ($k === 'ecommerce' ? "l'offre " : 'le ') . $formules[$k]['label'], $opt['inclus'])) : '';
            ?>
            <tr>
              <td><?= htmlspecialchars($opt['label']) ?><small><?= htmlspecialchars($opt['description']) ?><?= $inclusDans ? ' Inclus dans ' . htmlspecialchars($inclusDans) . '.' : '' ?><?php if (!empty($opt['page'])): ?> <a href="<?= $opt['page'] ?>">En savoir plus</a><?php endif; ?></small></td>
              <td colspan="2">+ <?= $opt['mensuel'] ?> €/mois</td>
            </tr>
            <?php endforeach; ?>

            <tr class="options-total"><td colspan="3"><?= htmlspecialchars($tarifs['options_plus']['label'] ?? 'Pour aller plus loin') ?></td></tr>
            <?php foreach ($tarifs['options_plus']['options'] as $id => $opt): ?>
            <tr>
              <td><?= htmlspecialchars($opt['label']) ?><small><?= htmlspecialchars($opt['description']) ?><?php if (!empty($opt['villes'])): ?> S'ajoutent aux <?= $formules['complet']['villes'] ?> pages villes du Site Complet et de l'E-commerce.<?php endif; ?></small></td>
              <td>+ <?= $opt['mensuel'] ?> €/mois</td>
              <td>+ <?= $euros($opt['achat']) ?> €</td>
            </tr>
            <?php endforeach; ?>

            <tr class="options-total"><td colspan="3"><?= htmlspecialchars($tarifs['options_uniques']['label'] ?? 'Prestations ponctuelles') ?></td></tr>
            <?php foreach ($tarifs['options_uniques']['options'] as $id => $opt): ?>
            <tr>
              <td><?= htmlspecialchars($opt['label']) ?><small><?= htmlspecialchars($opt['description']) ?></small></td>
              <td colspan="2"><?= $euros($opt['prix']) ?> €<?= isset($opt['unite']) ? ' ' . htmlspecialchars($opt['unite']) : '' ?>, une fois</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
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
            <span>Que veut dire « 100/100 sur PageSpeed, garanti » ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p><?= htmlspecialchars($tarifs['garantie_pagespeed']['texte']) ?> Les outils extérieurs ajoutés à votre demande (carte Google interactive, vidéo YouTube, module de réservation d'un autre prestataire…) ne sont pas couverts. <a href="/referencement#garantie">Toutes les conditions</a>.</p>
          </div>
        </div>

        <div class="faq-item glass" data-animate>
          <button class="faq-question">
            <span>Location ou achat : lequel est le plus avantageux ?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>La location ne demande aucune avance et comprend les modifications illimitées : <?= $formules['vitrine']['mensuel'] ?> €/mois au lieu de <?= $euros($formules['vitrine']['achat']) ?> € d'un coup pour un Site Vitrine. L'achat demande un investissement au départ mais revient moins cher si vous gardez votre site plusieurs années. Je vous chiffre les deux dans le devis. Pour comparer à tête reposée : <a href="/conseils/location-site-internet">location de site internet, bien choisir sa formule</a>.</p>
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
            <p>Un site sans maintenance se dégrade : failles de sécurité, certificat qui expire, sauvegardes absentes, perte de positions sur Google. La maintenance (dès <?= $maintenance['mensuel'] ?> €/mois, <?= $maintenance['minimum'] ?> mois minimum) comprend l'hébergement et le nom de domaine, que vous devriez de toute façon payer ailleurs. Si vous avez déjà votre hébergeur, je m'occupe du site directement chez lui, pour <?= $maintenance['sans_hebergement'] ?> € de moins par mois. Après la première année, elle est résiliable avec un mois de préavis.</p>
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
            <p><strong><?= htmlspecialchars($formules['vitrine']['label']) ?></strong> (<?= $formules['vitrine']['mensuel'] ?> €/mois) : jusqu'à 6 pages, pour présenter votre activité.<br>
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
            <p>En location, oui, illimitées : changement de texte, ajout de photos, mise à jour des tarifs... Je m'en occupe sous 48h. À l'achat, les modifications sont facturées <?= $maintenance['heure'] ?> €/h avec la maintenance <?= htmlspecialchars($niveaux['essentielle']['label']) ?>, et 1 h par mois est comprise avec <?= htmlspecialchars($niveaux['serenite']['label']) ?>. Seules les refontes complètes ou ajouts de fonctionnalités majeures sont en supplément.</p>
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
        <p class="section-subtitle" style="margin: 0 auto 2rem;">Devis gratuit et immédiat : votre prix en 5 questions.</p>
        <div class="hero-buttons" style="justify-content: center;">
          <a href="/devis" class="btn btn-primary">Mon devis gratuit immédiat</a>
          <a href="/realisations" class="btn btn-secondary">Voir mes réalisations</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
