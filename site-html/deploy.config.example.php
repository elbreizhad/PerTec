<?php
/**
 * Copiez ce fichier en `deploy.config.php` (ignoré par git) et renseignez vos
 * valeurs. Ce fichier a la priorité sur les variables d'environnement.
 */
return [
    // Secret du webhook GitHub (champ « Secret »), 12 caractères minimum. Aussi accepté
    // dans l'URL pour un déploiement à la main : /deploy.php?secret=...
    'DEPLOY_SECRET' => 'CHANGEZ_MOI_123',

    // Personal Access Token GitHub (portée "repo" en lecture). Laissez vide
    // pour un dépôt public.
    'GITHUB_TOKEN'  => '',

    // Dépôt et branche à importer.
    'GITHUB_REPO'   => 'elbreizhad/PerTec',
    'DEPLOY_BRANCH' => 'claude/analyze-requirements-IB5yN',

    // Chemins sur le serveur (adaptez selon votre hébergement PlanetHoster)
    'REPO_PATH'     => '/home/pertecfr/repo',
    'PUBLIC_PATH'   => '/home/pertecfr/public_html',
    'SOURCE_FOLDER' => 'site-html',

    // Dossiers ou fichiers de public_html à ne jamais écraser ni supprimer,
    // en plus de ceux déjà protégés par deploy.php (/old site/, /.well-known/…).
    // Chemin relatif à public_html, commençant par « / ». Exemple : '/archives/'
    'PROTECT'       => [],
];
