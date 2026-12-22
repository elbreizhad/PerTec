<?php
/**
 * Identifiants de l'administration Pertec - MODÈLE
 *
 * 1. Copiez ce fichier sous le nom « config.local.php »
 * 2. Placez-le dans le dossier « pertec-data », À CÔTÉ du dossier du site
 *    (ex. /home/votre-compte/pertec-data/config.local.php),
 *    pour qu'aucun déploiement ne l'efface.
 * 3. Remplacez les valeurs ci-dessous.
 *
 * Le mot de passe peut aussi se changer dans l'admin (Paramètres) : il remplace alors ADMIN_PASS.
 * Mot de passe perdu : supprimez pertec-data/admin-acces.json, ADMIN_PASS sert de nouveau.
 * Sans ce fichier ni mot de passe choisi, l'admin oblige à en choisir un à la première connexion.
 */

define('ADMIN_USER', 'votre-identifiant');
define('ADMIN_PASS', 'un-mot-de-passe-long-et-unique');
define('ADMIN_SECRET', 'une-longue-chaine-aleatoire');
