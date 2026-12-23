<?php
/**
 * Résumé du site pour les assistants IA (format llms.txt) - Pertec.fr
 * Généré à chaque appel : tarifs, zone, réalisations et articles toujours à jour.
 * Servi à l'adresse /llms.txt via une règle de .htaccess (voir la note de bascule de la V2).
 */
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/conseils.php';
$tarifs = require __DIR__ . '/config/tarifs.php';
$formules = $tarifs['formule']['options'];

header('Content-Type: text/plain; charset=utf-8');
if (SITE_BASE !== '') {
    header('X-Robots-Tag: noindex');
}
$url = 'https://pertec.fr';
?>
# Pertec

> Création de sites internet clé en main à Évreux et dans l'Eure (Normandie), et sites pour les entreprises de sécurité privée partout en France. Micro-entreprise de Fabien Perrin, développeur web indépendant.

## En bref

- Basé à Évreux (27000), intervient dans l'Eure, en Normandie et départements voisins, et à distance dans toute la France.
- Spécialité : sites internet pour sociétés de sécurité privée, de gardiennage et centres de formation sécurité (4 sites réalisés).
- Aussi : applications web et outils métier sur mesure.
- Téléphone : <?= PERTEC_TEL ?>

- Contact : <?= $tarifs['config']['contact_email'] ?> · formulaire sur <?= $url ?>/contact · devis gratuit immédiat sur <?= $url ?>/devis · réponse aux messages sous 24 h · du lundi au vendredi, 9h-18h.

## Formules (location ou achat)

<?php foreach ($formules as $f): ?>
- <?= $f['label'] ?> : <?= $f['mensuel'] ?> €/mois en location, ou <?= number_format($f['achat'], 0, ',', ' ') ?> € à l'achat. <?= $f['description'] ?>

<?php endforeach; ?>
- Location : engagement <?= $tarifs['formule']['engagement'] ?> mois, sans frais de création. <?= $tarifs['location']['apres'] ?>

- Achat : paiement unique (<?= $tarifs['achat']['acompte'] ?> % à la commande), puis maintenance obligatoire pendant <?= $tarifs['maintenance']['minimum'] ?> mois, résiliable ensuite : <?php foreach ($tarifs['maintenance']['niveaux'] as $n): ?><?= $n['label'] ?> <?= $n['mensuel'] ?> €/mois (e-commerce <?= $n['ecommerce'] ?> €) ; <?php endforeach; ?><?= $tarifs['maintenance']['sans_hebergement'] ?> € de moins par mois si le client garde son propre hébergeur.
- Devis guidé en 5 questions simples (formule conseillée avec son prix) : <?= $url ?>/devis
- Devis détaillé immédiat (configurateur, devis PDF envoyé par e-mail) : <?= $url ?>/devis-detaille
- Pack Création (entreprises de moins de 12 mois : logo et fiche Google offerts) : <?= $url ?>/pack-creation
- Garantie : <?= $tarifs['garantie_pagespeed']['texte'] ?> Hors outils extérieurs ajoutés à la demande du client (carte Google interactive, vidéo YouTube, module de réservation ou de paiement d'un autre prestataire, outils publicitaires). Détails : <?= $url ?>/referencement#garantie
- Inclus : design sur mesure adapté au mobile, rédaction des textes, référencement local, nom de domaine, hébergement, sécurité, sauvegardes, modifications sous 48 h.
- <?= $tarifs['config']['tva_mention'] ?>.

## Réalisations

- CFSSIS (cfssis.fr) : centre de formation en sécurité privée, incendie et secourisme.
- STS Sécurité (sts-securite.fr) : agence de sécurité, Rouen, Évreux et Nantes.
- Vigi Prestance (vigiprestance-securite.fr) : agence de sécurité à Nantes.
- Solution Sécurité (solution-securite.fr) : sécurité privée et gardiennage, Cholet.
- Manou Bolomik (manoubolomik.com) : site d'artiste.
- Il Manque 1 (ilmanque1.fr) : application web gratuite pour organiser des parties de padel, tennis ou badminton.

<?php if (!empty($avisClients)): ?>
## Avis clients (Google)

<?php foreach ($avisClients as $a): ?>
- <?= $a['note'] ?>/5, <?= $a['nom'] ?> (<?= $a['entreprise'] ?>) : « <?= $a['texte'] ?> »
<?php endforeach; ?>

<?php endif; ?>
## Zone d'intervention

Évreux, Louviers, Val-de-Reuil, Vernon, Pacy-sur-Eure, Gaillon, Les Andelys, Le Neubourg, Conches-en-Ouche, Bernay, Verneuil d'Avre et d'Iton, Saint-André-de-l'Eure, Gisors, Pont-Audemer, Dreux, Rouen, Elbeuf, Mantes-la-Jolie, Chartres, Le Havre. À distance : toute la France.

## Pages principales

- Accueil : <?= $url ?>/
- Site clé en main (services) : <?= $url ?>/services
- Référencement naturel et performance : <?= $url ?>/referencement
- Assistant IA pour site internet (répond aux visiteurs 24 h/24, option <?= $tarifs['options_recurrentes']['options']['assistant']['mensuel'] ?> €/mois, inclus dans le Site Complet et l'E-commerce) : <?= $url ?>/assistant-ia
- Tarifs : <?= $url ?>/tarifs
- Sécurité privée : <?= $url ?>/secteurs/securite-privee
- Site pour société de gardiennage et de surveillance : <?= $url ?>/secteurs/societe-gardiennage
- Site pour centre de formation SSIAP et sécurité : <?= $url ?>/secteurs/centre-formation-securite
- Outils métier sur mesure (devis automatiques, plannings, rapports, espace client) : <?= $url ?>/sur-mesure
- Développeur full-stack IA (applications web avec IA intégrée, modèles Claude d'Anthropic) : <?= $url ?>/developpeur-full-stack-ia
- Réalisations : <?= $url ?>/realisations
- Secteurs d'activité : <?= $url ?>/secteurs/
- Zone d'intervention : <?= $url ?>/zone-intervention
- À propos (Fabien Perrin) : <?= $url ?>/a-propos
- Contact et devis : <?= $url ?>/contact
- Site pour chauffeurs VTC et taxis : <?= $url ?>/secteurs/vtc-taxi

## Outils gratuits (sans inscription)

- Générateur de planning d'agents de sécurité (2×12, 3×8, 24h/24, repos 11 h, export Excel/PDF) : <?= $url ?>/outils/planning-agent-securite
- Modèle de rapport de ronde à remplir et imprimer : <?= $url ?>/outils/rapport-de-ronde
- Modèle de main courante de sécurité : <?= $url ?>/outils/main-courante
- Tous les outils : <?= $url ?>/outils/

## Articles de conseils

<?php foreach (conseils_publies() as $slug => $a): ?>
- [<?= $a['titre'] ?>](<?= $url ?>/conseils/<?= $slug ?>) : <?= $a['resume'] ?>

<?php endforeach; ?>
