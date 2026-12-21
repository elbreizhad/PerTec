<?php
declare(strict_types=1);

// Mode démo : remise à zéro automatique des données fictives toutes les 24 h.
Demo::autoReset();

/* =========================================================================
 * AUTHENTIFICATION
 * ========================================================================= */

App::get('/login', function () {
    if (Auth::check()) redirect('/');
    view('login', [], 'layout_bare');
});

App::post('/login', function () {
    csrf_check();
    if (Auth::attempt((string) post('username'), (string) post('password'))) {
        redirect('/');
    }
    // Identifiants d'un espace propriétaire saisis sur la page du site principal : on y entre directement.
    if ($to = Space::loginUrl((string) post('username'), (string) post('password'))) {
        header('Location: ' . $to);
        exit;
    }
    flash('Identifiants incorrects.', 'error');
    view('login', [], 'layout_bare');
});

/* =========================================================================
 * MODE DÉMO
 * ========================================================================= */

// Entrée sans mot de passe dans la démo (/demo/essai/entrer).
App::post('/essai/entrer', function () {
    csrf_check();
    if (!Demo::enabled()) redirect('/login');
    $user = Database::one('SELECT id, username FROM users ORDER BY id LIMIT 1');
    if (!$user) redirect('/login');
    session_regenerate_id(true);
    Auth::loginAs($user);
    flash('Bienvenue dans la démo de maloc ! Toutes les données sont fictives : modifiez, créez, supprimez librement.');
    redirect('/');
});

// Aperçu de l'espace locataire de la démo (sans code par email).
App::post('/essai/espace-locataire', function () {
    csrf_check();
    if (!Demo::enabled()) redirect('/locataire');
    $t = Database::one("SELECT t.id FROM tenants t JOIN leases l ON l.tenant_id = t.id WHERE l.status = 'active' ORDER BY l.start_date LIMIT 1");
    if (!$t) redirect('/locataire');
    session_regenerate_id(true);
    $_SESSION['tenant_ids'] = [(int) $t['id']];
    redirect('/locataire/espace');
});

App::post('/essai/reinitialiser', function () {
    Auth::requireLogin();
    csrf_check();
    if (Demo::enabled()) {
        Demo::reset();
        flash('Démo réinitialisée : les données fictives d\'origine sont restaurées.');
    }
    redirect('/');
});

// Vrai site : publier / retirer la démo à l'adresse /demo.
App::post('/parametres/demo', function () {
    Auth::requireLogin();
    csrf_check();
    if (!Demo::enabled()) {
        Setting::set('demo_public', post('demo_public') ? '1' : '0');
        flash(post('demo_public') ? 'Démo publiée à l\'adresse ' . url('/demo') . '.' : 'Démo désactivée.');
    }
    redirect('/parametres#demo');
});

// Espace propriétaire : entrée après connexion depuis la page du site principal (jeton à usage unique).
App::get('/connexion/{token}', function ($params) {
    $user = Space::consumeLoginToken((string) $params['token']);
    if (!$user) redirect('/login');
    session_regenerate_id(true);
    Auth::loginAs($user);
    redirect('/');
});

/* =========================================================================
 * PROPRIÉTAIRES (espaces des autres bailleurs, gérés depuis le site principal)
 * ========================================================================= */

$requireSpaceAdmin = function (): void {
    Auth::requireLogin();
    if (!Space::canManage()) redirect('/');
};

App::get('/proprietaires', function () use ($requireSpaceAdmin) {
    $requireSpaceAdmin();
    $spaces = Space::all();
    foreach ($spaces as &$sp) {
        $sp['stats'] = Space::stats((int) $sp['id']);
        $sp['users'] = Space::users((int) $sp['id']);
    }
    unset($sp);
    view('owners', ['spaces' => $spaces, 'created' => $_SESSION['space_created'] ?? null]);
    unset($_SESSION['space_created']);
});

App::post('/proprietaires', function () use ($requireSpaceAdmin) {
    $requireSpaceAdmin();
    csrf_check();
    $password = (string) post('password');
    $generated = $password === '';
    if ($generated) $password = substr(strtr(base64_encode(random_bytes(12)), '+/=', 'xyz'), 0, 12);
    try {
        $space = Space::create((string) post('name'), trim((string) post('email')), (string) post('username'), $password, (string) post('slug'));
    } catch (RuntimeException $e) {
        flash($e->getMessage(), 'error');
        $_SESSION['space_form'] = ['name' => post('name'), 'email' => post('email'), 'username' => post('username'), 'slug' => post('slug')];
        redirect('/proprietaires#nouveau');
    }
    $info = ['id' => $space['id'], 'name' => $space['name'], 'url' => Space::absoluteUrl($space), 'username' => trim((string) post('username')), 'password' => $generated ? $password : null];
    if (post('send_email') && $space['email']) {
        $s = Setting::all();
        $body = "Bonjour,\n\n" . trim((string) ($s['landlord_name'] ?? '')) . " vous a ouvert un espace de gestion locative.\n\n"
            . "Adresse : " . Space::absoluteUrl($space, 'login') . "\n"
            . "Identifiant : " . $info['username'] . "\n"
            . "Mot de passe : " . $password . "\n\n"
            . "Pensez à changer votre mot de passe après la première connexion (Paramètres → Mot de passe).\n"
            . "Vos biens, baux et locataires ne sont visibles que par vous.\n";
        try {
            Mailer::send($space['email'], 'Votre espace de gestion locative', $body);
            $info['mailed'] = true;
        } catch (Throwable $e) {
            flash("Espace créé, mais l'email n'a pas pu partir : " . $e->getMessage(), 'error');
        }
    }
    $_SESSION['space_created'] = $info;
    flash('Espace de ' . $space['name'] . ' créé.');
    redirect('/proprietaires');
});

App::post('/proprietaires/{id}/etat', function ($params) use ($requireSpaceAdmin) {
    $requireSpaceAdmin();
    csrf_check();
    $sp = Space::find((int) $params['id']);
    if ($sp) {
        Space::setActive((int) $sp['id'], (bool) post('active'));
        flash(post('active') ? "Espace de {$sp['name']} réactivé." : "Espace de {$sp['name']} désactivé : plus personne ne peut s'y connecter (ni le propriétaire, ni ses locataires).");
    }
    redirect('/proprietaires');
});

App::post('/proprietaires/{id}/motdepasse', function ($params) use ($requireSpaceAdmin) {
    $requireSpaceAdmin();
    csrf_check();
    $sp = Space::find((int) $params['id']);
    if (!$sp) redirect('/proprietaires');
    $password = (string) post('password');
    $generated = $password === '';
    if ($generated) $password = substr(strtr(base64_encode(random_bytes(12)), '+/=', 'xyz'), 0, 12);
    try {
        $username = Space::resetPassword((int) $sp['id'], $password);
        $_SESSION['space_created'] = ['id' => $sp['id'], 'name' => $sp['name'], 'url' => Space::absoluteUrl($sp), 'username' => $username, 'password' => $generated ? $password : null, 'reset' => true];
        flash("Mot de passe de {$sp['name']} modifié.");
    } catch (RuntimeException $e) {
        flash($e->getMessage(), 'error');
    }
    redirect('/proprietaires');
});

App::post('/proprietaires/{id}/supprimer', function ($params) use ($requireSpaceAdmin) {
    $requireSpaceAdmin();
    csrf_check();
    $sp = Space::find((int) $params['id']);
    if (!$sp) redirect('/proprietaires');
    if (trim((string) post('confirm')) !== $sp['slug']) {
        flash('Suppression annulée : recopiez exactement « ' . $sp['slug'] . ' » pour confirmer.', 'error');
        redirect('/proprietaires');
    }
    Space::delete((int) $sp['id']);
    flash("Espace de {$sp['name']} supprimé avec toutes ses données.");
    redirect('/proprietaires');
});

App::get('/logout', function () {
    Auth::logout();
    redirect('/login');
});

/* =========================================================================
 * TABLEAU DE BORD
 * ========================================================================= */

App::get('/', function () {
    Auth::requireLogin();
    $properties = Property::all();
    $year = (int) date('Y');

    $totals = ['cost' => 0.0, 'rent_month' => 0.0, 'cashflow' => 0.0];
    $rows = [];
    foreach ($properties as $p) {
        $ind = Finance::indicators($p);
        $totals['cost']       += $ind['total_cost'];
        $totals['rent_month'] += $ind['monthly_rent'];
        $totals['cashflow']   += $ind['cashflow_monthly'];
        $rows[] = ['p' => $p, 'ind' => $ind];
    }
    $stats = Payment::yearStats($year);

    view('dashboard', [
        'rows'    => $rows,
        'totals'  => $totals,
        'stats'   => $stats,
        'year'    => $year,
        'monthly' => Payment::monthlyPaid($year),
        'nbTenants' => count(Tenant::all()),
        'nbLeases'  => count(array_filter(Lease::all(), fn($l) => $l['status'] === 'active')),
        'todo'      => Todo::all(),
    ]);
});

/* =========================================================================
 * BIENS
 * ========================================================================= */

App::get('/biens', function () {
    Auth::requireLogin();
    $properties = array_map(function ($p) {
        $p['_ind'] = Finance::indicators($p);
        return $p;
    }, Property::all());
    view('properties/index', ['properties' => $properties]);
});

App::get('/biens/new', function () {
    Auth::requireLogin();
    view('properties/form', ['property' => null]);
});

