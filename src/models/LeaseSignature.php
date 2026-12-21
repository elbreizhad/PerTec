<?php
declare(strict_types=1);

/**
 * Signature électronique simple du bail (art. 1366-1367 du Code civil).
 *
 * Chaque partie signe en dessinant sa signature. On conserve la preuve :
 * image, nom, date, adresse IP, navigateur et empreinte SHA-256 du contrat
 * tel qu'il a été signé. Si le bail est modifié ensuite, l'empreinte change :
 * les signatures ne sont plus valables pour la nouvelle version.
 * Quand les deux parties ont signé, le PDF signé est archivé tel quel.
 */
class LeaseSignature
{
    public const ROLES = ['bailleur' => 'Le bailleur', 'locataire' => 'Le locataire'];
    public const TOKEN_DAYS = 30;

    /** Informations « extérieures » au bail affichées dans le contrat, figées à la signature. */
    private const SNAPSHOT_LEASE = ['address', 'postal_code', 'city', 'surface_m2', 'rooms', 'property_type', 'property_label',
        'first_name', 'last_name', 'email', 'phone'];
    private const SNAPSHOT_SETTINGS = ['landlord_name', 'landlord_address', 'landlord_city', 'landlord_email', 'landlord_phone',
        'landlord_siret', 'signature_city', 'irl_quarter', 'irl_year'];

    /** Photographie des informations du bien, du locataire et du bailleur (données actuelles). */
    public static function snapshot(array $lease, array $settings): array
    {
        $out = ['lease' => [], 'settings' => [], 'property' => null];
        foreach (self::SNAPSHOT_LEASE as $k) $out['lease'][$k] = $lease[$k] ?? null;
        foreach (self::SNAPSHOT_SETTINGS as $k) $out['settings'][$k] = $settings[$k] ?? null;
        $p = !empty($lease['property_id']) ? Property::find((int) $lease['property_id']) : null;
        if ($p) {
            unset($p['inspection_template'], $p['notes']);
            $out['property'] = $p;
        }
        return $out;
    }

    /**
     * Données à afficher dans le contrat : celles figées à la signature si le bail a été signé,
     * sinon les données actuelles. Appelé en tête des modèles de contrat.
     * @return array{0: array, 1: array} [bail, réglages]
     */
    public static function frozen(array $lease, array $settings): array
    {
        $snap = !empty($lease['contract_snapshot']) ? json_decode((string) $lease['contract_snapshot'], true) : null;
        if (!is_array($snap)) return [$lease, $settings];
        foreach ((array) ($snap['lease'] ?? []) as $k => $v) {
            if ($v === null) unset($lease[$k]); else $lease[$k] = $v;
        }
        foreach ((array) ($snap['settings'] ?? []) as $k => $v) {
            if ($v === null) unset($settings[$k]); else $settings[$k] = $v;
        }
        if (!empty($snap['property'])) $lease['_property'] = $snap['property'];
        return [$lease, $settings];
    }

    /** Fige les informations actuelles dans le bail (ou les libère avec null). */
    private static function storeSnapshot(int $leaseId, ?array $snap): void
    {
        try {
            Database::update('leases', ['contract_snapshot' => $snap ? json_encode($snap, JSON_UNESCAPED_UNICODE) : null], 'id = :id', ['id' => $leaseId]);
        } catch (Throwable $e) {
            // migration pas encore appliquée
        }
    }

