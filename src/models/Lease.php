<?php
declare(strict_types=1);

class Lease
{
    /** Baux avec libellé bien + nom locataire. */
    public static function all(): array
    {
        return Database::all(
            "SELECT l.*, p.label AS property_label, p.address, p.postal_code, p.city,
                    t.first_name, t.last_name
             FROM leases l
             JOIN properties p ON p.id = l.property_id
             JOIN tenants t    ON t.id = l.tenant_id
             ORDER BY l.status ASC, l.start_date DESC"
        );
    }

    public static function find(int $id): ?array
    {
        return Database::one(
            "SELECT l.*, p.label AS property_label, p.address, p.postal_code, p.city,
                    p.surface_m2, p.rooms, p.type AS property_type,
                    t.first_name, t.last_name, t.email, t.phone
             FROM leases l
             JOIN properties p ON p.id = l.property_id
             JOIN tenants t    ON t.id = l.tenant_id
             WHERE l.id = ?",
            [$id]
        );
    }

    public static function forProperty(int $propertyId): array
    {
        return Database::all(
            "SELECT l.*, t.first_name, t.last_name
             FROM leases l JOIN tenants t ON t.id = l.tenant_id
             WHERE l.property_id = ? ORDER BY l.start_date DESC",
            [$propertyId]
        );
    }

    public static function fromRequest(): array
    {
        $data = self::requestData();
        // Détail des charges : s'il est renseigné, la provision / le forfait mensuel en est la somme.
        $detail = self::chargesDetailFromRequest();
        $data['charges_detail'] = $detail ? json_encode($detail, JSON_UNESCAPED_UNICODE) : null;
        if ($detail) $data['charges_amount'] = round(array_sum(array_column($detail, 'amount')), 2);
        // Champs Visale conservés uniquement si Visale est le type de garantie choisi.
        if ($data['guarantee_type'] !== 'visale') {
            foreach (['visale_visa_number', 'visale_visa_expiry', 'visale_contract_number', 'visale_max_rent'] as $k) $data[$k] = null;
        }
        return $data;
    }

    private static function requestData(): array
    {
        return [
            'property_id'    => (int) post('property_id'),
            'tenant_id'      => (int) post('tenant_id'),
            'lease_type'     => post('lease_type') === 'meuble' ? 'meuble' : 'vide',
            'start_date'     => post('start_date') ?: date('Y-m-d'),
            'end_date'       => post('end_date') ?: null,
            'auto_renew'     => post('auto_renew') ? 1 : 0,
            'rent_amount'    => num(post('rent_amount')),
            'charges_amount' => num(post('charges_amount')),
            'deposit_amount' => num(post('deposit_amount')),
            'payment_day'    => max(1, min(28, (int) post('payment_day', 1))),
            'status'         => post('status') === 'terminated' ? 'terminated' : 'active',
            'notes'          => post('notes') ?: null,
            'furniture_extra' => post('furniture_extra') ?: null,
            'charge_type'     => post('charge_type') === 'forfait' ? 'forfait' : 'provisions',
            'signature_date'  => post('signature_date') ?: null,
            'tenant_current_address' => post('tenant_current_address') ?: null,
            'guarantee_type'        => in_array(post('guarantee_type'), ['garant', 'visale'], true) ? post('guarantee_type') : 'aucune',
            'visale_visa_number'     => trim((string) post('visale_visa_number')) ?: null,
            'visale_visa_expiry'     => post('visale_visa_expiry') ?: null,
            'visale_contract_number' => trim((string) post('visale_contract_number')) ?: null,
            'visale_max_rent'        => post('visale_max_rent') !== null && post('visale_max_rent') !== ''
                ? num(post('visale_max_rent')) : null,
            'guarantor_name'        => post('guarantor_name') ?: null,
            'guarantor_address'     => post('guarantor_address') ?: null,
            'guarantor_birth_date'  => post('guarantor_birth_date') ?: null,
            'guarantor_birth_place' => post('guarantor_birth_place') ?: null,
            'guarantor_email'       => post('guarantor_email') ?: null,
            'guarantor_phone'       => post('guarantor_phone') ?: null,
            'guarantor_max_amount'  => post('guarantor_max_amount') !== null && post('guarantor_max_amount') !== ''
                ? num(post('guarantor_max_amount')) : null,
            'guarantor_duration'    => post('guarantor_duration') === 'determinee' ? 'determinee' : 'indeterminee',
            'guarantor2_name'        => post('guarantor2_name') ?: null,
            'guarantor2_address'     => post('guarantor2_address') ?: null,
            'guarantor2_birth_date'  => post('guarantor2_birth_date') ?: null,
            'guarantor2_birth_place' => post('guarantor2_birth_place') ?: null,
            'guarantor2_email'       => post('guarantor2_email') ?: null,
            'guarantor2_phone'       => post('guarantor2_phone') ?: null,
            'guarantor2_max_amount'  => post('guarantor2_max_amount') !== null && post('guarantor2_max_amount') !== ''
                ? num(post('guarantor2_max_amount')) : null,
            'guarantor2_duration'    => post('guarantor2_duration') === 'determinee' ? 'determinee' : 'indeterminee',
        ];
    }