/**
 * Configurateur : envoi trop lourd pour le serveur (post_max_size) → le formulaire arrive vide.
 * On prévient au lieu d'afficher « jeton invalide ».
 */
$guardUploadSize = function (string $back): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        flash('Envoi trop volumineux pour le serveur (' . ini_get('post_max_size') . ' maximum au total) : rien n\'a été enregistré. Déposez les documents en plusieurs fois.', 'error');
        redirect($back);
    }
};

/** Documents déposés dans l'étape « Documents » du configurateur. */
$storeWizardDocs = function (int $id): void {
    $files = $_FILES['doc_file'] ?? [];
    $sent = array_filter((array) ($files['error'] ?? []), fn($e) => (int) $e !== UPLOAD_ERR_NO_FILE);
    if (!$sent) return;
    if (Demo::enabled()) {
        flash('Mode démo : le dépôt de fichiers est désactivé.', 'error');
        return;
    }
    [$saved, $errors] = PropertyDocument::storeMany($id, $files, (array) ($_POST['doc_date'] ?? []), (array) ($_POST['doc_title'] ?? []));
    if ($saved) flash($saved . ' document' . ($saved > 1 ? 's' : '') . ' ajouté' . ($saved > 1 ? 's' : '') . ' au dossier du locataire.');
    foreach ($errors as $err) flash('Document non ajouté — ' . $err, 'error');
};

/** Après enregistrement : on reste sur l'étape en cours (« Enregistrer ») ou on va sur la fiche (« Terminer »). */
$wizardRedirect = function (int $id): void {
    $step = max(1, min(count(Property::STEPS), (int) post('_step')));
    redirect(post('_after') === 'finish' ? '/biens/' . $id : '/biens/' . $id . '/edit#etape-' . $step);
};

App::post('/biens', function () use ($guardUploadSize, $storeWizardDocs, $wizardRedirect) {
    Auth::requireLogin();
    $guardUploadSize('/biens/new');
    csrf_check();
    $id = Property::create(Property::fromRequest());
    flash('Bien créé — ce qui est rempli est enregistré, vous pouvez compléter le reste quand vous voulez.');
    $storeWizardDocs($id);
    $wizardRedirect($id);
});

App::get('/biens/{id}', function ($params) {
    Auth::requireLogin();
    $property = Property::find((int) $params['id']);
    if (!$property) { redirect('/biens'); }
    view('properties/show', [
        'property' => $property,
        'ind'      => Finance::indicators($property),
        'leases'   => Lease::forProperty((int) $property['id']),
    ]);
});

App::get('/biens/{id}/edit', function ($params) {
    Auth::requireLogin();
    $property = Property::find((int) $params['id']);
    if (!$property) { redirect('/biens'); }
    view('properties/form', ['property' => $property]);
});

App::post('/biens/{id}', function ($params) use ($guardUploadSize, $storeWizardDocs, $wizardRedirect) {
    Auth::requireLogin();
    $id = (int) $params['id'];
    $guardUploadSize('/biens/' . $id . '/edit#etape-6');
    csrf_check();
    if (!Property::find($id)) redirect('/biens');
    Property::update($id, Property::fromRequest());
    flash('Modifications enregistrées.');
    $storeWizardDocs($id);
    $wizardRedirect($id);
});

App::post('/biens/{id}/delete', function ($params) {
    Auth::requireLogin();
    csrf_check();
    Property::delete((int) $params['id']);
    flash('Bien supprimé.');
    redirect('/biens');
});

/* =========================================================================
 * DÉPENSES DÉTAILLÉES D'UN BIEN
 * ========================================================================= */

App::post('/biens/{id}/depenses', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $pid = (int) $params['id'];
    if (Property::find($pid)) {
        Expense::create(Expense::fromRequest($pid));
        flash('Dépense ajoutée.');
    }
    redirect('/biens/' . $pid . '#depenses');
});

App::post('/depenses/{id}/delete', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $exp = Expense::find((int) $params['id']);
    Expense::delete((int) $params['id']);
    flash('Dépense supprimée.');
    redirect('/biens/' . (int) ($exp['property_id'] ?? 0) . '#depenses');
});

/* =========================================================================
 * FISCALITÉ LMNP
 * ========================================================================= */

App::get('/fiscalite', function () {
    Auth::requireLogin();
    $year = (int) ($_GET['year'] ?? date('Y'));
    $rows = [];
    foreach (Property::all() as $p) {
        $rows[] = ['p' => $p, 'lmnp' => Lmnp::compute($p, $year)];
    }
    view('lmnp/index', ['rows' => $rows, 'year' => $year]);
});

App::get('/biens/{id}/fiscalite', function ($params) {
    Auth::requireLogin();
    $property = Property::find((int) $params['id']);
    if (!$property) redirect('/biens');
    $year = (int) ($_GET['year'] ?? date('Y'));
    view('lmnp/show', [
        'property' => $property,
        'lmnp'     => Lmnp::compute($property, $year),
        'year'     => $year,
    ]);
});

/* =========================================================================
 * LOCATAIRES
 * ========================================================================= */

App::get('/locataires', function () {
    Auth::requireLogin();
    view('tenants/index', ['tenants' => Tenant::all()]);
});

App::get('/locataires/new', function () {
    Auth::requireLogin();
    view('tenants/form', ['tenant' => null]);
});

App::post('/locataires', function () {
    Auth::requireLogin();
    csrf_check();
    Tenant::create(Tenant::fromRequest());
    flash('Locataire ajouté.');
    redirect('/locataires');
});

App::get('/locataires/{id}/edit', function ($params) {
    Auth::requireLogin();
    $tenant = Tenant::find((int) $params['id']);
    if (!$tenant) redirect('/locataires');
    view('tenants/form', ['tenant' => $tenant]);
});

App::post('/locataires/{id}', function ($params) {
    Auth::requireLogin();
    csrf_check();
    Tenant::update((int) $params['id'], Tenant::fromRequest());
    flash('Locataire mis à jour.');
    redirect('/locataires');
});

App::post('/locataires/{id}/delete', function ($params) {
    Auth::requireLogin();
    csrf_check();
    Tenant::delete((int) $params['id']);
    flash('Locataire supprimé.');
    redirect('/locataires');
});

/* =========================================================================
 * BAUX
 * ========================================================================= */

App::get('/baux', function () {
    Auth::requireLogin();
    view('leases/index', ['leases' => Lease::all()]);
});

App::get('/baux/new', function () {
    Auth::requireLogin();
    view('leases/form', [
        'lease'      => null,
        'properties' => Property::all(),
        'tenants'    => Tenant::all(),
    ]);
});

App::post('/baux', function () {
    Auth::requireLogin();
    csrf_check();
    $id = Lease::create(Lease::fromRequest());
    flash('Bail créé.');
    redirect('/baux/' . $id);
});

App::get('/baux/{id}', function ($params) {
    Auth::requireLogin();
    $lease = Lease::find((int) $params['id']);
    if (!$lease) redirect('/baux');
    view('leases/show', [
        'lease'    => $lease,
        'payments' => Payment::forLease((int) $lease['id']),
        'settings' => Setting::all(),
    ]);
});

App::get('/baux/{id}/edit', function ($params) {
    Auth::requireLogin();
    $lease = Lease::find((int) $params['id']);
    if (!$lease) redirect('/baux');
    view('leases/form', [
        'lease'      => $lease,
        'properties' => Property::all(),
        'tenants'    => Tenant::all(),
    ]);
});

App::post('/baux/{id}', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    Lease::update($id, Lease::fromRequest());
    flash('Bail mis à jour.');
    redirect('/baux/' . $id);
});

App::post('/baux/{id}/delete', function ($params) {
    Auth::requireLogin();
    csrf_check();
    Lease::delete((int) $params['id']);
    flash('Bail supprimé.');
    redirect('/baux');
});

// Enregistrer l'inventaire du mobilier (annexe 1 du bail meublé)
App::post('/baux/{id}/inventaire', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $lease = Lease::find((int) $params['id']);
    if ($lease) {
        Inventory::save($lease, (array) post('present', []), (array) post('inv_notes', []), (array) post('inv_label', []));
        flash('Inventaire enregistré : il apparaît coché dans l\'annexe 1 du contrat.');
    }
    redirect('/baux/' . (int) $params['id'] . '#inventaire');
});

// Enregistrer la checklist de conformité d'un bail
App::post('/baux/{id}/checklist', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    $groups = array_values(array_intersect((array) post('groups', []), array_keys(Checklist::GROUPS)));
    if (Lease::find($id)) {
        $keys = (array) post('items', []);
        if ($groups) {
            // Formulaire partiel (une étape du bail) : on garde les cases des autres groupes.
            $other = array_column(array_filter(Checklist::ITEMS, fn($i) => !in_array($i['group'], $groups, true)), 'key');
            $keys = array_merge(array_intersect($keys, array_column(array_filter(Checklist::ITEMS, fn($i) => in_array($i['group'], $groups, true)), 'key')),
                                array_intersect(Checklist::checkedKeys($id), $other));
        }
        Checklist::save($id, $keys);
        flash($groups === ['locataire'] ? 'Pièces du locataire enregistrées.' : 'Suivi enregistré.');
    }
    redirect('/baux/' . $id . ($groups === ['locataire'] ? '#dossier' : '#conformite'));
});

