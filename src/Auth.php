<?php
declare(strict_types=1);

/**
 * Authentification (site principal, démo ou espace propriétaire : chacun a sa table users).
 */
class Auth
{
    public static function attempt(string $username, string $password): bool
    {
        $user = Database::one('SELECT * FROM users WHERE username = ?', [$username]);
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            self::loginAs($user);
            return true;
        }
        return false;
    }

    /** Ouvre la session de l'utilisateur, liée à cette installation. */
    public static function loginAs(array $user): void
    {
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['instance'] = App::instanceId();
    }

    public static function check(): bool
    {
        // Session ouverte sur une autre installation (ex. la démo sur le même domaine) : refusée.
        return !empty($_SESSION['user_id']) && ($_SESSION['instance'] ?? '') === App::instanceId();
    }

    public static function user(): ?array
    {
        if (!self::check()) return null;
        return Database::one('SELECT id, username FROM users WHERE id = ?', [$_SESSION['user_id']]);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    /** À appeler en tête des routes protégées. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('/login');
        }
    }
}
