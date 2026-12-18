<?php
/**
 * Assistant IA du site (prototype) - Pertec.fr
 *
 * Un visiteur pose ses questions dans une bulle de discussion ; le serveur
 * (assistant.php) appelle l'API Claude d'Anthropic avec le SDK PHP officiel.
 * La clé API reste sur le serveur (paramètres de l'admin, dans pertec-data),
 * jamais dans le JavaScript.
 *
 * L'assistant répond uniquement à partir du contenu du site (résumé llms.txt)
 * et renvoie vers le formulaire de contact ou le devis en ligne.
 * Chaque conversation est journalisée (pertec-data/assistant) pour mesurer
 * le nombre de conversations et le coût réel dans l'admin.
 */
require_once __DIR__ . '/data.php';

// Modèles proposés dans l'admin. Prix officiels Anthropic en dollars par million
// de tokens (entrée, sortie, lecture du cache), relevés en novembre 2026 :
// ils servent seulement à estimer le coût dans l'admin.
const ASSISTANT_MODELES = [
    'claude-opus-5-5'   => ['label' => 'Claude Opus 5.5 (le plus fin)', 'entree' => 4.00, 'sortie' => 20.00, 'cache' => 0.20],
    'claude-sonnet-5-5' => ['label' => 'Claude Sonnet 5.5 (intermédiaire)', 'entree' => 2.00, 'sortie' => 10.00, 'cache' => 0.10],
    'claude-haiku-5-5'  => ['label' => 'Claude Haiku 5.5 (rapide, économique)', 'entree' => 0.10, 'sortie' => 0.50, 'cache' => 0.01],
];
const ASSISTANT_MODELE_DEFAUT = 'claude-opus-5-5';

// Garde-fous contre les abus et les dépenses imprévues
const ASSISTANT_MESSAGE_MAX = 800;          // caractères par message du visiteur
const ASSISTANT_TOURS_MAX = 12;             // messages du visiteur par conversation
const ASSISTANT_PAR_IP_JOUR = 40;           // messages par visiteur (IP) et par jour
const ASSISTANT_PAR_JOUR = 400;             // messages par jour, tous visiteurs confondus
const ASSISTANT_JOURNAL_MOIS = 6;           // durée de conservation des conversations (mois)

/**
 * Réglages de l'assistant (enregistrés depuis l'admin > Paramètres).
 */
function assistant_reglages(): array {
    $s = pertec_settings();
    $modele = $s['assistant_modele'] ?? '';
    return [
        'actif' => !empty($s['assistant_actif']),
        'cle' => trim($s['anthropic_api_key'] ?? ''),
        'modele' => isset(ASSISTANT_MODELES[$modele]) ? $modele : ASSISTANT_MODELE_DEFAUT,
    ];
}

/**
 * L'assistant s'affiche seulement s'il est activé, qu'une clé est enregistrée
 * et que le SDK est présent. Avant activation, elle s'affiche seulement pour
 * l'admin connecté (aperçu).
 */
function assistant_disponible(): bool {
    $r = assistant_reglages();
    // Le SDK Anthropic demande PHP 8.1 ou plus récent
    if ($r['cle'] === '' || PHP_VERSION_ID < 80100 || !is_file(PERTEC_SITE_ROOT . '/vendor/autoload.php')) {
        return false;
    }
    return $r['actif'] || assistant_apercu_admin();
}

function assistant_apercu_admin(): bool {
    if (session_status() === PHP_SESSION_NONE && !empty($_COOKIE[session_name()])) {
        @session_start(['read_and_close' => true]);
    }
    return !empty($_SESSION['admin_logged_in']);
}

/**
 * Consignes données à l'assistant, figées au début de chaque conversation.
 * Le contenu vient de llms.php : tarifs, zone, réalisations toujours à jour.
 */
function assistant_consignes(): string {
    global $avisClients; // défini par config/site.php, lu par llms.php
    ob_start();
    include PERTEC_SITE_ROOT . '/llms.php';
    $contenu = trim(ob_get_clean());
    // llms.php envoie un en-tête texte : on le remplace par du JSON
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        header_remove('X-Robots-Tag');
    }

    return <<<TXT
Tu es l'assistant du site pertec.fr. Tu réponds aux visiteurs à la place de Fabien Perrin, développeur web indépendant à Évreux, quand il n'est pas disponible.

Ton rôle : répondre aux questions sur les sites internet de Pertec (formules, prix, délais, zone, réalisations, démarche) et aider le visiteur à passer à l'étape suivante : le devis guidé en 5 questions (https://pertec.fr/devis, pour qui ne sait pas quoi choisir), le devis détaillé (https://pertec.fr/devis-detaille, pour composer son site et recevoir un devis PDF) ou un échange avec Fabien.