// Générer une échéance manuelle pour un bail (mois/année choisis)
App::post('/baux/{id}/echeance', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $lease = Lease::find((int) $params['id']);
    if ($lease) {
        $y = (int) post('year', date('Y'));
        $m = (int) post('month', date('n'));
        Payment::createForPeriod($lease, $y, $m) !== null
            ? flash('Échéance ajoutée.')
            : flash('Cette échéance existe déjà.', 'error');
    }
    redirect('/baux/' . (int) $params['id'] . '#loyers');
});

/* =========================================================================
 * LOYERS / QUITTANCES
 * ========================================================================= */

App::get('/loyers', function () {
    Auth::requireLogin();
    $year = (int) ($_GET['year'] ?? date('Y'));
    view('payments/index', [
        'payments' => Payment::overview($year),
        'year'     => $year,
        'stats'    => Payment::yearStats($year),
    ]);
});

// Générer automatiquement toutes les échéances dues
App::post('/loyers/generer', function () {
    Auth::requireLogin();
    csrf_check();
    $n = Payment::generateDue();
    flash($n > 0 ? "$n échéance(s) générée(s)." : 'Aucune nouvelle échéance à générer.');
    redirect(back_path('/loyers'));
});

App::post('/loyers/{id}/paye', function ($params) {
    Auth::requireLogin();
    csrf_check();
    Payment::markPaid((int) $params['id'], post('paid_date') ?: null, post('payment_method') ?: null);
    flash('Loyer marqué comme payé.');
    redirect(back_path('/loyers'));
});

App::post('/loyers/{id}/annuler', function ($params) {
    Auth::requireLogin();
    csrf_check();
    Payment::markPending((int) $params['id']);
    flash('Paiement annulé.');
    redirect(back_path('/loyers'));
});

// Modifier le montant d'une échéance (prorata de fin/début de bail, ajustement)
App::get('/loyers/{id}/modifier', function ($params) {
    Auth::requireLogin();
    $payment = Payment::find((int) $params['id']);
    if (!$payment) redirect('/loyers');
    $lease = Lease::find((int) $payment['lease_id']);
    view('payments/edit', [
        'payment' => $payment,
        'lease'   => $lease,
        'prorata' => Payment::prorata($lease, (int) $payment['period_year'], (int) $payment['period_month']),
    ]);
});

App::post('/loyers/{id}/modifier', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    $payment = Payment::find($id);
    if (!$payment) redirect('/loyers');
    Payment::updateAmounts($id, num(post('amount_rent')), num(post('amount_charges')), post('notes'));
    flash('Échéance mise à jour.');
    redirect('/baux/' . (int) $payment['lease_id'] . '#loyers');
});

App::post('/loyers/{id}/delete', function ($params) {
    Auth::requireLogin();
    csrf_check();
    Payment::delete((int) $params['id']);
    flash('Échéance supprimée.');
    redirect('/loyers');
});

// Quittance imprimable (page HTML avec bouton d'impression)
App::get('/quittance/{id}', function ($params) {
    Auth::requireLogin();
    $payment = Payment::find((int) $params['id']);
    if (!$payment) redirect('/loyers');
    $lease = Lease::find((int) $payment['lease_id']);
    view('documents/quittance', [
        'payment'  => $payment,
        'lease'    => $lease,
        'settings' => Setting::all(),
    ], 'layout_print');
});

// Quittance en PDF (téléchargement 1 clic via Dompdf)
App::get('/quittance/{id}/pdf', function ($params) {
    Auth::requireLogin();
    $id = (int) $params['id'];
    $payment = Payment::find($id);
    if (!$payment) redirect('/loyers');
    if (!Pdf::available()) {
        flash('Librairie PDF indisponible sur le serveur.', 'error');
        redirect('/quittance/' . $id);
    }
    $lease = Lease::find((int) $payment['lease_id']);
    $filename = 'quittance-' . ($payment['receipt_number'] ?: $id) . '.pdf';
    Pdf::streamDocument('documents/quittance', [
        'payment'  => $payment,
        'lease'    => $lease,
        'settings' => Setting::all(),
        'forPdf'   => true,
    ], $filename);
});

/* =========================================================================
 * CONTRAT DE BAIL (imprimable)
 * ========================================================================= */

App::get('/contrat/{id}', function ($params) {
    Auth::requireLogin();
    $lease = Lease::find((int) $params['id']);
    if (!$lease) redirect('/baux');
    $settings = Setting::all();
    // Bail meublé (LMNP) : modèle dédié + garde-fou anti-génération partielle.
    if ($lease['lease_type'] === 'meuble') {
        $issues = Lease::contractIssues($lease, $settings);
        if ($issues['blocking']) {
            flash('Bail incomplet — corrigez avant génération : ' . implode(' · ', $issues['blocking']), 'error');
            redirect('/baux/' . (int) $params['id']);
        }
    }
    $template = $lease['lease_type'] === 'meuble' ? 'documents/contrat_meuble' : 'documents/contrat';
    view($template, ['lease' => $lease, 'settings' => $settings], 'layout_print');
});

// Contrat de bail en PDF (téléchargement 1 clic via Dompdf)
App::get('/contrat/{id}/pdf', function ($params) {
    Auth::requireLogin();
    $id = (int) $params['id'];
    $lease = Lease::find($id);
    if (!$lease) redirect('/baux');
    if (!Pdf::available()) {
        flash('Librairie PDF indisponible sur le serveur.', 'error');
        redirect('/contrat/' . $id);
    }
    $meuble = $lease['lease_type'] === 'meuble';
    $settings = Setting::all();
    // Garde-fou : pas de PDF de bail meublé avec des champs obligatoires vides.
    if ($meuble) {
        $issues = Lease::contractIssues($lease, $settings);
        if ($issues['blocking']) {
            flash('Bail incomplet — corrigez avant génération : ' . implode(' · ', $issues['blocking']), 'error');
            redirect('/baux/' . $id);
        }
    }
    $template = $meuble ? 'documents/contrat_meuble' : 'documents/contrat';
    $filename = ($meuble ? 'bail-meuble-' : 'bail-') . $id . '.pdf';
    Pdf::streamDocument($template, [
        'lease'    => $lease,
        'settings' => $settings,
    ], $filename);
});

/* =========================================================================
 * ACTE DE CAUTIONNEMENT SOLIDAIRE (garant)
 * ========================================================================= */

// Prépare les données d'un acte pour le garant n° {1|2} sans modifier le
// gabarit de l'acte : on recopie le garant sélectionné dans les clés guarantor_*.
$cautionLease = function (array $lease, int $g): ?array {
    $guarants = Lease::guarantors($lease);
    $idx = $g === 2 ? 1 : 0;
    if (!isset($guarants[$idx])) return null;
    foreach ($guarants[$idx] as $k => $v) {
        $lease['guarantor_' . $k] = $v;
    }
    return $lease;
};

// Acte de cautionnement imprimable (page HTML avec bouton d'impression)
App::get('/caution/{id}', function ($params) use ($cautionLease) {
    Auth::requireLogin();
    $lease = Lease::find((int) $params['id']);
    if (!$lease) redirect('/baux');
    $g = (int) ($_GET['g'] ?? 1);
    $data = $cautionLease($lease, $g);
    if (!$data) {
        flash('Renseignez d\'abord un garant sur ce bail.', 'error');
        redirect('/baux/' . (int) $params['id']);
    }
    view('documents/cautionnement', [
        'lease'    => $data,
        'settings' => Setting::all(),
    ], 'layout_print');
});

// Acte de cautionnement en PDF (téléchargement 1 clic via Dompdf)
App::get('/caution/{id}/pdf', function ($params) use ($cautionLease) {
    Auth::requireLogin();
    $id = (int) $params['id'];
    $lease = Lease::find($id);
    if (!$lease) redirect('/baux');
    $g = (int) ($_GET['g'] ?? 1);
    $data = $cautionLease($lease, $g);
    if (!$data) {
        flash('Renseignez d\'abord un garant sur ce bail.', 'error');
        redirect('/baux/' . $id);
    }
    if (!Pdf::available()) {
        flash('Librairie PDF indisponible sur le serveur.', 'error');
        redirect('/caution/' . $id);
    }
    Pdf::streamDocument('documents/cautionnement', [
        'lease'    => $data,
        'settings' => Setting::all(),
    ], 'acte-cautionnement-' . $id . ($g === 2 ? '-2' : '') . '.pdf');
});

/* =========================================================================
 * PARAMÈTRES (bailleur + mot de passe)
 * ========================================================================= */

App::get('/parametres', function () {
    Auth::requireLogin();
    view('settings', ['settings' => Setting::all(), 'user' => Auth::user()]);
});

App::post('/parametres', function () {
    Auth::requireLogin();
    csrf_check();
    Setting::saveMany([
        'landlord_name'    => post('landlord_name'),
        'landlord_address' => post('landlord_address'),
        'landlord_city'    => post('landlord_city'),
        'landlord_email'   => post('landlord_email'),
        'landlord_phone'   => post('landlord_phone'),
        'landlord_siret'   => post('landlord_siret'),
        'signature_city'   => post('signature_city'),
        'irl_quarter'      => post('irl_quarter'),
        'irl_year'         => post('irl_year'),
    ]);
    flash('Paramètres enregistrés.');
    redirect('/parametres');
});

