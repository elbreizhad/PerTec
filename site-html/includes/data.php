<?php
require_once __DIR__ . '/coordonnees.php';
/**
 * Emplacement des données enregistrées par le site - Pertec.fr
 *
 * Paramètres de l'admin, messages, estimations, statistiques et identifiants
 * sont rangés HORS du dossier public, dans « pertec-data » à côté de lui
 * (ex. /home/compte/pertec-data à côté de /home/compte/public_html).
 * Un déploiement, quel qu'il soit (script, FTP, gestionnaire de fichiers),
 * ne peut donc ni les effacer ni les remplacer, et ils ne sont pas accessibles
 * depuis le web.
 *
 * Si ce dossier ne peut pas être créé, on retombe sur admin/ comme avant.
 * Les fichiers existants dans admin/ sont recopiés automatiquement la première fois.
 */

if (!defined('PERTEC_SITE_ROOT')) {
    define('PERTEC_SITE_ROOT', dirname(__DIR__));
}
require_once __DIR__ . '/base.php';

function pertec_data_dir(): string {
    static $dir = null;
    if ($dir !== null) {
        return $dir;
    }

    $candidats = [];
    if (getenv('PERTEC_DATA_DIR')) {
        $candidats[] = rtrim(getenv('PERTEC_DATA_DIR'), '/');
    }
    // En aperçu (/V2), le site est un sous-dossier du site actuel : mêmes données que lui
    $candidats[] = dirname(PERTEC_SITE_ROOT, SITE_BASE === '' ? 1 : 2) . '/pertec-data';

    foreach ($candidats as $candidat) {
        if (is_dir($candidat) || @mkdir($candidat, 0750, true)) {
            if (is_writable($candidat)) {
                return $dir = $candidat;
            }
        }
    }

    return $dir = PERTEC_SITE_ROOT . '/admin';
}

/**
 * Ancien emplacement (dossier admin du site).
 */
function pertec_legacy_path(string $nom): string {
    return PERTEC_SITE_ROOT . '/admin/' . $nom;
}

/**
 * Chemin d'un fichier de données ('settings.json', 'messages.json'…).
 * Recopie l'ancien fichier de admin/ s'il n'existe pas encore au nouvel endroit.
 */
function pertec_data_file(string $nom): string {
    $chemin = pertec_data_dir() . '/' . $nom;
    $ancien = pertec_legacy_path($nom);

    if ($chemin !== $ancien && !file_exists($chemin) && is_file($ancien)) {
        @copy($ancien, $chemin);
    }
    return $chemin;
}

/**
 * Chemin d'un sous-dossier de données ('stats'), créé si besoin,
 * avec recopie des fichiers de l'ancien emplacement.
 */
function pertec_data_subdir(string $nom): string {
    $chemin = pertec_data_dir() . '/' . $nom;
    $ancien = pertec_legacy_path($nom);

    if (!is_dir($chemin)) {
        @mkdir($chemin, 0750, true);
        if ($chemin !== $ancien && is_dir($ancien)) {
            foreach (glob($ancien . '/*') ?: [] as $fichier) {
                if (is_file($fichier)) {
                    @copy($fichier, $chemin . '/' . basename($fichier));
                }
            }
        }
    }
    return $chemin;
}

/**
 * Paramètres enregistrés depuis l'admin (tableau vide si aucun).
 */
function pertec_settings(): array {
    $fichier = pertec_data_file('settings.json');
    if (!is_file($fichier)) {
        return [];
    }
    return json_decode(file_get_contents($fichier), true) ?: [];
}

/**
 * Modifie un fichier de données JSON sous verrou : deux demandes simultanées ne s'écrasent pas.
 * $fn reçoit le tableau par référence ; sa valeur de retour est renvoyée (null si le fichier est inaccessible).
 */
function pertec_json_modifier(string $fichier, callable $fn): mixed {
    $h = @fopen($fichier, 'c+');
    if (!$h) {
        error_log("Données : impossible d'ouvrir $fichier");
        return null;
    }
    flock($h, LOCK_EX);
    $brut = (string) stream_get_contents($h);
    $donnees = json_decode($brut, true);
    if (!is_array($donnees)) {
        if (trim($brut) !== '') {
            @copy($fichier, $fichier . '.illisible-' . date('Ymd-His')); // on garde l'original avant d'écrire
        }
        $donnees = [];
    }
    $avant = $donnees;
    $retour = $fn($donnees);
    if ($donnees !== $avant) {
        // Un texte mal encodé ne doit jamais vider le fichier
        $json = json_encode($donnees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($json !== false) {
            ftruncate($h, 0);
            rewind($h);
            fwrite($h, $json);
            fflush($h);
        } else {
            error_log("Données : écriture abandonnée pour $fichier");
            $retour = null;
        }
    }
    flock($h, LOCK_UN);
    fclose($h);
    return $retour;
}

/** Durée de conservation des demandes de contact, annoncée dans la politique de confidentialité. */
const PERTEC_MESSAGES_ANS = 3;

/** Retire les demandes plus vieilles que la durée annoncée ; une date illisible est conservée. */
function pertec_messages_purger(array $messages): array {
    $limite = strtotime('-' . PERTEC_MESSAGES_ANS . ' years');
    return array_values(array_filter($messages, function ($m) use ($limite) {
        $d = DateTimeImmutable::createFromFormat('d/m/Y H:i', (string) ($m['date'] ?? ''));
        return !$d || $d->getTimestamp() >= $limite;
    }));
}

/** Range une demande dans admin > Messages, et efface au passage celles qui sont trop anciennes. */
function pertec_message_ajouter(array $message): bool {
    return (bool) pertec_json_modifier(pertec_data_file('messages.json'), function (array &$liste) use ($message) {
        $liste = pertec_messages_purger($liste);
        $liste[] = $message + ['id' => bin2hex(random_bytes(6))];
        return true;
    });
}

/** Empreinte d'une ligne (message, estimation) : on supprime celle qu'on voit, même si la liste a bougé entre-temps. */
function pertec_empreinte(array $ligne): string {
    unset($ligne['read']);
    return substr(hash('sha256', serialize($ligne)), 0, 20);
}
