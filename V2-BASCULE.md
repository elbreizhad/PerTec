# V2 de pertec.fr : aperçu et bascule

## Aperçu

La V2 est en ligne à **https://pertec.fr/V2/** après un déploiement normal.

- Invisible pour Google (balise et en-tête `noindex`), les liens canoniques pointent vers les adresses définitives.
- Ne compte pas dans les statistiques de l'admin.
- Utilise les mêmes données que le site actuel : un message envoyé depuis la V2 arrive dans l'admin habituelle.
- Les liens internes sont réécrits automatiquement en `/V2/...` (`includes/base.php`, constante `SITE_BASE`).
- Les démos (`/demos/...`) et la démo padel restent celles du site actuel.

## Ce qui change dans la V2

- Nouveau design clair (`css/v2.css`, chargé après `style.css`), logo foncé `images/logo-pertec-dark.svg`.
- Accueil refait : Évreux et l'Eure dans le titre, vrais sites clients mis en scène, spécialité sécurité privée, avis Google, prix, zone.
- Menu : Services, Secteurs (Artisans, Commerces, Restaurants, Professions libérales, Projets sur mesure, Tous les secteurs), **Sécurité privée**, Tarifs, Réalisations, Conseils.
- Pied de page : offres, villes, contact.
- Page Sécurité privée transformée en page pilier (France entière, avis, guides, FAQ).
- Nouvelle page `/sur-mesure` (Il Manque 1, planning infirmier).
- Page Évreux enrichie, page Services différenciée, page Zone d'intervention avec « partout en France ».
- Page /secteurs/ : icônes (7 images manquaient), secteurs piliers en tête.
- À propos : fiche Fabien Perrin (données structurées `Person`).
- Données entreprise : nom « Pertec », lien stable vers la fiche Google, zone France, fondateur.
- FAQ balisées automatiquement (`FAQPage`) sur toutes les pages qui en ont.
- `llms.php` : résumé pour les IA généré automatiquement (articles, tarifs, réalisations, avis).
- Avis Google (Khaled, Charaf) dans `config/site.php` → `$avisClients`.
- Retirés de la V2 : `envoi-estimation.php` et `js/tarifs.js` (ancien estimateur, plus utilisé).

## Bascule (quand la V2 est validée)

1. Rien à modifier dans le code : `SITE_BASE` est détecté automatiquement (`/V2` dans le dossier V2, vide à la racine). Le site copié à la racine n'est donc jamais marqué noindex.
2. Remplacer le contenu de `site-html/` par celui de `site-html/V2/`, en **gardant** : `admin/`, `deploy.php`, `deploy.config.example.php`, `padel-sporting-club-demo/`, `data/`, `suivi.php`, `robots.txt`. Supprimer `envoi-estimation.php`, `js/tarifs.js`, `llms.txt`, puis le dossier `V2/`.
3. Dans `site-html/.htaccess`, ajouter près de la règle du sitemap :
   `RewriteRule ^llms\.txt$ llms.php [L]`
   et, si souhaité, l'en-tête HSTS : `Header always set Strict-Transport-Security "max-age=31536000"`.
4. Déployer, vérifier l'accueil, un article, le formulaire de contact, puis renvoyer le sitemap dans Search Console.