// Envoi de la quittance (PDF en pièce jointe) par email au locataire
App::post('/quittance/{id}/email', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    $payment = Payment::find($id);
    if (!$payment) redirect('/loyers');
    if ($payment['status'] !== 'paid') {
        flash("Marquez d'abord ce loyer comme payé avant d'envoyer la quittance.", 'error');
        redirect('/quittance/' . $id);
    }
    if (!Pdf::available()) {
        flash('Librairie PDF indisponible sur le serveur.', 'error');
        redirect('/quittance/' . $id);
    }
    $lease = Lease::find((int) $payment['lease_id']);
    $settings = Setting::all();
    $to = trim((string) post('to'));
    $pdf = Pdf::renderDocument('documents/quittance', [
        'payment'  => $payment,
        'lease'    => $lease,
        'settings' => $settings,
        'forPdf'   => true,
    ]);
    try {
        $copy = post('copy') ? QuittanceMail::copyAddress($settings) : null;
        Mailer::send($to, (string) post('subject'), (string) post('message'), [[
            'name' => QuittanceMail::attachmentName($payment),
            'type' => 'application/pdf',
            'data' => $pdf,
        ]], null, $copy);
        Database::update('rent_payments', ['emailed_at' => date('Y-m-d H:i:s'), 'emailed_to' => $to], 'id = :id', ['id' => $id]);
        flash("Quittance envoyée à $to." . ($copy ? " Une copie vous a été envoyée ($copy)." : ''));
    } catch (Throwable $e) {
        flash("Échec de l'envoi : " . $e->getMessage(), 'error');
    }
    redirect('/quittance/' . $id);
});

// Réglages d'envoi des emails (stockés en base : non écrasés par les déploiements)
App::post('/parametres/email', function () {
    Auth::requireLogin();
    csrf_check();
    $secure = post('smtp_secure');
    Setting::saveMany([
        'smtp_host'      => trim((string) post('smtp_host')),
        'smtp_port'      => trim((string) post('smtp_port')),
        'smtp_secure'    => in_array($secure, ['ssl', 'tls', 'none'], true) ? $secure : 'ssl',
        'smtp_user'      => trim((string) post('smtp_user')),
        'mail_from'      => trim((string) post('mail_from')),
    ]);
    // Mot de passe : champ vide = on garde l'actuel.
    if ((string) post('smtp_pass') !== '') {
        $pass = trim((string) post('smtp_pass'));
        // Mot de passe d'application Google : affiché « abcd efgh ijkl mnop », à saisir sans espaces.
        if (stripos((string) post('smtp_host'), 'gmail.com') !== false) {
            $pass = str_replace(' ', '', $pass);
        }
        Setting::set('smtp_pass', $pass);
    }
    if (post('action') === 'test') {
        $s = Setting::all();
        $to = trim((string) ($s['landlord_email'] ?? '')) ?: trim((string) ($s['mail_from'] ?? ''));
        try {
            Mailer::send($to, 'Email de test — envoi des quittances', "Bonjour,\n\nCet email confirme que l'envoi des quittances fonctionne.\n");
            flash("Réglages enregistrés. Email de test envoyé à $to.");
        } catch (Throwable $e) {
            flash("Réglages enregistrés, mais le test a échoué : " . $e->getMessage(), 'error');
        }
    } else {
        flash("Réglages d'envoi enregistrés.");
    }
    redirect('/parametres#emails');
});

// Modèle de l'email de quittance (objet, message, copie)
App::post('/parametres/modele-email', function () {
    Auth::requireLogin();
    csrf_check();
    if (post('action') === 'reset') {
        Setting::saveMany(['mail_quittance_subject' => null, 'mail_quittance_body' => null]);
        flash('Modèle d\'email remis par défaut.');
        redirect('/parametres#modele-email');
    }
    Setting::saveMany([
        'mail_from_name'         => trim((string) post('mail_from_name')),
        'mail_quittance_subject' => trim((string) post('mail_quittance_subject')),
        'mail_quittance_body'    => str_replace("\r\n", "\n", trim((string) post('mail_quittance_body'))),
        'mail_quittance_copy'    => post('mail_quittance_copy') ? '1' : '0',
    ]);
    flash('Modèle d\'email enregistré.');
    redirect('/parametres#modele-email');
});

// Signature manuscrite du bailleur (dessinée à la souris), ajoutée automatiquement aux quittances
App::post('/signature', function () {
    Auth::requireLogin();
    csrf_check();
    $back = (string) post('back', '/parametres');
    if (!preg_match('#^/[A-Za-z0-9/_-]*$#', $back)) $back = '/parametres';

    if (post('action') === 'delete') {
        Setting::set('landlord_signature', null);
        flash('Signature supprimée.');
        redirect($back);
    }

    $data = (string) post('signature');
    $prefix = 'data:image/png;base64,';
    $raw = str_starts_with($data, $prefix) ? base64_decode(substr($data, strlen($prefix)), true) : false;
    if ($raw === false || substr($raw, 0, 8) !== "\x89PNG\r\n\x1a\n") {
        flash('Signature invalide, veuillez la redessiner.', 'error');
    } elseif (strlen($data) > 60000) {
        flash('Signature trop volumineuse, veuillez la redessiner plus simplement.', 'error');
    } else {
        Setting::set('landlord_signature', $data);
        flash('Signature enregistrée : elle sera ajoutée automatiquement sur les quittances.');
    }
    redirect($back);
});

App::post('/parametres/motdepasse', function () {
    Auth::requireLogin();
    csrf_check();
    if (Demo::isVisitor()) {
        flash('Mode démo : le mot de passe ne peut pas être modifié.', 'error');
        redirect('/parametres#motdepasse');
    }
    $current = (string) post('current_password');
    $new     = (string) post('new_password');
    $user = Database::one('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']]);
    if (!$user || !password_verify($current, $user['password_hash'])) {
        flash('Mot de passe actuel incorrect.', 'error');
    } elseif (strlen($new) < 6) {
        flash('Le nouveau mot de passe doit faire au moins 6 caractères.', 'error');
    } else {
        Database::update('users', ['password_hash' => password_hash($new, PASSWORD_DEFAULT)], 'id = :id', ['id' => $user['id']]);
        flash('Mot de passe modifié.');
    }
    redirect('/parametres#motdepasse');
});

/* =========================================================================
 * DOCUMENTS LÉGAUX DU LOGEMENT
 * ========================================================================= */

/** Envoie un fichier binaire au navigateur (affichage ou téléchargement). */
$sendFile = function (string $data, string $mime, string $name, bool $inline = false): void {
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . strlen($data));
    header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . str_replace('"', '', $name) . '"');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');
    echo $data;
    exit;
};

App::post('/biens/{id}/documents', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    if (!Property::find($id)) redirect('/biens');
    if (Demo::enabled()) {
        flash('Mode démo : le dépôt de fichiers est désactivé.', 'error');
        redirect('/biens/' . $id . '#documents');
    }
    try {
        PropertyDocument::store($id, (string) post('doc_type'), post('title'), post('doc_date'), $_FILES['file'] ?? []);
        flash('Document ajouté.');
    } catch (Throwable $e) {
        flash('Document non ajouté : ' . $e->getMessage(), 'error');
    }
    redirect('/biens/' . $id . '#documents');
});

App::get('/biens/{id}/documents/{doc}', function ($params) use ($sendFile) {
    Auth::requireLogin();
    $doc = PropertyDocument::find((int) $params['doc']);
    if (!$doc || (int) $doc['property_id'] !== (int) $params['id']) redirect('/biens/' . (int) $params['id']);
    $sendFile($doc['content'], $doc['mime'], $doc['filename'], true);
});

App::post('/biens/{id}/documents/{doc}/delete', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $doc = PropertyDocument::find((int) $params['doc']);
    if ($doc && (int) $doc['property_id'] === (int) $params['id']) {
        PropertyDocument::delete((int) $doc['id']);
        flash('Document supprimé.');
    }
    redirect('/biens/' . (int) $params['id'] . '#documents');
});

/* =========================================================================
 * LIASSE LOCATAIRE (bail + annexes + documents légaux)
 * ========================================================================= */

App::get('/baux/{id}/liasse', function ($params) use ($sendFile) {
    Auth::requireLogin();
    $lease = Lease::find((int) $params['id']);
    if (!$lease) redirect('/baux');
    if (!Pdf::available() || !class_exists('ZipArchive')) {
        flash('Génération impossible : extension PDF ou ZIP absente du serveur.', 'error');
        redirect('/baux/' . (int) $lease['id']);
    }
    $files = Liasse::files($lease, Setting::all());
    $sendFile(Liasse::zip($files), 'application/zip', Liasse::zipName($lease));
});

App::post('/baux/{id}/liasse/email', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $lease = Lease::find((int) $params['id']);
    if (!$lease) redirect('/baux');
    $settings = Setting::all();
    $to = trim((string) post('to'));
    try {
        $files = Liasse::files($lease, $settings);
        $total = array_sum(array_map(fn($f) => strlen($f['data']), $files));
        if ($total > 18 * 1024 * 1024) {
            throw new RuntimeException('documents trop volumineux pour un email (' . round($total / 1048576, 1) . ' Mo) : téléchargez le ZIP et transmettez-le autrement.');
        }
        $list = implode("\n", array_map(fn($f) => '- ' . $f['label'], $files));
        $body = trim((string) post('message')) . "\n\nDocuments joints :\n" . $list . "\n";
        Mailer::send($to, (string) post('subject'), $body, $files, null,
            post('copy') ? QuittanceMail::copyAddress($settings) : null);
        flash("Dossier envoyé à $to (" . count($files) . ' documents).');
    } catch (Throwable $e) {
        flash("Échec de l'envoi : " . $e->getMessage(), 'error');
    }
    redirect('/baux/' . (int) $lease['id'] . '#liasse');
});

