<?php
declare(strict_types=1);

/**
 * Liste « À faire » de l'accueil : ce qui attend une action du bailleur, du plus urgent au moins urgent.
 * Chaque élément : level (1 urgent, 2 à faire, 3 à compléter), title, note, href, label,
 * et éventuellement post (action en un clic : URL d'un formulaire POST).
 */
class Todo
{
    public static function all(): array
    {
        $settings = Setting::all();
        $items = [];
        $add = function (int $level, string $title, string $note, string $href, string $label, ?string $post = null) use (&$items) {
            $items[] = compact('level', 'title', 'note', 'href', 'label', 'post');
        };

        // 1. Loyers en retard
        $today = date('Y-m-d');
        foreach (Payment::overview() as $p) {
            if ($p['status'] === 'paid' || empty($p['due_date']) || $p['due_date'] >= $today) continue;
            $add(1, 'Loyer en retard — ' . $p['first_name'] . ' ' . $p['last_name'],
                ucfirst(moisFr((int) $p['period_month'])) . ' ' . $p['period_year'] . ' · ' . euros((float) $p['amount_rent'] + (float) $p['amount_charges'])
                . ' · échéance du ' . fdate($p['due_date']) . ' · ' . $p['property_label'],
                '/baux/' . $p['lease_id'] . '#loyers', '✔ Marquer payé', '/loyers/' . $p['id'] . '/paye');
        }

        // 2. Baux : étape en attente, échéance du mois non créée
        $y = (int) date('Y'); $m = (int) date('n');
        $missingMonth = 0;
        foreach (Lease::all() as $row) {
            $l = Lease::find((int) $row['id']);
            if (!$l || Lease::phase($l)['key'] === 'termine') continue;
            if ($l['status'] === 'active' && substr((string) $l['start_date'], 0, 10) <= date('Y-m-t') && !Payment::exists((int) $l['id'], $y, $m)) $missingMonth++;
            $j = Lease::journey($l, $settings);
            $who = $l['first_name'] . ' ' . $l['last_name'];
            foreach (['preparer', 'dossier', 'signature', 'entree', 'sortie'] as $k) {
                $s = $j['steps'][$k];
                if ($s['state'] === 'done' || $s['state'] === 'idle') continue;
                $add($s['state'] === 'alert' ? 1 : 2, 'Bail ' . $who . ' — ' . $s['label'],
                    ucfirst($s['note'] ?: 'à faire') . ' · ' . $l['property_label'], '/baux/' . $l['id'] . '#' . $k, 'Ouvrir');
                break; // une seule étape par bail : la prochaine à faire
            }
        }
        if ($missingMonth) {
            $add(2, 'Loyers de ' . moisFr($m) . ' ' . $y . ' à créer', $missingMonth . ' bail(s) sans échéance ce mois-ci',
                '/loyers', '+ Générer les loyers dus', '/loyers/generer');
        }

        // 3. Biens : documents obligatoires et configuration
        foreach (Property::all() as $p) {
            $docIssues = PropertyDocument::issues((int) $p['id']);
            if ($docIssues) {
                $expired = count(array_filter($docIssues, fn($t) => str_contains($t, 'expiré')));
                $add($expired ? 2 : 3, 'Documents du logement — ' . $p['label'], implode(' ', $docIssues),
                    '/biens/' . $p['id'] . '#documents', 'Compléter');
            }
            [$done, $total, $missing] = Property::completeness($p);
            if ($missing) {
                $add(3, 'Configuration du bien — ' . $p['label'], $done . ' / ' . $total . ' informations obligatoires renseignées',
                    '/biens/' . $p['id'] . '/edit#etape-' . ($missing[0]['step'] ?? 1), 'Compléter');
            }
        }

        usort($items, fn($a, $b) => $a['level'] <=> $b['level']);
        return $items;
    }
}
