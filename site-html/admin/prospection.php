<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/mailer.php';
require_once dirname(__DIR__) . '/includes/prospection.php';
require_once dirname(__DIR__) . '/includes/prospection-chasse.php';
require_login();

$tarifs = require dirname(__DIR__) . '/config/tarifs.php';
$prix = array_map(fn($o) => (int) $o['mensuel'], $tarifs['formule']['options']);
$_SESSION['jeton_admin'] ??= bin2hex(random_bytes(16));
$jeton = $_SESSION['jeton_admin'];

function retour(string $params, string $msg = ''): never {
    if ($msg !== '') $_SESSION['prospection_msg'] = $msg;
    header('Location: prospection.php' . ($params !== '' ? '?' . $params : ''));
    exit;
}
function champ(string $nom, int $max = 200): string {
    return mb_substr(trim((string) ($_POST[$nom] ?? '')), 0, $max);
}
function date_valide(string $d): string {
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : '';
}
function quand_court(int $t): string {
    $jours = (int) floor((strtotime('today') - strtotime(date('Y-m-d', $t))) / 86400);
    return match (true) {
        $jours === 0 => 'aujourd\'hui ' . date('H:i', $t),
        $jours === 1 => 'hier ' . date('H:i', $t),
        default => date('d/m/Y', $t),
    };
}
/** Date d'une activité, toujours avec l'heure : « hier 14:05 », « lun. 14:05 », « 03/12 14:05 ». */
function quand_activite(int $t): string {
    $jours = (int) floor((strtotime('today') - strtotime(date('Y-m-d', $t))) / 86400);
    if ($jours <= 1) return quand_court($t);
    if ($jours < 7) return ['dim.', 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.'][(int) date('w', $t)] . ' ' . date('H:i', $t);
    return date('d/m H:i', $t);
}
const ACTIVITE_ICONES = ['envoi' => '✉', 'ouverture' => '👁', 'relu' => '👁', 'clic' => '↗', 'demande' => '★', 'note' => '•', 'auto' => '·'];

// ---------- Actions ----------
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($jeton, (string) ($_POST['jeton'] ?? ''))) retour('', 'Session expirée, recommencez.');
    $action = (string) ($_POST['action'] ?? '');
    $id = preg_replace('/[^a-f0-9]/', '', (string) ($_POST['id'] ?? ''));

    if ($action === 'ajouter' || $action === 'ajouter_manuel') {
        $champs = [
            'siren' => preg_replace('/\D/', '', champ('siren', 9)),
            'nom' => champ('nom', 120), 'commune' => champ('commune', 80), 'cp' => preg_replace('/\D/', '', champ('cp', 5)),
            'naf' => champ('naf', 6), 'creation' => date_valide(champ('creation', 10)), 'effectif' => champ('effectif', 40),
            'enseigne' => champ('enseigne', 80), 'adresse' => champ('adresse', 160),
            'email' => filter_var(champ('email', 120), FILTER_VALIDATE_EMAIL) ?: '',
            'site_url' => champ('site_url', 200), 'telephone' => champ('telephone', 30),
        ];
        if ($champs['nom'] === '') retour('vue=recherche', 'Le nom de l\'entreprise est obligatoire.');
        $nouvel = prospection_modifier(function (array &$d) use ($champs) {
            foreach ($d['prospects'] as $p) {
                if ($champs['siren'] !== '' && $p['siren'] === $champs['siren']) return null;
            }
            $f = prospection_fiche($champs, $d['prospects']);
            $f['historique'][] = ['t' => time(), 'x' => 'Fiche créée'];
            $d['prospects'][] = $f;
            return $f['id'];
        });
        if ($action === 'ajouter') {
            retour(http_build_query(array_intersect_key($_POST, array_flip(['naf_r', 'dep_r', 'q_r', 'page_r'])) + ['vue' => 'recherche', 'chercher' => 1]), $nouvel ? 'Ajouté au pipeline : ' . $champs['nom'] : 'Déjà dans le pipeline.');
        }
        retour($nouvel ? 'id=' . $nouvel : 'vue=recherche', $nouvel ? 'Fiche créée.' : 'Déjà dans le pipeline.');
    }

    // Recherche automatique de prospects dans un rayon
    if ($action === 'chasse_lancer') {
        $nafs = array_map('strval', (array) ($_POST['naf'] ?? []));
        $deps = array_map('strval', (array) ($_POST['dep'] ?? []));
        if (!$nafs || !$deps) retour('vue=chasse', 'Choisissez au moins un métier et un département.');
        chasse_lancer($nafs, $deps, (int) ($_POST['rayon'] ?? 100), !empty($_POST['employeurs']), (int) ($_POST['ans'] ?? 0));
        retour('vue=chasse&go=1', 'Recherche lancée : laissez cette page ouverte pendant qu\'elle travaille.');
    }
    if ($action === 'chasse_etape') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(chasse_etape(), JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($action === 'chasse_ajouter') {
        $n = chasse_ajouter((array) ($_POST['siren'] ?? []));
        retour('vue=chasse', $n ? $n . ' prospect(s) ajouté(s) au pipeline, étape « À contacter ».' : 'Aucun prospect ajouté.');
    }
    if ($action === 'chasse_vider') {
        chasse_modifier(function (array &$d) { $d = chasse_vide(); });
        retour('vue=chasse', 'Recherche effacée.');
    }

    if ($action === 'importer') {
        $f = $_FILES['fichier'] ?? null;
        if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2000000) retour('vue=recherche', 'Fichier manquant ou trop lourd (2 Mo maxi).');
        $lignes = prospection_lire_import((string) file_get_contents($f['tmp_name']));
        if (!$lignes) retour('vue=recherche', 'Fichier illisible : JSON (tableau) ou CSV avec une ligne d\'en-tête.');
        $b = prospection_importer($lignes);
        retour('', $b['ajoutes'] . ' prospect(s) importé(s)' . ($b['mis_a_jour'] ? ', ' . $b['mis_a_jour'] . ' fiche(s) complétée(s)' : '') . ($b['doublons'] ? ', ' . $b['doublons'] . ' déjà à jour' : '') . ($b['ignores'] ? ', ' . $b['ignores'] . ' ignoré(s) (fermés ou sans nom)' : '') . '.');
    }

    // Recherche automatique du site et de l'e-mail (hors verrou : quelques secondes par fiche)
    if ($action === 'analyser' || $action === 'analyser_lot') {
        @set_time_limit(180);
        $cibles = [];
        foreach (prospection_charger()['prospects'] as $p) {
            if ($action === 'analyser' ? $p['id'] === $id : (empty($p['analyse']) && $p['etape'] === 'todo')) $cibles[] = $p;
        }
        $cibles = array_slice($cibles, 0, $action === 'analyser' ? 1 : 5);
        $resultats = [];
        foreach ($cibles as $p) $resultats[$p['id']] = prospection_analyser($p);
        $bilan = prospection_modifier(function (array &$d) use ($resultats) {
            $n = ['emails' => 0, 'sites' => 0];
            foreach ($d['prospects'] as &$p) {
                if (!isset($resultats[$p['id']])) continue;
                $r = $resultats[$p['id']];
                $p['analyse'] = $r;
                if ($p['site_url'] === '' && $r['url'] !== '') { $p['site_url'] = $r['url']; $n['sites']++; }
                if ($r['etat'] && in_array($p['site'], ['inconnu', ''], true)) $p['site'] = $r['etat'];
                if ($p['email'] === '' && $r['emails']) { $p['email'] = $r['emails'][0]; $n['emails']++; }
                $p['historique'][] = ['t' => time(), 'x' => 'Recherche automatique : ' . ($r['url'] ? 'site trouvé' : 'pas de site') . ', ' . count($r['emails']) . ' e-mail(s)'];
            }
            return $n;
        });
        if ($action === 'analyser') retour('id=' . $id, 'Recherche terminée : vérifiez le site et l\'e-mail proposés.');
        retour('', count($cibles) ? count($cibles) . ' fiche(s) analysée(s) : ' . $bilan['sites'] . ' site(s) et ' . $bilan['emails'] . ' e-mail(s) trouvés.' : 'Toutes les fiches « À contacter » sont déjà analysées.');
    }

    if ($action === 'importer_envois') {
        $f = $_FILES['fichier'] ?? null;
        if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2000000) retour('vue=envois', 'Fichier manquant ou trop lourd (2 Mo maxi).');
        $b = prospection_importer_envois((string) file_get_contents($f['tmp_name']), !empty($_POST['valider']));
        $_SESSION['prospection_erreurs'] = $b['erreurs'];
        $n = $b['ajoutes'] + $b['remplaces'];
        $etat = $b['valides'] === $n ? 'validé(s) et programmé(s)' : ($b['valides'] ? 'dont ' . $b['valides'] . ' programmé(s), le reste à valider' : 'à relire et valider');
        retour('vue=envois', $n ? $n . ' e-mail(s) préparé(s) importé(s), ' . $etat . ($b['remplaces'] ? ' (' . $b['remplaces'] . ' en remplacement d\'un envoi déjà prévu)' : '') . '.' : 'Aucun e-mail importé.');
    }

    // Envois préparés : modifier, valider, annuler, envoyer tout de suite
    if (str_starts_with($action, 'prog_')) {
        $gid = preg_replace('/[^a-f0-9]/', '', (string) ($_POST['gid'] ?? ''));
        if ($action === 'prog_envoyer') {
            $b = prospection_envoyer_programmes($gid);
            retour('vue=envois', $b['envoyes'] ? 'E-mail envoyé.' : ($b['annules'] ? 'Envoi annulé : ce prospect ne peut plus être contacté (voir le motif).' : 'L\'envoi a échoué : vérifiez les réglages SMTP dans Paramètres.'));
        }
        $msg = prospection_modifier(function (array &$d) use ($action, $gid) {
            $n = 0;
            foreach ($d['prospects'] as &$p) {
                foreach ($p['programmes'] ?? [] as $k => $g) {
                    if ($action !== 'prog_valider_tout' && $g['id'] !== $gid) continue;
                    $g['maj'] = time();
                    if ($action === 'prog_maj' && in_array($g['statut'], ['a_valider', 'valide', 'echec'], true)) {
                        $g['objet'] = champ('objet', 150) ?: $g['objet'];
                        $g['texte'] = trim(str_replace("\r\n", "\n", (string) ($_POST['texte'] ?? ''))) ?: $g['texte'];
                        $t = prospection_lire_date(champ('quand', 20));
                        if ($t) $g['t'] = $t;
                        if (!empty($_POST['valider'])) $g['statut'] = 'valide';
                        $n++;
                    } elseif (in_array($action, ['prog_valider', 'prog_valider_tout'], true) && in_array($g['statut'], ['a_valider', 'echec'], true)) {
                        if (prospection_envoi_bloque($p) !== '') continue;
                        $g['statut'] = 'valide';
                        $g['raison'] = '';
                        $n++;
                    } elseif ($action === 'prog_annuler' && in_array($g['statut'], ['a_valider', 'valide', 'echec'], true)) {
                        $g['statut'] = 'annule';
                        $g['raison'] = 'Annulé à la main.';
                        $n++;
                    } else {
                        continue;
                    }
                    $p['programmes'][$k] = $g;
                }
            }
            unset($p);
            prospection_prochain_maj($d);
            return match ($action) {
                'prog_maj' => $n ? (!empty($_POST['valider']) ? 'Enregistré et programmé.' : 'Modifications enregistrées.') : 'Envoi introuvable ou déjà parti.',
                'prog_annuler' => $n ? 'Envoi annulé.' : 'Envoi introuvable ou déjà parti.',
                default => $n ? $n . ' envoi(s) programmé(s).' : 'Rien à valider.',
            };
        });
        retour('vue=envois', (string) $msg);
    }

    if ($action === 'archiver_lot') {
        $ids = array_filter(array_map(fn($x) => preg_replace('/[^a-f0-9]/', '', (string) $x), (array) ($_POST['ids'] ?? [])));
        $archiver = ($_POST['sens'] ?? '') !== 'restaurer';
        $n = $ids ? prospection_modifier(function (array &$d) use ($ids, $archiver) {
            $n = 0;
            foreach ($d['prospects'] as &$p) {
                if (!in_array($p['id'], $ids, true) || !empty($p['archive']) === $archiver) continue;
                $p['archive'] = $archiver ? time() : 0;
                $p['historique'][] = ['t' => time(), 'x' => $archiver ? 'Archivé' : 'Sorti des archives'];
                $n++;
            }
            unset($p);
            return $n;
        }) : 0;
        retour($archiver ? '' : 'vue=archives', $n ? $n . ' fiche(s) ' . ($archiver ? 'archivée(s).' : 'sortie(s) des archives.') : 'Cochez au moins une fiche.');
    }

    $trouve = false;
    $msg = prospection_modifier(function (array &$d) use ($action, $id, &$trouve, $prix, $tarifs) {
        foreach ($d['prospects'] as $i => &$p) {
            if ($p['id'] !== $id) continue;
            $trouve = true;
            switch ($action) {
                case 'maj':
                    $avant = $p['etape'];
                    $p['nom'] = champ('nom', 120) ?: $p['nom'];
                    $p['email'] = filter_var(champ('email', 120), FILTER_VALIDATE_EMAIL) ?: '';
                    $p['telephone'] = champ('telephone', 30);
                    $p['site_url'] = champ('site_url', 200);
                    $demo = champ('demo', 200);
                    $p['demo'] = prospection_chemin_demo($demo);
                    if ($demo !== '' && $p['demo'] === '') return 'Lien de démo non reconnu : indiquez une page de pertec.fr, par exemple /demos/saint-clair/.';
                    $p['site'] = array_key_exists($_POST['site'] ?? '', PROSPECTION_SITES) ? $_POST['site'] : $p['site'];
                    $p['etape'] = array_key_exists($_POST['etape'] ?? '', PROSPECTION_ETAPES) ? $_POST['etape'] : $p['etape'];
                    $p['offre'] = isset($prix[$_POST['offre'] ?? '']) ? $_POST['offre'] : $p['offre'];
                    $p['action'] = date_valide(champ('prochaine', 10));
                    $p['notes'] = champ('notes', 4000);
                    if ($avant !== $p['etape']) $p['historique'][] = ['t' => time(), 'x' => 'Étape : ' . PROSPECTION_ETAPES[$p['etape']]];
                    return 'Fiche enregistrée.';

                case 'envoyer':
                    if ($p['desabonne']) return 'Ce prospect a demandé à ne plus être contacté.';
                    if (!filter_var($p['email'], FILTER_VALIDATE_EMAIL)) return 'Ajoutez d\'abord une adresse e-mail valide.';
                    $objet = champ('objet', 150);
                    $texte = trim((string) ($_POST['texte'] ?? ''));
                    if ($objet === '' || $texte === '') return 'Objet et message obligatoires.';
                    $envoi = substr(bin2hex(random_bytes(4)), 0, 8);
                    $pixel = !empty($_POST['pixel']) ? rtrim(SITE_URL, '/') . '/ouvert.php?c=' . $p['code'] . '&e=' . $envoi : null;
                    $settings = get_settings();
                    $ok = (new PertecMailer($settings))->send($p['email'], $objet, prospection_texte($texte, $p), $settings['contact_email'] ?? CONTACT_EMAIL, prospection_html($texte, $p, $pixel));
                    if (!$ok) return 'L\'envoi a échoué. Vérifiez les réglages SMTP dans Paramètres.';
                    $relance = !empty($_POST['relance']);
                    prospection_noter_envoi($p, $envoi, $objet, $texte, (bool) $pixel, 'admin', $relance);
                    return $relance ? 'Relance envoyée à ' . $p['email'] . '. Point dans 14 jours.' : 'E-mail envoyé à ' . $p['email'] . '. Relance prévue dans 7 jours.';

                case 'envoye_manuel':
                    $p['envois'][] = ['t' => time(), 'id' => substr(bin2hex(random_bytes(4)), 0, 8), 'objet' => champ('objet', 150), 'pixel' => false, 'via' => 'messagerie', 'relance' => !empty($_POST['relance'])];
                    $p['historique'][] = ['t' => time(), 'x' => 'E-mail envoyé depuis ma messagerie'];
                    if ($p['etape'] === 'todo') $p['etape'] = 'contact';
                    elseif ($p['etape'] === 'contact') $p['etape'] = 'relance';
                    $p['action'] = date('Y-m-d', strtotime(!empty($_POST['relance']) ? '+14 days' : '+7 days'));
                    return !empty($_POST['relance']) ? 'Relance notée. Point dans 14 jours.' : 'Envoi noté. Relance prévue dans 7 jours.';

                case 'utiliser_email':
                    $em = filter_var(champ('email', 120), FILTER_VALIDATE_EMAIL);
                    if (!$em) return 'Adresse invalide.';
                    $p['email'] = $em;
                    return 'E-mail retenu : ' . $em;

                case 'note':
                    $x = champ('x', 300);
                    if ($x !== '') $p['historique'][] = ['t' => time(), 'x' => $x];
                    return 'Échange noté.';

                case 'desabonner':
                    $p['desabonne'] = !$p['desabonne'];
                    if ($p['desabonne']) { $p['etape'] = 'perdu'; $p['action'] = ''; }
                    $p['historique'][] = ['t' => time(), 'x' => $p['desabonne'] ? 'Ne souhaite plus être contacté' : 'Opposition retirée'];
                    return $p['desabonne'] ? 'Noté : plus aucun envoi possible vers ce prospect.' : 'Opposition retirée.';

                case 'archiver':
                    $p['archive'] = empty($p['archive']) ? time() : 0;
                    $p['historique'][] = ['t' => time(), 'x' => $p['archive'] ? 'Archivé' : 'Sorti des archives'];
                    return $p['archive'] ? 'Fiche « ' . $p['nom'] . ' » archivée.' : 'Fiche sortie des archives.';

                case 'supprimer':
                    array_splice($d['prospects'], $i, 1);
                    return 'Fiche supprimée.';
            }
        }
        return null;
    });
    if (!$trouve) retour('', 'Fiche introuvable.');
    $versListe = $action === 'supprimer' || ($action === 'archiver' && !empty(array_column(prospection_charger()['prospects'], 'archive', 'id')[$id]));
    retour($versListe ? '' : 'id=' . $id, (string) $msg);
}

