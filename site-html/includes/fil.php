<?php
/**
 * Discussion en direct entre un visiteur et Fabien - Pertec.fr
 *
 * Après « Parler à Fabien », un fil est ouvert : Fabien répond depuis Telegram
 * (avec « Répondre » sur l'alerte), sa réponse s'affiche dans la bulle du site,
 * et ce que le visiteur écrit ensuite lui revient dans Telegram.
 * Chaque fil est un fichier data/fils/<id>.json ; tg.json relie les messages
 * Telegram à leur fil.
 */
require_once __DIR__ . '/data.php';

const FIL_EN_LIGNE = 45;          // secondes : le visiteur est « sur le site » s'il a interrogé le fil depuis
const FIL_DIRECT = 7200;          // secondes : après une réponse de Fabien, la bulle lui écrit pendant 2 h
const FIL_MESSAGES_MAX = 200;

function fil_chemin(string $id): ?string {
    if (!preg_match('/^[a-f0-9]{16}$/', $id)) {
        return null;
    }
    return pertec_data_subdir('fils') . '/' . $id . '.json';
}

function fil_charger(string $id): ?array {
    $chemin = fil_chemin($id);
    if (!$chemin || !is_file($chemin)) {
        return null;
    }
    $f = json_decode((string)file_get_contents($chemin), true);
    return is_array($f) ? $f : null;
}

/** Modifie un fil sous verrou. $fn reçoit le fil (ou null) et retourne le fil à enregistrer, ou null pour ne rien écrire. */
function fil_modifier(string $id, callable $fn): ?array {
    $chemin = fil_chemin($id);
    if (!$chemin) {
        return null;
    }
    $h = fopen($chemin, 'c+');
    if (!$h) {
        return null;
    }
    flock($h, LOCK_EX);
    $brut = stream_get_contents($h);
    $fil = $brut !== '' ? json_decode($brut, true) : null;
    $nouveau = $fn(is_array($fil) ? $fil : null);
    if (is_array($nouveau)) {
        ftruncate($h, 0);
        rewind($h);
        fwrite($h, json_encode($nouveau, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
        fflush($h);
    }
    flock($h, LOCK_UN);
    fclose($h);
    return is_array($nouveau) ? $nouveau : (is_array($fil) ? $fil : null);
}

function fil_creer(string $prenom, string $email, string $telephone, string $page): string {
    $id = bin2hex(random_bytes(8));
    fil_modifier($id, fn() => [
        'id' => $id,
        'prenom' => $prenom,
        'email' => $email,
        'telephone' => $telephone,
        'page' => $page,
        'cree' => time(),
        'maj' => time(),
        'vu' => time(),
        'messages' => [],
    ]);
    return $id;
}

/** Ajoute un message ('fabien' ou 'visiteur'). Retourne le fil à jour. */
function fil_ajouter(string $id, string $de, string $texte): ?array {
    if (!fil_charger($id)) {
        return null;
    }
    return fil_modifier($id, function ($fil) use ($de, $texte) {
        if (!$fil) {
            return null;
        }
        $fil['messages'][] = ['de' => $de, 'texte' => $texte, 't' => time()];
        $fil['messages'] = array_slice($fil['messages'], -FIL_MESSAGES_MAX);
        $fil['maj'] = time();
        if ($de === 'fabien') {
            $fil['fabien'] = time();
        }
        return $fil;
    });
}

/** Le visiteur a la page ouverte (la bulle interroge le fil régulièrement). */
function fil_en_ligne(array $fil): bool {
    return time() - (int)($fil['vu'] ?? 0) <= FIL_EN_LIGNE;
}

/* ---------- Lien entre messages Telegram et fils ---------- */

function fil_lier_tg(int $messageId, string $filId): void {
    if ($messageId <= 0) {
        return;
    }
    $chemin = pertec_data_subdir('fils') . '/tg.json';
    $h = fopen($chemin, 'c+');
    if (!$h) {
        return;
    }
    flock($h, LOCK_EX);
    $liens = json_decode((string)stream_get_contents($h), true) ?: [];
    $liens[(string)$messageId] = $filId;
    if (count($liens) > 2000) {
        $liens = array_slice($liens, -2000, null, true);
    }
    ftruncate($h, 0);
    rewind($h);
    fwrite($h, json_encode($liens));
    fflush($h);
    flock($h, LOCK_UN);
    fclose($h);
}

function fil_par_tg(int $messageId): ?string {
    $chemin = pertec_data_subdir('fils') . '/tg.json';
    $liens = is_file($chemin) ? (json_decode((string)file_get_contents($chemin), true) ?: []) : [];
    $id = $liens[(string)$messageId] ?? null;
    return is_string($id) ? $id : null;
}

/** Fil le plus récemment actif (moins de 12 h), pour un message envoyé sans « Répondre ». */
function fil_dernier_actif(): ?array {
    $meilleur = null;
    foreach (glob(pertec_data_subdir('fils') . '/*.json') ?: [] as $chemin) {
        if (basename($chemin) === 'tg.json' || filemtime($chemin) < time() - 43200) {
            continue;
        }
        $f = json_decode((string)file_get_contents($chemin), true);
        if (is_array($f) && isset($f['id']) && (!$meilleur || ($f['maj'] ?? 0) > ($meilleur['maj'] ?? 0))) {
            $meilleur = $f;
        }
    }
    return $meilleur;
}

/** Ce que la bulle reçoit : jamais les coordonnées du visiteur. */
function fil_pour_visiteur(array $fil): array {
    return [
        'fil' => true,
        'messages' => array_map(fn($m) => ['de' => $m['de'], 'texte' => $m['texte'], 'h' => date('H:i', (int)$m['t'])], $fil['messages'] ?? []),
        'direct' => !empty($fil['fabien']) && time() - (int)$fil['fabien'] < FIL_DIRECT,
    ];
}
