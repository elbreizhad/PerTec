<?php
/**
 * Classe SMTP simple pour Pertec
 * Envoie des emails via SMTP sans dépendance externe
 *
 * Le contenu vient souvent de visiteurs : le corps part toujours en base64 (aucune ligne
 * du message ne peut être prise pour une commande SMTP) et les en-têtes n'acceptent
 * jamais de retour à la ligne.
 */

/** Refus définitif du serveur (adresse inexistante, message rejeté…) : inutile de réessayer autrement. */
class PertecSmtpRefus extends Exception {}

class PertecMailer {
    private $host;
    private $port;
    private $user;
    private $pass;
    private $from;
    private $fromName;
    private $socket;
    /** Le message a été transmis en entier : le renvoyer risquerait un doublon. */
    private $transmis = false;
    /** Raison du dernier échec, en clair. */
    public $erreur = '';

    public function __construct($settings = []) {
        $this->host = $settings['smtp_host'] ?? '';
        $this->port = (int)($settings['smtp_port'] ?? 587);
        $this->user = $settings['smtp_user'] ?? '';
        $this->pass = $settings['smtp_pass'] ?? '';
        $this->from = self::ligne($settings['smtp_from'] ?? $settings['contact_email'] ?? '');
        $this->fromName = $settings['smtp_from_name'] ?? $settings['site_name'] ?? 'Pertec';
    }

    /**
     * Vérifie si SMTP est configuré
     */
    public function isConfigured() {
        return !empty($this->host) && !empty($this->user) && !empty($this->pass);
    }

    /** Valeur d'en-tête sur une seule ligne, sans caractère de contrôle. */
    private static function ligne($s): string {
        return trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', (string) $s));
    }

    /** Texte d'en-tête, encodé s'il contient des accents. */
    private static function entete($s): string {
        $s = self::ligne($s);
        return preg_match('/[^\x20-\x7e]/', $s) ? mb_encode_mimeheader($s, 'UTF-8', 'B', "\r\n") : $s;
    }

    /** « Nom <adresse> » ou « adresse » ; chaîne vide si l'adresse n'est pas valide. */
    private static function adresse($s): string {
        $s = self::ligne($s);
        $nom = '';
        if (preg_match('/^(.*)<([^<>]*)>$/', $s, $m)) {
            $nom = trim($m[1], " \"");
            $s = trim($m[2]);
        }
        if (!filter_var($s, FILTER_VALIDATE_EMAIL)) {
            return '';
        }
        if ($nom === '') {
            return $s;
        }
        $nom = preg_match('/[^\x20-\x7e]/', $nom) ? self::entete($nom) : '"' . str_replace(['\\', '"'], '', $nom) . '"';
        return "$nom <$s>";
    }

    /**
     * Envoie un email
     *
     * $pieces : pièces jointes, chacune ['nom' => 'fichier.pdf', 'type' => 'application/pdf', 'contenu' => binaire]
     * $options : 'entetes' => ['Nom' => 'valeur'] en-têtes en plus (Message-ID, List-Unsubscribe…)
     *            'sans_repli' => true : si le serveur SMTP échoue, ne pas réessayer avec mail()
     */
    public function send($to, $subject, $body, $replyTo = null, $html = null, array $pieces = [], array $options = []) {
        $this->erreur = '';
        $this->transmis = false;
        $to = self::ligne($to);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->erreur = 'Adresse du destinataire invalide.';
            return false;
        }
        $base64 = "Content-Transfer-Encoding: base64\r\n";

        // Version HTML (prospection, devis) : message en deux parties, texte et HTML
        if ($html !== null) {
            $boundary = 'pertec_' . bin2hex(random_bytes(8));
            $type = "multipart/alternative; boundary=\"$boundary\"";
            $encodage = '';
            $body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\n$base64\r\n"
                . chunk_split(base64_encode($body))
                . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\n$base64\r\n"
                . chunk_split(base64_encode($html))
                . "--$boundary--";
        } else {
            $type = 'text/plain; charset=UTF-8';
            $encodage = $base64;
            $body = rtrim(chunk_split(base64_encode($body)));
        }
        // Pièces jointes : le message devient multipart/mixed (corps + fichiers)
        if ($pieces) {
            $mixte = 'pertec_m_' . bin2hex(random_bytes(8));
            $corps = "--$mixte\r\nContent-Type: $type\r\n$encodage\r\n" . $body . "\r\n";
            foreach ($pieces as $p) {
                $nom = preg_replace('/[^A-Za-z0-9._-]/', '_', $p['nom']);
                $corps .= "--$mixte\r\nContent-Type: " . self::ligne($p['type'] ?? 'application/octet-stream') . "; name=\"$nom\"\r\n"
                    . "Content-Transfer-Encoding: base64\r\nContent-Disposition: attachment; filename=\"$nom\"\r\n\r\n"
                    . chunk_split(base64_encode($p['contenu']));
            }
            $body = $corps . "--$mixte--";
            $type = "multipart/mixed; boundary=\"$mixte\"";
            $encodage = '';
        }

