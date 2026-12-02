<?php
declare(strict_types=1);

/**
 * Mode démo : une installation séparée (sous-domaine + base dédiés) remplie
 * de données fictives, pour faire découvrir maloc à d'autres investisseurs.
 *
 * - Activé par le réglage `demo_mode` (table settings), uniquement depuis une
 *   installation VIDE (aucun bien) : impossible de l'activer par erreur sur
 *   la base de production.
 * - Les visiteurs entrent sans mot de passe (« Essayer la démo ») ; ils ne
 *   peuvent ni changer le mot de passe, ni désactiver la démo, ni déposer de
 *   fichiers. Aucun email n'est réellement envoyé (Mailer court-circuité).
 * - Les données sont remises à zéro automatiquement toutes les 24 h (et à la
 *   demande), avec des dates recalculées par rapport au jour courant.
 */
class Demo
{
    public const RESET_HOURS = 24;

    /** Tables vidées à chaque remise à zéro (données métier uniquement). */
    private const TABLES = [
        'inspection_signed_pdf', 'inspection_signatures', 'inspections',
        'lease_signed_pdf', 'lease_signatures', 'lease_inventory', 'lease_checklist',
        'tenant_login_codes', 'rent_payments', 'leases', 'tenants',
        'property_documents', 'property_costs', 'property_expenses', 'properties',
    ];

    private static ?bool $enabled = null;

    public static function enabled(): bool
    {
        if (self::$enabled === null) {
            try {
                self::$enabled = Setting::get('demo_mode') === '1';
            } catch (Throwable $e) {
                self::$enabled = false;
            }
        }
        return self::$enabled;
    }

    /** Visiteur entré par « Essayer la démo » (droits restreints). */
    public static function isVisitor(): bool
    {
        return self::enabled() && !empty($_SESSION['demo_visitor']);
    }

    /** La démo ne peut être activée que sur une installation sans aucun bien. */
    public static function canActivate(): bool
    {
        $row = Database::one('SELECT COUNT(*) AS n FROM properties');
        return (int) $row['n'] === 0;
    }

    public static function activate(): void
    {
        if (!self::canActivate()) {
            throw new RuntimeException('Le mode démo ne peut être activé que sur une installation vide (aucun bien). Utilisez une installation séparée (sous-domaine + base dédiés).');
        }
        Setting::set('demo_mode', '1');
        self::$enabled = true;
        self::reset();
    }

    public static function deactivate(): void
    {
        Setting::set('demo_mode', '0');
        self::$enabled = false;
    }

    /** Remise à zéro automatique si la dernière date de plus de 24 h. */
    public static function autoReset(): void
    {
        if (!self::enabled()) return;
        $last = (int) Setting::get('demo_reset_at', '0');
        if (time() - $last >= self::RESET_HOURS * 3600) {
            self::reset();
        }
    }

    /** Heure de la prochaine remise à zéro automatique. */
    public static function nextReset(): int
    {
        return (int) Setting::get('demo_reset_at', '0') + self::RESET_HOURS * 3600;
    }

    /** Vide les données et recharge le jeu fictif. */
    public static function reset(): void
    {
        $pdo = Database::pdo();
        $pdo->exec('SET foreign_key_checks = 0');
        try {
            foreach (self::TABLES as $t) {
                try {
                    $pdo->exec("DELETE FROM `$t`");
                    $pdo->exec("ALTER TABLE `$t` AUTO_INCREMENT = 1");
                } catch (Throwable $e) {
                    // table absente (migration non appliquée) : on ignore
                }
            }
        } finally {
            $pdo->exec('SET foreign_key_checks = 1');
        }
        // Réglages : coordonnées fictives, aucun serveur d'envoi.
        Database::query("DELETE FROM settings WHERE `key` LIKE 'smtp\\_%' OR `key` LIKE 'mail\\_%' OR `key` LIKE 'quittance\\_%' OR `key` = 'landlord_signature'");
        Setting::saveMany([
            'landlord_name'    => 'Alex Durand',
            'landlord_address' => '8 allée des Investisseurs',
            'landlord_city'    => '35000 Rennes',
            'landlord_email'   => 'bailleur@demo.invalid',
            'landlord_phone'   => '06 00 00 00 00',
            'landlord_siret'   => '',
            'signature_city'   => 'Rennes',
            'mail_from'        => 'bailleur@demo.invalid',
            'mail_from_name'   => 'Alex Durand',
            'demo_reset_at'    => (string) time(),
        ]);
        self::seed();
    }

