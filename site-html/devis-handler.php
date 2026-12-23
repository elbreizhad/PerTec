<?php
/**
 * Envoi d'un devis en ligne (page /devis)
 * Recalcule les prix à partir de config/tarifs.php (les montants affichés dans le navigateur ne sont
 * jamais repris), enregistre le devis, l'envoie au client et prévient Pertec.
 */
require_once __DIR__ . '/includes/session.php';
pertec_session();

require_once __DIR__ . '/admin/mailer.php';
require_once __DIR__ . '/includes/turnstile.php';
require_once __DIR__ . '/includes/stats.php';
require_once __DIR__ . '/includes/devis.php';
require_once __DIR__ . '/includes/esquisse.php';

header('Content-Type: application/json; charset=utf-8');

function devis_reponse(int $code, array $donnees) {
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    devis_reponse(405, ['success' => false, 'message' => 'Méthode non autorisée']);
}

$csrf = $_POST['csrf_token'] ?? '';
if (!is_string($csrf) || $csrf === '' || !hash_equals($_SESSION['csrf_token'] ?? '', $csrf)) {
    devis_reponse(400, ['success' => false, 'message' => 'Session expirée. Rechargez la page, votre sélection est conservée.']);
}

// Piège à robots : on fait comme si tout allait bien
if (!empty($_POST['website'])) {
    devis_reponse(200, ['success' => true, 'message' => 'Devis envoyé']);
}

// Limite : 5 devis par heure et par session
$maintenant = time();
$_SESSION['devis_envois'] = array_values(array_filter($_SESSION['devis_envois'] ?? [], fn($t) => $t > $maintenant - 3600));
if (count($_SESSION['devis_envois']) >= 5) {
    devis_reponse(429, ['success' => false, 'message' => 'Vous avez déjà demandé plusieurs devis. Écrivez-moi directement à contact@pertec.fr.']);
}

$champ = fn(string $nom, int $max = 200) => trim(mb_substr(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) ($_POST[$nom] ?? '')), 0, $max));
$client = [
    'nom' => $champ('nom', 120),
    'entreprise' => $champ('entreprise', 160),
    'email' => $champ('email', 160),
    'telephone' => $champ('telephone', 40),
    'ville' => $champ('ville', 120),
    'message' => trim(mb_substr((string) ($_POST['message'] ?? ''), 0, 3000)),
];