// ---------- Lecture ----------
$nouveauxClics = prospection_synchroniser();
$donnees = prospection_charger();
$tousProspects = $donnees['prospects'];
$archives = array_values(array_filter($tousProspects, fn($p) => !empty($p['archive'])));
$prospects = array_values(array_filter($tousProspects, fn($p) => empty($p['archive'])));

// ---------- Export des statistiques (JSON à analyser) ----------
// Sans e-mails, téléphones ni textes des e-mails : seulement l'activité.
if (($_GET['export'] ?? '') === 'chasse') {
    $lignes = array_filter(chasse_charger()['candidats'], fn($c) => in_array($c['statut'], ['cible', 'ajoute'], true));
    usort($lignes, fn($a, $b) => $a['km'] <=> $b['km']);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="prospects-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['nom', 'metier', 'commune', 'cp', 'km', 'effectif', 'creation', 'site', 'site_url', 'email', 'email_devine', 'constats', 'siren', 'dans_le_pipeline'], ';');
    foreach ($lignes as $c) {
        fputcsv($out, [$c['nom'], chasse_naf_libelle($c['naf']), $c['commune'], $c['cp'], $c['km'], $c['effectif'], $c['creation'], PROSPECTION_SITES[$c['site']] ?? $c['site'], $c['site_url'], $c['email'], $c['email_devine'] ? 'oui' : 'non', implode(' | ', $c['analyse']['constats'] ?? []), $c['siren'], $c['statut'] === 'ajoute' ? 'oui' : 'non'], ';');
    }
    exit;
}