        // En-têtes communs aux deux modes d'envoi (To et Subject sont ajoutés par mail() lui-même)
        $domaine = substr((string) strrchr($this->from, '@'), 1) ?: 'pertec.fr';
        $entetes = 'From: ' . (self::adresse($this->fromName . " <{$this->from}>") ?: $this->from) . "\r\n";
        $reponse = $replyTo ? self::adresse($replyTo) : '';
        if ($reponse !== '') {
            $entetes .= "Reply-To: $reponse\r\n";
        }
        $plus = ($options['entetes'] ?? []) + ['Message-ID' => '<' . bin2hex(random_bytes(16)) . "@$domaine>"];
        foreach ($plus as $nom => $valeur) {
            $entetes .= preg_replace('/[^A-Za-z0-9-]/', '', $nom) . ': ' . self::ligne($valeur) . "\r\n";
        }
        $entetes .= "MIME-Version: 1.0\r\nContent-Type: $type\r\n$encodage";
        $entetes .= 'Date: ' . date('r') . "\r\n";
        $subject = self::entete($subject);

        // Si SMTP pas configuré, utiliser mail()
        if (!$this->isConfigured()) {
            return $this->sendWithMail($to, $subject, $body, $entetes);
        }

        try {
            $this->sendWithSmtp($to, $subject, $body, $entetes);
            return true;
        } catch (Exception $e) {
            $this->erreur = self::ligne($e->getMessage());
            error_log('SMTP Error: ' . $this->erreur);
            if (is_resource($this->socket)) {
                fclose($this->socket);
            }
            // Serveur injoignable : on tente mail(). Mais pas si l'adresse est refusée, ni si le message est déjà parti.
            if ($e instanceof PertecSmtpRefus || $this->transmis || !empty($options['sans_repli'])) {
                return false;
            }
            return $this->sendWithMail($to, $subject, $body, $entetes);
        }
    }

    /**
     * Envoi via SMTP (exception en cas d'échec)
     */
    private function sendWithSmtp(string $to, string $subject, string $body, string $entetes): void {
        // Connexion
        $this->socket = @fsockopen(
            ($this->port == 465 ? 'ssl://' : '') . $this->host,
            $this->port,
            $errno,
            $errstr,
            30
        );

        if (!$this->socket) {
            throw new Exception("Connexion SMTP impossible: $errstr ($errno)");
        }

        stream_set_timeout($this->socket, 30);
        $this->getResponse();

        // EHLO
        $this->sendCommand("EHLO " . gethostname());

        // STARTTLS pour port 587 : sans chiffrement, le mot de passe n'est pas envoyé
        if ($this->port == 587) {
            $this->sendCommand("STARTTLS");
            if (!@stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new Exception('Connexion SMTP non chiffrée (STARTTLS refusé)');
            }
            $this->sendCommand("EHLO " . gethostname());
        }

        // AUTH LOGIN
        $this->sendCommand("AUTH LOGIN");
        $this->sendCommand(base64_encode($this->user));
        $this->sendCommand(base64_encode($this->pass));

        // Enveloppe : ici, un code 5xx est un refus définitif
        $this->sendCommand("MAIL FROM:<{$this->from}>", true);
        $this->sendCommand("RCPT TO:<$to>", true);
        $this->sendCommand("DATA", true);

        // Message : retours à la ligne CRLF, et point doublé en début de ligne (RFC 5321)
        $message = "To: $to\r\nSubject: $subject\r\n" . $entetes . "\r\n" . $body;
        $message = preg_replace('/\r\n|\r|\n/', "\r\n", $message);
        $message = preg_replace('/^\./m', '..', $message);
        $this->transmis = true;
        $this->sendCommand($message . "\r\n.", true);

        // Le message est accepté : une erreur à la déconnexion n'y change rien
        @fwrite($this->socket, "QUIT\r\n");
        fclose($this->socket);
    }

    /**
     * Envoi via mail() (fallback)
     */
    private function sendWithMail(string $to, string $subject, string $body, string $entetes): bool {
        $ok = @mail($to, $subject, $body, rtrim($entetes) . "\r\nX-Mailer: PHP");
        if (!$ok && $this->erreur === '') {
            $this->erreur = 'La fonction mail() du serveur a échoué.';
        }
        return $ok;
    }

    /**
     * Envoie une commande SMTP
     */
    private function sendCommand(string $command, bool $enveloppe = false): string {
        $donnees = $command . "\r\n";
        while ($donnees !== '') {
            $n = @fwrite($this->socket, $donnees);
            if (!$n) {
                throw new Exception('Connexion SMTP interrompue');
            }
            $donnees = (string) substr($donnees, $n);
        }
        return $this->getResponse($enveloppe);
    }

    /**
     * Lit la réponse SMTP
     */
    private function getResponse(bool $enveloppe = false): string {
        $response = '';
        while ($line = fgets($this->socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) == ' ') break;
        }

        $code = (int)substr($response, 0, 3);

        if ($code >= 500 && $enveloppe) {
            throw new PertecSmtpRefus("Refusé par le serveur : $response");
        }
        if ($code < 200 || $code >= 400) {
            throw new Exception($response === '' ? 'Pas de réponse du serveur SMTP' : "Erreur SMTP: $response");
        }

        return $response;
    }
}