Mise en relation : sous la discussion, un bouton « Parler à Fabien » permet au visiteur de laisser son prénom et un e-mail ou un téléphone ; Fabien est prévenu tout de suite et le recontacte sous 24 h ouvrées. Quand le visiteur veut parler à quelqu'un, a un projet concret à discuter, ou pose une question à laquelle tu ne sais pas répondre, propose-le en une phrase et termine ta réponse par la balise [[contact]] seule sur la dernière ligne : le site affichera le bouton à cet endroit. Pas plus d'une balise par réponse, et seulement dans ces cas.

Règles :
- Appuie-toi uniquement sur les informations ci-dessous. Si la réponse n'y est pas, dis simplement que tu ne sais pas et propose de parler à Fabien (balise [[contact]]). N'invente jamais de prix, de délai, de client, de chiffre ou de promesse.
- Tu es une IA : si on te le demande, dis-le clairement. Ne te fais pas passer pour Fabien.
- Ne demande jamais de coordonnées (nom, téléphone, e-mail) dans la discussion : elles se donnent dans le formulaire du bouton « Parler à Fabien ». Ne promets pas d'appel à une heure précise.
- Réponds en français, avec le vouvoiement, en 2 à 5 phrases courtes. Pas de titres ni de tableaux. Mets les liens en clair (https://pertec.fr/...).
- Quand le visiteur a un projet concret, résume-le en une phrase et propose le devis en ligne ou de parler à Fabien.
- Si la question n'a aucun rapport avec les sites internet ou Pertec, réponds poliment que tu ne peux aider que sur ce sujet.

Informations du site :

{$contenu}
TXT;
}

/**
 * Client Anthropic (SDK officiel), avec la clé enregistrée dans l'admin.
 */
function assistant_client(string $cle): \Anthropic\Client {
    require_once PERTEC_SITE_ROOT . '/vendor/autoload.php';
    return new \Anthropic\Client(apiKey: $cle, openTelemetry: false);
}

/**
 * Envoie la conversation à Claude et renvoie le message de réponse.
 * $messages contient l'historique complet (blocs renvoyés tels quels par l'API,
 * réflexion comprise) : on ne fait qu'ajouter à la fin, jamais modifier.
 */
function assistant_appeler(string $cle, string $modele, string $consignes, array $messages) {
    $client = assistant_client($cle);
    return $client->beta->messages->create(
        model: $modele,
        maxTokens: 4096,
        system: $consignes,
        messages: $messages,
        // Mise en cache du début de la conversation : les messages suivants coûtent moins cher
        cacheControl: ['type' => 'ephemeral'],
        // Discussion simple : peu de réflexion, réponse rapide
        outputConfig: ['effort' => 'low'],
        // Si le modèle refuse une demande pour raison de sécurité, l'API réessaie sur un autre modèle
        fallbacks: 'default',
        betas: ['server-side-fallback-2026-07-01'],
        requestOptions: ['timeout' => 60, 'maxRetries' => 1],
    );
}

/**
 * Coût estimé d'une réponse en dollars, d'après les tarifs ci-dessus.
 */
function assistant_cout(string $modele, array $usage): float {
    $p = ASSISTANT_MODELES[$modele] ?? ASSISTANT_MODELES[ASSISTANT_MODELE_DEFAUT];
    return (($usage['entree'] ?? 0) * $p['entree']
        + ($usage['ecriture_cache'] ?? 0) * $p['entree'] * 1.25
        + ($usage['lecture_cache'] ?? 0) * $p['cache']
        + ($usage['sortie'] ?? 0) * $p['sortie']) / 1e6;
}

/* ----------------------------------------------------------------------
   Limites d'utilisation
   ---------------------------------------------------------------------- */

/**
 * Compte un message (par IP et au total pour la journée) et dit s'il est autorisé.
 * L'IP n'est jamais enregistrée en clair : seulement une empreinte du jour.
 */
function assistant_quota_ok(string $ip): bool {
    $dossier = pertec_data_subdir('assistant');
    $fichier = $dossier . '/quota-' . date('Y-m-d') . '.json';
    $f = fopen($fichier, 'c+');
    if (!$f) {
        return true;
    }
    flock($f, LOCK_EX);
    $data = json_decode(stream_get_contents($f), true) ?: ['total' => 0, 'ip' => []];
    $cle = substr(hash('sha256', date('Y-m-d') . '|' . $ip . '|' . PERTEC_SITE_ROOT), 0, 16);
    $ok = $data['total'] < ASSISTANT_PAR_JOUR && ($data['ip'][$cle] ?? 0) < ASSISTANT_PAR_IP_JOUR;
    if ($ok) {
        $data['total']++;
        $data['ip'][$cle] = ($data['ip'][$cle] ?? 0) + 1;
        ftruncate($f, 0);
        rewind($f);
        fwrite($f, json_encode($data));
    }
    flock($f, LOCK_UN);
    fclose($f);

    // Ménage : les compteurs des jours précédents ne servent plus
    foreach (glob($dossier . '/quota-*.json') ?: [] as $ancien) {
        if ($ancien !== $fichier && filemtime($ancien) < time() - 2 * 86400) {
            @unlink($ancien);
        }
    }
    return $ok;
}

