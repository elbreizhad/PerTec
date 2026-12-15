<?php
declare(strict_types=1);

class Property
{
    public const FIELDS = [
        'label','type','address','postal_code','city','surface_m2','rooms',
        'purchase_date','purchase_price','notary_fees','agency_fees','works_cost',
        'other_costs','loan_amount','loan_rate','loan_duration_months','loan_monthly','loan_start_date',
        'property_tax','insurance_year','charges_year','mgmt_fees_pct',
        'land_share_pct','amort_years_building','amort_years_furniture',
        'amort_years_works','accountant_fees','tax_regime','water_meter','enedis_pdl','notes',
        // Mentions du bail (configurateur)
        'floor','habitat_type','legal_regime','construction_period','other_parts','equipment',
        'private_annexes','common_areas','tic_access','heating_mode','heating_energy',
        'hot_water_mode','hot_water_energy','dpe_class','ges_class','energy_cost_min',
        'energy_cost_max','energy_cost_year','rent_control','rent_reference','rent_reference_max',
    ];

    /** Listes de choix des mentions obligatoires du bail (décret n° 2015-587). */
    public const HABITAT = ['collectif' => 'Immeuble collectif', 'individuel' => 'Maison individuelle'];
    public const REGIMES = ['copropriete' => 'Copropriété', 'monopropriete' => 'Monopropriété'];
    public const PERIODS = [
        'avant_1949' => 'Avant 1949', '1949_1974' => 'De 1949 à 1974', '1975_1989' => 'De 1975 à 1989',
        '1990_2005' => 'De 1990 à 2005', 'apres_2005' => 'Depuis 2005',
    ];
    public const MODES = ['individuel' => 'Individuel', 'collectif' => 'Collectif'];
    public const ENERGIES = [
        'electricite' => 'Électricité', 'gaz' => 'Gaz', 'pac' => 'Pompe à chaleur', 'fioul' => 'Fioul',
        'bois' => 'Bois / granulés', 'reseau' => 'Réseau de chaleur', 'solaire' => 'Solaire', 'autre' => 'Autre',
    ];
    public const DPE = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];

    /** Étapes du configurateur (ancre #etape-N du formulaire). */
    public const STEPS = [
        1 => 'Le logement',
        2 => 'Description',
        3 => 'Énergie et compteurs',
        4 => 'Achat et financement',
        5 => 'Charges et fiscalité',
        6 => 'Documents',
        7 => 'Vérification',
    ];

    /** Libellé d'une valeur de liste (ou la valeur brute). */
    public static function choice(array $list, $value): string
    {
        return $list[(string) $value] ?? (string) $value;
    }

    /**
     * Points de contrôle du bien : mentions obligatoires du bail, documents à remettre,
     * données utiles au suivi financier.
     * Chaque point : [step, label, ok (bool), required (bool), hint].
     */
    public static function checklist(array $p): array
    {
        $f = fn($k) => trim((string) ($p[$k] ?? '')) !== '';
        $n = fn($k) => (float) ($p[$k] ?? 0) > 0;
        $isHome = !in_array($p['type'] ?? '', ['parking', 'terrain', 'local commercial'], true);
        $out = [];
        $add = function (int $step, string $label, bool $ok, bool $required, string $hint = '') use (&$out) {
            $out[] = ['step' => $step, 'label' => $label, 'ok' => $ok, 'required' => $required, 'hint' => $hint];
        };

        $add(1, 'Adresse complète du logement', $f('address') && $f('postal_code') && $f('city'), true);
        if ($isHome) {
            $add(1, 'Type d\'habitat (immeuble collectif ou maison)', $f('habitat_type'), true);
            $add(1, 'Régime juridique de l\'immeuble (copropriété ou non)', $f('legal_regime'), true);
            $add(1, 'Période de construction', $f('construction_period'), true);
            $add(2, 'Surface habitable', $n('surface_m2'), true, 'Loi Carrez / Boutin : une surface sous-évaluée de plus de 5 % ouvre droit à une baisse de loyer.');
            $add(2, 'Nombre de pièces principales', $n('rooms'), true);
            $add(2, 'Éléments d\'équipement du logement', $f('equipment'), true, 'Cuisine équipée, installations sanitaires…');
            $add(2, 'Équipement d\'accès aux technologies de l\'information (fibre, ADSL, câble…)', $f('tic_access'), true);
            $add(3, 'Mode de production du chauffage', $f('heating_mode'), true);
            $add(3, 'Mode de production d\'eau chaude', $f('hot_water_mode'), true);
            $add(3, 'Classe énergie du DPE', $f('dpe_class'), true);
            $add(3, 'Montant estimé des dépenses annuelles d\'énergie (DPE)', $n('energy_cost_min') || $n('energy_cost_max'), false, 'Figure sur le DPE ; obligatoire dans les annonces.');
            $add(3, 'N° de compteur d\'eau', $f('water_meter'), false, 'Communiqué au locataire pour son abonnement.');
            $add(3, 'PDL Enedis', $f('enedis_pdl'), false, 'Communiqué au locataire pour son contrat d\'électricité.');
            $add(5, 'Zone d\'encadrement des loyers (oui / non)', ($p['rent_control'] ?? null) !== null && $p['rent_control'] !== '', true, 'Paris, Lille, Lyon, Villeurbanne, Montpellier, Bordeaux, Grenoble, Plaine Commune, Est Ensemble, Pays basque…');
            if ((int) ($p['rent_control'] ?? 0) === 1) {
                $add(5, 'Loyer de référence et loyer de référence majoré (€/m²)', $n('rent_reference') && $n('rent_reference_max'), true, 'À reporter dans le bail (arrêté préfectoral).');
            }
        }
        $add(4, 'Date et prix d\'achat', $f('purchase_date') && $n('purchase_price'), false, 'Bilan, rentabilité et amortissements.');
        if ($n('loan_amount')) {
            $add(4, 'Prêt : taux, durée et mensualité', $n('loan_rate') && $n('loan_duration_months') && $n('loan_monthly'), false);
        }
        $add(5, 'Taxe foncière annuelle', $n('property_tax'), false);
        $copro = ($p['legal_regime'] ?? '') === 'copropriete';
        $add(5, 'Assurance propriétaire non occupant (PNO)', $n('insurance_year'), $copro, $copro ? 'Obligatoire en copropriété (loi ALUR).' : 'Recommandée.');

        // Documents à remettre au locataire (dossier de diagnostic technique) : présents et en cours de validité.
        if (!empty($p['id']) && $isHome) {
            $have = [];
            foreach (PropertyDocument::current((int) $p['id']) as $d) {
                $exp = PropertyDocument::expiry($d);
                $have[$d['doc_type']] = $exp === null || $exp >= date('Y-m-d');
            }
            $types = PropertyDocument::types();
            $period = (string) ($p['construction_period'] ?? '');
            foreach (self::documentRules($period, $copro) as $t => $rule) {
                if ($rule === null) continue;
                $ok = $have[$t] ?? false;
                $hint = isset($have[$t]) && !$have[$t] ? 'Document expiré : à renouveler.' : $types[$t][1];
                $add(6, $types[$t][0], $ok, $rule === 'obligatoire', $hint);
            }
        }
        return $out;
    }

    /**
     * Documents à remettre au locataire selon le logement :
     * type => 'obligatoire' | 'si_concerne' | null (non concerné).
     */
    public static function documentRules(string $period, bool $copro): array
    {
        $before97 = in_array($period, ['avant_1949', '1949_1974', '1975_1989'], true);
        return [
            'dpe'         => 'obligatoire',
            'erp'         => 'obligatoire',
            'notice'      => 'obligatoire',
            'crep'        => $period === 'avant_1949' ? 'obligatoire' : null,
            'amiante'     => $before97 ? 'obligatoire' : ($period === '1990_2005' || $period === '' ? 'si_concerne' : null),
            'electricite' => 'si_concerne',
            'gaz'         => 'si_concerne',
            'copro'       => $copro ? 'si_concerne' : null,
            'bruit'       => 'si_concerne',
        ];
    }

    /** Alertes réglementaires (performance énergétique, décence). */
    public static function warnings(array $p): array
    {
        $out = [];
        $dpe = strtoupper((string) ($p['dpe_class'] ?? ''));
        if ($dpe === 'G') {
            $out[] = 'DPE G : logement non décent depuis le 1er janvier 2025. Il ne peut plus être loué (nouveau bail, renouvellement ou reconduction) sans travaux.';
        } elseif ($dpe === 'F') {
            $out[] = 'DPE F : loyer gelé (aucune révision ni augmentation) et location interdite à partir du 1er janvier 2028 sans travaux.';
        } elseif ($dpe === 'E') {
            $out[] = 'DPE E : location interdite à partir du 1er janvier 2034 sans travaux.';
        }
        return $out;
    }

    /** Avancement : [points obligatoires remplis, total obligatoires, liste des manquants]. */
    public static function completeness(array $p): array
    {
        $req = array_filter(self::checklist($p), fn($c) => $c['required']);
        $missing = array_values(array_filter($req, fn($c) => !$c['ok']));
        return [count($req) - count($missing), count($req), $missing];
    }

    public const TYPES = ['appartement','maison','studio','immeuble','parking','local commercial','terrain'];

    public static function all(): array
    {
        return Database::all('SELECT * FROM properties ORDER BY label');
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM properties WHERE id = ?', [$id]);
    }

    public static function fromRequest(): array
    {
        $nullableNum = ['energy_cost_min','energy_cost_max','energy_cost_year','rent_reference','rent_reference_max'];
        $choices = [
            'habitat_type' => self::HABITAT, 'legal_regime' => self::REGIMES, 'construction_period' => self::PERIODS,
            'heating_mode' => self::MODES, 'hot_water_mode' => self::MODES,
            'heating_energy' => self::ENERGIES, 'hot_water_energy' => self::ENERGIES,
        ];
        $numFields = ['surface_m2','rooms','purchase_price','notary_fees','agency_fees',
            'works_cost','other_costs','loan_amount','loan_rate','loan_duration_months',
            'loan_monthly','property_tax','insurance_year','charges_year','mgmt_fees_pct',
            'land_share_pct','amort_years_building','amort_years_furniture',
            'amort_years_works','accountant_fees'];
        $data = [];
        foreach (self::FIELDS as $f) {
            $v = post($f);
            if (isset($choices[$f])) {
                $data[$f] = isset($choices[$f][(string) $v]) ? (string) $v : null;
            } elseif (in_array($f, ['dpe_class', 'ges_class'], true)) {
                $v = strtoupper(trim((string) $v));
                $data[$f] = in_array($v, self::DPE, true) ? $v : null;
            } elseif ($f === 'rent_control') {
                $data[$f] = $v === '1' ? 1 : ($v === '0' ? 0 : null);
            } elseif (in_array($f, $nullableNum, true)) {
                $data[$f] = trim((string) $v) !== '' ? num($v) : null;
            } elseif (in_array($f, $numFields, true)) {
                $data[$f] = num($v);
            } elseif ($f === 'purchase_date' || $f === 'loan_start_date') {
                $data[$f] = $v ?: null;
            } elseif ($f === 'enedis_pdl') {
                // PDL : 14 chiffres, saisi souvent avec des espaces.
                $v = preg_replace('/\s+/', '', (string) $v);
                $data[$f] = $v !== '' ? $v : null;
            } elseif ($f === 'tax_regime') {
                $data[$f] = $v === 'micro' ? 'micro' : 'reel';
            } else {
                $data[$f] = $v !== null && trim((string) $v) !== '' ? trim((string) $v) : null;
            }
        }
        if ($data['type'] === null) $data['type'] = 'appartement';
        // Nom vide : on en déduit un de l'adresse (le nom n'est qu'un repère pour vous).
        if ($data['label'] === null) $data['label'] = trim(ucfirst($data['type']) . ' ' . ($data['address'] ?? $data['city'] ?? '')) ?: 'Bien sans nom';
        return $data;
    }

    public static function create(array $data): int
    {
        return Database::insert('properties', self::existingColumns($data));
    }

    public static function update(int $id, array $data): void
    {
        Database::update('properties', self::existingColumns($data), 'id = :id', ['id' => $id]);
    }

    /**
     * Ne garde que les colonnes présentes en base : si une mise à jour du schéma n'est pas
     * encore appliquée, le reste du formulaire est quand même enregistré.
     */
    private static function existingColumns(array $data): array
    {
        try {
            $cols = array_flip(array_column(Database::all('SHOW COLUMNS FROM properties'), 'Field'));
        } catch (Throwable $e) {
            return $data;
        }
        return array_intersect_key($data, $cols);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM properties WHERE id = ?', [$id]);
    }
}