    public static function create(array $data): int
    {
        return Database::insert('leases', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('leases', $data, 'id = :id', ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM leases WHERE id = ?', [$id]);
    }

    /** Natures de charges récupérables (décret n° 87-713 du 26 août 1987) et usuelles en meublé. */
    public const CHARGE_NATURES = [
        'eau'              => 'Eau froide (consommation)',
        'eau_chaude'       => 'Eau chaude collective (consommation)',
        'chauffage'        => 'Chauffage collectif / production d\'eau chaude',
        'parties_communes' => 'Entretien et électricité des parties communes',
        'nettoyage'        => 'Nettoyage des parties communes',
        'ascenseur'        => 'Ascenseur',
        'espaces_verts'    => 'Espaces verts',
        'teom'             => 'Taxe d\'enlèvement des ordures ménagères (TEOM)',
        'gardiennage'      => 'Gardiennage / loge',
        'electricite'      => 'Électricité du logement (meublé, forfait)',
        'internet'         => 'Internet (meublé, forfait)',
        'autre'            => 'Autre',
    ];

    /** Détail des charges : [['nature','label','amount'], …] (vide si non renseigné). */
    public static function chargesDetail(array $l): array
    {
        $d = json_decode((string) ($l['charges_detail'] ?? ''), true);
        if (!is_array($d)) return [];
        return array_values(array_filter($d, fn($r) => is_array($r) && (float) ($r['amount'] ?? 0) != 0.0));
    }

    public static function chargeLabel(array $row): string
    {
        $base = self::CHARGE_NATURES[$row['nature'] ?? 'autre'] ?? 'Autre';
        $lbl = trim((string) ($row['label'] ?? ''));
        return ($row['nature'] ?? 'autre') === 'autre' ? ($lbl ?: 'Autre') : ($lbl ? "$base — $lbl" : $base);
    }

    /** Lignes de détail envoyées par le formulaire. */
    private static function chargesDetailFromRequest(): array
    {
        $out = [];
        $natures = (array) post('charge_nature', []);
        $labels = (array) post('charge_label', []);
        $amounts = (array) post('charge_amount', []);
        foreach ($natures as $i => $n) {
            $amount = round(num($amounts[$i] ?? ''), 2);
            if ($amount == 0.0) continue;
            $out[] = [
                'nature' => isset(self::CHARGE_NATURES[$n]) ? $n : 'autre',
                'label'  => trim(mb_substr((string) ($labels[$i] ?? ''), 0, 120)),
                'amount' => $amount,
            ];
        }
        return $out;
    }

    /**
     * Fin de facturation : null tant qu'un bail actif se renouvelle tacitement
     * (la date de fin n'est alors que la fin de la période en cours).
     */
    public static function billingEnd(array $l): ?string
    {
        // Fin de bail enregistrée : on facture jusqu'à cette date (prorata du dernier mois).
        if (!empty($l['termination_date'])) return substr($l['termination_date'], 0, 10);
        if (!empty($l['auto_renew']) && ($l['status'] ?? 'active') === 'active') return null;
        return !empty($l['end_date']) ? substr($l['end_date'], 0, 10) : null;
    }

    /** Fin de la période en cours (reconductions successives : 1 an en meublé, 3 ans en vide). */
    public static function currentTermEnd(array $l): ?string
    {
        if (empty($l['end_date'])) return null;
        $end = substr($l['end_date'], 0, 10);
        if (empty($l['auto_renew']) || ($l['status'] ?? 'active') !== 'active') return $end;
        $step = $l['lease_type'] === 'meuble' ? '+1 year' : '+3 years';
        for ($i = 0; $end < date('Y-m-d') && $i < 50; $i++) $end = date('Y-m-d', strtotime($end . ' ' . $step));
        return $end;
    }

    /** Motifs de fin de bail. */
    public const TERMINATION_REASONS = [
        'conge_locataire' => 'Congé donné par le locataire',
        'conge_bailleur'  => 'Congé donné par le bailleur (vente, reprise, motif légitime)',
        'accord'          => "Résiliation d'un commun accord",
        'autre'           => 'Autre motif',
    ];

    /**
     * Préavis légal en mois (art. 15 et 25-8 de la loi n° 89-462) :
     * congé du locataire : 1 mois en meublé, 3 mois en vide (1 mois en zone tendue) ;
     * congé du bailleur : 3 mois avant l'échéance en meublé, 6 mois en vide.
     */
    public static function noticeMonths(array $l, string $reason): ?int
    {
        $meuble = $l['lease_type'] === 'meuble';
        return match ($reason) {
            'conge_locataire' => $meuble ? 1 : 3,
            'conge_bailleur'  => $meuble ? 3 : 6,
            default           => null,
        };
    }

    /**
     * Échéances successives du bail à partir de la période en cours (sans date de fin saisie :
     * 1 an en meublé, 3 ans en vide à compter de la date d'effet).
     */
    public static function termEnds(array $l, int $count = 6): array
    {
        $step = $l['lease_type'] === 'meuble' ? '+1 year' : '+3 years';
        $end = !empty($l['end_date']) ? substr($l['end_date'], 0, 10)
             : (!empty($l['start_date']) ? date('Y-m-d', strtotime(substr($l['start_date'], 0, 10) . ' ' . $step . ' -1 day')) : null);
        if (!$end) return [];
        for ($i = 0; $end < date('Y-m-d') && $i < 50; $i++) $end = date('Y-m-d', strtotime($end . ' +1 day ' . $step . ' -1 day'));
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = $end;
            $end = date('Y-m-d', strtotime($end . ' +1 day ' . $step . ' -1 day'));
        }
        return $out;
    }

    /** Date de fin proposée selon le motif et la date de réception du congé (null si libre). */
    public static function suggestedEnd(array $l, string $reason, ?string $noticeDate): ?string
    {
        $notice = $noticeDate ?: date('Y-m-d');
        if ($reason === 'conge_locataire') {
            return date('Y-m-d', strtotime($notice . ' +' . self::noticeMonths($l, $reason) . ' months -1 day'));
        }
        if ($reason === 'conge_bailleur') {
            // Le congé du bailleur prend effet à l'échéance du bail (période en cours, sinon la suivante).
            $limit = date('Y-m-d', strtotime($notice . ' +' . self::noticeMonths($l, $reason) . ' months'));
            foreach (self::termEnds($l, 20) as $term) if ($term >= $limit) return $term;
            return null;
        }
        return null;
    }

    /**
     * Enregistre la fin du bail : supprime les échéances non payées après la date de fin,
     * recalcule au prorata celle du dernier mois si elle n'est pas payée.
     * @return array{removed:int, paidAfter:int} échéances supprimées, échéances déjà payées après la fin
     */
    public static function terminate(int $id, string $date, string $reason, ?string $noticeDate, ?string $notes): array
    {
        $data = [
            'termination_date'   => $date,
            'termination_reason' => isset(self::TERMINATION_REASONS[$reason]) ? $reason : 'autre',
            'notice_date'        => $noticeDate ?: null,
            'termination_notes'  => $notes !== null && trim($notes) !== '' ? trim(mb_substr($notes, 0, 255)) : null,
            'status'             => $date < date('Y-m-d') ? 'terminated' : 'active',
        ];
        Database::update('leases', $data, 'id = :id', ['id' => $id]);
        $l = self::find($id);
        $y = (int) substr($date, 0, 4);
        $m = (int) substr($date, 5, 2);
        $after = Database::all('SELECT * FROM rent_payments WHERE lease_id = ? AND (period_year > ? OR (period_year = ? AND period_month > ?))', [$id, $y, $y, $m]);
        $removed = $paidAfter = 0;
        foreach ($after as $p) {
            if ($p['status'] === 'paid') { $paidAfter++; continue; }
            Database::query('DELETE FROM rent_payments WHERE id = ?', [(int) $p['id']]);
            $removed++;
        }
        $last = Database::one('SELECT * FROM rent_payments WHERE lease_id = ? AND period_year = ? AND period_month = ?', [$id, $y, $m]);
        if ($last && $last['status'] !== 'paid') {
            $pro = Payment::prorata($l, $y, $m);
            Database::update('rent_payments', ['amount_rent' => $pro['rent'], 'amount_charges' => $pro['charges'], 'notes' => $pro['note']],
                'id = :id', ['id' => (int) $last['id']]);
        }
        return ['removed' => $removed, 'paidAfter' => $paidAfter];
    }

    /** Annule une fin de bail enregistrée (le bail redevient actif ; les échéances se régénèrent). */
    public static function cancelTermination(int $id): void
    {
        Database::update('leases', ['termination_date' => null, 'termination_reason' => null, 'notice_date' => null,
            'termination_notes' => null, 'status' => 'active'], 'id = :id', ['id' => $id]);
        $l = self::find($id);
        // Échéance du dernier mois calculée au prorata (non payée) : montant recalculé.
        foreach (Database::all("SELECT * FROM rent_payments WHERE lease_id = ? AND status <> 'paid' AND notes LIKE 'Prorata%'", [$id]) as $p) {
            $pro = Payment::prorata($l, (int) $p['period_year'], (int) $p['period_month']);
            Database::update('rent_payments', ['amount_rent' => $pro['rent'], 'amount_charges' => $pro['charges'], 'notes' => $pro['note']],
                'id = :id', ['id' => (int) $p['id']]);
        }
    }

    /** Date limite de restitution du dépôt : 1 mois après la remise des clés (2 mois si l'état de sortie diffère). */
    public static function depositRefundDue(array $l, bool $differs = false): ?string
    {
        if (empty($l['termination_date'])) return null;
        return date('Y-m-d', strtotime(substr($l['termination_date'], 0, 10) . ($differs ? ' +2 months' : ' +1 month')));
    }

    /** Date limite de versement du dépôt de garantie : au plus tard le jour de prise d'effet du bail. */
    public static function depositDue(array $l): ?string
    {
        return !empty($l['start_date']) ? substr($l['start_date'], 0, 10) : null;
    }

    /**
     * Phase du bail à aujourd'hui : ['key' => a_venir|en_cours|termine, 'label' => …, 'badge' => classe].
     * Un bail « actif » dont la date de début n'est pas passée est « à venir ».
     */
    public static function phase(array $l): array
    {
        if (($l['status'] ?? 'active') !== 'active') {
            return ['key' => 'termine', 'label' => !empty($l['termination_date']) ? 'Terminé le ' . fdate($l['termination_date']) : 'Terminé', 'badge' => 'terminated'];
        }
        if (!empty($l['termination_date'])) {
            $end = substr($l['termination_date'], 0, 10);
            if ($end < date('Y-m-d')) return ['key' => 'termine', 'label' => 'Terminé le ' . fdate($end), 'badge' => 'terminated'];
            if (empty($l['start_date']) || substr($l['start_date'], 0, 10) <= date('Y-m-d')) {
                return ['key' => 'en_cours', 'label' => 'En préavis — fin le ' . fdate($end), 'badge' => 'pending'];
            }
        }
        if (!empty($l['start_date']) && substr($l['start_date'], 0, 10) > date('Y-m-d')) {
            return ['key' => 'a_venir', 'label' => 'À venir — débute le ' . fdate($l['start_date']), 'badge' => 'pending'];
        }
        return ['key' => 'en_cours', 'label' => 'En cours', 'badge' => 'active'];
    }

    /**
     * Liste normalisée des garants déclarés sur le bail (0, 1 ou 2).
     * Chaque garant : ['name','address','birth_date','birth_place','email',
     * 'phone','max_amount','duration']. Seuls les garants nommés sont retournés.
     * Réf. art. 22-1 de la loi n° 89-462 du 6 juillet 1989 (cautionnement).
     */
    public static function guarantors(array $lease): array
    {
        // Garants pris en compte uniquement si le type de garantie choisi est « garant ».
        if (($lease['guarantee_type'] ?? 'garant') !== 'garant') return [];
        $out = [];
        foreach (['', '2'] as $suffix) {
            $name = trim((string) ($lease["guarantor{$suffix}_name"] ?? ''));
            if ($name === '') continue;
            $out[] = [
                'name'        => $name,
                'address'     => $lease["guarantor{$suffix}_address"]     ?? null,
                'birth_date'  => $lease["guarantor{$suffix}_birth_date"]  ?? null,
                'birth_place' => $lease["guarantor{$suffix}_birth_place"] ?? null,
                'email'       => $lease["guarantor{$suffix}_email"]       ?? null,
                'phone'       => $lease["guarantor{$suffix}_phone"]       ?? null,
                'max_amount'  => $lease["guarantor{$suffix}_max_amount"]  ?? null,
                'duration'    => $lease["guarantor{$suffix}_duration"]    ?? 'indeterminee',
            ];
        }
        return $out;
    }

    /**
     * Contrôle avant génération du bail meublé : renvoie les problèmes
     * détectés, séparés en « blocking » (empêchent une génération valable) et
     * « warnings » (à vérifier). Sert à la fois de garde-fou à la génération et
     * de checklist affichée sur la fiche du bail.
     *
     * Fondements : loi n° 89-462 du 6 juillet 1989 (art. 3 mentions obligatoires,
     * art. 8-1 charges, art. 17-1 révision IRL, art. 22 dépôt de garantie,
     * art. 25-3 et s. bail meublé) ; loi ALUR n° 2014-366 ; décret n° 2015-981.
     *
     * @return array{blocking:string[],warnings:string[]}
     */
    public static function contractIssues(array $lease, array $settings): array
    {
        $blocking = [];
        $warnings = [];

        // — Bailleur (art. 3 : identité et domicile du bailleur) —
        if (trim((string)($settings['landlord_name'] ?? '')) === '')
            $blocking[] = 'Coordonnées du bailleur : le nom est manquant (Paramètres).';
        if (trim((string)($settings['landlord_address'] ?? '')) === '')
            $blocking[] = 'Coordonnées du bailleur : l’adresse est manquante (Paramètres).';
        $ville = trim((string)($settings['signature_city'] ?? ($settings['landlord_city'] ?? '')));
        if ($ville === '')
            $blocking[] = 'Ville de signature manquante (Paramètres) — nécessaire pour la mention « Fait à … ».';

        // — Locataire (art. 3 : identité du locataire) —
        if (trim((string)($lease['first_name'] ?? '') . ($lease['last_name'] ?? '')) === '')
            $blocking[] = 'Identité du locataire manquante.';

        // — Logement (art. 3 + loi ALUR : désignation et surface habitable) —
        $adresse = trim((string)($lease['address'] ?? '') . (string)($lease['city'] ?? ''));
        if ($adresse === '' && trim((string)($lease['property_label'] ?? '')) === '')
            $blocking[] = 'Adresse du logement manquante sur le bien.';
        if (empty($lease['surface_m2']))
            $blocking[] = 'Surface habitable manquante (obligatoire — loi ALUR).';
        if (empty($lease['rooms']))
            $warnings[] = 'Nombre de pièces non renseigné sur le bien.';
        // Mentions du bail type (décret n° 2015-587) saisies dans le configurateur du bien.
        if ((int) ($lease['contract_version'] ?? 1) >= 2 && !empty($lease['property_id']) && ($bien = Property::find((int) $lease['property_id']))) {
            $manque = [];
            foreach (Property::checklist($bien) as $c) {
                if ($c['required'] && !$c['ok'] && $c['step'] < 6 && !str_contains($c['label'], '(PNO)') && !in_array($c['label'], ['Adresse complète du logement', 'Surface habitable', 'Nombre de pièces principales'], true)) $manque[] = mb_strtolower(mb_substr($c['label'], 0, 1)) . mb_substr($c['label'], 1);
            }
            if ($manque) $warnings[] = 'Mentions du logement à compléter (Biens → Configurer) : ' . implode(', ', $manque) . '. Elles figurent « à préciser » dans le bail.';
            foreach (Property::warnings($bien) as $w) $warnings[] = $w;
        }

        // — Conditions financières (art. 3, 17-1) —
        if ((float)($lease['rent_amount'] ?? 0) <= 0)
            $blocking[] = 'Loyer hors charges manquant ou nul.';
        if (empty($lease['start_date']))
            $blocking[] = 'Date de début du bail manquante.';

        // — Dépôt de garantie (art. 25-6 meublé : max 2 mois de loyer HC) —
        $rent = (float)($lease['rent_amount'] ?? 0);
        $deposit = (float)($lease['deposit_amount'] ?? 0);
        if ($rent > 0 && $deposit > 2 * $rent + 0.001)
            $warnings[] = sprintf('Dépôt de garantie (%s) supérieur au maximum légal de 2 mois de loyer HC (%s).',
                euros($deposit), euros(2 * $rent));

        // — Garant : cohérence bail / acte de cautionnement (art. 22-1) —
        foreach (self::guarantors($lease) as $i => $g) {
            if (empty($g['max_amount']))
                $warnings[] = sprintf('Garant « %s » : montant maximal garanti non renseigné (recommandé).', $g['name']);
        }

        // — Garantie Visale (Action Logement) —
        if (($lease['guarantee_type'] ?? '') === 'visale') {
            if (trim((string) ($lease['visale_visa_number'] ?? '')) === '')
                $warnings[] = 'Visale : numéro de visa du locataire non renseigné.';
            if (trim((string) ($lease['visale_contract_number'] ?? '')) === '')
                $warnings[] = 'Visale : numéro du contrat de cautionnement non renseigné — à signer sur visale.fr avant la signature du bail.';
            $expiry = $lease['visale_visa_expiry'] ?? null;
            $signDate = $lease['signature_date'] ?: ($lease['start_date'] ?? null);
            if ($expiry && $signDate && $expiry < $signDate)
                $warnings[] = 'Visale : le visa expire (' . fdate($expiry) . ') avant la signature du bail — il doit être valide à la signature.';
            $max = $lease['visale_max_rent'] ?? null;
            $loyerCc = (float) ($lease['rent_amount'] ?? 0) + (float) ($lease['charges_amount'] ?? 0);
            if ($max !== null && $max !== '' && $loyerCc > (float) $max + 0.001)
                $warnings[] = sprintf('Visale : loyer charges comprises (%s) supérieur au loyer maximum couvert par le visa (%s).',
                    euros($loyerCc), euros((float) $max));
        }

        // — Annexes remises séparément (rappel, non bloquant) —
        // Documents légaux du logement (DPE, ERP, notice…) : présents et en cours de validité ?
        foreach (PropertyDocument::issues((int) ($lease['property_id'] ?? 0), ($lease['signature_date'] ?? null) ?: ($lease['start_date'] ?? null)) as $w)
            $warnings[] = $w;

        return ['blocking' => $blocking, 'warnings' => $warnings];
    }

    /** Étapes de la vie d'un bail (fiche bail, accueil « À faire »). */
    public const STEPS = [
        'preparer'  => 'Préparer',
        'dossier'   => 'Dossier locataire',
        'signature' => 'Signature',
        'entree'    => 'Entrée',
        'location'  => 'En cours',
        'sortie'    => 'Sortie',
    ];

    /**
     * État de chaque étape d'un bail.
     * state : done (✔), todo (à faire), alert (bloquant / en retard), idle (pas encore concerné).
     * @return array{steps: array<string, array{label:string,state:string,note:string}>, current: string}
     */
    public static function journey(array $l, array $settings, ?array $payments = null): array
    {
        $payments ??= Payment::forLease((int) $l['id']);
        $st = [];
        $set = function (string $k, string $state, string $note = '') use (&$st) {
            $st[$k] = ['label' => self::STEPS[$k], 'state' => $state, 'note' => $note];
        };

        $issues = $l['lease_type'] === 'meuble' ? self::contractIssues($l, $settings) : ['blocking' => [], 'warnings' => []];
        $issues['blocking']
            ? $set('preparer', 'alert', count($issues['blocking']) . ' point(s) à corriger')
            : $set('preparer', 'done', $issues['warnings'] ? count($issues['warnings']) . ' point(s) à vérifier' : '');

        $signed = LeaseSignature::isSigned($l, $settings);
        $missing = $signed || !empty($l['signed_offline_date']) ? [] : Checklist::missingTenantDocs($l);
        $missing ? $set('dossier', 'todo', count($missing) . ' pièce(s) à valider') : $set('dossier', 'done');

        if ($signed) {
            $set('signature', 'done');
        } else {
            $valid = LeaseSignature::forLease((int) $l['id']) ? LeaseSignature::valid($l, $settings) : [];
            $set('signature', 'todo', $valid ? 'signé par ' . implode(' et ', array_map(fn($r) => mb_strtolower(LeaseSignature::ROLES[$r] ?? $r), array_keys($valid))) : 'à signer');
        }

        $edls = Inspection::forLease((int) $l['id']);
        $todoIn = [];
        $in = $edls['entree'] ?? null;
        $inPaper = !$in && in_array('etat_lieux_entree', Checklist::checkedKeys((int) $l['id']), true);
        if (!$in && !$inPaper) $todoIn[] = 'état des lieux';
        elseif ($in && !Inspection::isComplete($in, $l, $settings)) $todoIn[] = 'état des lieux à signer';
        if ((float) $l['deposit_amount'] > 0 && empty($l['deposit_paid_date'])) $todoIn[] = 'dépôt';
        $todoIn ? $set('entree', 'todo', implode(' · ', $todoIn)) : $set('entree', 'done');

        $late = array_filter($payments, fn($p) => $p['status'] !== 'paid' && !empty($p['due_date']) && $p['due_date'] < date('Y-m-d'));
        $phase = self::phase($l);
        if ($late) $set('location', 'alert', count($late) . ' loyer(s) en retard');
        elseif ($phase['key'] === 'a_venir') $set('location', 'idle', 'débute le ' . fdate($l['start_date']));
        else $set('location', 'done', 'loyers à jour');

        if (empty($l['termination_date']) && $phase['key'] !== 'termine') {
            $set('sortie', 'idle');
        } else {
            $out = $edls['sortie'] ?? null;
            $out && Inspection::isComplete($out, $l, $settings)
                ? $set('sortie', 'done', 'fin le ' . fdate($l['termination_date']))
                : $set('sortie', 'todo', 'fin le ' . fdate($l['termination_date']) . ($out ? ' · état des lieux à signer' : ' · état des lieux à faire'));
        }

        $current = 'location';
        foreach (['preparer', 'dossier', 'signature', 'entree'] as $k) {
            if ($st[$k]['state'] !== 'done') { $current = $k; break; }
        }
        if ($current === 'location' && $st['sortie']['state'] !== 'idle' && $st['location']['state'] !== 'alert') $current = 'sortie';
        return ['steps' => $st, 'current' => $current];
    }
}
