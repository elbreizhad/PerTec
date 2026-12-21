<?php /** Barre commune des pages Finances : choix du bien. @var string $section bilan|projection|fiscalite @var ?int $pid */
$urls = [
    'bilan'      => fn($id) => $id ? '/bilan/' . $id : '/bilan',
    'projection' => fn($id) => $id ? '/projection/' . $id : '/projection',
    'fiscalite'  => fn($id) => $id ? '/biens/' . $id . '/fiscalite' : '/fiscalite',
];
$mk = $urls[$section];
$qs = $_SERVER['QUERY_STRING'] ?? '';
$qs = $qs !== '' ? '?' . $qs : '';
$props = [];
try { $props = Property::all(); } catch (Throwable $e) {}
?>
<div class="finance-scope no-print">
    <nav class="tabs">
        <?php foreach (['bilan' => '📒 Bilan', 'projection' => '📈 Projection', 'fiscalite' => '📊 Fiscalité LMNP'] as $k => $lbl): ?>
            <a href="<?= url($urls[$k]($pid ?? null)) ?>"<?= $k === $section ? ' class="active"' : '' ?>><?= $lbl ?></a>
        <?php endforeach; ?>
    </nav>
    <label class="finance-pick">Bien :
        <select onchange="location.href=this.value">
            <option value="<?= url($mk(null)) . e($qs) ?>">Tous les biens</option>
            <?php foreach ($props as $pp): ?>
                <option value="<?= url($mk((int) $pp['id'])) . e($qs) ?>"<?= (int) ($pid ?? 0) === (int) $pp['id'] ? ' selected' : '' ?>><?= e($pp['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
</div>