    /** Premier jour du mois décalé de $months mois par rapport au mois courant. */
    private static function month(int $months, int $day = 1): string
    {
        $d = new DateTime('first day of this month');
        $d->modify(($months >= 0 ? '+' : '') . $months . ' month');
        return $d->format('Y-m-') . sprintf('%02d', $day);
    }

    private static function charges(array $rows): string
    {
        return json_encode(array_map(fn($r) => ['nature' => $r[0], 'label' => $r[1], 'amount' => $r[2]], $rows), JSON_UNESCAPED_UNICODE);
    }

    /** PDF minimal d'une page « document fictif » (texte ASCII, sans dépendance). */
    private static function fakePdf(string $title): string
    {
        $esc = fn(string $t) => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $t);
        $stream = "BT /F1 20 Tf 60 760 Td (" . $esc($title) . ") Tj ET\n"
            . "BT /F1 12 Tf 60 720 Td (DOCUMENT FICTIF - demonstration de l'application maloc.) Tj ET\n"
            . "BT /F1 12 Tf 60 700 Td (Ce fichier ne correspond a aucun logement reel.) Tj ET\n";
        $objs = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . 'endstream',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];
        $out = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objs as $i => $o) {
            $offsets[] = strlen($out);
            $out .= ($i + 1) . " 0 obj\n" . $o . "\nendobj\n";
        }
        $xref = strlen($out);
        $out .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $off) $out .= sprintf("%010d 00000 n \n", $off);
        return $out . "trailer\n<< /Size " . (count($objs) + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF\n";
    }

    private static function seed(): void
    {
        $y = (int) date('Y');

        // --- Biens ---------------------------------------------------------
        $p1 = Database::insert('properties', [
            'label' => 'T2 meublé — Centre-ville', 'type' => 'appartement',
            'address' => '12 rue des Lilas', 'postal_code' => '35000', 'city' => 'Rennes',
            'surface_m2' => 42, 'rooms' => 2, 'purchase_date' => self::month(-26, 15),
            'purchase_price' => 145000, 'notary_fees' => 11200, 'agency_fees' => 0,
            'works_cost' => 9500, 'other_costs' => 5500,
            'loan_amount' => 100000, 'loan_rate' => 3.1, 'loan_duration_months' => 300,
            'loan_monthly' => 497, 'loan_start_date' => self::month(-25, 5),
            'property_tax' => 980, 'insurance_year' => 140, 'charges_year' => 420,
            'mgmt_fees_pct' => 0, 'accountant_fees' => 360, 'tax_regime' => 'reel',
            'land_share_pct' => 15, 'amort_years_building' => 30, 'amort_years_furniture' => 7, 'amort_years_works' => 10,
            'water_meter' => 'DEMO-EAU-0042', 'enedis_pdl' => '00000000000000',
            'notes' => 'Bien de démonstration — données fictives.',
        ]);
        $p2 = Database::insert('properties', [
            'label' => 'Studio étudiant — Quartier gare', 'type' => 'studio',
            'address' => '3 place de la Gare', 'postal_code' => '44000', 'city' => 'Nantes',
            'surface_m2' => 21, 'rooms' => 1, 'purchase_date' => self::month(-14, 10),
            'purchase_price' => 89000, 'notary_fees' => 7100, 'agency_fees' => 3500,
            'works_cost' => 4200, 'other_costs' => 3200,
            'loan_amount' => 70000, 'loan_rate' => 3.4, 'loan_duration_months' => 240,
            'loan_monthly' => 417, 'loan_start_date' => self::month(-13, 5),
            'property_tax' => 610, 'insurance_year' => 95, 'charges_year' => 260,
            'mgmt_fees_pct' => 0, 'accountant_fees' => 360, 'tax_regime' => 'reel',
            'land_share_pct' => 10, 'amort_years_building' => 30, 'amort_years_furniture' => 7, 'amort_years_works' => 10,
            'notes' => 'Bien de démonstration — données fictives.',
        ]);
        $p3 = Database::insert('properties', [
            'label' => 'T3 familial — Bords de Loire', 'type' => 'appartement',
            'address' => '27 quai des Mariniers', 'postal_code' => '49000', 'city' => 'Angers',
            'surface_m2' => 64, 'rooms' => 3, 'purchase_date' => self::month(-40, 20),
            'purchase_price' => 168000, 'notary_fees' => 13000, 'agency_fees' => 6000,
            'works_cost' => 15000, 'other_costs' => 0,
            'loan_amount' => 150000, 'loan_rate' => 1.6, 'loan_duration_months' => 300,
            'loan_monthly' => 634, 'loan_start_date' => self::month(-39, 5),
            'property_tax' => 1250, 'insurance_year' => 160, 'charges_year' => 520,
            'mgmt_fees_pct' => 0, 'accountant_fees' => 0, 'tax_regime' => 'micro',
            'notes' => 'Bien de démonstration — location vide, données fictives.',
        ]);

        foreach ([[$p1, 'travaux', 'Rafraîchissement peinture + sols', 9500, -25],
                  [$p1, 'mobilier', 'Mobilier et électroménager', 5500, -25],
                  [$p2, 'travaux', 'Kitchenette neuve', 4200, -13],
                  [$p2, 'mobilier', 'Lit, bureau, rangements', 3200, -13],
                  [$p3, 'travaux', 'Salle de bain refaite', 15000, -39]] as [$pid, $cat, $lbl, $amt, $m]) {
            Database::insert('property_expenses', [
                'property_id' => $pid, 'category' => $cat, 'label' => $lbl,
                'amount' => $amt, 'expense_date' => self::month($m, 12),
            ]);
        }

        // Charges réelles (appels de copro, taxe foncière, PNO) sur l'année en cours et la précédente.
        foreach ([$y - 1, $y] as $yy) {
            foreach ([[$p1, 230, 170], [$p2, 140, 90], [$p3, 330, 230]] as [$pid, $appel, $recup]) {
                foreach ([1, 4, 7, 10] as $mm) {
                    $date = sprintf('%04d-%02d-05', $yy, $mm);
                    if ($date > date('Y-m-d')) continue;
                    $purchase = Property::find($pid)['purchase_date'];
                    if ($date < $purchase) continue;
                    Database::insert('property_costs', [
                        'property_id' => $pid, 'kind' => 'copro_appel', 'label' => 'Appel de fonds T' . (intdiv($mm - 1, 3) + 1),
                        'year' => $yy, 'cost_date' => $date, 'amount' => $appel, 'recoverable' => $recup,
                    ]);
                }
            }
            foreach ([[$p1, 980, 120], [$p2, 610, 85], [$p3, 1250, 160]] as [$pid, $tf, $teom]) {
                $date = sprintf('%04d-10-15', $yy);
                if ($date > date('Y-m-d') || $date < Property::find($pid)['purchase_date']) continue;
                Database::insert('property_costs', [
                    'property_id' => $pid, 'kind' => 'taxe_fonciere', 'label' => 'Taxe foncière ' . $yy,
                    'year' => $yy, 'cost_date' => $date, 'amount' => $tf, 'recoverable' => $teom,
                ]);
            }
        }
        // Décompte annuel du syndic reçu pour l'année précédente (T3 uniquement).
        Database::insert('property_costs', [
            'property_id' => $p3, 'kind' => 'copro_regul', 'label' => 'Décompte syndic ' . ($y - 1),
            'year' => $y - 1, 'cost_date' => ($y) . '-03-20', 'amount' => -85, 'recoverable' => -60,
        ]);

        // --- Documents légaux fictifs (PDF générés, pour montrer la liasse remise au locataire) ---
        $docs = ['dpe' => 'Diagnostic de performance energetique', 'erp' => 'Etat des risques et pollutions',
                 'notice' => "Notice d'information (arrete du 29 mai 2015)", 'copro' => 'Extraits du reglement de copropriete'];
        foreach ([$p1, $p2, $p3] as $pid) {
            foreach ($docs as $type => $title) {
                $pdf = self::fakePdf($title);
                Database::insert('property_documents', [
                    'property_id' => $pid, 'doc_type' => $type, 'title' => null,
                    'doc_date' => $type === 'erp' ? self::month(-1, 10) : self::month(-30, 10),
                    'filename' => $type . '-demo.pdf', 'mime' => 'application/pdf',
                    'size' => strlen($pdf), 'content' => $pdf,
                ]);
            }
        }

        // --- Locataires (adresses en .invalid : aucun email ne peut partir) ---
        $t1 = Database::insert('tenants', ['first_name' => 'Camille', 'last_name' => 'Martin', 'email' => 'camille.martin@demo.invalid', 'phone' => '06 11 22 33 44']);
        $t2 = Database::insert('tenants', ['first_name' => 'Lucas', 'last_name' => 'Bernard', 'email' => 'lucas.bernard@demo.invalid', 'phone' => '06 55 66 77 88']);
        $t3 = Database::insert('tenants', ['first_name' => 'Sophie', 'last_name' => 'Leroy', 'email' => 'sophie.leroy@demo.invalid', 'phone' => '07 12 34 56 78']);
        $t4 = Database::insert('tenants', ['first_name' => 'Hugo', 'last_name' => 'Petit', 'email' => 'hugo.petit@demo.invalid', 'phone' => '07 98 76 54 32']);
        $t5 = Database::insert('tenants', ['first_name' => 'Léa', 'last_name' => 'Moreau', 'email' => 'lea.moreau@demo.invalid', 'phone' => '06 24 68 13 57']);

        // --- Baux ----------------------------------------------------------
        $common = ['payment_day' => 5, 'charge_type' => 'provisions', 'auto_renew' => 1, 'status' => 'active'];
        $l1 = Database::insert('leases', $common + [
            'property_id' => $p1, 'tenant_id' => $t1, 'lease_type' => 'meuble',
            'start_date' => self::month(-14), 'rent_amount' => 690, 'charges_amount' => 60, 'deposit_amount' => 1380,
            'deposit_paid_date' => self::month(-14), 'signature_date' => self::month(-15, 20),
            'charges_detail' => self::charges([['eau', '', 20], ['parties_communes', '', 15], ['nettoyage', '', 10], ['teom', '', 10], ['ascenseur', '', 5]]),
            'guarantee_type' => 'visale', 'visale_visa_number' => 'V-DEMO-000123', 'visale_contract_number' => 'C-DEMO-4567', 'visale_max_rent' => 800,
            'tenant_current_address' => '5 rue du Port, 56100 Lorient',
        ]);
        $l2 = Database::insert('leases', $common + [
            'property_id' => $p2, 'tenant_id' => $t2, 'lease_type' => 'meuble',
            'start_date' => self::month(-6), 'rent_amount' => 490, 'charges_amount' => 40, 'deposit_amount' => 980,
            'deposit_paid_date' => self::month(-6), 'signature_date' => self::month(-7, 25),
            'charges_detail' => self::charges([['eau', '', 15], ['parties_communes', '', 10], ['teom', '', 8], ['internet', 'Fibre', 7]]),
            'guarantee_type' => 'garant', 'guarantor_name' => 'Nathalie Bernard', 'guarantor_address' => '14 rue Victor Hugo, 37000 Tours',
            'guarantor_email' => 'n.bernard@demo.invalid', 'guarantor_max_amount' => 12720, 'guarantor_duration' => 'determinee',
        ]);
        $l3 = Database::insert('leases', $common + [
            'property_id' => $p3, 'tenant_id' => $t3, 'lease_type' => 'vide',
            'start_date' => self::month(-34), 'rent_amount' => 820, 'charges_amount' => 90, 'deposit_amount' => 820,
            'deposit_paid_date' => self::month(-34), 'signature_date' => self::month(-35, 10),
            'charges_detail' => self::charges([['eau', '', 25], ['chauffage', '', 35], ['parties_communes', '', 15], ['ascenseur', '', 5], ['teom', '', 10]]),
            'guarantee_type' => 'aucune',
        ]);
        // Ancien locataire du studio (bail terminé avant l'arrivée de Lucas).
        $l4 = Database::insert('leases', $common + [
            'property_id' => $p2, 'tenant_id' => $t4, 'lease_type' => 'meuble',
            'start_date' => self::month(-12), 'rent_amount' => 460, 'charges_amount' => 40, 'deposit_amount' => 920,
            'deposit_paid_date' => self::month(-12), 'guarantee_type' => 'aucune',
            'charges_detail' => self::charges([['eau', '', 15], ['parties_communes', '', 10], ['teom', '', 8], ['internet', 'Fibre', 7]]),
        ]);
        // Bail à venir : Léa Moreau reprend le T2 le mois prochain, Camille ayant donné congé.
        Database::insert('leases', $common + [
            'property_id' => $p1, 'tenant_id' => $t5, 'lease_type' => 'meuble',
            'start_date' => self::month(1, 3), 'rent_amount' => 710, 'charges_amount' => 60, 'deposit_amount' => 1420,
            'signature_date' => self::month(0, 1),
            'charges_detail' => self::charges([['eau', '', 20], ['parties_communes', '', 15], ['nettoyage', '', 10], ['teom', '', 10], ['ascenseur', '', 5]]),
            'guarantee_type' => 'visale', 'visale_visa_number' => 'V-DEMO-000987', 'visale_max_rent' => 800,
            'tenant_current_address' => '22 boulevard de la Liberté, 35000 Rennes',
        ]);

        // --- Échéances : générées, fins de bail appliquées, puis payées (sauf cas de démo) ---
        Payment::generateDue();
        Lease::terminate($l4, self::month(-7, 15), 'conge_locataire', self::month(-8, 15), 'Départ pour mutation professionnelle.');
        $endOfMonth = (new DateTime('last day of this month'))->format('Y-m-d');
        Lease::terminate($l1, $endOfMonth, 'conge_locataire', self::month(-1, 2), null);
        $today = date('Y-m-d');
        $curY = (int) date('Y');
        $curM = (int) date('n');
        $prev = new DateTime('first day of last month');
        foreach (Database::all('SELECT * FROM rent_payments ORDER BY id') as $p) {
            $isCurrent = (int) $p['period_year'] === $curY && (int) $p['period_month'] === $curM;
            $isPrev = (int) $p['period_year'] === (int) $prev->format('Y') && (int) $p['period_month'] === (int) $prev->format('n');
            if ($isCurrent && $p['due_date'] >= $today) continue;          // en attente de paiement
            if ((int) $p['lease_id'] === $l2 && ($isPrev || $isCurrent)) {   // Lucas : un impayé partiel + un retard
                if ($isPrev) {
                    Database::update('rent_payments', ['amount_paid' => 300, 'paid_date' => $prev->format('Y-m-08'), 'payment_method' => 'virement', 'status' => 'partial'], 'id = :id', ['id' => $p['id']]);
                } else {
                    Database::update('rent_payments', ['status' => 'late'], 'id = :id', ['id' => $p['id']]);
                }
                continue;
            }
            $paid = (new DateTime($p['due_date']))->modify('+' . ($p['id'] % 3) . ' day')->format('Y-m-d');
            Payment::markPaid((int) $p['id'], min($paid, $today), 'virement');
        }
    }
}
