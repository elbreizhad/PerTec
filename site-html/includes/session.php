<?php
/**
 * Ouverture de session - Pertec.fr
 * Un seul endroit pour les réglages du cookie : illisible en JavaScript, envoyé
 * seulement en https, et jamais joint aux envois de formulaire venus d'un autre site.
 */
function pertec_https(): bool {
    $h = strtolower((string) ($_SERVER['HTTPS'] ?? ''));
    return ($h !== '' && $h !== 'off') || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

function pertec_session(): void {
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => pertec_https(),
        'use_strict_mode' => true,
    ]);
}
