<?php
/**
 * Devis en PDF (pièce jointe de l'e-mail, téléchargement depuis /devis-voir et l'admin).
 * FPDF (includes/fpdf, licence libre) avec la police Helvetica intégrée : le texte est
 * converti en Windows-1252, qui couvre les accents, « », — et €.
 */
require_once __DIR__ . '/devis.php';
require_once __DIR__ . '/fpdf/fpdf.php';

class DevisPDF extends FPDF
{
    public string $pied = '';

    public static function t(string $s): string {
        $s = strtr($s, ["\u{202F}" => ' ', "\u{00A0}" => ' ', '’' => "'"]);
        $r = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $s);
        return $r === false ? mb_convert_encoding($s, 'Windows-1252', 'UTF-8') : $r;
    }

    public function couleur(string $hex, string $quoi = 'text'): void {
        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');
        match ($quoi) {
            'fill' => $this->SetFillColor($r, $g, $b),
            'draw' => $this->SetDrawColor($r, $g, $b),
            default => $this->SetTextColor($r, $g, $b),
        };
    }

    public function Footer(): void {
        $this->SetY(-14);
        $this->SetFont('Helvetica', '', 7.5);
        $this->couleur('#8a8f9c');
        $this->Cell(0, 4, self::t($this->pied), 0, 0, 'L');
        $this->SetX($this->lMargin);
        $this->Cell(0, 4, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }

    /** Nombre de lignes qu'occupera $txt dans une MultiCell de largeur $w (police courante). */
    public function nbLignes(float $w, string $txt): int {
        $max = $w - 2 * $this->cMargin;
        $n = 0;
        foreach (explode("\n", $txt) as $para) {
            $ligne = '';
            $n++;
            foreach (explode(' ', $para) as $mot) {
                $essai = $ligne === '' ? $mot : $ligne . ' ' . $mot;
                if ($this->GetStringWidth($essai) > $max && $ligne !== '') {
                    $n++;
                    $ligne = $mot;
                } else {
                    $ligne = $essai;
                }
            }
        }
        return $n;
    }
}

/** Nom de fichier proposé au client. */
function devis_pdf_nom(array $d): string {
    return 'Devis-Pertec-' . $d['numero'] . '.pdf';
}