/* =========================================================================
 * SIGNATURE ÉLECTRONIQUE DU BAIL
 * ========================================================================= */

// Page de signature (bailleur, ou locataire présent sur cet appareil)
App::get('/baux/{id}/signer/{role}', function ($params) {
    Auth::requireLogin();
    $lease = Lease::find((int) $params['id']);
    $role = (string) $params['role'];
    if (!$lease || !isset(LeaseSignature::ROLES[$role])) redirect('/baux');
    $settings = Setting::all();
    view('leases/sign', [
        'lease'       => $lease,
        'role'        => $role,
        'settings'    => $settings,
        'contractUrl' => url('/contrat/' . (int) $lease['id']),
        'action'      => url('/baux/' . (int) $lease['id'] . '/signer/' . $role),
        'defaultName' => $role === 'bailleur' ? ($settings['landlord_name'] ?? '') : trim($lease['first_name'] . ' ' . $lease['last_name']),
        'savedSignature' => $role === 'bailleur' ? ($settings['landlord_signature'] ?? null) : null,
        'public'      => false,
    ]);
});

App::post('/baux/{id}/signer/{role}', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $lease = Lease::find((int) $params['id']);
    $role = (string) $params['role'];
    if (!$lease || !isset(LeaseSignature::ROLES[$role])) redirect('/baux');
    if ($lease['lease_type'] === 'meuble' && ($issues = Lease::contractIssues($lease, Setting::all())['blocking'])) {
        flash('Bail incomplet — corrigez avant signature : ' . implode(' · ', $issues), 'error');
        redirect('/baux/' . (int) $lease['id']);
    }
    try {
        if (!post('approve')) throw new RuntimeException('Cochez « Lu et approuvé » pour signer.');
        $image = post('use_saved') && $role === 'bailleur' ? (string) Setting::get('landlord_signature') : (string) post('signature');
        $done = LeaseSignature::sign($lease, $role, (string) post('signer_name'), $image);
        flash($done ? 'Bail signé par les deux parties : le PDF signé est archivé.' : LeaseSignature::ROLES[$role] . ' a signé le bail.');
    } catch (Throwable $e) {
        flash('Signature non enregistrée : ' . $e->getMessage(), 'error');
        redirect('/baux/' . (int) $lease['id'] . '/signer/' . $role);
    }
    redirect('/baux/' . (int) $lease['id'] . '#signature');
});

// Lien de signature à distance pour le locataire (créé et, si demandé, envoyé par email)
App::post('/baux/{id}/lien-signature', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $lease = Lease::find((int) $params['id']);
    if (!$lease) redirect('/baux');
    $settings = Setting::all();
    if ($lease['lease_type'] === 'meuble' && ($issues = Lease::contractIssues($lease, $settings)['blocking'])) {
        flash('Bail incomplet — corrigez avant de l\'envoyer à la signature : ' . implode(' · ', $issues), 'error');
        redirect('/baux/' . (int) $lease['id']);
    }
    $link = LeaseSignature::absoluteUrl('/signature/' . LeaseSignature::newToken((int) $lease['id']));
    if (post('send')) {
        $to = trim((string) post('to'));
        $name = trim((string) ($settings['mail_from_name'] ?? '')) ?: ($settings['landlord_name'] ?? '');
        try {
            Mailer::send($to, 'Votre bail à signer', "Bonjour " . $lease['first_name'] . ",\n\n"
                . "Votre contrat de location est prêt. Vous pouvez le lire et le signer en ligne à cette adresse :\n\n$link\n\n"
                . "Ce lien est personnel et valable " . LeaseSignature::TOKEN_DAYS . " jours.\n\nCordialement,\n$name", [], null,
                post('copy') ? QuittanceMail::copyAddress($settings) : null);
            flash("Lien de signature envoyé à $to.");
        } catch (Throwable $e) {
            flash("Lien créé, mais l'email n'est pas parti : " . $e->getMessage() . ' — copiez le lien ci-dessous pour l\'envoyer autrement.', 'error');
        }
    } else {
        flash('Lien de signature créé : copiez-le pour l\'envoyer au locataire (SMS, messagerie…).');
    }
    $_SESSION['sign_link_' . (int) $lease['id']] = $link;
    redirect('/baux/' . (int) $lease['id'] . '#signature');
});

App::post('/baux/{id}/signatures/reset', function ($params) {
    Auth::requireLogin();
    csrf_check();
    LeaseSignature::reset((int) $params['id']);
    flash('Signatures annulées : le bail peut être signé à nouveau (le PDF signé précédent reste archivé).');
    redirect('/baux/' . (int) $params['id'] . '#signature');
});

// Le contrat a changé de forme, pas de fond : le bailleur rattache les signatures existantes à la version actuelle.
App::post('/baux/{id}/signatures/revalider', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $n = LeaseSignature::revalidate((int) $params['id']);
    flash($n ? 'Signatures revalidées : le bail est signé, rien n\'est redemandé au locataire (l\'empreinte d\'origine est conservée).' : 'Les signatures étaient déjà valables.');
    redirect('/baux/' . (int) $params['id'] . '#signature');
});

// Bail signé hors de l'application (papier…) : déclaré par le bailleur, avec le scan éventuel.
App::post('/baux/{id}/signe-hors-ligne', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    if (!Lease::find($id)) redirect('/baux');
    $date = (string) post('signed_offline_date');
    if (post('remove')) {
        LeaseSignature::markOffline($id, null);
        flash('Déclaration de signature retirée.');
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        flash('Indiquez la date de signature.', 'error');
    } else {
        try {
            LeaseSignature::markOffline($id, $date, Demo::enabled() ? [] : ($_FILES['signed_pdf'] ?? []));
            flash('Bail déclaré signé le ' . fdate($date) . '. Il apparaît comme signé, y compris dans l\'espace du locataire.');
        } catch (RuntimeException $e) {
            flash('Bail déclaré signé, mais le fichier n\'a pas été enregistré : ' . $e->getMessage(), 'error');
        }
    }
    redirect('/baux/' . $id . '#signature');
});

App::get('/baux/{id}/bail-signe', function ($params) use ($sendFile) {
    Auth::requireLogin();
    $pdf = LeaseSignature::signedPdf((int) $params['id']);
    if (!$pdf) redirect('/baux/' . (int) $params['id']);
    $sendFile($pdf['pdf'], 'application/pdf', 'bail-signe-' . (int) $params['id'] . '.pdf', true);
});

/* --- Pages publiques du locataire (accès par lien personnel, sans compte) --- */

$publicLease = function (string $token): array {
    $lease = LeaseSignature::leaseForToken($token);
    if (!$lease) {
        http_response_code(404);
        exit('Ce lien de signature n\'est plus valable. Demandez un nouveau lien à votre bailleur.');
    }
    return $lease;
};

App::get('/signature/{token}', function ($params) use ($publicLease) {
    $lease = $publicLease((string) $params['token']);
    $settings = Setting::all();
    $base = '/signature/' . $params['token'];
    view('leases/sign', [
        'lease'       => $lease,
        'role'        => 'locataire',
        'settings'    => $settings,
        'contractUrl' => url($base . '/contrat'),
        'action'      => url($base),
        'pdfUrl'      => url($base . '/pdf'),
        'defaultName' => trim($lease['first_name'] . ' ' . $lease['last_name']),
        'savedSignature' => null,
        'public'      => true,
        'signatures'  => LeaseSignature::valid($lease, $settings),
    ], null);
});

App::get('/signature/{token}/contrat', function ($params) use ($publicLease) {
    $lease = $publicLease((string) $params['token']);
    $html = render_template(LeaseSignature::template($lease), ['lease' => $lease, 'settings' => Setting::all()]);
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<link rel="stylesheet" href="' . asset('/assets/print.css') . '"></head><body class="print-body"><div class="sheet">' . $html . '</div></body></html>';
});

App::get('/signature/{token}/pdf', function ($params) use ($publicLease, $sendFile) {
    $lease = $publicLease((string) $params['token']);
    $settings = Setting::all();
    $signed = LeaseSignature::isSigned($lease, $settings) ? LeaseSignature::signedPdf((int) $lease['id']) : null;
    $data = $signed ? $signed['pdf'] : Pdf::renderDocument(LeaseSignature::template($lease), ['lease' => $lease, 'settings' => $settings]);
    $sendFile($data, 'application/pdf', ($signed ? 'bail-signe' : 'bail') . '.pdf', true);
});

App::post('/signature/{token}', function ($params) use ($publicLease) {
    csrf_check();
    $lease = $publicLease((string) $params['token']);
    try {
        if (!post('approve')) throw new RuntimeException('Cochez « Lu et approuvé » pour signer.');
        $done = LeaseSignature::sign($lease, 'locataire', (string) post('signer_name'), (string) post('signature'));
        flash($done ? 'Merci, le bail est signé par les deux parties. Vous pouvez télécharger le contrat signé.'
                    : 'Merci, votre signature est enregistrée. Le bail sera complet après la signature du bailleur.');
    } catch (Throwable $e) {
        flash('Signature non enregistrée : ' . $e->getMessage(), 'error');
    }
    redirect('/signature/' . $params['token']);
});

/* =========================================================================
 * CHARGES ET IMPÔTS RÉELS — BILAN ANNUEL
 * ========================================================================= */

App::post('/biens/{id}/couts', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    if (!Property::find($id)) redirect('/biens');
    $data = PropertyCost::fromRequest($id);
    if ($data['amount'] == 0.0) {
        flash('Indiquez un montant.', 'error');
    } else {
        PropertyCost::create($data);
        flash(PropertyCost::label($data) . ' enregistré(e) pour ' . $data['year'] . '.');
    }
    redirect('/biens/' . $id . '?annee=' . $data['year'] . '#charges');
});

