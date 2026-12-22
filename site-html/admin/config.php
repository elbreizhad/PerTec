<?php
/**
 * Configuration de l'administration Pertec
 * Ce fichier charge la config personnalisée ou les valeurs par défaut
 */

require_once dirname(__DIR__) . '/includes/data.php';

// Identifiants : config.local.php dans le dossier de données (hors site), sinon dans admin/
$config_file = pertec_data_file('config.local.php');
if (!file_exists($config_file)) {
    $config_file = __DIR__ . '/config.local.php';
}
if (file_exists($config_file)) {
    require_once $config_file;
} else {
    // Valeurs par défaut - À PERSONNALISER sur le serveur
    define('ADMIN_USER', 'admin');
    define('ADMIN_PASS', 'pertec2024');
    define('ADMIN_SECRET', 'changez_cette_cle_secrete_123');
}

// Configuration site (toujours définie)
if (!defined('ADMIN_SECRET')) define('ADMIN_SECRET', 'pertec');
if (!defined('CONTACT_EMAIL')) define('CONTACT_EMAIL', 'contact@pertec.fr');
if (!defined('SITE_NAME')) define('SITE_NAME', 'Pertec');
if (!defined('SITE_URL')) define('SITE_URL', 'https://pertec.fr');

// Chemin vers le fichier de paramètres
define('SETTINGS_FILE', pertec_data_file('settings.json'));
define('SETTINGS_EXAMPLE', __DIR__ . '/settings.example.json');

// Démarrer la session
require_once dirname(__DIR__) . '/includes/session.php';
pertec_session();

/**
 * Charge les paramètres du site
 */
function get_settings() {
    // Charger settings.json s'il existe
    if (file_exists(SETTINGS_FILE)) {
        $json = file_get_contents(SETTINGS_FILE);
        $settings = json_decode($json, true);
        if ($settings) return $settings;
    }

    // Sinon charger l'exemple et créer le fichier
    if (file_exists(SETTINGS_EXAMPLE)) {
        $json = file_get_contents(SETTINGS_EXAMPLE);
        $settings = json_decode($json, true);
        if ($settings) {
            // Créer le fichier settings.json
            file_put_contents(SETTINGS_FILE, $json, LOCK_EX);
            return $settings;
        }
    }

    return get_default_settings();
}

/**
 * Paramètres par défaut
 */
function get_default_settings() {
    return [
        'site_name' => 'Pertec',
        'site_tagline' => 'Création de sites internet',
        'site_url' => 'https://pertec.fr',
        'contact_email' => 'contact@pertec.fr',
        'contact_phone' => '',
        'address' => 'Evreux, Eure (27)',
        'social_facebook' => '',
        'social_linkedin' => '',
        'social_instagram' => '',
        'analytics_id' => '',
        'smtp_host' => '',
        'smtp_port' => '587',
        'smtp_user' => '',
        'smtp_pass' => '',
        'smtp_from' => 'contact@pertec.fr',
        'smtp_from_name' => 'Pertec',
    ];
}

/**
 * Sauvegarde les paramètres
 */
function save_settings($settings) {
    $json = json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    return $json !== false && file_put_contents(SETTINGS_FILE, $json, LOCK_EX) !== false;
}

/**
 * Vérifie si l'utilisateur est connecté
 */
function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Vérifie les credentials
 */
function check_login($user, $pass) {
    $bonUser = hash_equals((string) ADMIN_USER, (string) $user);
    return admin_mdp_correct((string) $pass) && $bonUser;
}

/**
 * Mot de passe choisi dans l'admin : seule son empreinte est enregistrée (pertec-data/admin-acces.json).
 * Tant qu'il n'y en a pas, celui de config.local.php sert. Mot de passe perdu : supprimer ce fichier.
 */
function admin_mdp_hash(): string {
    $f = pertec_data_file('admin-acces.json');
    $d = is_file($f) ? json_decode((string) file_get_contents($f), true) : null;
    return (string) ($d['hash'] ?? '');
}

