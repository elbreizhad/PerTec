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
    $ch = curl_init((getenv('TELEGRAM_API_BASE') ?: 'https://api.telegram.org') . '/bot' . $token . '/' . $methode);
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

/**
 * Envoie un message texte à Fabien. Ne bloque jamais la demande du visiteur.
 * Retourne l'identifiant du message Telegram (pour relier les réponses), ou 0 en cas d'échec.
 */
function telegram_envoyer(string $texte, ?array $reglages = null, int $enReponseA = 0): int {
    $r = $reglages ?? telegram_reglages();
    if ($r['token'] === '' || $r['chat'] === '') {
        return 0;
    }
    $params = [
        'chat_id' => $r['chat'],
        'text' => mb_substr($texte, 0, 4000),
        'disable_web_page_preview' => 'true',
    ];
    if ($enReponseA > 0) {
        $params['reply_parameters'] = json_encode(['message_id' => $enReponseA, 'allow_sending_without_reply' => true]);
    }
    $rep = telegram_api($r['token'], 'sendMessage', $params);
    if (!($rep['ok'] ?? false)) {
        error_log('Telegram : envoi impossible (' . ($rep['description'] ?? 'pas de réponse') . ')');
        return 0;
    }
    return (int)($rep['result']['message_id'] ?? 0);
}

/** Petite réaction sur un message de Fabien (ex. 👍 : le visiteur l'a reçu). */
function telegram_reagir(int $messageId, string $emoji): void {
    $r = telegram_reglages();
    if ($r['token'] !== '' && $r['chat'] !== '' && $messageId > 0) {
        telegram_api($r['token'], 'setMessageReaction', [
            'chat_id' => $r['chat'],
            'message_id' => $messageId,
            'reaction' => json_encode([['type' => 'emoji', 'emoji' => $emoji]]),
        ]);
    }
}

/**
 * Branche les réponses : Telegram transmet les messages de Fabien à telegram-webhook.php.
 * Le secret partagé empêche quiconque d'autre d'écrire dans les discussions.
 */
function telegram_brancher(string $token, string $urlSite, string $secret): bool {
    $rep = telegram_api($token, 'setWebhook', [
        'url' => rtrim($urlSite, '/') . '/telegram-webhook.php',
        'secret_token' => $secret,
        'allowed_updates' => json_encode(['message']),
        'drop_pending_updates' => 'true',
    ]);
    return (bool)($rep['ok'] ?? false);
}

/** Identifiant de la dernière discussion ouverte avec le bot (après /start). */
function telegram_trouver_chat(string $token): ?array {
    telegram_api($token, 'deleteWebhook');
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

/** Journal court des appels reçus de Telegram (diagnostic dans admin > Paramètres). */
function telegram_journal(string $evenement): void {
    $chemin = pertec_data_file('telegram-journal.log');
    $lignes = is_file($chemin) ? array_slice(file($chemin, FILE_IGNORE_NEW_LINES) ?: [], -29) : [];
    $lignes[] = date('d/m H:i:s') . ' · ' . $evenement;
    @file_put_contents($chemin, implode("\n", $lignes) . "\n", LOCK_EX);
}

function telegram_journal_lire(): array {
    $chemin = pertec_data_file('telegram-journal.log');
    return is_file($chemin) ? array_reverse(file($chemin, FILE_IGNORE_NEW_LINES) ?: []) : [];
}

/** État du branchement vu par Telegram : adresse, dernière erreur, messages en attente. */
function telegram_etat_branchement(string $token): ?array {
    $rep = telegram_api($token, 'getWebhookInfo');
    return ($rep['ok'] ?? false) ? ($rep['result'] ?? []) : null;
}