App::post('/biens/{id}/couts/{cost}/delete', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $c = PropertyCost::find((int) $params['cost']);
    if ($c && (int) $c['property_id'] === (int) $params['id']) {
        PropertyCost::delete((int) $c['id']);
        flash('Ligne supprimée.');
    }
    redirect('/biens/' . (int) $params['id'] . '?annee=' . (int) ($c['year'] ?? date('Y')) . '#charges');
});

/** Date d'arrêté du bilan : ?au=AAAA-MM-JJ, sinon ?year=AAAA (aujourd'hui pour l'année en cours, 31/12 sinon). */
$bilanDate = function (): array {
    $au = (string) ($_GET['au'] ?? '');
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $au) && strtotime($au)) return [(int) substr($au, 0, 4), $au];
    $year = (int) ($_GET['year'] ?? date('Y'));
    return [$year, Bilan::defaultAsOf($year)];
};

App::get('/bilan', function () use ($bilanDate) {
    Auth::requireLogin();
    [$year, $asOf] = $bilanDate();
    view('bilan/index', ['year' => $year, 'asOf' => $asOf] + Bilan::all($year, $asOf));
});

App::get('/bilan/{id}', function ($params) use ($bilanDate) {
    Auth::requireLogin();
    $property = Property::find((int) $params['id']);
    if (!$property) redirect('/bilan');
    [$year, $asOf] = $bilanDate();
    view('bilan/show', [
        'property' => $property,
        'year'     => $year,
        'asOf'     => $asOf,
        'b'        => Bilan::compute($property, $year, $asOf),
        'costs'    => PropertyCost::forProperty((int) $property['id'], $year),
    ]);
});

/* =========================================================================
 * PROJECTION DE RENTABILITÉ
 * ========================================================================= */

App::get('/projection', function () {
    Auth::requireLogin();
    $h = Projection::params($_GET);
    $all = Projection::all($h);
    view('projection/show', ['property' => null, 'h' => $h, 'rows' => $all['rows'], 'per' => $all['per'], 'r' => null]);
});

App::get('/projection/{id}', function ($params) {
    Auth::requireLogin();
    $property = Property::find((int) $params['id']);
    if (!$property) redirect('/projection');
    $h = Projection::params($_GET);
    $r = Projection::compute($property, $h);
    view('projection/show', ['property' => $property, 'h' => $h, 'rows' => $r['rows'], 'per' => null, 'r' => $r]);
});

/* =========================================================================
 * ESPACE LOCATAIRE (connexion par code envoyé par email)
 * ========================================================================= */

/**
 * Accès à l'espace : locataire connecté, ou administrateur en aperçu (?apercu=ID locataire).
 * Renvoie [ids des fiches locataire, aperçu admin ?] ou redirige vers la connexion.
 */
$portalAccess = function (): array {
    $preview = (int) ($_GET['apercu'] ?? 0);
    if ($preview && Auth::check()) {
        $t = Tenant::find($preview);
        if (!$t) redirect('/locataires');
        $ids = $t['email'] ? array_map('intval', array_column(TenantPortal::tenantsByEmail($t['email']), 'id')) : [];
        return [$ids ?: [$preview], $preview];
    }
    $ids = TenantPortal::sessionTenantIds();
    if (!$ids) redirect('/locataire');
    return [$ids, 0];
};
/** Lien interne à l'espace, en conservant l'aperçu administrateur. */
$portalUrl = fn(string $path, int $preview): string => url($path) . ($preview ? '?apercu=' . $preview : '');

App::get('/locataire', function () {
    if (TenantPortal::sessionTenantIds()) redirect('/locataire/espace');
    view('portal/login', ['step' => 'email', 'email' => $_SESSION['portal_email'] ?? ''], 'portal/layout');
});

App::post('/locataire', function () {
    csrf_check();
    $email = trim((string) post('email'));
    $_SESSION['portal_email'] = $email;
    try {
        TenantPortal::sendCode($email);
        flash('Si cette adresse correspond à un locataire, un code de connexion vient de lui être envoyé par email.');
        redirect('/locataire/code');
    } catch (Throwable $e) {
        flash($e->getMessage(), 'error');
        redirect('/locataire');
    }
});

App::get('/locataire/code', function () {
    if (empty($_SESSION['portal_email'])) redirect('/locataire');
    view('portal/login', ['step' => 'code', 'email' => $_SESSION['portal_email']], 'portal/layout');
});

App::post('/locataire/code', function () {
    csrf_check();
    $email = (string) ($_SESSION['portal_email'] ?? '');
    try {
        $ids = TenantPortal::verify($email, (string) post('code'));
        session_regenerate_id(true);
        $_SESSION['tenant_ids'] = $ids;
        unset($_SESSION['portal_email']);
        redirect('/locataire/espace');
    } catch (Throwable $e) {
        flash($e->getMessage(), 'error');
        redirect('/locataire/code');
    }
});

App::get('/locataire/deconnexion', function () {
    unset($_SESSION['tenant_ids']);
    flash('Vous êtes déconnecté.');
    redirect('/locataire');
});

App::get('/locataire/espace', function () use ($portalAccess, $portalUrl) {
    [$ids, $preview] = $portalAccess();
    $tenants = array_values(array_filter(array_map(fn($id) => Tenant::find($id), $ids)));
    view('portal/home', [
        'tenants'  => $tenants,
        'leases'   => TenantPortal::leases($ids),
        'settings' => Setting::all(),
        'preview'  => $preview,
        'link'     => fn(string $p) => $portalUrl($p, $preview),
    ], 'portal/layout');
});

App::get('/locataire/quittance/{id}', function ($params) use ($portalAccess) {
    [$ids] = $portalAccess();
    $payment = Payment::find((int) $params['id']);
    $lease = $payment ? TenantPortal::ownsLease($ids, (int) $payment['lease_id']) : null;
    if (!$lease || $payment['status'] !== 'paid') { http_response_code(404); exit('Quittance introuvable.'); }
    Pdf::streamDocument('documents/quittance', ['payment' => $payment, 'lease' => $lease, 'settings' => Setting::all(), 'forPdf' => true],
        QuittanceMail::attachmentName($payment), false);
});

App::get('/locataire/bail/{id}', function ($params) use ($portalAccess, $sendFile) {
    [$ids] = $portalAccess();
    $lease = TenantPortal::ownsLease($ids, (int) $params['id']);
    if (!$lease) { http_response_code(404); exit('Bail introuvable.'); }
    $settings = Setting::all();
    $signed = LeaseSignature::isSigned($lease, $settings) ? LeaseSignature::signedPdf((int) $lease['id']) : null;
    $data = $signed ? $signed['pdf'] : Pdf::renderDocument(LeaseSignature::template($lease), ['lease' => $lease, 'settings' => $settings]);
    $sendFile($data, 'application/pdf', ($signed ? 'Bail-signe' : 'Bail') . '.pdf', true);
});

App::get('/locataire/document/{id}', function ($params) use ($portalAccess, $sendFile) {
    [$ids] = $portalAccess();
    $doc = PropertyDocument::find((int) $params['id']);
    $propertyIds = array_map(fn($l) => (int) $l['property_id'], TenantPortal::leases($ids));
    if (!$doc || !in_array((int) $doc['property_id'], $propertyIds, true)) { http_response_code(404); exit('Document introuvable.'); }
    $sendFile($doc['content'], $doc['mime'], $doc['filename'], true);
});

// Administrateur : voir l'espace d'un locataire tel qu'il le voit, sans code
App::get('/locataires/{id}/espace', function ($params) {
    Auth::requireLogin();
    redirect('/locataire/espace?apercu=' . (int) $params['id']);
});

// Administrateur : envoyer au locataire le lien de son espace
App::post('/locataires/{id}/invitation', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $t = Tenant::find((int) $params['id']);
    if (!$t || !filter_var((string) $t['email'], FILTER_VALIDATE_EMAIL)) {
        flash('Renseignez d\'abord l\'email du locataire.', 'error');
        redirect('/locataires');
    }
    $s = Setting::all();
    $name = trim((string) ($s['mail_from_name'] ?? '')) ?: (string) ($s['landlord_name'] ?? '');
    try {
        Mailer::send($t['email'], 'Votre espace locataire', "Bonjour " . $t['first_name'] . ",\n\n"
            . "Vous pouvez désormais retrouver en ligne votre bail, vos quittances de loyer, l'état de vos paiements et les documents du logement :\n\n"
            . LeaseSignature::absoluteUrl('/locataire') . "\n\n"
            . "Pour vous connecter, saisissez votre adresse email (" . $t['email'] . ") : vous recevrez un code de connexion par email. Aucun mot de passe n'est nécessaire.\n\n"
            . "Cordialement,\n$name");
        flash('Invitation envoyée à ' . $t['email'] . '.');
    } catch (Throwable $e) {
        flash("Échec de l'envoi : " . $e->getMessage(), 'error');
    }
    redirect('/locataires');
});