if (($_GET['export'] ?? '') === 'stats') {
    $d = fn(int $t) => date('Y-m-d H:i', $t);
    $lignes = [];
    foreach ($prospects as $p) {
        [$score, $detail] = prospection_score($p);
        $envois = [];
        foreach ($p['envois'] as $env) $envois[$env['id']] = $env;
        $lignes[] = [
            'ref' => $p['id'], 'nom' => $p['nom'], 'famille' => PROSPECTION_FAMILLES[prospection_famille($p)] ?? '',
            'metier' => $p['metier'] ?? '', 'naf' => $p['naf'], 'commune' => $p['commune'], 'cp' => $p['cp'], 'km' => $p['km'] ?? 0,
            'site' => $p['site'], 'potentiel' => $p['potentiel'] ?? '', 'etape' => PROSPECTION_ETAPES[$p['etape']] ?? $p['etape'],
            'score' => $score, 'score_detail' => $detail, 'a_appeler' => prospection_a_appeler($p),
            'ne_plus_contacter' => (bool) $p['desabonne'], 'demo' => $p['demo'] ?? '', 'action_prevue' => $p['action'],
            'envois' => array_map(fn($e) => ['date' => $d($e['t']), 'id' => $e['id'], 'objet' => $e['objet'], 'via' => $e['via'], 'ouverture_suivie' => (bool) $e['pixel']], $p['envois']),
            'ouvertures' => array_map(fn($o) => [
                'date' => $d($o['t']), 'envoi' => $o['envoi'] ?? '', 'via' => $o['via'] ?? '',
                'minutes_apres_envoi' => isset($envois[$o['envoi'] ?? '']) ? round(($o['t'] - $envois[$o['envoi']]['t']) / 60) : null,
                'automatique_probable' => prospection_ouverture_auto($o, $p),
            ], $p['ouvertures']),
            'clics' => array_map(fn($c) => ['date' => $d($c['t']), 'page' => $c['page'], 'pages' => $c['pages'], 'duree_s' => $c['duree'], 'appareil' => $c['appareil'], 'demande' => (bool) $c['demande']], $p['clics']),
            'historique' => array_map(fn($h) => ['date' => $d($h['t']), 'texte' => $h['x']], $p['historique']),
        ];
    }
    $nb = fn(callable $f) => count(array_filter($prospects, $f));
    $parEtape = [];
    foreach ($prospects as $p) { $k = PROSPECTION_ETAPES[$p['etape']] ?? $p['etape']; $parEtape[$k] = ($parEtape[$k] ?? 0) + 1; }
    $parFamille = [];
    foreach ($prospects as $p) { $k = PROSPECTION_FAMILLES[prospection_famille($p)] ?? '?'; $parFamille[$k] = ($parFamille[$k] ?? 0) + 1; }
    $export = [
        'export' => 'Pertec · prospection', 'date' => $d(time()), 'fuseau' => date_default_timezone_get(),
        'regles' => [
            'ouverture_automatique' => 'ouverture moins de ' . PROSPECTION_DELAI_AUTO . ' s après l\'envoi : non comptée',
            'a_appeler' => 'a cliqué, ou au moins 3 vraies ouvertures sur au moins 2 jours différents',
            'clics' => 'visites humaines arrivées par un lien personnel (?r=code)',
        ],
        'resume' => [
            'prospects' => count($prospects), 'par_etape' => $parEtape, 'par_famille' => $parFamille,
            'ecrits' => $nb(fn($p) => !empty($p['envois'])),
            'e_mails_envoyes' => array_sum(array_map(fn($p) => count($p['envois']), $prospects)),
            'ouverts_vraiment' => $nb(fn($p) => (bool) prospection_ouvertures_reelles($p)),
            'ont_clique' => $nb(fn($p) => !empty($p['clics'])),
            'a_appeler' => $nb('prospection_a_appeler'),
            'ne_plus_contacter' => $nb(fn($p) => !empty($p['desabonne'])),
        ],
        'prospects' => $lignes,
    ];
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="prospection-stats-' . date('Y-m-d') . '.json"');
    header('Cache-Control: no-store');
    echo json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
if (($_GET['export'] ?? '') === 'relances') {
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="prospection-relances-' . date('Y-m-d') . '.json"');
    header('Cache-Control: no-store');
    echo json_encode(prospection_export_relances($tousProspects, $tarifs), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
$message = $_SESSION['prospection_msg'] ?? '';
$erreursImport = $_SESSION['prospection_erreurs'] ?? [];
unset($_SESSION['prospection_erreurs']);
unset($_SESSION['prospection_msg']);
if ($nouveauxClics) $message = trim($message . ' ' . $nouveauxClics . ' nouveau(x) clic(s) sur vos liens.');

$aujourdhui = date('Y-m-d');
$actifs = array_filter($prospects, fn($p) => !in_array($p['etape'], ['gagne', 'perdu'], true));
$aFaire = array_filter($actifs, fn($p) => $p['action'] !== '' && $p['action'] <= $aujourdhui);
$envoyes = array_filter($prospects, fn($p) => !empty($p['envois']));
$avecPixel = array_filter($envoyes, fn($p) => (bool) array_filter($p['envois'], fn($e) => $e['pixel']));
$ouverts = array_filter($avecPixel, fn($p) => (bool) prospection_ouvertures_reelles($p));
$cliques = array_filter($envoyes, fn($p) => !empty($p['clics']));
$pct = fn($a, $b) => $b ? round(count($a) / count($b) * 100) . ' %' : '–';
$enDevis = array_sum(array_map(fn($p) => $prix[$p['offre']] ?? 0, array_filter($prospects, fn($p) => $p['etape'] === 'devis')));
$signes = array_sum(array_map(fn($p) => $prix[$p['offre']] ?? 0, array_filter($prospects, fn($p) => $p['etape'] === 'gagne')));

$fiche = null;
if (isset($_GET['id'])) {
    foreach ($tousProspects as $p) if ($p['id'] === $_GET['id']) $fiche = $p;
}
$vue = $fiche ? 'fiche' : (in_array($_GET['vue'] ?? '', ['recherche', 'chasse', 'colonnes', 'archives', 'envois'], true) ? $_GET['vue'] : 'tableau');

// Envois préparés et programmés, toutes fiches confondues
$programmes = [];
foreach ($tousProspects as $p) foreach ($p['programmes'] ?? [] as $g) $programmes[] = $g + ['prospect' => $p];
usort($programmes, fn($a, $b) => $a['t'] <=> $b['t']);
$enAttente = array_values(array_filter($programmes, fn($g) => in_array($g['statut'], ['a_valider', 'valide', 'envoi', 'echec'], true)));
$aValider = count(array_filter($enAttente, fn($g) => $g['statut'] === 'a_valider'));

function interet(array $p): string {
    if ($p['clics']) return '<span class="pr-tag pr-chaud">Cliqué ' . count($p['clics']) . '×</span>';
    if ($ouv = prospection_ouvertures_reelles($p)) return '<span class="pr-tag pr-vu">Vu ' . count($ouv) . '×</span>';
    if ($p['envois']) return '<span class="pr-tag pr-gris">Pas encore ouvert</span>';
    return '';
}

// Recherche dans l'annuaire des entreprises
$recherche = null;
$rNaf = (string) ($_GET['naf_r'] ?? '80.10Z');
$rDep = preg_replace('/[^0-9AB]/', '', (string) ($_GET['dep_r'] ?? '27'));
$rQ = mb_substr(trim((string) ($_GET['q_r'] ?? '')), 0, 60);
$rPage = max(1, (int) ($_GET['page_r'] ?? 1));
if ($vue === 'recherche' && isset($_GET['chercher'])) {
    $recherche = prospection_rechercher(isset(PROSPECTION_NAF[$rNaf]) ? $rNaf : '', $rDep, $rQ, $rPage);
}
$sirensConnus = array_filter(array_column($tousProspects, 'siren'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prospection - Admin Pertec</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Prospection</h1>
                <nav class="header-actions periode-switch" aria-label="Vues">
                    <a href="prospection.php" class="btn btn-small <?= $vue === 'tableau' ? 'btn-primary' : 'btn-secondary' ?>">Liste</a>
                    <a href="prospection.php?vue=colonnes" class="btn btn-small <?= $vue === 'colonnes' ? 'btn-primary' : 'btn-secondary' ?>">Colonnes</a>
                    <a href="prospection.php?vue=recherche" class="btn btn-small <?= $vue === 'recherche' ? 'btn-primary' : 'btn-secondary' ?>">Trouver des entreprises</a>
                    <a href="prospection.php?vue=chasse" class="btn btn-small <?= $vue === 'chasse' ? 'btn-primary' : 'btn-secondary' ?>">Recherche automatique</a>
                    <a href="prospection.php?vue=envois" class="btn btn-small <?= $vue === 'envois' ? 'btn-primary' : 'btn-secondary' ?>">Envois programmés<?= $enAttente ? ' (' . count($enAttente) . ')' : '' ?></a>
                    <a href="prospection.php?export=stats" class="btn btn-small btn-secondary" download title="Fichier JSON sans e-mails ni téléphones, à donner à Claude pour analyse">⬇ Exporter les stats</a>
                    <a href="prospection.php?vue=archives" class="btn btn-small <?= $vue === 'archives' ? 'btn-primary' : 'btn-secondary' ?>">Archives<?= $archives ? ' (' . count($archives) . ')' : '' ?></a>
                </nav>
            </header>

            <?php if ($message !== ''): ?><div class="alert alert-success" role="status"><?= e($message) ?></div><?php endif; ?>
            <?php if ($erreursImport): ?><div class="alert alert-error" role="alert"><b>À vérifier dans le fichier importé :</b><ul><?php foreach (array_slice($erreursImport, 0, 30) as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <?php if ($aValider && $vue !== 'envois'): ?><div class="alert pr-a-valider"><a href="prospection.php?vue=envois"><b><?= $aValider ?> e-mail(s) préparé(s) à relire et valider</b> →</a></div><?php endif; ?>

            <div class="dashboard-grid pr-kpis">
                <div class="stat-card"><div class="stat-content"><span class="stat-value"><?= count($actifs) ?></span><span class="stat-label">Prospects en cours</span></div></div>
                <div class="stat-card"><div class="stat-content"><span class="stat-value"><?= count($aFaire) ?></span><span class="stat-label">Actions à faire aujourd'hui</span></div></div>
                <div class="stat-card"><div class="stat-content"><span class="stat-value"><?= $pct($ouverts, $avecPixel) ?></span><span class="stat-label">E-mails ouverts (indicatif)</span></div></div>
                <div class="stat-card"><div class="stat-content"><span class="stat-value"><?= $pct($cliques, $envoyes) ?></span><span class="stat-label">Ont cliqué sur un lien</span></div></div>
                <div class="stat-card"><div class="stat-content"><span class="stat-value"><?= $enDevis ?> €</span><span class="stat-label">Par mois en devis</span></div></div>
                <div class="stat-card"><div class="stat-content"><span class="stat-value"><?= $signes ?> €</span><span class="stat-label">Par mois signés</span></div></div>
            </div>

<?php if ($vue === 'tableau' || $vue === 'colonnes'): ?>
            <?php if (!$prospects): ?>
                <div class="card empty-state">
                    <p>Aucun prospect pour l'instant.</p>
                    <p><a class="btn btn-primary" href="prospection.php?vue=recherche&amp;naf_r=80.10Z&amp;dep_r=27&amp;chercher=1">Chercher les sociétés de sécurité de l'Eure</a></p>
                </div>
            <?php else: ?>
                <?php $aAnalyser = count(array_filter($prospects, fn($p) => empty($p['analyse']) && $p['etape'] === 'todo'));
                if ($aAnalyser): ?>
                <form method="post" class="card pr-lot">
                    <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="analyser_lot">
                    <p><b><?= $aAnalyser ?> fiche(s) « À contacter » sans recherche automatique.</b> <span class="pr-gris-txt">L'outil cherche leur site, lit les pages contact et mentions légales, relève les e-mails affichés et note si le site est ancien.</span></p>
                    <button class="btn btn-primary btn-small">Chercher sites et e-mails (<?= min(5, $aAnalyser) ?> fiche<?= min(5, $aAnalyser) > 1 ? 's' : '' ?>, environ 1 min)</button>
                </form>
                <?php endif; ?>
                <?php if ($vue === 'tableau'): include __DIR__ . '/prospection-liste.php'; else: ?>
                <div class="pr-board">
                    <?php foreach (PROSPECTION_ETAPES as $k => $nom):
                        $col = array_filter($prospects, fn($p) => $p['etape'] === $k);
                        usort($col, fn($a, $b) => prospection_score($b)[0] <=> prospection_score($a)[0]); ?>
                        <section class="pr-col pr-col-<?= $k ?>">
                            <h2><?= e($nom) ?> <span><?= count($col) ?></span></h2>
                            <?php foreach (array_slice($col, 0, 60) as $p): $retard = $p['action'] !== '' && $p['action'] <= $aujourdhui && !in_array($k, ['gagne', 'perdu'], true); ?>
                                <a class="pr-carte" href="?id=<?= e($p['id']) ?>">
                                    <span class="pr-score"><?= prospection_score($p)[0] ?></span>
                                    <b><?= e($p['nom']) ?></b>
                                    <small><?= e(trim($p['commune'] . ($p['cp'] ? ' (' . substr($p['cp'], 0, 2) . ')' : ''))) ?> · <?= e(($p['metier'] ?? '') ?: $p['naf']) ?></small>
                                    <small>Site : <?= e(PROSPECTION_SITES[$p['site']] ?? '') ?></small>
                                    <?php if (($p['potentiel'] ?? '') !== ''): ?><span class="pr-tag pr-pot-<?= e($p['potentiel']) ?>">Potentiel <?= e($p['potentiel']) ?></span><?php endif; ?>
                                    <?= interet($p) ?>
                                    <?php if ($p['desabonne']): ?><span class="pr-tag pr-stop">Ne plus contacter</span><?php endif; ?>
                                    <?php if ($p['action'] !== '' && !in_array($k, ['gagne', 'perdu'], true)): ?><span class="pr-tag <?= $retard ? 'pr-retard' : '' ?>"><?= $retard ? 'À faire' : 'Prévu' ?> <?= e(date('d/m', strtotime($p['action']))) ?></span><?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                            <?php if (count($col) > 60): ?><p class="pr-gris-txt">+ <?= count($col) - 60 ?> autres</p><?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <p class="stats-note">Score sur 100 : site absent ou ancien, métier de la sécurité, proximité, potentiel relevé à l'audit, intérêt pour vos e-mails. Les visites venues de vos liens sont aussi dans <a href="visiteurs.php?vue=parcours&amp;jours=30&amp;source=<?= rawurlencode('E-mail de prospection') ?>">Visiteurs › Parcours</a>.</p>
            <?php endif; ?>

<?php elseif ($vue === 'archives'): ?>
            <?php if (!$archives): ?>
                <div class="card empty-state"><p>Aucune fiche archivée.</p><p class="pr-gris-txt">Archivez les prospects que vous ne suivez plus : ils sortent de la liste et des chiffres, sans perdre leur historique.</p></div>
            <?php else: $modeArchives = true; $prospects = $archives; include __DIR__ . '/prospection-liste.php'; endif; ?>

<?php elseif ($vue === 'envois'): include __DIR__ . '/prospection-envois.php'; ?>
<?php elseif ($vue === 'chasse'): include __DIR__ . '/prospection-chasse.php'; ?>

<?php elseif ($vue === 'recherche'): ?>
            <div class="card">
                <h2>Trouver des entreprises</h2>
                <p class="stats-note">Annuaire public des entreprises (recherche-entreprises.api.gouv.fr) : entreprises en activité, siège, code NAF, date de création. L'annuaire n'indique ni e-mail ni site : à compléter sur la fiche.</p>
                <form method="get" class="pr-recherche">
                    <input type="hidden" name="vue" value="recherche">
                    <input type="hidden" name="chercher" value="1">
                    <div class="form-group"><label for="naf_r">Activité</label>
                        <select id="naf_r" name="naf_r"><?php foreach (PROSPECTION_NAF as $code => $lib): ?><option value="<?= e($code) ?>"<?= $code === $rNaf ? ' selected' : '' ?>><?= e($code . ' · ' . $lib) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="dep_r">Département</label><input id="dep_r" name="dep_r" value="<?= e($rDep) ?>" inputmode="numeric" maxlength="3"></div>
                    <div class="form-group"><label for="q_r">Mot-clé (facultatif)</label><input id="q_r" name="q_r" value="<?= e($rQ) ?>" placeholder="gardiennage, cynophile…"></div>
                    <div class="form-group"><button class="btn btn-primary">Rechercher</button></div>
                </form>
            </div>

            <?php if ($recherche !== null): ?>
                <div class="card">
                    <?php if ($recherche['erreur']): ?>
                        <div class="alert alert-error"><?= e($recherche['erreur']) ?></div>
                    <?php elseif (!$recherche['resultats']): ?>
                        <p>Aucune entreprise trouvée.</p>
                    <?php else: ?>
                        <h2><?= (int) $recherche['total'] ?> entreprise(s) · page <?= $rPage ?>/<?= max(1, $recherche['pages']) ?></h2>
                        <div class="articles-table-wrap"><table class="data-table">
                            <thead><tr><th>Entreprise</th><th>Commune</th><th>Créée</th><th>Effectif</th><th></th></tr></thead>
                            <tbody>
                            <?php foreach ($recherche['resultats'] as $r): $connu = in_array($r['siren'], $sirensConnus, true); ?>
                                <tr>
                                    <td><b><?= e($r['nom']) ?></b><br><a class="pr-gris-txt" href="https://www.google.com/search?q=<?= rawurlencode($r['nom'] . ' ' . $r['commune']) ?>" target="_blank" rel="noopener">Chercher son site ↗</a></td>
                                    <td><?= e($r['commune']) ?> <span class="pr-gris-txt"><?= e($r['cp']) ?></span></td>
                                    <td><?= $r['creation'] ? e(date('m/Y', strtotime($r['creation']))) : '' ?><?= prospection_pack_creation($r, $tarifs) ? ' <span class="badge-info" title="Moins de 12 mois : Pack Création">Pack</span>' : '' ?></td>
                                    <td><?= e($r['effectif']) ?></td>
                                    <td>
                                        <?php if ($connu): ?><span class="pr-gris-txt">Déjà ajouté</span><?php else: ?>
                                        <form method="post">
                                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="ajouter">
                                            <?php foreach (['siren', 'nom', 'enseigne', 'adresse', 'commune', 'cp', 'naf', 'creation', 'effectif'] as $c): ?><input type="hidden" name="<?= $c ?>" value="<?= e($r[$c]) ?>"><?php endforeach; ?>
                                            <input type="hidden" name="naf_r" value="<?= e($rNaf) ?>"><input type="hidden" name="dep_r" value="<?= e($rDep) ?>"><input type="hidden" name="q_r" value="<?= e($rQ) ?>"><input type="hidden" name="page_r" value="<?= $rPage ?>">
                                            <button class="btn btn-small btn-secondary">Ajouter</button>
                                        </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table></div>
                        <?php if ($recherche['pages'] > 1): $base = ['vue' => 'recherche', 'chercher' => 1, 'naf_r' => $rNaf, 'dep_r' => $rDep, 'q_r' => $rQ]; ?>
                            <p class="pr-pages">
                                <?php if ($rPage > 1): ?><a class="btn btn-small btn-secondary" href="?<?= e(http_build_query($base + ['page_r' => $rPage - 1])) ?>">← Précédente</a><?php endif; ?>
                                <?php if ($rPage < $recherche['pages']): ?><a class="btn btn-small btn-secondary" href="?<?= e(http_build_query($base + ['page_r' => $rPage + 1])) ?>">Suivante →</a><?php endif; ?>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <h2>Importer une liste</h2>
                <p class="stats-note">Fichier JSON ou CSV (séparateur ; ou ,) avec les colonnes : nom, siren, commune, cp, naf, email, telephone, site_url, site_etat (aucun, vieux, correct), audit, potentiel, accroche. Une entreprise déjà présente est complétée (e-mail, téléphone, site manquants) sans écraser ce que vous avez saisi.</p>
                <form method="post" enctype="multipart/form-data" class="pr-note">
                    <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="importer">
                    <input type="file" name="fichier" accept=".json,.csv,text/csv,application/json" required>
                    <button class="btn btn-small btn-primary">Importer</button>
                </form>
            </div>

            <div class="card">
                <h2>Ajouter à la main</h2>
                <form method="post" class="form-grid">
                    <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="ajouter_manuel">
                    <div class="form-group"><label for="m-nom">Entreprise *</label><input id="m-nom" name="nom" required maxlength="120"></div>
                    <div class="form-group"><label for="m-email">E-mail professionnel</label><input id="m-email" name="email" type="email" maxlength="120"></div>
                    <div class="form-group"><label for="m-tel">Téléphone</label><input id="m-tel" name="telephone" type="tel" maxlength="30"></div>
                    <div class="form-group"><label for="m-commune">Commune</label><input id="m-commune" name="commune" maxlength="80"></div>
                    <div class="form-group"><label for="m-cp">Code postal</label><input id="m-cp" name="cp" inputmode="numeric" maxlength="5"></div>
                    <div class="form-group"><label for="m-naf">Activité</label><select id="m-naf" name="naf"><option value="">Autre</option><?php foreach (PROSPECTION_NAF as $code => $lib): ?><option value="<?= e($code) ?>"><?= e($code . ' · ' . $lib) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="m-site">Site actuel (adresse)</label><input id="m-site" name="site_url" maxlength="200"></div>
                    <div class="form-group"><button class="btn btn-primary">Créer la fiche</button></div>
                </form>
            </div>

<?php else: /* fiche */
    $p = $fiche;
    [$score, $detail] = prospection_score($p);
    // Déjà écrit : le formulaire propose la relance (le premier modèle reste accessible)
    $nbEnvois = count($p['envois']);
    $modeRelance = $nbEnvois > 0 && !isset($_GET['premier']);
    $modele = $modeRelance ? prospection_relance($p, $tarifs) : prospection_modele($p, $tarifs);
    $textePerso = prospection_texte($modele['texte'], $p); ?>
            <p><a href="prospection.php<?= !empty($p['archive']) ? '?vue=archives' : '' ?>" class="btn btn-small btn-secondary">← <?= !empty($p['archive']) ? 'Archives' : 'Liste des prospects' ?></a></p>
            <div class="pr-fiche">
                <div>
                    <div class="card">
                        <h2><?= e($p['nom']) ?></h2>
                        <p class="pr-gris-txt">
                            <?= e(trim($p['commune'] . ' ' . $p['cp'])) ?> · NAF <?= e($p['naf'] ?: '–') ?><?= isset(PROSPECTION_NAF[$p['naf']]) ? ' (' . e(PROSPECTION_NAF[$p['naf']]) . ')' : '' ?><?= ($p['metier'] ?? '') !== '' ? ' · ' . e($p['metier']) : '' ?>
                            <?= $p['creation'] ? ' · créée en ' . e(date('m/Y', strtotime($p['creation']))) : '' ?><?= $p['effectif'] ? ' · ' . e($p['effectif']) : '' ?>
                            <?= $p['siren'] ? ' · <a href="https://annuaire-entreprises.data.gouv.fr/entreprise/' . e($p['siren']) . '" target="_blank" rel="noopener">fiche officielle ↗</a>' : '' ?>
                            · <a href="https://www.google.com/search?q=<?= rawurlencode($p['nom'] . ' ' . $p['commune']) ?>" target="_blank" rel="noopener">chercher sur Google ↗</a>
                        </p>
                        <?php if (($p['demo'] ?? '') !== ''): $vuesDemo = prospection_vues_demo($p); $lienDemo = prospection_lien($p, $p['demo']); ?>
                            <div class="pr-demo">
                                <p><b>Démo liée :</b> <a href="<?= e(rtrim(SITE_URL, '/') . $p['demo']) ?>" target="_blank" rel="noopener">ouvrir <?= e($p['demo']) ?> ↗</a>
                                    · <?= $vuesDemo ? '<b>vue ' . count($vuesDemo) . ' fois</b> par le prospect, dernière le ' . e(date('d/m/Y à H:i', end($vuesDemo)['t'])) : 'pas encore vue par le prospect' ?></p>
                                <label for="f-lien-demo" class="pr-gris-txt">Lien personnel à lui envoyer (ses visites seront rattachées à cette fiche) :</label>
                                <input id="f-lien-demo" class="pr-copie" readonly value="<?= e($lienDemo) ?>" onclick="this.select()">
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($p['archive'])): ?>
                            <form method="post" class="alert pr-archive-info">
                                <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="archiver"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                                <span>Fiche archivée le <?= e(date('d/m/Y', (int) $p['archive'])) ?> : elle n'apparaît plus dans la liste ni dans les chiffres.</span>
                                <button class="btn btn-small btn-secondary">Sortir des archives</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($p['desabonne']): ?><div class="alert alert-error">A demandé à ne plus être contacté : aucun envoi possible.</div><?php endif; ?>
                        <form method="post" class="form-grid">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="maj"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <div class="form-group"><label for="f-nom">Entreprise</label><input id="f-nom" name="nom" value="<?= e($p['nom']) ?>" maxlength="120"></div>
                            <div class="form-group"><label for="f-email">E-mail professionnel</label><input id="f-email" name="email" type="email" value="<?= e($p['email']) ?>" maxlength="120"></div>
                            <div class="form-group"><label for="f-tel">Téléphone<?php if ($p['telephone'] ?? ''): ?> · <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $p['telephone'])) ?>">appeler</a><?php endif; ?></label><input id="f-tel" name="telephone" type="tel" value="<?= e($p['telephone'] ?? '') ?>" maxlength="30"></div>
                            <div class="form-group"><label for="f-url">Site actuel</label><input id="f-url" name="site_url" value="<?= e($p['site_url']) ?>" maxlength="200" placeholder="aucun trouvé"></div>
                            <div class="form-group"><label for="f-demo">Démo ou proposition</label><input id="f-demo" name="demo" value="<?= e($p['demo'] ?? '') ?>" maxlength="200" placeholder="/demos/saint-clair/"></div>
                            <div class="form-group"><label for="f-site">État du site</label><select id="f-site" name="site"><?php foreach (PROSPECTION_SITES as $k => $l): ?><option value="<?= $k ?>"<?= $k === $p['site'] ? ' selected' : '' ?>><?= e(ucfirst($l)) ?></option><?php endforeach; ?></select></div>
                            <div class="form-group"><label for="f-etape">Étape</label><select id="f-etape" name="etape"><?php foreach (PROSPECTION_ETAPES as $k => $l): ?><option value="<?= $k ?>"<?= $k === $p['etape'] ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
                            <div class="form-group"><label for="f-action">Prochaine action</label><input id="f-action" name="prochaine" type="date" value="<?= e($p['action']) ?>"></div>
                            <div class="form-group"><label for="f-offre">Offre visée</label><select id="f-offre" name="offre"><?php foreach ($prix as $k => $v): ?><option value="<?= $k ?>"<?= $k === $p['offre'] ? ' selected' : '' ?>><?= e($tarifs['formule']['options'][$k]['label'] . ' · ' . $v . ' €/mois') ?></option><?php endforeach; ?></select></div>
                            <div class="form-group full-width"><label for="f-notes">Notes</label><textarea id="f-notes" name="notes" rows="4"><?= e($p['notes']) ?></textarea></div>
                            <div class="form-group"><button class="btn btn-primary">Enregistrer</button></div>
                        </form>
                    </div>

                    <div class="card">
                        <h2><?= $modeRelance ? 'Relancer le prospect' : 'Écrire au prospect' ?></h2>
                        <?php if ($modeRelance): $dernier = end($p['envois']); ?>
                            <p class="pr-gris-txt pr-relance-info">Dernier envoi le <?= e(date('d/m/Y', $dernier['t'])) ?> (« <?= e($dernier['objet']) ?> »).
                                <?php if (prospection_nb_relances($p) > 0): ?><b>Déjà relancé : sans réponse, mieux vaut s'arrêter là.</b>
                                <?php elseif ($dernier['t'] > strtotime('-5 days')): ?>Attendez quelques jours de plus avant de relancer (une semaine environ).
                                <?php else: ?>Relance courte avec le lien du devis en ligne, sous le même objet (« Re: »). Si le premier message est parti de votre messagerie, répondez plutôt à ce message-là avec ce texte : il restera dans la même conversation.<?php endif; ?>
                                <a href="?id=<?= e($p['id']) ?>&amp;premier=1">Reprendre plutôt le premier modèle</a></p>
                        <?php elseif ($nbEnvois > 0): ?>
                            <p class="pr-gris-txt"><a href="?id=<?= e($p['id']) ?>">← Revenir au modèle de relance</a></p>
                        <?php endif; ?>
                        <?php if (!$modeRelance && $p['site_url'] !== '' && $p['site'] === 'inconnu'): ?><p class="pr-gris-txt">Regardez d'abord son site (<a href="<?= e(preg_match('#^https?://#', $p['site_url']) ? $p['site_url'] : 'https://' . $p['site_url']) ?>" target="_blank" rel="noopener noreferrer">ouvrir ↗</a>) et indiquez son état : le message s'adapte.</p><?php endif; ?>
                        <form method="post">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="envoyer"><input type="hidden" name="id" value="<?= e($p['id']) ?>"><?php if ($modeRelance): ?><input type="hidden" name="relance" value="1"><?php endif; ?>
                            <div class="form-group"><label for="e-objet">Objet</label><input id="e-objet" name="objet" value="<?= e($modele['objet']) ?>" maxlength="150"></div>
                            <div class="form-group"><label for="e-texte">Message</label><textarea id="e-texte" name="texte" rows="16"><?= e($modele['texte']) ?></textarea>
                                <p class="form-hint">Chaque adresse « pertec.fr/… » du message devient un lien personnel (?r=<?= e($p['code']) ?>) : un clic est rattaché à cette fiche avec les pages vues.</p></div>
                            <div class="form-group"><label class="pr-case"><input type="checkbox" name="pixel" value="1" checked> Suivre l'ouverture (image invisible, résultat indicatif)</label></div>
                            <div class="form-actions">
                                <button class="btn btn-primary"<?= ($p['desabonne'] || !$p['email']) ? ' disabled' : '' ?>><?= $modeRelance ? 'Envoyer la relance à' : 'Envoyer à' ?> <?= e($p['email'] ?: '(ajoutez un e-mail)') ?></button>
                            </div>
                        </form>
                        <details class="pr-details">
                            <summary>Envoyer plutôt depuis ma messagerie</summary>
                            <p class="pr-gris-txt">Copiez ce texte (les liens sont déjà personnalisés, seuls les clics seront suivis), puis notez l'envoi.</p>
                            <textarea readonly rows="10" class="pr-copie" onclick="this.select()"><?= e($textePerso) ?></textarea>
                            <form method="post">
                                <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="envoye_manuel"><input type="hidden" name="id" value="<?= e($p['id']) ?>"><?php if ($modeRelance): ?><input type="hidden" name="relance" value="1"><?php endif; ?><input type="hidden" name="objet" value="<?= e($modele['objet']) ?>">
                                <button class="btn btn-small btn-secondary"<?= $p['desabonne'] ? ' disabled' : '' ?>>J'ai envoyé ce message</button>
                            </form>
                        </details>
                    </div>
                </div>

                <div>
                    <?php $attente = prospection_programmes_en_attente($p); if ($attente): ?>
                    <div class="card">
                        <h2>Envoi préparé</h2>
                        <?php foreach ($attente as $g): ?>
                            <p><span class="pr-tag pr-prog-<?= e($g['statut']) ?>"><?= e(PROSPECTION_PROGRAMMES[$g['statut']]) ?></span> <b><?= e($g['objet']) ?></b><br>
                            <small class="pr-gris-txt">Départ prévu <?= e(date('d/m/Y à H:i', prospection_depart_effectif($g['t']))) ?></small></p>
                        <?php endforeach; ?>
                        <p><a class="btn btn-small btn-secondary" href="prospection.php?vue=envois#g-<?= e($attente[0]['id']) ?>">Relire, modifier ou valider</a></p>
                    </div>
                    <?php endif; ?>

                    <div class="card">
                        <h2>Site et e-mail</h2>
                        <?php $an = $p['analyse'] ?? null; ?>
                        <?php if ($an): ?>
                            <p class="pr-gris-txt">Recherche du <?= e(quand_court($an['t'])) ?></p>
                            <?php if ($an['url']): ?><p>Site : <a href="<?= e($an['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e(preg_replace('#^https?://(www\.)?#', '', rtrim($an['url'], '/'))) ?> ↗</a><?= $an['devine'] ? ' <span class="pr-tag pr-gris">deviné d\'après le nom : à vérifier</span>' : '' ?></p><?php endif; ?>
                            <?php if ($an['emails']): ?>
                                <ul class="pr-crit">
                                    <?php foreach ($an['emails'] as $em): ?>
                                        <li><span><?= e($em) ?></span><span>
                                            <?php if ($em === $p['email']): ?><span class="pr-ok">retenu</span><?php else: ?>
                                            <form method="post" class="pr-inline"><input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="utiliser_email"><input type="hidden" name="id" value="<?= e($p['id']) ?>"><input type="hidden" name="email" value="<?= e($em) ?>"><button class="btn btn-small btn-secondary">Utiliser</button></form>
                                            <?php endif; ?>
                                        </span></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if ($an['constats']): ?><ul class="pr-constats"><?php foreach ($an['constats'] as $c): ?><li><?= e($c) ?></li><?php endforeach; ?></ul><?php endif; ?>
                        <?php else: ?>
                            <p class="pr-gris-txt">L'outil cherche son site (adresse connue ou devinée d'après le nom), lit les pages contact et mentions légales et relève les e-mails affichés.</p>
                        <?php endif; ?>
                        <form method="post"><input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="analyser"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <button class="btn btn-small <?= $an ? 'btn-secondary' : 'btn-primary' ?>"><?= $an ? 'Relancer la recherche' : 'Chercher le site et l\'e-mail' ?></button></form>
                        <?php if (!$p['email']): ?>
                            <p class="form-hint">Pas d'e-mail ? Le formulaire de contact de son site, sa fiche Google (téléphone), sa page Facebook ou LinkedIn<?= $p['adresse'] ? ', ou un courrier : ' . e($p['adresse']) : '' ?>. Avec le lien <b>pertec.fr/?r=<?= e($p['code']) ?></b>, sa visite sera reconnue quel que soit le canal.</p>
                        <?php endif; ?>
                    </div>

                    <div class="card">
                        <h2>Priorité <?= $score ?>/100</h2>
                        <ul class="pr-crit">
                            <?php foreach ($detail as $l => $v): ?><li><span><?= e($l) ?></span><span><?= $v > 0 ? '+' . $v : (string) $v ?></span></li><?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="card">
                        <h2>Suivi des e-mails</h2>
                        <?php if (!$p['envois']): ?>
                            <p class="pr-gris-txt">Aucun e-mail envoyé.</p>
                        <?php else: ?>
                            <ul class="pr-suivi">
                                <?php foreach (array_reverse($p['envois']) as $env):
                                    $ouv = array_values(array_filter(prospection_ouvertures_reelles($p), fn($o) => $o['envoi'] === $env['id'])); ?>
                                    <li>
                                        <b><?= e($env['objet'] ?: 'E-mail') ?></b>
                                        <small>Envoyé <?= e(quand_court($env['t'])) ?> · <?= ['admin' => 'depuis l\'admin', 'programme' => 'envoi programmé'][$env['via']] ?? 'depuis ma messagerie' ?></small>
                                        <?php if (!$env['pixel']): ?><small>Ouverture non suivie</small>
                                        <?php elseif ($ouv): ?><small class="pr-ok">Ouvert <?= count($ouv) ?> fois · dernière <?= e(quand_court(end($ouv)['t'])) ?> (<?= e(end($ouv)['via']) ?>)</small>
                                        <?php else: ?><small>Pas d'ouverture détectée</small><?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <h3 class="pr-h3">Clics sur vos liens</h3>
                            <?php if (!$p['clics']): ?><p class="pr-gris-txt">Aucun clic pour l'instant.</p><?php else: ?>
                                <ul class="pr-suivi">
                                    <?php foreach (array_reverse($p['clics']) as $c): ?>
                                        <li>
                                            <b class="pr-ok"><?= e(quand_court($c['t'])) ?> · <?= e($c['page']) ?></b>
                                            <small><?= count($c['pages']) ?> page(s) vue(s) en <?= $c['duree'] >= 60 ? floor($c['duree'] / 60) . ' min' : $c['duree'] . ' s' ?> · <?= e($c['appareil']) ?><?= $c['demande'] ? ' · <b>a envoyé une demande</b>' : '' ?></small>
                                            <small><?= e(implode(' → ', array_slice($c['pages'], 0, 8))) ?></small>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <p class="form-hint">Les clics sont fiables (seules les vraies visites comptent, pas les antivirus de messagerie). Les ouvertures sont indicatives : images bloquées ou préchargées selon les messageries. Une ouverture moins de 2 minutes après l'envoi est considérée comme automatique et n'est pas comptée.</p>
                        <?php endif; ?>
                    </div>

                    <div class="card">
                        <h2>Activité</h2>
                        <ol class="pr-activite">
                            <?php foreach (prospection_activites($p) as $a): ?>
                                <li class="pr-act-<?= e($a['type']) ?>">
                                    <span class="pr-act-ico" aria-hidden="true"><?= ACTIVITE_ICONES[$a['type']] ?></span>
                                    <span class="pr-act-txt"><?= e($a['texte']) ?><?php if ($a['detail'] !== ''): ?><small><?= e($a['detail']) ?></small><?php endif; ?></span>
                                    <time datetime="<?= date('c', $a['t']) ?>"><?= e(quand_activite($a['t'])) ?></time>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                        <form method="post" class="pr-note">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="note"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <label for="h-x" class="pr-gris-txt">Noter un échange (appel, réponse…)</label>
                            <input id="h-x" name="x" maxlength="300" placeholder="A répondu : rappeler en mars">
                            <button class="btn btn-small btn-secondary">Noter</button>
                        </form>
                    </div>

                    <div class="card">
                        <form method="post" class="pr-inline">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="desabonner"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <button class="btn btn-small btn-secondary"><?= $p['desabonne'] ? 'Retirer l\'opposition' : 'A répondu « stop » : ne plus contacter' ?></button>
                        </form>
                        <form method="post" class="pr-inline">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="archiver"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <button class="btn btn-small btn-secondary"><?= empty($p['archive']) ? 'Archiver la fiche' : 'Sortir des archives' ?></button>
                        </form>
                        <form method="post" class="pr-inline" onsubmit="return confirm('Supprimer définitivement cette fiche ?')">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="supprimer"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <button class="btn btn-small btn-danger">Supprimer la fiche</button>
                        </form>
                    </div>
                </div>
            </div>
<?php endif; ?>
        </main>
    </div>
</body>
</html>
