<?php
declare(strict_types=1);

/**
 * Conteneur applicatif : configuration, bootstrap, routeur minimal.
 */
class App
{
    private static array $config = [];
    private static array $routes = [];
    private static bool $demo = false;
    private static string $realBase = '';

    /** Requête servie par la démo intégrée (/demo, tables demo_). */
    public static function isDemo(): bool
    {
        return self::$demo;
    }

    /** Chemin du site réel (les fichiers statiques sont toujours servis depuis là). */
    public static function realBase(): string
    {
        return self::$realBase;
    }

    public static function boot(): void
    {
        $configFile = __DIR__ . '/../config/config.php';
        if (!is_file($configFile)) {
            // Pas encore installé : on ne charge que le nécessaire.
            self::$config = require __DIR__ . '/../config/config.example.php';
            // Installation dans un sous-dossier (ex. /demo) : chemin déduit de l'emplacement d'index.php.
            self::$config['app']['base_url'] = self::detectBase();
            return;
        }
        self::$config = require $configFile;
        self::$realBase = rtrim((string) (self::$config['app']['base_url'] ?? ''), '/');

        // Démo intégrée : tout ce qui est sous /demo utilise les tables « demo_ » (données fictives),
        // une session séparée, et n'a jamais accès aux tables réelles. Active si autorisée dans Paramètres.
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $demoBase = self::$realBase . '/demo';
        if ($path === $demoBase || str_starts_with($path, $demoBase . '/')) {
            try {
                $on = Database::one("SELECT `value` FROM settings WHERE `key` = 'demo_public'");
                if ($on && $on['value'] === '1') {
                    self::$demo = true;
                    self::$config['app']['base_url'] = $demoBase;
                    Database::setPrefix('demo_');
                }
            } catch (Throwable $e) {
                // réglage illisible : pas de démo
            }
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            // Une installation par dossier : cookie de session propre au sous-dossier, pour que deux
            // installations sur le même domaine (ex. maloc + /demo) ne partagent jamais la session.
            $base = rtrim((string) (self::$config['app']['base_url'] ?? ''), '/');
            session_name($base === '' ? 'pertec_sess' : 'pertec_sess_' . substr(md5($base), 0, 8));
            session_set_cookie_params([
                'path'     => $base . '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            ]);
            session_start();
        }
    }

    /** Sous-dossier où est installé index.php ('' à la racine du domaine). */
    public static function detectBase(): string
    {
        $dir = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')));
        $dir = rtrim($dir, '/.');
        return preg_match('#^(/[A-Za-z0-9._-]+)+$#', $dir) ? $dir : '';
    }

    /** Identifiant de cette installation (lie les sessions à l'installation qui les a créées). */
    public static function instanceId(): string
    {
        return hash('sha256', (string) (self::$config['app']['secret'] ?? '') . '|' . (self::$config['db']['name'] ?? '') . '|' . Database::prefix());
    }

    public static function isInstalled(): bool
    {
        return is_file(__DIR__ . '/../config/config.php');
    }

    public static function config(string $key)
    {
        return self::$config[$key] ?? null;
    }

    public static function route(string $method, string $pattern, callable $handler): void
    {
        self::$routes[] = [strtoupper($method), $pattern, $handler];
    }

    public static function get(string $p, callable $h): void  { self::route('GET', $p, $h); }
    public static function post(string $p, callable $h): void { self::route('POST', $p, $h); }

    /** Chemin courant relatif au base_url. */
    public static function currentPath(): string
    {
        $uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $base = rtrim((string) (self::$config['app']['base_url'] ?? ''), '/');
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');
        return $uri === '' ? '/' : $uri;
    }

    public static function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path   = self::currentPath();

        foreach (self::$routes as [$m, $pattern, $handler]) {
            if ($m !== $method) continue;
            $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
            if (preg_match($regex, $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                echo $handler($params) ?? '';
                return;
            }
        }

        http_response_code(404);
        view('error', ['title' => 'Page introuvable', 'message' => 'Cette page n\'existe pas.']);
    }
}
