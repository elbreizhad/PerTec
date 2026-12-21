<?php /** @var array $payments */ /** @var int $year */ /** @var array $stats */ ?>
<div class="page-head">
    <h1>Loyers <?= $year ?></h1>
    <div class="actions">
        <form method="get" action="<?= url('/loyers') ?>" class="inline-form">
            <select name="year" onchange="this.form.submit()">
                <?php $cy=(int)date('Y'); for ($y=$cy+1;$y>=$cy-4;$y--): ?><option <?= $y===$year?'selected':'' ?>><?= $y ?></option><?php endfor; ?>
            </select>
        </form>
        <form method="post" action="<?= url('/loyers/generer') ?>" class="inline-form">
            <?= csrf_field() ?><button class="btn btn-primary">+ Générer les loyers dus</button>
        </form>
    </div>
</div>

<div class="grid grid-3 mb">
    <div class="stat"><div class="label">Total dû <?= $year ?></div><div class="value"><?= euros($stats['due']) ?></div></div>
    <div class="stat"><div class="label">Encaissé</div><div class="value pos"><?= euros($stats['paid']) ?></div></div>
    <div class="stat"><div class="label">Réglés</div><div class="value"><?= (int)$stats['nb_paid'] ?>/<?= (int)$stats['nb_total'] ?></div></div>
</div>

<?php if (!$payments): ?>
    <div class="card empty">Aucune échéance pour <?= $year ?>. Cliquez sur « Générer les loyers dus » : une échéance est créée pour chaque mois de chaque bail en cours.</div>
<?php else:
    $counts = array_count_values(array_map(fn($p) => $p['status']==='paid' ? 'paid' : ($p['due_date'] && strtotime($p['due_date']) < strtotime('today') ? 'late' : 'pending'), $payments)); ?>
<div class="filter-chips" id="pay-filter">
    <button type="button" class="chip active" data-f="">Tous <span class="muted">(<?= count($payments) ?>)</span></button>
    <button type="button" class="chip" data-f="late">En retard <span class="muted">(<?= $counts['late'] ?? 0 ?>)</span></button>
    <button type="button" class="chip" data-f="pending">En attente <span class="muted">(<?= $counts['pending'] ?? 0 ?>)</span></button>
    <button type="button" class="chip" data-f="paid">Payés <span class="muted">(<?= $counts['paid'] ?? 0 ?>)</span></button>
</div>
<div class="table-wrap"><table>
    <thead><tr><th>Période</th><th>Bien</th><th>Locataire</th><th class="num">Montant</th><th>Échéance</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($payments as $p): $total=(float)$p['amount_rent']+(float)$p['amount_charges'];
        $late = $p['status']!=='paid' && $p['due_date'] && strtotime($p['due_date']) < strtotime('today');
        $badge = $p['status']==='paid'?'paid':($late?'late':'pending');
        $lbl = $p['status']==='paid'?'Payé':($late?'En retard':'En attente'); ?>
        <tr data-status="<?= $badge ?>">
            <td><?= ucfirst(moisFr((int)$p['period_month'])).' '.$p['period_year'] ?></td>
            <td><?= e($p['property_label']) ?></td>
            <td><?= e($p['first_name'].' '.$p['last_name']) ?></td>
            <td class="num"><?= euros($total) ?></td>
            <td><?= fdate($p['due_date']) ?></td>
            <td><span class="badge badge-<?= $badge ?>"><?= $lbl ?></span><?= $p['status']==='paid' && !empty($p['emailed_at']) ? '<br><span class="small muted">quittance envoyée</span>' : '' ?></td>
            <td class="right row-actions">
                <?php if ($p['status']==='paid'): ?>
                    <a href="<?= url('/quittance/'.$p['id']) ?>" class="btn btn-sm" target="_blank">🧾 Quittance</a>
                <?php else: ?>
                    <form class="inline-form" method="post" action="<?= url('/loyers/'.$p['id'].'/paye') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-primary">✔ Marquer payé</button></form>
                <?php endif; ?>
                <details class="row-menu">
                    <summary class="btn btn-sm" title="Autres actions">⋯</summary>
                    <div class="row-menu-list">
                        <?php if ($p['status']==='paid'): ?>
                            <a href="<?= url('/quittance/'.$p['id']).'#email' ?>" target="_blank">📧 Envoyer la quittance<?= !empty($p['emailed_at']) ? ' (déjà envoyée)' : '' ?></a>
                            <form method="post" action="<?= url('/loyers/'.$p['id'].'/annuler') ?>"><?= csrf_field() ?><button>↩︎ Annuler le paiement</button></form>
                        <?php endif; ?>
                        <a href="<?= url('/loyers/'.$p['id'].'/modifier') ?>">✏️ Modifier le montant</a>
                        <a href="<?= url('/baux/'.$p['lease_id']) ?>">📄 Ouvrir le bail</a>
                        <form method="post" action="<?= url('/loyers/'.$p['id'].'/delete') ?>" onsubmit="return confirm('Supprimer cette échéance ?')"><?= csrf_field() ?><button class="danger">✖ Supprimer l'échéance</button></form>
                    </div>
                </details>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
<script>
(function () {
    var box = document.getElementById('pay-filter'); if (!box) return;
    box.addEventListener('click', function (e) {
        var b = e.target.closest('[data-f]'); if (!b) return;
        box.querySelectorAll('.chip').forEach(function (c) { c.classList.toggle('active', c === b); });
        document.querySelectorAll('tr[data-status]').forEach(function (tr) { tr.hidden = !!b.dataset.f && tr.dataset.status !== b.dataset.f; });
    });
    // Un seul menu « ⋯ » ouvert à la fois
    document.addEventListener('click', function (e) {
        document.querySelectorAll('details.row-menu[open]').forEach(function (d) { if (!d.contains(e.target)) d.open = false; });
    });
})();
</script>