$erreurs = [];
if ($client['nom'] === '') $erreurs[] = 'votre nom';
if ($client['entreprise'] === '') $erreurs[] = 'votre entreprise';
if (!filter_var($client['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = 'un e-mail valide';
if ($client['telephone'] === '') $erreurs[] = 'votre téléphone';
if (empty($_POST['consent'])) $erreurs[] = 'votre accord pour être recontacté';
if ($erreurs) {
    devis_reponse(400, ['success' => false, 'message' => 'Il manque ' . implode(', ', $erreurs) . '.']);
}

$turnstileSecret = get_turnstile_secret_key();
if ($turnstileSecret) {
    $verif = verify_turnstile($_POST['cf-turnstile-response'] ?? '', $turnstileSecret, $_SERVER['REMOTE_ADDR'] ?? null);
    if (!$verif['success']) {
        devis_reponse(400, ['success' => false, 'message' => $verif['error']]);
    }
}

$selection = json_decode((string) ($_POST['selection'] ?? ''), true);
$calcul = is_array($selection) ? devis_calculer($selection) : ['erreur' => 'Sélection manquante'];
if (isset($calcul['erreur'])) {
    devis_reponse(400, ['success' => false, 'message' => 'Votre sélection est incomplète : ' . $calcul['erreur'] . '.']);
}

// Esquisse dessinée sur la page (facultative) : gardée avec le devis pour l'admin
$esquisse = esquisse_pour_devis((string) ($_POST['esquisse'] ?? ''));
if ($esquisse) {
    $calcul['esquisse'] = $esquisse;
}

try {
    $devis = devis_enregistrer($calcul, $client, $_SERVER['REMOTE_ADDR'] ?? '');
} catch (Throwable $e) {
    error_log('Devis : ' . $e->getMessage());
    devis_reponse(500, ['success' => false, 'message' => 'Le devis n\'a pas pu être enregistré. Écrivez-moi à contact@pertec.fr.']);
}
$_SESSION['devis_envois'][] = $maintenant;

$settings = pertec_settings();
$base = $settings['site_url'] ?? 'https://pertec.fr';
$lien = devis_lien($devis, $base);
$contact = $settings['contact_email'] ?? 'contact@pertec.fr';
$mailer = new PertecMailer($settings);
$resume = $devis['formule_label'] . ' en ' . $devis['mode']
    . ($devis['totaux']['mensuel'] ? ' · ' . devis_euros($devis['totaux']['mensuel']) . '/mois' : '')
    . ($devis['totaux']['unique'] ? ' · ' . devis_euros($devis['totaux']['unique']) . ' une fois' : '');

// Le devis en PDF, joint aux deux e-mails (si la génération échoue, les e-mails partent sans)
$pieces = [];
try {
    require_once __DIR__ . '/includes/devis-pdf.php';
    $pieces[] = ['nom' => devis_pdf_nom($devis), 'type' => 'application/pdf', 'contenu' => devis_pdf($devis)];
} catch (Throwable $x) {
    error_log('Devis PDF : ' . $x->getMessage());
}
$joint = $pieces ? 'Vous le trouverez en PDF dans la pièce jointe, et ci-dessous en détail.' : 'Vous le trouverez ci-dessous en détail.';

// Au client : le devis complet, en HTML et en texte, avec le PDF
$e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$intro = '<p style="font-family:Inter,Arial,sans-serif;font-size:15px;color:#0e0e16;">Bonjour ' . $e($client['nom']) . ',</p>'
    . '<p style="font-family:Inter,Arial,sans-serif;font-size:15px;color:#0e0e16;">Merci pour votre demande. Voici votre devis n° ' . $e($devis['numero']) . ', établi à partir de votre sélection. ' . $e($joint) . '</p>'
    . '<p style="font-family:Inter,Arial,sans-serif;font-size:15px;color:#0e0e16;">Je vous appelle ou vous écris sous 24 h ouvrées pour en parler et répondre à vos questions.</p>'
    . '<p style="font-family:Inter,Arial,sans-serif;font-size:15px;"><a href="' . $e($lien) . '" style="color:#4f46e5;font-weight:600;">Voir le devis en ligne</a></p><hr style="border:0;border-top:1px solid #e6e4de;margin:24px 0;">';
$fin = '<hr style="border:0;border-top:1px solid #e6e4de;margin:24px 0;"><p style="font-family:Inter,Arial,sans-serif;font-size:13px;color:#565b6b;">Fabien Perrin, Pertec · ' . PERTEC_TEL . ' · ' . $e($contact) . '<br>Pour accepter le devis ou poser une question, répondez simplement à cet e-mail.</p>';
$texte = "Bonjour {$client['nom']},\n\nMerci pour votre demande. Voici votre devis n° {$devis['numero']}, établi à partir de votre sélection. $joint Je vous appelle ou vous écris sous 24 h ouvrées pour en parler.\n\nVoir le devis en ligne : $lien\n\n"
    . devis_texte($devis) . "\n\nFabien Perrin, Pertec · " . PERTEC_TEL . " · $contact\nPour accepter le devis ou poser une question, répondez simplement à cet e-mail.";
$envoyeClient = $mailer->send($client['email'], "Votre devis Pertec n° {$devis['numero']}", $texte, $contact, $intro . devis_document($devis) . $fin, $pieces);

// À Pertec : notification avec tout ce qu'il faut pour rappeler
$notif = "Nouveau devis en ligne {$devis['numero']}\n\n$resume\n\n"
    . "Client : {$client['nom']}" . ($client['entreprise'] ? " ({$client['entreprise']})" : '') . "\n"
    . "E-mail : {$client['email']}\nTéléphone : {$client['telephone']}\n" . ($client['ville'] ? "Ville : {$client['ville']}\n" : '')
    . ($client['message'] !== '' ? "\nMessage :\n{$client['message']}\n" : '')
    . ($esquisse ? "\nEsquisse dessinée (" . ($esquisse['ia'] ? 'IA' : 'générique') . ") à partir de : {$esquisse['description']}\n" : '')
    . "\n" . devis_texte($devis) . "\n\nDevis envoyé au client : " . ($envoyeClient ? 'oui' : 'NON, à renvoyer à la main') . "\n"
    . "Document : $lien\nAdmin : " . rtrim($base, '/') . "/admin/devis.php?n=" . rawurlencode($devis['numero']) . "\n";
$mailer->send($contact, "[Pertec] Devis {$devis['numero']} · {$client['nom']} · $resume", $notif, "{$client['nom']} <{$client['email']}>", null, $pieces);

stats_track_event('devis');

devis_reponse(200, [
    'success' => true,
    'numero' => $devis['numero'],
    'url' => '/devis-voir?t=' . $devis['jeton'],
    'email_envoye' => (bool) $envoyeClient,
    'message' => $envoyeClient
        ? 'Votre devis n° ' . $devis['numero'] . ' vient de vous être envoyé par e-mail.'
        : 'Votre devis n° ' . $devis['numero'] . ' est prêt. L\'e-mail n\'a pas pu partir : gardez le lien ci-dessous, je vous le renvoie aussi.',
]);
