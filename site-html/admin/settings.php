<?php
require_once __DIR__ . '/config.php';
require_login();
require_once __DIR__ . '/../includes/assistant.php';
require_once __DIR__ . '/../includes/esquisse.php';
require_once __DIR__ . '/../includes/notifier.php';
$telegramInfo = '';

$settings = get_settings();
$success = false;
$error = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Les réglages absents du formulaire sont conservés
    $settings = array_merge($settings, [
        'site_name' => trim($_POST['site_name'] ?? ''),
        'site_tagline' => trim($_POST['site_tagline'] ?? ''),
        'contact_email' => trim($_POST['contact_email'] ?? ''),
        'contact_phone' => trim($_POST['contact_phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'social_facebook' => trim($_POST['social_facebook'] ?? ''),
        'social_linkedin' => trim($_POST['social_linkedin'] ?? ''),
        'social_instagram' => trim($_POST['social_instagram'] ?? ''),
        'analytics_id' => trim($_POST['analytics_id'] ?? ''),
        'smtp_host' => trim($_POST['smtp_host'] ?? ''),
        'smtp_port' => trim($_POST['smtp_port'] ?? '587'),
        'smtp_user' => trim($_POST['smtp_user'] ?? ''),
        'smtp_pass' => trim($_POST['smtp_pass'] ?? ''),
        'smtp_from' => trim($_POST['smtp_from'] ?? ''),
        'smtp_from_name' => trim($_POST['smtp_from_name'] ?? ''),
        'turnstile_site_key' => trim($_POST['turnstile_site_key'] ?? ''),
        'turnstile_secret_key' => trim($_POST['turnstile_secret_key'] ?? ''),
        'assistant_actif' => !empty($_POST['assistant_actif']),
        'anthropic_api_key' => trim($_POST['anthropic_api_key'] ?? ''),
        'assistant_modele' => isset(ASSISTANT_MODELES[$_POST['assistant_modele'] ?? '']) ? $_POST['assistant_modele'] : ASSISTANT_MODELE_DEFAUT,
        'esquisse_actif' => !empty($_POST['esquisse_actif']),
        'esquisse_modele' => isset(ASSISTANT_MODELES[$_POST['esquisse_modele'] ?? '']) ? $_POST['esquisse_modele'] : ESQUISSE_MODELE_DEFAUT,
        'telegram_token' => trim($_POST['telegram_token'] ?? ''),
        'telegram_chat_id' => trim($_POST['telegram_chat_id'] ?? ''),
    ]);

    // Telegram : trouver l'identifiant de la discussion (après /start au bot), ou envoyer un test
    $actionTg = $_POST['telegram_action'] ?? '';
    if ($actionTg === 'trouver') {
        $chat = $settings['telegram_token'] !== '' ? telegram_trouver_chat($settings['telegram_token']) : null;
        if ($chat) {
            $settings['telegram_chat_id'] = $chat['id'];
            $telegramInfo = 'Discussion trouvée' . ($chat['nom'] !== '' ? ' (' . $chat['nom'] . ')' : '') . ' : identifiant enregistré. Envoyez un test pour vérifier.';
        } else {
            $telegramInfo = 'Aucune discussion trouvée. Vérifiez la clé du bot, envoyez /start à votre bot dans Telegram, puis réessayez.';
        }
    }

    // Réponses depuis Telegram : Telegram transmet les messages de Fabien au site (secret partagé)
    if ($settings['telegram_token'] !== '' && $settings['telegram_chat_id'] !== '') {
        if (empty($settings['telegram_secret'])) {
            $settings['telegram_secret'] = bin2hex(random_bytes(24));
        }
        $settings['telegram_reponses'] = telegram_brancher($settings['telegram_token'], $settings['site_url'] ?? 'https://pertec.fr', $settings['telegram_secret']);
    } else {
        $settings['telegram_reponses'] = false;
    }

    if (save_settings($settings)) {
        $success = true;
        if ($actionTg === 'tester') {
            $telegramInfo = telegram_envoyer("✅ Test Pertec : les demandes « Parler à Fabien » arriveront ici.", ['token' => $settings['telegram_token'], 'chat' => $settings['telegram_chat_id']])
                ? 'Message de test envoyé : regardez Telegram.'
                : 'Le test n\'est pas parti. Vérifiez la clé du bot et l\'identifiant de discussion.';
        }
    } else {
        $error = 'Erreur lors de la sauvegarde';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Admin Pertec</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Paramètres</h1>
            </header>

            <?php if ($success): ?>
                <div class="alert alert-success">Paramètres sauvegardés avec succès !</div>
            <?php endif; ?>

            <?php if ($telegramInfo): ?>
                <div class="alert <?= str_starts_with($telegramInfo, 'Aucune') || str_starts_with($telegramInfo, 'Le test') ? 'alert-error' : 'alert-success' ?>"><?= e($telegramInfo) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <p style="margin-bottom:1rem;"><a href="mot-de-passe.php" class="btn btn-secondary">Changer le mot de passe de l'admin</a></p>

            <form method="POST">
                <?= admin_jeton_champ() ?>
                <div class="card">
                    <h2>Informations générales</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="site_name">Nom du site</label>
                            <input type="text" id="site_name" name="site_name" value="<?= e($settings['site_name']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="site_tagline">Slogan</label>
                            <input type="text" id="site_tagline" name="site_tagline" value="<?= e($settings['site_tagline']) ?>">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>Contact</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="contact_email">Email de contact</label>
                            <input type="email" id="contact_email" name="contact_email" value="<?= e($settings['contact_email']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="contact_phone">Téléphone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" value="<?= e($settings['contact_phone']) ?>">
                        </div>
                        <div class="form-group full-width">
                            <label for="address">Adresse</label>
                            <input type="text" id="address" name="address" value="<?= e($settings['address']) ?>">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>Réseaux sociaux</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="social_facebook">Facebook (URL)</label>
                            <input type="url" id="social_facebook" name="social_facebook" value="<?= e($settings['social_facebook']) ?>" placeholder="https://facebook.com/...">
                        </div>
                        <div class="form-group">
                            <label for="social_linkedin">LinkedIn (URL)</label>
                            <input type="url" id="social_linkedin" name="social_linkedin" value="<?= e($settings['social_linkedin']) ?>" placeholder="https://linkedin.com/in/...">
                        </div>
                        <div class="form-group">
                            <label for="social_instagram">Instagram (URL)</label>
                            <input type="url" id="social_instagram" name="social_instagram" value="<?= e($settings['social_instagram']) ?>" placeholder="https://instagram.com/...">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>Configuration SMTP (emails)</h2>
                    <p class="form-hint">Configurez un serveur SMTP pour envoyer les emails de contact. Laissez vide pour utiliser la fonction mail() par défaut.</p>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="smtp_host">Serveur SMTP</label>
                            <input type="text" id="smtp_host" name="smtp_host" value="<?= e($settings['smtp_host']) ?>" placeholder="smtp.exemple.com">
                        </div>
                        <div class="form-group">
                            <label for="smtp_port">Port</label>
                            <input type="number" id="smtp_port" name="smtp_port" value="<?= e($settings['smtp_port']) ?>" placeholder="587">
                        </div>
                        <div class="form-group">
                            <label for="smtp_user">Utilisateur SMTP</label>
                            <input type="text" id="smtp_user" name="smtp_user" value="<?= e($settings['smtp_user']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="smtp_pass">Mot de passe SMTP</label>
                            <input type="password" id="smtp_pass" name="smtp_pass" value="<?= e($settings['smtp_pass']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="smtp_from">Email expéditeur</label>
                            <input type="email" id="smtp_from" name="smtp_from" value="<?= e($settings['smtp_from']) ?>" placeholder="contact@pertec.fr">
                        </div>
                        <div class="form-group">
                            <label for="smtp_from_name">Nom expéditeur</label>
                            <input type="text" id="smtp_from_name" name="smtp_from_name" value="<?= e($settings['smtp_from_name']) ?>" placeholder="Pertec">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>Protection anti-spam (Cloudflare Turnstile)</h2>
                    <p class="form-hint">Créez un compte gratuit sur <a href="https://dash.cloudflare.com/sign-up?to=/:account/turnstile" target="_blank">Cloudflare Turnstile</a> pour obtenir vos clés.</p>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="turnstile_site_key">Clé du site (Site Key)</label>
                            <input type="text" id="turnstile_site_key" name="turnstile_site_key" value="<?= e($settings['turnstile_site_key'] ?? '') ?>" placeholder="0x...">
                        </div>
                        <div class="form-group">
                            <label for="turnstile_secret_key">Clé secrète (Secret Key)</label>
                            <input type="password" id="turnstile_secret_key" name="turnstile_secret_key" value="<?= e($settings['turnstile_secret_key'] ?? '') ?>" placeholder="0x...">
                        </div>
                    </div>
                </div>

                <div class="card" id="assistant">
                    <h2>Assistant IA (bulle de discussion)</h2>
                    <p class="form-hint">L'assistant répond aux visiteurs à partir du contenu du site (tarifs, zone, réalisations) et les oriente vers le devis ou le contact. Il utilise l'API Claude d'Anthropic : créez une clé sur <a href="https://platform.claude.com/" target="_blank" rel="noopener">platform.claude.com</a> (rubrique API keys) et fixez-y une limite de dépense mensuelle. Avant de l'activer pour tous, testez-le : dès que la clé est enregistrée, la bulle s'affiche pour vous seul tant que vous êtes connecté à l'admin. Suivi des conversations et du coût : <a href="assistant.php">Assistant IA</a>.</p>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="anthropic_api_key">Clé API Anthropic</label>
                            <input type="password" id="anthropic_api_key" name="anthropic_api_key" value="<?= e($settings['anthropic_api_key'] ?? '') ?>" placeholder="sk-ant-..." autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="assistant_modele">Modèle</label>
                            <select id="assistant_modele" name="assistant_modele">
                                <?php foreach (ASSISTANT_MODELES as $id => $m): ?>
                                    <option value="<?= e($id) ?>" <?= ($settings['assistant_modele'] ?? ASSISTANT_MODELE_DEFAUT) === $id ? 'selected' : '' ?>><?= e($m['label']) ?> · <?= rtrim(rtrim(number_format($m['entree'], 2, ',', ''), '0'), ',') ?> $ / <?= rtrim(rtrim(number_format($m['sortie'], 2, ',', ''), '0'), ',') ?> $ par million de tokens</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label><input type="checkbox" name="assistant_actif" value="1" <?= !empty($settings['assistant_actif']) ? 'checked' : '' ?>> Afficher l'assistant à tous les visiteurs</label>
                        </div>
                    </div>
                </div>

                <div class="card" id="esquisse">
                    <h2>Esquisse de site (page Devis)</h2>
                    <p class="form-hint">Sur la page Devis, le visiteur décrit son projet : l'IA choisit la formule et les options (appliquées au devis) et dessine une esquisse du site, qui se redessine ensuite à chaque option cochée, sans nouvel appel. Avec l'IA, les textes reprennent sa description ; sans elle, une esquisse générique est dessinée à partir de mots-clés. Même clé API que l'assistant ; limites : <?= ESQUISSE_PAR_IP_JOUR ?> esquisses par visiteur et <?= ESQUISSE_PAR_JOUR ?> par jour. Tant que ce n'est pas activé, l'IA ne sert que pour vous (admin connecté). Descriptions reçues : <a href="assistant.php#esquisses">Assistant IA</a>.</p>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="esquisse_modele">Modèle</label>
                            <select id="esquisse_modele" name="esquisse_modele">
                                <?php foreach (ASSISTANT_MODELES as $id => $m): ?>
                                    <option value="<?= e($id) ?>" <?= ($settings['esquisse_modele'] ?? ESQUISSE_MODELE_DEFAUT) === $id ? 'selected' : '' ?>><?= e($m['label']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label><input type="checkbox" name="esquisse_actif" value="1" <?= !empty($settings['esquisse_actif']) ? 'checked' : '' ?>> Esquisses par IA pour tous les visiteurs</label>
                        </div>
                    </div>
                </div>

                <div class="card" id="telegram">
                    <h2>Alertes sur votre téléphone (Telegram)</h2>
                    <p class="form-hint">Quand un visiteur clique sur « Parler à Fabien » dans l'assistant, vous recevez toujours un e-mail avec toute la conversation. Avec Telegram, vous recevez en plus une alerte immédiate sur votre téléphone, et vous pouvez répondre au visiteur : appuyez longuement sur l'alerte, « Répondre », et votre message s'affiche dans la bulle du site. S'il a quitté le site, votre réponse lui part par e-mail.</p>
                    <ol class="form-hint" style="margin:0 0 1rem 1.2rem;padding:0;">
                        <li>Dans Telegram, écrivez à <strong>@BotFather</strong>, envoyez <code>/newbot</code> et choisissez un nom (ex. « Pertec alertes »). Il vous donne une clé.</li>
                        <li>Collez la clé ci-dessous, puis ouvrez votre nouveau bot dans Telegram et envoyez-lui <code>/start</code>.</li>
                        <li>Cliquez sur « Trouver mon identifiant », puis sur « Envoyer un test ».</li>
                    </ol>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="telegram_token">Clé du bot</label>
                            <input type="password" id="telegram_token" name="telegram_token" value="<?= e($settings['telegram_token'] ?? '') ?>" autocomplete="off" placeholder="123456789:AA…">
                        </div>
                        <div class="form-group">
                            <label for="telegram_chat_id">Identifiant de discussion</label>
                            <input type="text" id="telegram_chat_id" name="telegram_chat_id" value="<?= e($settings['telegram_chat_id'] ?? '') ?>" placeholder="rempli automatiquement">
                        </div>
                        <div class="form-group full-width" style="display:flex;gap:8px;flex-wrap:wrap;">
                            <button type="submit" name="telegram_action" value="trouver" class="btn btn-secondary">Trouver mon identifiant</button>
                            <button type="submit" name="telegram_action" value="tester" class="btn btn-secondary">Envoyer un test</button>
                            <span class="form-hint" style="align-self:center;margin:0;"><?= telegram_actif() ? '✅ Alertes actives' . (!empty($settings['telegram_reponses']) ? ' · ✅ réponses depuis Telegram' : ' · ⚠️ réponses depuis Telegram non branchées (enregistrez à nouveau)') : 'Alertes inactives' ?></span>
                        </div>
                    </div>
                    <?php if (!empty($settings['telegram_token'])):
                        $etatTg = telegram_etat_branchement($settings['telegram_token']);
                        $journalTg = array_slice(telegram_journal_lire(), 0, 8); ?>
                    <details style="margin-top:1rem;">
                        <summary style="cursor:pointer;">Diagnostic des réponses depuis Telegram</summary>
                        <div class="form-hint" style="margin-top:.6rem;line-height:1.7;">
                            <?php if ($etatTg === null): ?>
                                ⚠️ Telegram ne répond pas avec cette clé (clé erronée ou serveur bloqué).<br>
                            <?php else: ?>
                                Adresse branchée : <code><?= e($etatTg['url'] ?? '') ?: 'aucune — cliquez sur « Enregistrer »' ?></code><br>
                                Messages en attente chez Telegram : <?= (int)($etatTg['pending_update_count'] ?? 0) ?><br>
                                <?php if (!empty($etatTg['last_error_message'])): ?>
                                    ⚠️ Dernière erreur vue par Telegram (<?= date('d/m H:i', (int)($etatTg['last_error_date'] ?? 0)) ?>) : <code><?= e($etatTg['last_error_message']) ?></code><br>
                                <?php else: ?>
                                    ✅ Aucune erreur signalée par Telegram.<br>
                                <?php endif; ?>
                            <?php endif; ?>
                            Derniers messages reçus par le site :
                            <?php if (!$journalTg): ?> aucun pour l'instant.<?php else: ?>
                                <br><?php foreach ($journalTg as $l): ?><code><?= e($l) ?></code><br><?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </details>
                    <?php endif; ?>
                </div>

                <div class="card">
                    <h2>Analytics</h2>
                    <div class="form-group">
                        <label for="analytics_id">Google Analytics ID</label>
                        <input type="text" id="analytics_id" name="analytics_id" value="<?= e($settings['analytics_id']) ?>" placeholder="G-XXXXXXXXXX">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Enregistrer les paramètres</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
