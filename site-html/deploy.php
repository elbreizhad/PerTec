<?php
/**
 * Script de déploiement automatique depuis GitHub
 *
 * Webhook GitHub (recommandé) : adresse https://pertec.fr/deploy.php, type application/json,
 * et DEPLOY_SECRET dans le champ « Secret » du webhook : il n'apparaît alors dans aucun journal.
 * À la main : https://pertec.fr/deploy.php?secret=VOTRE_SECRET (le secret reste dans les journaux du serveur).
 */

// ============================================
// CONFIGURATION
// ============================================

$config = [];
if (file_exists(__DIR__ . '/deploy.config.php')) {
    $config = require __DIR__ . '/deploy.config.php';
}

$secret_key    = $config['DEPLOY_SECRET'] ?? getenv('DEPLOY_SECRET') ?: '';
$github_token  = $config['GITHUB_TOKEN'] ?? getenv('GITHUB_TOKEN') ?: '';
$github_repo   = $config['GITHUB_REPO'] ?? getenv('GITHUB_REPO') ?: 'elbreizhad/PerTec';
$branch        = $config['DEPLOY_BRANCH'] ?? getenv('DEPLOY_BRANCH') ?: 'claude/analyze-requirements-IB5yN';
$repo_path     = $config['REPO_PATH'] ?? getenv('REPO_PATH') ?: __DIR__ . '/../repo';
$public_path   = $config['PUBLIC_PATH'] ?? getenv('PUBLIC_PATH') ?: __DIR__;
$source_folder = $config['SOURCE_FOLDER'] ?? getenv('SOURCE_FOLDER') ?: 'site-html';

// ============================================
// SÉCURITÉ
// ============================================

if (strlen($secret_key) < 12 || str_starts_with($secret_key, 'CHANGEZ_MOI')) {
    http_response_code(503);
    die('Déploiement désactivé : choisissez un DEPLOY_SECRET d\'au moins 12 caractères dans deploy.config.php.');
}

$corps = (string) file_get_contents('php://input');
$signature = (string) ($_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '');
$signe = $signature !== '' && hash_equals('sha256=' . hash_hmac('sha256', $corps, $secret_key), $signature);
$parAdresse = is_string($_GET['secret'] ?? null) && hash_equals($secret_key, $_GET['secret']);
if (!$signe && !$parAdresse) {
    http_response_code(403);
    die('Accès refusé. Secret invalide.');
}
// GitHub vérifie l'adresse à la création du webhook : rien à déployer
if (($_SERVER['HTTP_X_GITHUB_EVENT'] ?? '') === 'ping') {
    die('pong');
}

// ============================================
// DÉPLOIEMENT
// ============================================

header('Content-Type: text/plain; charset=utf-8');

echo "=== DÉPLOIEMENT PERTEC.FR ===\n\n";
echo "Date: " . date('Y-m-d H:i:s') . "\n";
echo "Repo: $github_repo\n";
echo "Branche: $branch\n";
echo "Repo path: $repo_path\n";
echo "Public path: $public_path\n";
echo "Source folder: $source_folder\n";
echo "Current dir: " . __DIR__ . "\n";
echo "Home: " . getenv('HOME') . "\n\n";

/** Le token GitHub ne doit pas s'afficher (ni dans l'historique du webhook). */
function masquer(string $texte): string {
    return preg_replace('#https://[^@/\s\']+@#', 'https://***@', $texte);
}

function run_command($cmd, $description, $stop_on_error = false) {
    echo ">> $description\n";
    echo '$ ' . masquer($cmd) . "\n";

    $output = [];
    $return_var = 0;
    exec($cmd . ' 2>&1', $output, $return_var);

    echo masquer(implode("\n", $output)) . "\n";

    if ($return_var !== 0) {
        echo "⚠️  Erreur (code: $return_var)\n";
        if ($stop_on_error) {
            echo "\n❌ ARRÊT DU DÉPLOIEMENT\n";
            exit(1);
        }
    } else {
        echo "✅ OK\n";
    }
    echo "\n";

    return $return_var === 0;
}

// Construire l'URL du repo
$repo_url = "https://github.com/$github_repo.git";
if (!empty($github_token)) {
    $repo_url = "https://$github_token@github.com/$github_repo.git";
    echo "🔑 Token GitHub configuré\n\n";
} else {
    echo "ℹ️  Pas de token GitHub (repo public)\n\n";
}

// Créer le dossier parent si nécessaire
$parent_dir = dirname($repo_path);
if (!is_dir($parent_dir)) {
    echo "📁 Création du dossier parent: $parent_dir\n";
    if (!mkdir($parent_dir, 0755, true)) {
        echo "❌ Impossible de créer $parent_dir\n";
        echo "Vérifiez que vous avez les droits d'écriture.\n";
        exit(1);
    }
    echo "✅ OK\n\n";
}

// ============================================
// UN SEUL DÉPLOIEMENT À LA FOIS
// ============================================
// Deux appels simultanés (double clic, webhook + appel manuel) se marchent
// dessus et laissent des verrous Git (index.lock, refs/*.lock).

$lock = fopen(sys_get_temp_dir() . '/pertec-deploy.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    echo "⏳ Un déploiement est déjà en cours. Réessayez dans une minute.\n";
    exit(1);
}