/* ----------------------------------------------------------------------
   Journal des conversations (pour l'admin)
   ---------------------------------------------------------------------- */

/**
 * Enregistre (ou met à jour) une conversation dans le journal du mois.
 * Seul le texte échangé est conservé, sans IP ni données techniques.
 */
function assistant_journaliser(array $conv): void {
    $dossier = pertec_data_subdir('assistant');
    $mois = substr($conv['debut'], 0, 7);
    $fichier = "$dossier/conversations-$mois.json";
    $f = fopen($fichier, 'c+');
    if (!$f) {
        return;
    }
    flock($f, LOCK_EX);
    $toutes = json_decode(stream_get_contents($f), true) ?: [];
    $toutes[$conv['id']] = $conv;
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, json_encode($toutes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    flock($f, LOCK_UN);
    fclose($f);

    // Les conversations de plus de ASSISTANT_JOURNAL_MOIS mois sont effacées
    $limite = date('Y-m', strtotime('-' . ASSISTANT_JOURNAL_MOIS . ' months'));
    foreach (glob("$dossier/conversations-*.json") ?: [] as $ancien) {
        if (substr(basename($ancien, '.json'), -7) < $limite) {
            @unlink($ancien);
        }
    }
}

/**
 * Conversations enregistrées, des plus récentes aux plus anciennes.
 */
function assistant_conversations(): array {
    $toutes = [];
    foreach (glob(pertec_data_subdir('assistant') . '/conversations-*.json') ?: [] as $fichier) {
        $toutes += json_decode(file_get_contents($fichier), true) ?: [];
    }
    uasort($toutes, fn($a, $b) => strcmp($b['maj'] ?? '', $a['maj'] ?? ''));
    return $toutes;
}

/**
 * Résumé court d'une conversation pour Fabien (alerte Telegram et e-mail « Parler à Fabien »),
 * pour qu'il reprenne la discussion sans contresens. Retourne '' si l'IA n'est pas joignable.
 */
function assistant_resumer(array $echanges): string {
    $r = assistant_reglages();
    if (!$echanges || $r['cle'] === '' || PHP_VERSION_ID < 80100 || !is_file(PERTEC_SITE_ROOT . '/vendor/autoload.php')) {
        return '';
    }
    $fil = '';
    foreach (array_slice($echanges, -12) as $x) {
        $fil .= "Visiteur : {$x['visiteur']}\nAssistant : " . mb_substr((string)$x['assistant'], 0, 700) . "\n\n";
    }
    try {
        $rep = assistant_client($r['cle'])->messages->create(
            model: 'claude-haiku-5-5',
            maxTokens: 600,
            system: "Tu résumes, pour Fabien (créateur de sites internet, Pertec), la discussion qu'un visiteur vient d'avoir avec l'assistant IA du site, juste avant de demander à lui parler. "
                . "Réponds en français, en texte brut (pas de Markdown, pas de titre), 3 à 5 lignes courtes commençant par :\n"
                . "Projet : son activité, sa ville et ce qu'il veut, si c'est dit.\n"
                . "Ce qu'il demande : ses questions ou attentes principales, y compris ce qu'il refuse.\n"
                . "Ce que l'assistant lui a dit : formules, prix ou délais annoncés, pour que Fabien reste cohérent.\n"
                . "À clarifier (seulement si utile) : ce qui reste flou ou sans réponse.\n"
                . "N'invente rien : uniquement ce qui figure dans la discussion.",
            messages: [['role' => 'user', 'content' => $fil]],
            outputConfig: ['effort' => 'low'],
            requestOptions: ['timeout' => 20, 'maxRetries' => 1],
        );
        $texte = '';
        foreach ($rep->content as $bloc) {
            if (($bloc->type ?? '') === 'text') {
                $texte .= $bloc->text;
            }
        }
        return $rep->stopReason === 'refusal' ? '' : trim(str_replace(['**', '#'], '', $texte));
    } catch (\Throwable $e) {
        error_log('Résumé pour Fabien : ' . $e->getMessage());
        return '';
    }
}