    /**
     * Informations modifiées depuis la signature (libellés), pour prévenir le bailleur
     * que le bail signé garde les anciennes.
     */
    public static function changedSinceSignature(array $lease, array $settings): array
    {
        $snap = !empty($lease['contract_snapshot']) ? json_decode((string) $lease['contract_snapshot'], true) : null;
        if (!is_array($snap)) return [];
        $labels = ['address' => 'adresse', 'postal_code' => 'code postal', 'city' => 'ville', 'surface_m2' => 'surface',
            'rooms' => 'nombre de pièces', 'property_type' => 'type de bien', 'property_label' => 'nom du bien',
            'first_name' => 'prénom du locataire', 'last_name' => 'nom du locataire', 'email' => 'email du locataire', 'phone' => 'téléphone du locataire'];
        $out = [];
        foreach ((array) ($snap['lease'] ?? []) as $k => $v) {
            if ((string) $v !== (string) ($lease[$k] ?? '') && isset($labels[$k])) $out[] = $labels[$k];
        }
        foreach ((array) ($snap['settings'] ?? []) as $k => $v) {
            if ((string) $v !== (string) ($settings[$k] ?? '')) { $out[] = 'coordonnées du bailleur'; break; }
        }
        return array_values(array_unique($out));
    }

    public static function template(array $lease): string
    {
        return $lease['lease_type'] === 'meuble' ? 'documents/contrat_meuble' : 'documents/contrat';
    }

    /** Empreinte du contrat (rendu sans les signatures). */
    public static function contractHash(array $lease, array $settings): string
    {
        $html = render_template(self::template($lease), ['lease' => $lease, 'settings' => $settings, 'forPdf' => true, 'forHash' => true]);
        return hash('sha256', $html);
    }

    /** Signatures enregistrées, indexées par rôle. */
    public static function forLease(int $leaseId): array
    {
        try {
            $out = [];
            foreach (Database::all('SELECT * FROM lease_signatures WHERE lease_id = ?', [$leaseId]) as $r) $out[$r['role']] = $r;
            return $out;
        } catch (Throwable $e) {
            return [];
        }
    }

    /** Signatures valables pour la version actuelle du contrat. */
    public static function valid(array $lease, array $settings): array
    {
        $all = self::forLease((int) $lease['id']);
        if (!$all) return [];
        // Cache par requête : le contrat affiche les signatures à plusieurs endroits.
        static $cache = [];
        $key = (int) $lease['id'] . ':' . md5(serialize([$lease, $settings, $all]));
        if (!isset($cache[$key])) {
            $hash = self::contractHash($lease, $settings);
            $cache[$key] = array_filter($all, fn($s) => hash_equals($s['doc_hash'], $hash));
            // Bail signé avant l'existence de la photographie : on la prend maintenant, tant que le contrat
            // correspond encore à la signature (les modifications suivantes du bien ne l'invalideront plus).
            if ($cache[$key] && empty($lease['contract_snapshot']) && array_key_exists('contract_snapshot', $lease)) {
                self::storeSnapshot((int) $lease['id'], self::snapshot($lease, $settings));
            }
        }
        return $cache[$key];
    }