// Vérifier si le repo existe
if (!is_dir($repo_path . '/.git')) {
    echo "📁 Le dépôt n'existe pas, clonage...\n\n";

    // Supprimer le dossier s'il existe mais n'est pas un repo git
    if (is_dir($repo_path)) {
        run_command("rm -rf " . escapeshellarg($repo_path), "Suppression du dossier existant");
    }

    // Cloner le repo
    $clone_cmd = "git clone --branch " . escapeshellarg($branch) . " " . escapeshellarg($repo_url) . " " . escapeshellarg($repo_path);
    if (!run_command($clone_cmd, "Clonage du dépôt", true)) {
        echo "\n💡 Solutions possibles:\n";
        echo "1. Vérifiez que le token GitHub est valide\n";
        echo "2. Vérifiez que le repo existe: https://github.com/$github_repo\n";
        echo "3. Vérifiez que la branche existe: $branch\n";
        exit(1);
    }
} else {
    echo "📁 Dépôt existant trouvé\n\n";
}

// Se placer dans le repo
if (!chdir($repo_path)) {
    echo "❌ Impossible d'accéder à $repo_path\n";
    exit(1);
}

echo "📍 Working directory: " . getcwd() . "\n\n";

// Verrous Git abandonnés par un déploiement interrompu : on les retire
// (aucun autre déploiement ne tourne, grâce au verrou ci-dessus).
$stale = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($repo_path . '/.git', FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
    if (substr($file->getFilename(), -5) === '.lock' && @unlink($file->getPathname())) {
        $stale[] = substr($file->getPathname(), strlen($repo_path) + 1);
    }
}
if ($stale) {
    echo "🧹 Verrous Git abandonnés supprimés : " . implode(', ', $stale) . "\n\n";
}

// Récupérer uniquement la branche déployée, puis s'aligner dessus.
// Si une étape échoue, on s'arrête : pas question de publier l'ancienne version.
$b = escapeshellarg($branch);
run_command("git fetch --prune origin +refs/heads/$branch:refs/remotes/origin/$branch", "Récupération des modifications", true);
run_command("git checkout -f $b", "Changement de branche", true);
run_command("git reset --hard " . escapeshellarg("origin/$branch"), "Reset sur la branche distante", true);

// exec() et non shell_exec() : shell_exec est souvent désactivé chez les hébergeurs
$log = [];
exec('git log -1 --format="%h · %ad · %s" --date=format:"%d/%m/%Y %H:%M" 2>&1', $log);
$commit = trim($log[0] ?? '');
echo "📌 Version déployée : $commit\n\n";

// ============================================
// PROTECTION DES DONNÉES (stats, messages, etc.)
// ============================================
// Le dossier pertec-data est créé À CÔTÉ de public_html, pas dedans.
// Ainsi il n'est jamais touché par le déploiement.

$data_dir = dirname($public_path) . '/pertec-data';
if (!is_dir($data_dir)) {
    echo "📁 Création du dossier de données: $data_dir\n";
    if (@mkdir($data_dir, 0750, true)) {
        echo "✅ OK\n\n";
    } else {
        echo "⚠️  Impossible de créer $data_dir (les données resteront dans admin/)\n\n";
    }
} else {
    echo "📁 Dossier de données existant: $data_dir\n\n";
}

// Migration : copier les anciennes données de admin/ vers pertec-data/ si besoin
$migrations = ['settings.json', 'messages.json', 'estimations.json'];
foreach ($migrations as $file) {
    $old = $public_path . '/admin/' . $file;
    $new = $data_dir . '/' . $file;
    if (is_file($old) && !file_exists($new) && is_dir($data_dir)) {
        if (@copy($old, $new)) {
            echo "📦 Migration: $file → pertec-data/\n";
        }
    }
}
$old_stats = $public_path . '/admin/stats';
$new_stats = $data_dir . '/stats';
if (is_dir($old_stats) && !is_dir($new_stats) && is_dir($data_dir)) {
    @mkdir($new_stats, 0750);
    foreach (glob($old_stats . '/*.json') ?: [] as $f) {
        if (@copy($f, $new_stats . '/' . basename($f))) {
            echo "📦 Migration: stats/" . basename($f) . " → pertec-data/stats/\n";
        }
    }
}
echo "\n";

// Synchroniser les fichiers vers public_html
if ($public_path !== $repo_path . '/' . $source_folder) {
    // Tout ce qui est listé ici n'est ni écrasé ni supprimé dans public_html.
    $excludes = [
        'deploy.config.php',
        'deploy.php',
        '.git',
        '.gitignore',
        // Données enregistrées par le site (dans ../pertec-data ou admin/ en fallback)
        // Tous les fichiers de données sont protégés pour éviter toute perte
        'admin/settings.json',
        'admin/messages.json',
        'admin/estimations.json',
        'admin/stats',
        'admin/stats/',
        'admin/stats/**',
        'admin/config.local.php',
        // Dossiers et fichiers de l'hébergement qui ne viennent pas du dépôt
        '/old site/',
        '/.well-known/',
        '/cgi-bin/',
        '/.user.ini',
        '/php.ini',
        '/error_log',
    ];
    foreach ($config['PROTECT'] ?? [] as $extra) {
        $excludes[] = $extra;
    }
    $exclude_str = implode(' ', array_map(fn($e) => '--exclude=' . escapeshellarg($e), $excludes));
    $sync_cmd = "rsync -a --delete --itemize-changes $exclude_str " . escapeshellarg("$repo_path/$source_folder/") . " " . escapeshellarg("$public_path/");
    run_command($sync_cmd, "Synchronisation vers public_html", true);
} else {
    echo "ℹ️  Pas de rsync nécessaire (même dossier)\n\n";
}

flock($lock, LOCK_UN);

echo "=== DÉPLOIEMENT TERMINÉ ===\n";
echo "🚀 Site mis à jour : $commit\n";
echo "\nURL: https://pertec.fr\n";