function admin_mdp_correct(string $pass): bool {
    $hash = admin_mdp_hash();
    if ($hash === '' && password_get_info((string) ADMIN_PASS)['algo'] !== null) {
        $hash = (string) ADMIN_PASS; // config.local.php peut aussi contenir une empreinte
    }
    return $hash !== '' ? password_verify($pass, $hash) : hash_equals((string) ADMIN_PASS, $pass);
}

/** Le mot de passe d'origine est public (il est dans le dépôt) : il ne permet que d'en choisir un autre. */
function admin_mdp_a_changer(): bool {
    return admin_mdp_hash() === '' && ADMIN_PASS === 'pertec2024';
}

function admin_mdp_enregistrer(string $pass): bool {
    $f = pertec_data_file('admin-acces.json');
    $ok = file_put_contents($f, json_encode(['hash' => password_hash($pass, PASSWORD_DEFAULT), 'date' => date('c')]), LOCK_EX) !== false;
    @chmod($f, 0600);
    return $ok;
}

const ADMIN_ESSAIS_MAX = 5;        // mots de passe faux par adresse…
const ADMIN_ESSAIS_DUREE = 900;    // …sur 15 minutes

/** Adresse du visiteur sous forme d'empreinte (en IPv6, tout le réseau /64 compte pour un). */
function admin_essais_cle(): string {
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $bin = @inet_pton($ip);
    if ($bin !== false && strlen($bin) === 16) $ip = bin2hex(substr($bin, 0, 8));
    return substr(hash('sha256', 'admin|' . $ip . '|' . ADMIN_SECRET), 0, 20);
}

/** Compte un essai avant de vérifier le mot de passe. Faux s'il y en a eu trop. */
function admin_essai_permis(): bool {
    return (bool) pertec_json_modifier(pertec_data_file('admin-essais.json'), function (array &$d) {
        $limite = time() - ADMIN_ESSAIS_DUREE;
        $d = array_filter(array_map(fn($l) => array_values(array_filter((array) $l, fn($t) => $t > $limite)), $d));
        $cle = admin_essais_cle();
        if (count($d[$cle] ?? []) >= ADMIN_ESSAIS_MAX) return false;
        $d[$cle][] = time();
        return true;
    });
}

function admin_essais_effacer(): void {
    pertec_json_modifier(pertec_data_file('admin-essais.json'), function (array &$d) { unset($d[admin_essais_cle()]); });
}

/** Jeton à placer dans chaque formulaire de l'admin : <?= admin_jeton_champ() ?>. */
function admin_jeton(): string {
    return $_SESSION['jeton_admin'] ??= bin2hex(random_bytes(16));
}

function admin_jeton_champ(): string {
    return '<input type="hidden" name="jeton" value="' . admin_jeton() . '">';
}

/**
 * Redirige si non connecté
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: index.php');
        exit;
    }

    // Mot de passe d'origine : rien d'autre n'est accessible tant qu'il n'est pas changé
    if (admin_mdp_a_changer() && basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'mot-de-passe.php') {
        header('Location: mot-de-passe.php');
        exit;
    }

    // Tout envoi de formulaire doit porter le jeton de la session : un autre site ne peut pas agir à votre place
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !hash_equals(admin_jeton(), is_string($_POST['jeton'] ?? null) ? $_POST['jeton'] : '')) {
        http_response_code(403);
        exit('<!DOCTYPE html><meta charset="utf-8"><title>Session expirée</title><p>Session expirée ou fichier trop lourd : rien n\'a été enregistré. <a href="dashboard.php">Revenir à l\'admin</a> et recommencer.</p>');
    }

    // Les visites du propriétaire ne sont pas comptées dans les statistiques
    if (empty($_COOKIE['pertec_nostats'])) {
        setcookie('pertec_nostats', '1', [
            'expires' => time() + 365 * 86400,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

/**
 * Échappe le HTML
 */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
