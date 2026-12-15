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
    private static ?array $space = null;
    private static array $hostMail = [];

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

    /** Espace propriétaire servi par cette requête (/p/{slug}), null sur le site principal. */
    public static function space(): ?array
    {
        return self::$space;
    }

    /** Réglages d'envoi d'emails du site principal (repli pour les espaces sans SMTP propre). */
    public static function hostMail(): array
    {
        return self::$hostMail;
    }

    /**
     * Choisit les tables servies par la requête :
     *  - /demo…       → tables « demo_ » (démo, si publiée dans Paramètres) ;
     *  - /p/{slug}…   → tables « p{id}_ » de l'espace d'un autre propriétaire ;
     *  - sinon        → tables du site principal.
     * Un espace n'a jamais accès aux tables du site principal (voir PrefixedPDO).
     */
    public static function resolveInstance(): void
    {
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
            return;
        }

        $root = self::$realBase . Space::URL_ROOT . '/';
        if (!str_starts_with($path, $root)) return;
        $slug = strtok(substr($path, strlen($root)), '/');
        if ($slug === false || !preg_match('/^[a-z0-9-]{1,40}$/', $slug)) return;
        try {
            $space = Database::one('SELECT * FROM owner_spaces WHERE slug = ?', [$slug]);
            $mail = [];
            foreach (Database::all("SELECT `key`, `value` FROM settings WHERE `key` LIKE 'smtp\\_%' OR `key` IN ('mail_from', 'mail_from_name', 'landlord_email')") as $r) {
                $mail[$r['key']] = $r['value'];
            }
        } catch (Throwable $e) {
            $space = null; // table pas encore créée
        }
        if (!$space || !(int) $space['active']) {
            http_response_code(404);
            header('Content-Type: text/html; charset=utf-8');
            echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width">'
                . '<p style="font-family:sans-serif;margin:3em auto;max-width:30em">'
                . ($space ? 'Cet espace propriétaire est désactivé.' : 'Cet espace propriétaire n\'existe pas.') . '</p>';
            exit;
        }
        self::$space = $space;
        self::$hostMail = $mail;
        self::$config['app']['base_url'] = self::$realBase . Space::URL_ROOT . '/' . $space['slug'];
        Database::setPrefix(Space::prefix((int) $space['id']));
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

        self::resolveInstance();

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
