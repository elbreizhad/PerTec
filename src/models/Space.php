<?php
declare(strict_types=1);

/**
 * Espaces propriétaires : d'autres bailleurs gèrent leur propre patrimoine
 * sur la même installation, à l'adresse https://…/p/{slug}.
 *
 * Chaque espace a ses propres tables (préfixe « p{id}_ », voir PrefixedPDO) :
 * biens, baux, locataires, réglages, utilisateurs… Il ne voit jamais les
 * données du site principal ni celles des autres espaces, et inversement le
 * site principal ne lit que la liste des espaces et quelques compteurs.
 *
 * Les espaces sont créés et gérés depuis le site principal (Paramètres → Propriétaires).
 */
class Space
{
    public const URL_ROOT = '/p';
    private const LOGIN_TOKEN_MINUTES = 2;

    public static function prefix(int $id): string
    {
        return 'p' . $id . '_';
    }

    /** Gestion des espaces : uniquement depuis le site principal. */
    public static function canManage(): bool
    {
        return App::space() === null && !App::isDemo();
    }

    public static function all(): array
    {
        try {
            return Database::all('SELECT * FROM owner_spaces ORDER BY name');
        } catch (Throwable $e) {
            return [];
        }
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM owner_spaces WHERE id = ?', [$id]);
    }

    public static function url(array $space, string $path = ''): string
    {
        return App::realBase() . self::URL_ROOT . '/' . $space['slug'] . ($path !== '' ? '/' . ltrim($path, '/') : '/');
    }

    /** Adresse complète (avec le domaine), pour les emails. */
    public static function absoluteUrl(array $space, string $path = ''): string
    {
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
        return ($host !== '' ? ($https ? 'https://' : 'http://') . $host : '') . self::url($space, $path);
    }