    /**
     * Enregistre la signature d'une partie, puis archive le PDF signé si les deux ont signé.
     * @return bool true si le bail est désormais signé par les deux parties
     * @throws RuntimeException
     */
    public static function sign(array $lease, string $role, string $name, string $image): bool
    {
        if (!isset(self::ROLES[$role])) throw new RuntimeException('Rôle de signataire inconnu.');
        $name = trim(mb_substr($name, 0, 150));
        if ($name === '') throw new RuntimeException('Indiquez le nom du signataire.');
        $prefix = 'data:image/png;base64,';
        $raw = str_starts_with($image, $prefix) ? base64_decode(substr($image, strlen($prefix)), true) : false;
        if ($raw === false || substr($raw, 0, 8) !== "\x89PNG\r\n\x1a\n" || strlen($image) > 400000) {
            throw new RuntimeException('Signature invalide : merci de la redessiner.');
        }

        // Le locataire signe une fois toutes ses pièces validées par le bailleur (checklist du bail).
        if ($role === 'locataire' && empty(self::valid($lease, Setting::all())['locataire']) && ($missing = Checklist::missingTenantDocs($lease))) {
            throw new RuntimeException('le bail pourra être signé quand le bailleur aura validé ces documents : ' . implode(', ', $missing) . '.');
        }

        // La date de signature figure dans le contrat (« Fait à …, le … ») : on la fixe à la 1re signature.
        if (empty($lease['signature_date'])) {
            Database::update('leases', ['signature_date' => date('Y-m-d')], 'id = :id', ['id' => (int) $lease['id']]);
            $lease = Lease::find((int) $lease['id']);
        }
        $settings = Setting::all();
        // Aucune signature valable : on fige les informations actuelles (bien, locataire, bailleur)
        // dans cette version du bail avant de calculer son empreinte.
        if (!self::valid($lease, $settings)) {
            self::storeSnapshot((int) $lease['id'], null);
            $lease['contract_snapshot'] = null;
            $snap = self::snapshot($lease, $settings);
            self::storeSnapshot((int) $lease['id'], $snap);
            $lease = Lease::find((int) $lease['id']) ?? $lease;
        }
        $hash = self::contractHash($lease, $settings);

        Database::query('DELETE FROM lease_signatures WHERE lease_id = ? AND role = ?', [(int) $lease['id'], $role]);
        Database::insert('lease_signatures', [
            'lease_id'    => (int) $lease['id'],
            'role'        => $role,
            'signer_name' => $name,
            'image'       => $image,
            'signed_at'   => date('Y-m-d H:i:s'),
            'ip'          => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            'user_agent'  => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
            'doc_hash'    => $hash,
        ]);

        if (count(self::valid($lease, $settings)) === count(self::ROLES)) {
            self::archive($lease, $settings);
            return true;
        }
        return false;
    }

    /** Génère et archive le PDF signé. */
    private static function archive(array $lease, array $settings): void
    {
        if (!Pdf::available()) return;
        $pdf = Pdf::renderDocument(self::template($lease), ['lease' => $lease, 'settings' => $settings]);
        Database::query('DELETE FROM lease_signed_pdf WHERE lease_id = ?', [(int) $lease['id']]);
        Database::insert('lease_signed_pdf', ['lease_id' => (int) $lease['id'], 'pdf' => $pdf, 'sha256' => hash('sha256', $pdf)]);
    }

