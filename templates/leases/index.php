<?php /** @var array $leases */
$settings = Setting::all();
$groups = ['actifs' => [], 'termines' => []];
foreach ($leases as $l) $groups[Lease::phase($l)['key'] === 'termine' ? 'termines' : 'actifs'][] = $l;
$table = function (array $list, bool $journey) use ($settings) { ?>
<div class="table-wrap"><table>
    <thead><tr><th>Locataire</th><th>Bien</th><th>Type</th><th>Début</th><th class="num">Loyer CC</th><th><?= $journey ? 'Où en est-on ?' : 'Statut' ?></th><th></th></tr></thead>
    <tbody>
    <?php foreach ($list as $l):
        $ph = Lease::phase($l);
        $full = $journey ? Lease::find((int) $l['id']) : null;
        $j = $full ? Lease::journey($full, $settings) : null; ?>
        <tr>
            <td><a href="<?= url('/baux/'.$l['id']) ?>"><strong><?= e($l['first_name'].' '.$l['last_name']) ?></strong></a></td>
            <td><a href="<?= url('/biens/'.$l['property_id']) ?>"><?= e($l['property_label']) ?></a></td>
            <td><?= $l['lease_type']==='meuble'?'Meublé':'Vide' ?></td>
            <td><?= fdate($l['start_date']) ?></td>
            <td class="num"><?= euros((float)$l['rent_amount'] + (float)$l['charges_amount']) ?></td>
            <td><?php if ($j): $cur = $j['steps'][$j['current']]; ?>
                    <span class="mini-steps" title="<?= e(implode(' · ', array_map(fn($s) => $s['label'] . ' : ' . ($s['note'] ?: $s['state']), $j['steps']))) ?>">
                        <?php foreach ($j['steps'] as $s): ?><i class="ms-<?= $s['state'] ?>"></i><?php endforeach; ?></span>
                    <span class="small"><strong><?= e($cur['label']) ?></strong><?= $cur['note'] ? ' — ' . e($cur['note']) : '' ?></span>
                <?php else: ?><span class="badge badge-<?= $ph['badge'] ?>"><?= e($ph['label']) ?></span><?php endif; ?></td>
            <td class="right"><a href="<?= url('/baux/'.$l['id']) ?>" class="btn btn-sm">Ouvrir</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php }; ?>
<div class="page-head">
    <h1>Baux</h1>
    <div class="actions"><a href="<?= url('/baux/new') ?>" class="btn btn-primary">+ Nouveau bail</a></div>
</div>

<?php if (!$leases): ?>
    <div class="card empty">Aucun bail pour l'instant. Il faut d'abord <a href="<?= url('/biens/new') ?>">un bien</a>
        et <a href="<?= url('/locataires/new') ?>">un locataire</a>, puis <a href="<?= url('/baux/new') ?>">créez le bail</a>.</div>
<?php else: ?>
    <h2>En cours et à venir <span class="muted small">(<?= count($groups['actifs']) ?>)</span></h2>
    <?php if ($groups['actifs']): $table($groups['actifs'], true); else: ?><div class="card empty">Aucun bail en cours.</div><?php endif; ?>
    <?php if ($groups['termines']): ?>
        <details class="mt"><summary><h2 style="display:inline">Baux terminés <span class="muted small">(<?= count($groups['termines']) ?>)</span></h2></summary>
            <?php $table($groups['termines'], false); ?></details>
    <?php endif; ?>
<?php endif; ?>
