<?php
/**
 * Alertes sur le téléphone de Fabien via un bot Telegram - Pertec.fr
 *
 * Réglages (admin > Paramètres) : telegram_token (donné par @BotFather)
 * et telegram_chat_id (trouvé avec « Trouver mon identifiant » après /start au bot).
 * Sans réglage, rien n'est envoyé : l'e-mail reste la notification de base.
 */
require_once __DIR__ . '/data.php';

function telegram_reglages(): array {
    $s = pertec_settings();
    return [
        'token' => trim((string)($s['telegram_token'] ?? '')),
        'chat' => trim((string)($s['telegram_chat_id'] ?? '')),
    ];
}

function telegram_actif(): bool {
    $r = telegram_reglages();
    return $r['token'] !== '' && $r['chat'] !== '';
}

/** Appel à l'API Telegram. Retourne la réponse décodée, ou null en cas d'échec. */
function telegram_api(string $token, string $methode, array $params = []): ?array {
    if (!preg_match('/^\d+:[\w-]{20,}$/', $token) || !function_exists('curl_init')) {
        return null;
    }
    $ch = curl_init('https://api.telegram.org/bot' . $token . '/' . $methode);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($params),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_TIMEOUT => 6,
    ]);
    $brut = curl_exec($ch);
    curl_close($ch);
    $j = is_string($brut) ? json_decode($brut, true) : null;
    return is_array($j) ? $j : null;
}

/** Envoie un message texte à Fabien. Ne bloque jamais la demande du visiteur. */
function telegram_envoyer(string $texte, ?array $reglages = null): bool {
    $r = $reglages ?? telegram_reglages();
    if ($r['token'] === '' || $r['chat'] === '') {
        return false;
    }
    $rep = telegram_api($r['token'], 'sendMessage', [
        'chat_id' => $r['chat'],
        'text' => mb_substr($texte, 0, 4000),
        'disable_web_page_preview' => 'true',
    ]);
    if (!($rep['ok'] ?? false)) {
        error_log('Telegram : envoi impossible (' . ($rep['description'] ?? 'pas de réponse') . ')');
        return false;
    }
    return true;
}

/** Identifiant de la dernière discussion ouverte avec le bot (après /start). */
function telegram_trouver_chat(string $token): ?array {
    $rep = telegram_api($token, 'getUpdates', ['limit' => 20]);
    if (!($rep['ok'] ?? false)) {
        return null;
    }
    foreach (array_reverse($rep['result'] ?? []) as $u) {
        $chat = $u['message']['chat'] ?? null;
        if ($chat && isset($chat['id'])) {
            return ['id' => (string)$chat['id'], 'nom' => trim(($chat['first_name'] ?? '') . ' ' . ($chat['last_name'] ?? '')) ?: ($chat['title'] ?? '')];
        }
    }
    return null;
}