    public static function signedPdf(int $leaseId): ?array
    {
        try {
            return Database::one('SELECT * FROM lease_signed_pdf WHERE lease_id = ?', [$leaseId]);
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Bail signé ? Signatures électroniques valables des deux parties, ou bail déclaré
     * signé hors de l'application (papier…) par le bailleur.
     */
    public static function isSigned(array $lease, array $settings): bool
    {
        return !empty($lease['signed_offline_date']) || count(self::valid($lease, $settings)) === count(self::ROLES);
    }

    /** Le locataire a-t-il signé (électroniquement ou hors application) ? */
    public static function tenantSigned(array $lease, array $settings): bool
    {
        return !empty($lease['signed_offline_date']) || isset(self::valid($lease, $settings)['locataire']);
    }

    /**
     * Le bailleur confirme que le contrat n'a pas changé sur le fond : les signatures existantes
     * sont rattachées à la version actuelle (l'empreinte d'origine est conservée pour la preuve).
     * Aucune nouvelle signature n'est demandée au locataire.
     * @return int nombre de signatures revalidées
     */
    public static function revalidate(int $leaseId): int
    {
        $lease = Lease::find($leaseId);
        if (!$lease || !self::forLease($leaseId)) return 0;
        $settings = Setting::all();
        // Les informations actuelles (bien, locataire, bailleur) sont figées dans cette version.
        self::storeSnapshot($leaseId, null);
        $lease['contract_snapshot'] = null;
        self::storeSnapshot($leaseId, self::snapshot($lease, $settings));
        $lease = Lease::find($leaseId);
        $hash = self::contractHash($lease, $settings);
        $n = 0;
        foreach (self::forLease($leaseId) as $sg) {
            if (hash_equals($sg['doc_hash'], $hash)) continue;
            Database::query(
                'UPDATE lease_signatures SET original_hash = COALESCE(original_hash, doc_hash), doc_hash = ?, revalidated_at = NOW() WHERE id = ?',
                [$hash, $sg['id']]
            );
            $n++;
        }
        if (count(self::forLease($leaseId)) === count(self::ROLES) && !self::signedPdf($leaseId)) self::archive($lease, $settings);
        return $n;
    }

    /** Bail signé hors application : date (null pour retirer) et, éventuellement, le scan du bail signé. */
    public static function markOffline(int $leaseId, ?string $date, array $file = []): void
    {
        Database::update('leases', ['signed_offline_date' => $date], 'id = :id', ['id' => $leaseId]);
        if ($date === null || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return;
        if ((int) $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
            throw new RuntimeException('Le fichier n\'a pas été reçu (taille maximale : ' . ini_get('upload_max_filesize') . ').');
        }
        $pdf = (string) file_get_contents($file['tmp_name']);
        if (!str_starts_with($pdf, '%PDF')) throw new RuntimeException('Le bail signé doit être un fichier PDF.');
        Database::query('DELETE FROM lease_signed_pdf WHERE lease_id = ?', [$leaseId]);
        Database::insert('lease_signed_pdf', ['lease_id' => $leaseId, 'pdf' => $pdf, 'sha256' => hash('sha256', $pdf)]);
    }

    /** Annule toutes les signatures (pour faire signer une nouvelle version). Le PDF archivé est conservé. */
    public static function reset(int $leaseId): void
    {
        Database::query('DELETE FROM lease_signatures WHERE lease_id = ?', [$leaseId]);
        self::storeSnapshot($leaseId, null); // la prochaine version reprend les informations à jour
    }

    /** Crée (ou renouvelle) le lien de signature à distance du locataire. */
    public static function newToken(int $leaseId): string
    {
        $token = bin2hex(random_bytes(32));
        Database::update('leases', [
            'sign_token'         => $token,
            'sign_token_expires' => date('Y-m-d H:i:s', strtotime('+' . self::TOKEN_DAYS . ' days')),
        ], 'id = :id', ['id' => $leaseId]);
        return $token;
    }

    /** Bail correspondant à un lien de signature valable, sinon null. */
    public static function leaseForToken(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) return null;
        $row = Database::one('SELECT id, sign_token, sign_token_expires FROM leases WHERE sign_token = ?', [$token]);
        if (!$row || !hash_equals((string) $row['sign_token'], $token) || strtotime((string) $row['sign_token_expires']) < time()) return null;
        return Lease::find((int) $row['id']);
    }

    /** Libellé lisible du navigateur et du système (ex. « Chrome 129 — Android »). */
    public static function deviceLabel(string $ua): string
    {
        if ($ua === '') return '—';
        $browser = 'Navigateur';
        foreach (['Edg' => 'Edge', 'OPR' => 'Opera', 'SamsungBrowser' => 'Samsung Internet', 'Firefox' => 'Firefox',
                  'CriOS' => 'Chrome', 'Chrome' => 'Chrome', 'Version' => 'Safari'] as $k => $name) {
            if (preg_match('#' . $k . '/(\d+)#', $ua, $m)) { $browser = $name . ' ' . $m[1]; break; }
        }
        $os = 'système inconnu';
        foreach (['iPhone' => 'iPhone', 'iPad' => 'iPad', 'Android' => 'Android', 'Windows' => 'Windows',
                  'Mac OS X' => 'macOS', 'Linux' => 'Linux'] as $k => $name) {
            if (str_contains($ua, $k)) { $os = $name; break; }
        }
        return $browser . ' — ' . $os;
    }

    /** URL absolue (pour l'email envoyé au locataire). */
    public static function absoluteUrl(string $path): string
    {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
        return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($path);
    }
}