// Fin de bail : enregistrer (motif, congé, date de fin) ou annuler
App::post('/baux/{id}/fin', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    $lease = Lease::find($id);
    if (!$lease) redirect('/baux');
    if (post('action') === 'cancel') {
        Lease::cancelTermination($id);
        flash('Fin de bail annulée : le bail est de nouveau en cours.');
        redirect('/baux/' . $id . '#sortie');
    }
    $isDate = fn($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v);
    $date = (string) post('termination_date');
    $notice = (string) post('notice_date');
    if (!$isDate($date)) {
        flash('Indiquez la date de fin du bail.', 'error');
        redirect('/baux/' . $id . '#sortie');
    }
    if ($date < substr((string) $lease['start_date'], 0, 10)) {
        flash('La date de fin ne peut pas précéder le début du bail.', 'error');
        redirect('/baux/' . $id . '#sortie');
    }
    $r = Lease::terminate($id, $date, (string) post('termination_reason'), $isDate($notice) ? $notice : null, post('termination_notes'));
    $msg = 'Fin du bail enregistrée au ' . fdate($date) . '.';
    if ($r['removed']) $msg .= ' ' . $r['removed'] . ' échéance(s) non payée(s) après cette date supprimée(s) ; le dernier mois est calculé au prorata.';
    if ($r['paidAfter']) $msg .= ' Attention : ' . $r['paidAfter'] . ' échéance(s) déjà payée(s) après la date de fin — à rembourser au locataire.';
    flash($msg, $r['paidAfter'] ? 'error' : 'success');
    redirect('/baux/' . $id . '#sortie');
});

// État des lieux d'entrée fait hors application : simple déclaration (case du suivi de conformité)
App::post('/baux/{id}/edl-hors-ligne', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    if (!Lease::find($id)) redirect('/baux');
    Database::query("DELETE FROM lease_checklist WHERE lease_id = ? AND item_key = 'etat_lieux_entree'", [$id]);
    if (!post('remove')) {
        Database::query("INSERT INTO lease_checklist (lease_id, item_key) VALUES (?, 'etat_lieux_entree')", [$id]);
        flash('État des lieux d\'entrée déclaré fait hors application.');
    } else {
        flash('Déclaration retirée.');
    }
    redirect('/baux/' . $id . '#entree');
});

// Dépôt de garantie : marquer encaissé (coche aussi la checklist) ou annuler
App::post('/baux/{id}/depot', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    if (!Lease::find($id)) redirect('/baux');
    if (post('action') === 'cancel') {
        Database::update('leases', ['deposit_paid_date' => null], 'id = :id', ['id' => $id]);
        Database::query("DELETE FROM lease_checklist WHERE lease_id = ? AND item_key = 'depot_encaisse'", [$id]);
        flash('Encaissement du dépôt de garantie annulé.');
    } else {
        $date = (string) post('paid_date');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) $date = date('Y-m-d');
        Database::update('leases', ['deposit_paid_date' => $date], 'id = :id', ['id' => $id]);
        if (!in_array('depot_encaisse', Checklist::checkedKeys($id), true)) {
            Database::query("INSERT INTO lease_checklist (lease_id, item_key) VALUES (?, 'depot_encaisse')", [$id]);
        }
        flash('Dépôt de garantie marqué encaissé le ' . fdate($date) . ' (checklist mise à jour).');
    }
    redirect('/baux/' . $id . '#depot');
});

/* =========================================================================
 * ÉTATS DES LIEUX D'ENTRÉE ET DE SORTIE
 * ========================================================================= */

/** État des lieux + bail associé (administrateur), sinon retour à la liste des baux. */
$edlLoad = function (int $id): array {
    $insp = Inspection::find($id);
    $lease = $insp ? Lease::find((int) $insp['lease_id']) : null;
    if (!$insp || !$lease) {
        flash('État des lieux introuvable.', 'error');
        redirect('/baux');
    }
    return [$insp, $lease];
};

/** Email au locataire : un état des lieux l'attend dans son espace. */
$edlNotify = function (array $insp, array $lease): void {
    if (!filter_var((string) $lease['email'], FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException("le locataire n'a pas d'adresse email valide.");
    }
    $s = Setting::all();
    $name = trim((string) ($s['mail_from_name'] ?? '')) ?: (string) ($s['landlord_name'] ?? '');
    $sortie = $insp['kind'] === 'sortie';
    Mailer::send($lease['email'], ($sortie ? 'Votre état des lieux de sortie' : "Votre état des lieux d'entrée") . ' à consulter et signer',
        "Bonjour " . $lease['first_name'] . ",\n\n"
        . "L'" . mb_strtolower(Inspection::title($insp)) . " de votre logement est disponible dans votre espace locataire. "
        . "Vous pouvez le relire, " . ($sortie ? "indiquer votre nouvelle adresse et l'IBAN pour la restitution du dépôt de garantie, " : '')
        . "ajouter vos observations et le signer en ligne :\n\n" . LeaseSignature::absoluteUrl('/locataire') . "\n\n"
        . "Connectez-vous avec votre adresse email (" . $lease['email'] . ") : vous recevrez un code de connexion.\n\n"
        . "Cordialement,\n$name");
};

// Modèle d'état des lieux du logement (désignation, pièces, clés, inventaire)
App::post('/biens/{id}/modele-edl', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $id = (int) $params['id'];
    if (!Property::find($id)) redirect('/biens');
    Inspection::saveTemplate($id, $_POST);
    flash("Modèle d'état des lieux enregistré : il sera repris par les prochains états des lieux de ce logement.");
    redirect('/biens/' . $id . '#edl');
});

App::post('/baux/{id}/edl/{kind}', function ($params) {
    Auth::requireLogin();
    csrf_check();
    $lease = Lease::find((int) $params['id']);
    if (!$lease || !isset(Inspection::KINDS[$params['kind']])) redirect('/baux');
    try {
        $iid = Inspection::create($lease, (string) $params['kind']);
    } catch (Throwable $e) {
        flash("État des lieux non créé : " . $e->getMessage(), 'error');
        redirect('/baux/' . (int) $lease['id'] . '#edl');
    }
    redirect('/edl/' . $iid);
});

App::get('/edl/{id}', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    // N° de compteurs renseignés sur la fiche du bien après la création : proposés dans le formulaire.
    $prop = Property::find((int) $lease['property_id']) ?? [];
    $insp['data']['meters']['elec_number'] = $insp['data']['meters']['elec_number'] ?: (string) ($prop['enedis_pdl'] ?? '');
    $insp['data']['meters']['water_number'] = $insp['data']['meters']['water_number'] ?: (string) ($prop['water_meter'] ?? '');
    view('inspections/edit', ['insp' => $insp, 'lease' => $lease, 'settings' => Setting::all()]);
});

App::post('/edl/{id}', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    csrf_check();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    if (Inspection::isComplete($insp, $lease, Setting::all())) {
        flash('État des lieux signé : annulez les signatures pour le modifier.', 'error');
        redirect('/edl/' . (int) $insp['id']);
    }
    // Formulaire tronqué par PHP (max_input_vars) : on n'enregistre pas une saisie incomplète.
    $n = 0;
    array_walk_recursive($_POST, function () use (&$n) { $n++; });
    if ($n >= (int) ini_get('max_input_vars')) {
        flash('Formulaire trop long pour le serveur (limite max_input_vars = ' . ini_get('max_input_vars') . ') : rien n\'a été enregistré. '
            . 'Allégez le modèle du logement ou demandez à l\'hébergeur d\'augmenter cette limite.', 'error');
        redirect('/edl/' . (int) $insp['id']);
    }
    Inspection::saveAdmin($insp, $_POST);
    flash('État des lieux enregistré.');
    if (post('then') === 'document') redirect('/edl/' . (int) $insp['id'] . '/document');
    redirect('/edl/' . (int) $insp['id']);
});

App::get('/edl/{id}/document', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    view('documents/etat_des_lieux', Inspection::docData($insp, $lease, Setting::all()), 'layout_print');
});

App::get('/edl/{id}/document/pdf', function ($params) use ($edlLoad, $sendFile) {
    Auth::requireLogin();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    if (!Pdf::available()) {
        flash('Librairie PDF indisponible sur le serveur.', 'error');
        redirect('/edl/' . (int) $insp['id'] . '/document');
    }
    [$data, $name] = Inspection::pdf($insp, $lease, Setting::all());
    $sendFile($data, 'application/pdf', $name, true);
});

// Signature du bailleur, ou du locataire présent sur cet appareil (état des lieux sur place)
App::get('/edl/{id}/signer/{role}', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    $role = (string) $params['role'];
    if (!isset(Inspection::ROLES[$role])) redirect('/edl/' . (int) $insp['id']);
    view('inspections/sign', ['insp' => $insp, 'lease' => $lease, 'role' => $role, 'settings' => Setting::all()]);
});

App::post('/edl/{id}/signer/{role}', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    csrf_check();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    $role = (string) $params['role'];
    if (!isset(Inspection::ROLES[$role])) redirect('/edl/' . (int) $insp['id']);
    try {
        if (!post('approve')) throw new RuntimeException('Cochez « Lu et approuvé » pour signer.');
        if ($role === 'locataire') {
            Inspection::saveTenant($insp, ['tenant_observations' => post('tenant_observations'),
                'new_address' => $insp['data']['tenant']['new_address'], 'iban' => $insp['data']['tenant']['iban']]);
            $insp = Inspection::find((int) $insp['id']);
        }
        $image = post('use_saved') && $role === 'bailleur' ? (string) Setting::get('landlord_signature') : (string) post('signature');
        $done = Inspection::sign($insp, $lease, $role, (string) post('signer_name'), $image);
        flash($done ? 'État des lieux signé par les deux parties : le PDF signé est archivé.' : Inspection::ROLES[$role] . " a signé l'état des lieux.");
    } catch (Throwable $e) {
        flash('Signature non enregistrée : ' . $e->getMessage(), 'error');
        redirect('/edl/' . (int) $insp['id'] . '/signer/' . $role);
    }
    redirect('/edl/' . (int) $insp['id']);
});

