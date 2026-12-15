<?php
declare(strict_types=1);

/**
 * Fine couche PDO (singleton).
 */
class Database
{
    private static ?PDO $pdo = null;
    private static string $prefix = '';

    /**
     * Préfixe de tables (mode démo : « demo_ ») : toutes les requêtes de la
     * requête HTTP en cours visent alors les tables préfixées, jamais les vraies.
     */
    public static function setPrefix(string $prefix): void
    {
        self::$prefix = $prefix;
        self::$pdo = null;
    }

    public static function prefix(): string
    {
        return self::$prefix;
    }

    /**
     * Tables préfixées (démo, espace propriétaire) : crée le schéma de base au premier passage
     * (les migrations suivent avec Migrator::run()).
     */
    public static function ensureSchema(): void
    {
        if (self::$prefix === '') return;
        try {
            self::one('SELECT 1 FROM users LIMIT 1');
            return;
        } catch (Throwable $e) {
            // tables pas encore créées
        }
        $schema = (string) file_get_contents(__DIR__ . '/../database/schema.sql');
        $pdo = self::pdo();
        foreach (array_filter(array_map('trim', explode(';', $schema))) as $stmt) {
            if (stripos($stmt, 'SET ') === 0) continue;
            $pdo->exec($stmt);
        }
    }

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $cfg = App::config('db');
            if (self::$prefix !== '') PrefixedPDO::$prefix = self::$prefix;
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'] ?? 3306,
                $cfg['name'],
                $cfg['charset'] ?? 'utf8mb4'
            );
            $class = self::$prefix !== '' ? PrefixedPDO::class : PDO::class;
            self::$pdo = new $class($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }

    /** Connexion sans base sélectionnée (pour l'installateur). */
    public static function serverPdo(): PDO
    {
        $cfg = App::config('db');
        $dsn = sprintf(
            'mysql:host=%s;port=%d;charset=%s',
            $cfg['host'],
            $cfg['port'] ?? 3306,
            $cfg['charset'] ?? 'utf8mb4'
        );
        return new PDO($dsn, $cfg['user'], $cfg['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function insert(string $table, array $data): int
    {
        $cols = array_keys($data);
        $place = array_map(fn($c) => ':' . $c, $cols);
        $sql = sprintf(
            'INSERT INTO `%s` (`%s`) VALUES (%s)',
            $table,
            implode('`,`', $cols),
            implode(',', $place)
        );
        self::query($sql, $data);
        return (int) self::pdo()->lastInsertId();
    }

    public static function update(string $table, array $data, string $where, array $whereParams = []): void
    {
        $set = implode(',', array_map(fn($c) => "`$c` = :$c", array_keys($data)));
        $sql = "UPDATE `$table` SET $set WHERE $where";
        self::query($sql, array_merge($data, $whereParams));
    }
}

/**
 * Connexion PDO qui réécrit chaque requête pour viser les tables préfixées
 * (ex. properties → demo_properties). Les noms de tables sont lus dans
 * database/schema.sql et les migrations : une table ajoutée plus tard est
 * couverte automatiquement. Les chaînes entre quotes ne sont jamais modifiées.
 */
class PrefixedPDO extends PDO
{
    public static string $prefix = '';
    private static ?array $tables = null;

    public static function tables(): array
    {
        if (self::$tables === null) {
            $dir = __DIR__ . '/../database';
            $sql = (string) @file_get_contents($dir . '/schema.sql');
            foreach (glob($dir . '/migrations/*.sql') ?: [] as $f) $sql .= "\n" . file_get_contents($f);
            preg_match_all('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?/i', $sql, $m);
            $names = array_merge($m[1], ['schema_migrations', 'users', 'settings']);
            self::$tables = array_fill_keys(array_map('strtolower', $names), true);
        }
        return self::$tables;
    }

    /** Réécrit les identifiants de tables (et de contraintes fk_…) hors chaînes de caractères. */
    public static function rewrite(string $sql): string
    {
        $tables = self::tables();
        $p = self::$prefix;
        $out = '';
        $n = strlen($sql);
        for ($i = 0; $i < $n;) {
            $c = $sql[$i];
            // Commentaires (« -- », « # », « /* */ ») : recopiés tels quels (une apostrophe n'y ouvre pas de chaîne).
            if (($c === '-' && substr($sql, $i, 2) === '--' && ($i + 2 >= $n || ctype_space($sql[$i + 2]))) || $c === '#') {
                $j = strpos($sql, "\n", $i);
                $j = $j === false ? $n : $j;
                $out .= substr($sql, $i, $j - $i);
                $i = $j;
                continue;
            }
            if ($c === '/' && substr($sql, $i, 2) === '/*') {
                $j = strpos($sql, '*/', $i + 2);
                $j = $j === false ? $n : $j + 2;
                $out .= substr($sql, $i, $j - $i);
                $i = $j;
                continue;
            }
            if ($c === "'" || $c === '"') {                       // chaîne : recopiée telle quelle
                $j = $i + 1;
                while ($j < $n) {
                    if ($sql[$j] === '\\') { $j += 2; continue; }
                    if ($sql[$j] === $c) { if ($j + 1 < $n && $sql[$j + 1] === $c) { $j += 2; continue; } break; }
                    $j++;
                }
                $out .= substr($sql, $i, $j - $i + 1);
                $i = $j + 1;
                continue;
            }
            if ($c === '`') {                                      // identifiant entre backquotes
                $j = strpos($sql, '`', $i + 1);
                if ($j === false) { $out .= substr($sql, $i); break; }
                $id = substr($sql, $i + 1, $j - $i - 1);
                $out .= '`' . (self::isTable($id, $tables) ? $p . $id : $id) . '`';
                $i = $j + 1;
                continue;
            }
            if (ctype_alpha($c) || $c === '_') {                   // mot nu
                $j = $i;
                while ($j < $n && (ctype_alnum($sql[$j]) || $sql[$j] === '_')) $j++;
                $id = substr($sql, $i, $j - $i);
                $prev = $i > 0 ? $sql[$i - 1] : '';
                $isRef = $prev !== '.' && $prev !== ':' && $prev !== '@';
                $out .= $isRef && self::isTable($id, $tables) ? $p . $id : $id;
                $i = $j;
                continue;
            }
            $out .= $c;
            $i++;
        }
        return $out;
    }

    /**
     * Garde-fou indépendant : après réécriture, plus aucune vraie table ne doit apparaître
     * (hors chaînes et commentaires). Sinon la requête est bloquée plutôt qu'exécutée.
     */
    public static function guard(string $sql): string
    {
        $bare = preg_replace([
            "/'(?:[^'\\\\]|\\\\.|'')*'/s", '/"(?:[^"\\\\]|\\\\.|"")*"/s',
            '/--(?:\s[^\n]*)?$/m', '/#[^\n]*/', '#/\*.*?\*/#s',
        ], ' ', $sql);
        foreach (array_keys(self::tables()) as $t) {
            if (preg_match('/(?<![\w.:@])`?' . $t . '\b/i', (string) $bare)) {
                throw new RuntimeException("Démo : requête bloquée (table réelle « $t » visée).");
            }
        }
        return $sql;
    }

    private static function isTable(string $id, array $tables): bool
    {
        $l = strtolower($id);
        return isset($tables[$l]) || str_starts_with($l, 'fk_');
    }

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        return parent::prepare(self::guard(self::rewrite($query)), $options);
    }

    public function exec(string $statement): int|false
    {
        return parent::exec(self::guard(self::rewrite($statement)));
    }

    public function query(string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs): PDOStatement|false
    {
        $sql = self::guard(self::rewrite($query));
        return $fetchMode === null ? parent::query($sql) : parent::query($sql, $fetchMode, ...$fetchModeArgs);
    }
}