/** Retourne le PDF du devis (contenu binaire). */
function devis_pdf(array $d): string {
    $t = fn($s) => DevisPDF::t((string) $s);
    $p = devis_prestataire();
    $c = $d['client'];
    $tot = $d['totaux'];

    $pdf = new DevisPDF('P', 'mm', 'A4');
    $pdf->SetTitle('Devis ' . $d['numero'] . ' - Pertec', true);
    $pdf->SetAuthor($p['nom'], true);
    $pdf->SetCreator('pertec.fr');
    $pdf->SetMargins(18, 18, 18);
    $pdf->SetAutoPageBreak(true, 20);
    $pdf->pied = $p['nom'] . ' · SIRET ' . $p['siret'] . ' · Devis ' . $d['numero'];
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $L = $pdf->GetPageWidth() - 36; // largeur utile

    // En-tête : prestataire à gauche, numéro à droite
    $y0 = $pdf->GetY();
    $pdf->SetFont('Helvetica', 'B', 20);
    $pdf->couleur('#0e0e16');
    $pdf->Cell($pdf->GetStringWidth('Per'), 9, 'Per');
    $pdf->couleur('#7c3aed');
    $pdf->Cell(30, 9, 'tec', 0, 1);
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->couleur('#565b6b');
    foreach ([$p['nom'], $p['activite'], $p['adresse'], $p['email'] . ' · ' . $p['site'], 'SIRET ' . $p['siret'] . ' · ' . $p['statut']] as $l) {
        $pdf->Cell(100, 4.6, $t($l), 0, 1);
    }
    $yFin = $pdf->GetY();
    $pdf->SetXY(18, $y0);
    $pdf->SetFont('Helvetica', 'B', 22);
    $pdf->couleur('#0e0e16');
    $pdf->Cell($L, 10, 'DEVIS', 0, 1, 'R');
    $pdf->SetFont('Helvetica', 'B', 10);
    $pdf->Cell($L, 5.5, $t('N° ' . $d['numero']), 0, 1, 'R');
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->couleur('#565b6b');
    $pdf->Cell($L, 4.6, $t('Du ' . devis_date_fr($d['date'])), 0, 1, 'R');
    $pdf->Cell($L, 4.6, $t('Valable jusqu\'au ' . devis_date_fr($d['validite'])), 0, 1, 'R');
    $pdf->SetY(max($yFin, $pdf->GetY()) + 7);

    // Bloc client
    $lignesClient = array_values(array_filter([
        $c['entreprise'] ? $c['nom'] : '',
        $c['email'] . ($c['telephone'] ? ' · ' . $c['telephone'] : ''),
        $c['ville'] ?? '',
    ]));
    $h = 6 + 6 + 5 * count($lignesClient) + 3;
    $pdf->couleur('#f6f5f1', 'fill');
    $pdf->Rect(18, $pdf->GetY(), $L, $h, 'F');
    $pdf->SetXY(22, $pdf->GetY() + 3);
    $pdf->SetFont('Helvetica', '', 8);
    $pdf->couleur('#565b6b');
    $pdf->Cell(0, 4, 'Pour', 0, 1);
    $pdf->SetX(22);
    $pdf->SetFont('Helvetica', 'B', 10.5);
    $pdf->couleur('#0e0e16');
    $pdf->Cell(0, 6, $t($c['entreprise'] ?: $c['nom']), 0, 1);
    $pdf->SetFont('Helvetica', '', 9.5);
    foreach ($lignesClient as $l) {
        $pdf->SetX(22);
        $pdf->Cell(0, 5, $t($l), 0, 1);
    }
    $pdf->Ln(9);

    // Tableau des lignes
    $wPrix = 34;
    $wDes = $L - $wPrix;
    $entete = function () use ($pdf, $wDes, $wPrix, $t) {
        $pdf->SetFont('Helvetica', 'B', 8.5);
        $pdf->couleur('#565b6b');
        $pdf->Cell($wDes, 6, $t('Désignation'), 0, 0);
        $pdf->Cell($wPrix, 6, 'Prix HT', 0, 1, 'R');
        $pdf->couleur('#0e0e16', 'draw');
        $pdf->SetLineWidth(0.5);
        $pdf->Line(18, $pdf->GetY(), 18 + $wDes + $wPrix, $pdf->GetY());
        $pdf->SetLineWidth(0.2);
    };
    $entete();
    foreach ($d['lignes'] as $ligne) {
        $pdf->SetFont('Helvetica', '', 8.5);
        $hauteur = 3 + 5.5 + 4.2 * $pdf->nbLignes($wDes, $t($ligne['detail'])) + 3;
        if ($pdf->GetY() + $hauteur > $pdf->GetPageHeight() - 22) {
            $pdf->AddPage();
            $entete();
        }
        $y = $pdf->GetY() + 3;
        $pdf->SetXY(18, $y);
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->couleur('#0e0e16');
        $pdf->Cell($wDes, 5.5, $t($ligne['libelle']), 0, 2);
        $pdf->SetFont('Helvetica', '', 8.5);
        $pdf->couleur('#565b6b');
        $pdf->MultiCell($wDes, 4.2, $t($ligne['detail']), 0, 'L');
        $yBas = $pdf->GetY() + 3;
        $pdf->SetXY(18 + $wDes, $y);
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->couleur('#0e0e16');
        $prix = devis_euros($ligne['montant']) . ($ligne['type'] === 'mensuel' ? ' / mois' : '');
        $pdf->Cell($wPrix, 5.5, $t($prix), 0, 0, 'R');
        $pdf->couleur('#e6e4de', 'draw');
        $pdf->Line(18, $yBas, 18 + $L, $yBas);
        $pdf->SetY($yBas);
    }
    $pdf->Ln(4);

    // Totaux
    $totaux = [];
    if ($tot['unique']) $totaux[] = ['Total à payer une fois', devis_euros($tot['unique']), true];
    if ($tot['mensuel']) $totaux[] = ['Total mensuel', devis_euros($tot['mensuel']) . ' / mois', true];
    if ($tot['acompte']) $totaux[] = ['dont acompte à la commande', devis_euros($tot['acompte']), false];
    if ($pdf->GetY() + 8 * count($totaux) + 10 > $pdf->GetPageHeight() - 22) {
        $pdf->AddPage();
    }
    foreach ($totaux as [$lib, $val, $fort]) {
        $pdf->SetX(18 + $L - 100);
        $pdf->SetFont('Helvetica', '', $fort ? 10 : 9);
        $pdf->couleur($fort ? '#0e0e16' : '#565b6b');
        $pdf->Cell(60, 7, $t($lib), 0, 0);
        $pdf->SetFont('Helvetica', $fort ? 'B' : '', $fort ? 12 : 9);
        $pdf->Cell(40, 7, $t($val), 0, 1, 'R');
    }
    $pdf->SetFont('Helvetica', '', 8);
    $pdf->couleur('#565b6b');
    $pdf->Cell($L, 5, $t(devis_tarifs()['config']['tva_mention']), 0, 1, 'R');
    $pdf->Ln(6);

    // Conditions
    $pdf->SetFont('Helvetica', 'B', 9.5);
    $pdf->couleur('#0e0e16');
    $pdf->Cell(0, 6, 'Conditions', 0, 1);
    $pdf->SetFont('Helvetica', '', 8.5);
    $pdf->couleur('#2a2b36');
    foreach ($d['conditions'] as $cond) {
        $pdf->SetX(18);
        $pdf->Cell(4, 4.4, chr(149));
        $pdf->MultiCell($L - 4, 4.4, $t($cond), 0, 'L');
        $pdf->Ln(1);
    }
    $pdf->Ln(5);

    // Acceptation
    if ($pdf->GetY() + 30 > $pdf->GetPageHeight() - 22) {
        $pdf->AddPage();
    }
    $y = $pdf->GetY();
    $demi = ($L - 8) / 2;
    $pdf->SetFont('Helvetica', '', 8.5);
    $pdf->couleur('#565b6b');
    $pdf->MultiCell($demi, 4.4, $t('Pour accepter ce devis : répondez simplement à l\'e-mail qui vous l\'a envoyé, ou renvoyez-le daté et signé avec la mention « Bon pour accord ».'), 0, 'L');
    $pdf->couleur('#b9b6ad', 'draw');
    $pdf->Rect(18 + $demi + 8, $y, $demi, 28);
    $pdf->SetXY(18 + $demi + 11, $y + 3);
    $pdf->couleur('#0e0e16');
    $pdf->Cell($demi - 6, 4.4, $t('Date, signature et « Bon pour accord » :'));

    return $pdf->Output('S');
}