    /** « Jean Dupont » → « jean-dupont ». */
    public static function slugify(string $s): string
    {
        $s = strtolower(trim((string) preg_replace('/[^A-Za-z0-9]+/', '-', (string) iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s)), '-'));
        return substr($s, 0, 40) ?: 'proprietaire';
    }

    /** Nom de table d'un espace (lecture depuis le site principal uniquement). */
    private static function table(int $id, string $table): string
    {
        return '`' . self::prefix($id) . $table . '`';
    }

    /** Identifiant déjà pris (site principal ou un autre espace) ? */
    public static function usernameTaken(string $username, ?int $exceptSpace = null): bool
    {
        if (Database::one('SELECT id FROM users WHERE username = ?', [$username])) return true;
        foreach (self::all() as $sp) {
            if ((int) $sp['id'] === $exceptSpace) continue;
            try {
                if (Database::one('SELECT id FROM ' . self::table((int) $sp['id'], 'users') . ' WHERE username = ?', [$username])) return true;
            } catch (Throwable $e) {
                // espace incomplet
            }
        }
        return false;
    }

    /**
     * Crée l'espace : tables, migrations, compte de connexion et coordonnées du bailleur.
     * @throws RuntimeException
     */
    public static function create(string $name, string $email, string $username, string $password, string $slug = ''): array
    {
        if (!self::canManage()) throw new RuntimeException('Action réservée au site principal.');
        $name = trim($name);
        $username = trim($username);
        if ($name === '') throw new RuntimeException('Indiquez le nom du propriétaire.');
        if (!preg_match('/^[A-Za-z0-9._@-]{3,80}$/', $username)) {
            throw new RuntimeException('Identifiant : 3 caractères minimum (lettres, chiffres, point, tiret, @).');
        }
        if (strlen($password) < 8) throw new RuntimeException('Le mot de passe doit faire au moins 8 caractères.');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Adresse email invalide.');
        if (self::usernameTaken($username)) throw new RuntimeException("L'identifiant « $username » est déjà utilisé.");

        $base = self::slugify($slug !== '' ? $slug : $name);
        $slug = $base;
        for ($i = 2; Database::one('SELECT id FROM owner_spaces WHERE slug = ?', [$slug]); $i++) {
            $slug = substr($base, 0, 36) . '-' . $i;
        }

        $id = Database::insert('owner_spaces', ['slug' => $slug, 'name' => $name, 'email' => $email ?: null]);
        try {
            self::inSpace($id, function () use ($name, $email, $username, $password) {
                Database::ensureSchema();
                Migrator::run();
                if (Migrator::$error) throw new RuntimeException('Création des tables : ' . Migrator::$error);
                Database::insert('users', ['username' => $username, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
                Setting::saveMany(array_filter([
                    'landlord_name'  => $name,
                    'landlord_email' => $email,
                ], fn($v) => $v !== ''));
            });
        } catch (Throwable $e) {
            self::dropTables($id);
            Database::query('DELETE FROM owner_spaces WHERE id = ?', [$id]);
            throw new RuntimeException("L'espace n'a pas pu être créé : " . $e->getMessage());
        }
        return self::find($id);
    }

    /** Exécute $fn sur les tables de l'espace, puis revient aux tables du site principal. */
    private static function inSpace(int $id, callable $fn)
    {
        $prev = Database::prefix();
        $prevError = Migrator::$error;
        Database::setPrefix(self::prefix($id));
        try {
            return $fn();
        } finally {
            Database::setPrefix($prev);
            Migrator::$error = $prevError;
        }
    }

    public static function setActive(int $id, bool $active): void
    {
        Database::query('UPDATE owner_spaces SET active = ? WHERE id = ?', [$active ? 1 : 0, $id]);
    }

    /** Comptes de connexion de l'espace. */
    public static function users(int $id): array
    {
        try {
            return Database::all('SELECT id, username, created_at FROM ' . self::table($id, 'users') . ' ORDER BY id');
        } catch (Throwable $e) {
            return [];
        }
    }

    public static function resetPassword(int $id, string $password): string
    {
        if (strlen($password) < 8) throw new RuntimeException('Le mot de passe doit faire au moins 8 caractères.');
        $user = self::users($id)[0] ?? null;
        if (!$user) throw new RuntimeException('Aucun compte dans cet espace.');
        Database::query('UPDATE ' . self::table($id, 'users') . ' SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        return (string) $user['username'];
    }

    /** Quelques compteurs (aucune donnée personnelle). */
    public static function stats(int $id): array
    {
        $count = function (string $sql) {
            try {
                return (int) (Database::one($sql)['n'] ?? 0);
            } catch (Throwable $e) {
                return 0;
            }
        };
        return [
            'properties' => $count('SELECT COUNT(*) n FROM ' . self::table($id, 'properties')),
            'leases'     => $count('SELECT COUNT(*) n FROM ' . self::table($id, 'leases') . " WHERE status = 'active'"),
        ];
    }

    /** Supprime l'espace et toutes ses données (irréversible). */
    public static function delete(int $id): void
    {
        if (!self::canManage()) throw new RuntimeException('Action réservée au site principal.');
        self::dropTables($id);
        Database::query('DELETE FROM owner_spaces WHERE id = ?', [$id]);
    }

    private static function dropTables(int $id): void
    {
        $like = str_replace('_', '\\_', self::prefix($id)) . '%';
        $tables = Database::all(
            'SELECT table_name AS t FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name LIKE ?',
            [$like]
        );
        $pdo = Database::pdo();
        $pdo->exec('SET foreign_key_checks = 0');
        try {
            foreach ($tables as $r) {
                if (str_starts_with((string) $r['t'], self::prefix($id))) $pdo->exec('DROP TABLE `' . $r['t'] . '`');
            }
        } finally {
            $pdo->exec('SET foreign_key_checks = 1');
        }
    }

    /**
     * Connexion depuis la page de connexion du site principal avec les identifiants
     * d'un espace : renvoie l'adresse d'entrée dans l'espace (jeton à usage unique).
     */
    public static function loginUrl(string $username, string $password): ?string
    {
        if (!self::canManage()) return null;
        foreach (self::all() as $sp) {
            if (!(int) $sp['active']) continue;
            $id = (int) $sp['id'];
            try {
                $u = Database::one('SELECT * FROM ' . self::table($id, 'users') . ' WHERE username = ?', [$username]);
            } catch (Throwable $e) {
                continue;
            }
            if (!$u || !password_verify($password, $u['password_hash'])) continue;
            $token = bin2hex(random_bytes(24));
            $value = $u['id'] . '|' . (time() + self::LOGIN_TOKEN_MINUTES * 60) . '|' . hash('sha256', $token);
            Database::query(
                'INSERT INTO ' . self::table($id, 'settings') . ' (`key`, `value`) VALUES (\'login_token\', ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
                [$value]
            );
            return self::url($sp, 'connexion/' . $token);
        }
        return null;
    }

    /** Dans l'espace : jeton de connexion valable ? Renvoie l'utilisateur et efface le jeton. */
    public static function consumeLoginToken(string $token): ?array
    {
        if (App::space() === null) return null;
        $raw = (string) Setting::get('login_token', '');
        Setting::set('login_token', null);
        $parts = explode('|', $raw);
        if (count($parts) !== 3 || (int) $parts[1] < time() || !hash_equals($parts[2], hash('sha256', $token))) return null;
        return Database::one('SELECT id, username FROM users WHERE id = ?', [(int) $parts[0]]);
    }
}