// Mettre à jour un état des lieux non signé depuis le modèle du logement (ou charger le modèle complet d'exemple)
App::post('/edl/{id}/modele', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    csrf_check();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    try {
        $example = post('action') === 'example';
        if ($example) {
            Inspection::applyExampleTemplate(Property::find((int) $lease['property_id']) ?? []);
        }
        Inspection::rebuild($insp, $lease, $example);
        flash($example ? "Modèle complet chargé pour ce logement (pièces, clés, inventaire) et état des lieux mis à jour ; votre saisie est conservée."
                       : "État des lieux mis à jour depuis le modèle du logement ; votre saisie est conservée.");
    } catch (Throwable $e) {
        flash('Mise à jour impossible : ' . $e->getMessage(), 'error');
    }
    redirect('/edl/' . (int) $insp['id']);
});

App::post('/edl/{id}/partage', function ($params) use ($edlLoad, $edlNotify) {
    Auth::requireLogin();
    csrf_check();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    $action = (string) post('action');
    if ($action === 'unshare') {
        Inspection::setShared((int) $insp['id'], false);
        flash("État des lieux retiré de l'espace locataire.");
    } else {
        if (!$insp['shared_at']) Inspection::setShared((int) $insp['id'], true);
        if ($action === 'share_notify' || $action === 'notify') {
            try {
                $edlNotify($insp, $lease);
                flash("État des lieux disponible dans l'espace locataire ; " . $lease['email'] . ' a été prévenu par email.');
            } catch (Throwable $e) {
                flash("État des lieux disponible dans l'espace locataire, mais l'email n'est pas parti : " . $e->getMessage(), 'error');
            }
        } else {
            flash("État des lieux disponible dans l'espace locataire.");
        }
    }
    redirect('/edl/' . (int) $insp['id']);
});

App::post('/edl/{id}/signatures/revalider', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    csrf_check();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    $n = Inspection::revalidate((int) $insp['id'], $lease);
    flash($n ? 'Signatures revalidées : l\'état des lieux est signé, rien n\'est redemandé au locataire (l\'empreinte d\'origine est conservée).' : 'Les signatures étaient déjà valables.');
    redirect('/edl/' . (int) $insp['id']);
});

App::post('/edl/{id}/signatures/reset', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    csrf_check();
    [$insp] = $edlLoad((int) $params['id']);
    Inspection::resetSignatures((int) $insp['id']);
    flash('Signatures annulées : l\'état des lieux peut être modifié puis signé à nouveau (le PDF signé précédent reste archivé).');
    redirect('/edl/' . (int) $insp['id']);
});

App::post('/edl/{id}/delete', function ($params) use ($edlLoad) {
    Auth::requireLogin();
    csrf_check();
    [$insp, $lease] = $edlLoad((int) $params['id']);
    if (Inspection::signatures((int) $insp['id'])) {
        flash('État des lieux signé : annulez d\'abord les signatures.', 'error');
        redirect('/edl/' . (int) $insp['id']);
    }
    Inspection::delete((int) $insp['id']);
    flash('État des lieux supprimé.');
    redirect('/baux/' . (int) $lease['id'] . '#edl');
});

/* --- Espace locataire --- */

/** État des lieux mis à disposition d'un des baux du locataire, sinon 404. */
$edlPortal = function (array $tenantIds, int $id): array {
    $insp = Inspection::find($id);
    $lease = $insp && $insp['shared_at'] ? TenantPortal::ownsLease($tenantIds, (int) $insp['lease_id']) : null;
    if (!$lease) { http_response_code(404); exit('État des lieux introuvable.'); }
    return [$insp, $lease];
};

App::get('/locataire/edl/{id}', function ($params) use ($portalAccess, $portalUrl, $edlPortal) {
    [$ids, $preview] = $portalAccess();
    [$insp, $lease] = $edlPortal($ids, (int) $params['id']);
    view('portal/inspection', [
        'insp'     => $insp,
        'lease'    => $lease,
        'settings' => Setting::all(),
        'preview'  => $preview,
        'link'     => fn(string $p) => $portalUrl($p, $preview),
    ], 'portal/layout');
});

App::get('/locataire/edl/{id}/document', function ($params) use ($portalAccess, $edlPortal) {
    [$ids] = $portalAccess();
    [$insp, $lease] = $edlPortal($ids, (int) $params['id']);
    $html = render_template('documents/etat_des_lieux', Inspection::docData($insp, $lease, Setting::all()));
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<link rel="stylesheet" href="' . asset('/assets/print.css') . '"></head><body class="print-body"><div class="sheet">' . $html . '</div></body></html>';
});

App::get('/locataire/edl/{id}/pdf', function ($params) use ($portalAccess, $edlPortal, $sendFile) {
    [$ids] = $portalAccess();
    [$insp, $lease] = $edlPortal($ids, (int) $params['id']);
    [$data, $name] = Inspection::pdf($insp, $lease, Setting::all());
    $sendFile($data, 'application/pdf', $name, true);
});

/** Locataire connecté (pas l'aperçu administrateur) : état des lieux encore modifiable par lui. */
$edlTenant = function (int $id) use ($edlPortal): array {
    $ids = TenantPortal::sessionTenantIds();
    if (!$ids) redirect('/locataire');
    [$insp, $lease] = $edlPortal($ids, $id);
    if (isset(Inspection::valid($insp, $lease, Setting::all())['locataire'])) {
        flash('Vous avez déjà signé cet état des lieux.', 'error');
        redirect('/locataire/edl/' . $id);
    }
    return [$insp, $lease];
};

// Le locataire remplit l'état des lieux (états, compteurs, clés, inventaire, observations, adresse et IBAN)
App::post('/locataire/edl/{id}', function ($params) use ($edlTenant) {
    csrf_check();
    [$insp] = $edlTenant((int) $params['id']);
    $n = 0;
    array_walk_recursive($_POST, function () use (&$n) { $n++; });
    if ($n >= (int) ini_get('max_input_vars')) {
        flash('Formulaire trop long pour le serveur : rien n\'a été enregistré. Prévenez votre bailleur.', 'error');
    } else {
        Inspection::saveByTenant($insp, $_POST);
        flash('État des lieux enregistré. Quand tout est vérifié, signez-le en bas de la page.');
    }
    redirect('/locataire/edl/' . (int) $insp['id']);
});

App::post('/locataire/edl/{id}/signer', function ($params) use ($edlTenant) {
    csrf_check();
    [$insp, $lease] = $edlTenant((int) $params['id']);
    try {
        if (!post('approve')) throw new RuntimeException('Cochez « Lu et approuvé » pour signer.');
        $done = Inspection::sign($insp, $lease, 'locataire', (string) post('signer_name'), (string) post('signature'));
        flash($done ? "Merci, l'état des lieux est signé par les deux parties. Vous pouvez télécharger la version signée."
                    : "Merci, votre signature est enregistrée. L'état des lieux sera complet après la signature du bailleur.");
    } catch (Throwable $e) {
        flash('Signature non enregistrée : ' . $e->getMessage(), 'error');
    }
    redirect('/locataire/edl/' . (int) $insp['id']);
});

// Le locataire commence lui-même l'état des lieux d'entrée (modèle du logement)
App::post('/locataire/bail/{id}/edl', function ($params) {
    csrf_check();
    $ids = TenantPortal::sessionTenantIds();
    if (!$ids) redirect('/locataire');
    $lease = TenantPortal::ownsLease($ids, (int) $params['id']);
    if (!$lease) { http_response_code(404); exit('Bail introuvable.'); }
    $iid = Inspection::create($lease, 'entree');
    if (!(Inspection::find($iid)['shared_at'] ?? null)) Inspection::setShared($iid, true);
    redirect('/locataire/edl/' . $iid);
});

// Signature du bail depuis l'espace : lien personnel de signature (réutilisé s'il est encore valable)
App::get('/locataire/bail/{id}/signer', function ($params) use ($portalAccess, $portalUrl) {
    [$ids, $preview] = $portalAccess();
    $lease = TenantPortal::ownsLease($ids, (int) $params['id']);
    if (!$lease) { http_response_code(404); exit('Bail introuvable.'); }
    if ($preview) {
        flash('Aperçu administrateur : la signature du bail par le locataire est désactivée.', 'error');
        redirect('/locataire/espace?apercu=' . $preview);
    }
    if ($lease['lease_type'] === 'meuble' && Lease::contractIssues($lease, Setting::all())['blocking']) {
        flash("Votre bail n'est pas encore prêt à être signé : votre bailleur le finalise.", 'error');
        redirect('/locataire/espace');
    }
    if ($missing = Checklist::missingTenantDocs($lease)) {
        flash('Vous pourrez signer votre bail dès que votre bailleur aura validé vos documents : ' . implode(', ', $missing) . '.', 'error');
        redirect('/locataire/espace');
    }
    $row = Database::one('SELECT sign_token, sign_token_expires FROM leases WHERE id = ?', [(int) $lease['id']]);
    $token = $row && $row['sign_token'] && strtotime((string) $row['sign_token_expires']) > time() + 86400
        ? $row['sign_token'] : LeaseSignature::newToken((int) $lease['id']);
    redirect('/signature/' . $token);
});
