<?php /** @var array $lease */ /** @var array $payments */ /** @var array $settings */
$l = $lease;
$guarants = Lease::guarantors($l);
$issues = $l['lease_type'] === 'meuble' ? Lease::contractIssues($l, $settings ?? []) : ['blocking' => [], 'warnings' => []];
?>
<div class="page-head">
    <div>
        <h1>Bail — <?= e($l['first_name'].' '.$l['last_name']) ?></h1>
        <p class="muted"><a href="<?= url('/biens/'.$l['property_id']) ?>"><?= e($l['property_label']) ?></a>
            · <?php $ph = Lease::phase($l); ?><span class="badge badge-<?= $ph['badge'] ?>"><?= e($ph['label']) ?></span></p>
    </div>
    <div class="actions">
        <a href="<?= url('/contrat/'.$l['id']) ?>" class="btn btn-secondary" target="_blank">📄 <?= $l['lease_type']==='meuble' ? 'Contrat de bail meublé (LMNP)' : 'Contrat de bail' ?></a>
        <?php foreach ($guarants as $i => $g): ?>
            <a href="<?= url('/caution/'.$l['id'].($i===1?'?g=2':'')) ?>" class="btn btn-secondary" target="_blank">🖋️ Acte de cautionnement<?= count($guarants) > 1 ? ' — '.e($g['name']) : '' ?></a>
        <?php endforeach; ?>
        <a href="<?= url('/locataires/'.$l['tenant_id'].'/espace') ?>" class="btn" target="_blank">👁 Espace locataire</a>
        <a href="<?= url('/baux/'.$l['id'].'/edit') ?>" class="btn">Modifier</a>
    </div>
</div>

<?php
$applicable = Checklist::applicableItems($l['lease_type']);
$checked    = Checklist::checkedKeys((int) $l['id']);
[$done, $total] = Checklist::progress((int) $l['id'], $l['lease_type']);
$pct = $total > 0 ? round($done / $total * 100) : 0;
?>
<?php
$tabSigned = LeaseSignature::isSigned($l, $settings);
$tabDocIssues = count(PropertyDocument::issues((int) $l['property_id'], $l['signature_date'] ?: $l['start_date']));
$tabInv = $l['lease_type'] === 'meuble' ? Inventory::progress(Inventory::rows($l)) : null;
?>
<div data-tabs>
<nav class="tabs">
    <a href="#apercu">Vue d'ensemble<?php if ($l['lease_type'] === 'meuble' && $issues['blocking']): ?> <span class="tab-count tab-alert">⚠</span><?php endif; ?></a>
    <a href="#loyers">Loyers <span class="tab-count"><?= count($payments) ?></span></a>
    <a href="#signature">Signature <span class="tab-count<?= $tabSigned ? '' : ' tab-alert' ?>"><?= $tabSigned ? '✔' : 'à faire' ?></span></a>
    <a href="#liasse">Dossier locataire<?php if ($tabDocIssues): ?> <span class="tab-count tab-alert"><?= $tabDocIssues ?> ⚠</span><?php endif; ?></a>
    <?php $edls = Inspection::forLease((int) $l['id']); ?>
    <a href="#edl">États des lieux <span class="tab-count"><?= count($edls) ?>/2</span></a>
    <?php if ($tabInv): ?><a href="#inventaire">Inventaire <span class="tab-count"><?= $tabInv[0] ?>/<?= $tabInv[1] ?></span></a><?php endif; ?>
    <a href="#checklist">Checklist <span class="tab-count"><?= $done ?>/<?= $total ?></span></a>
</nav>

<section class="tab-panel" id="apercu">
<?php if ($l['lease_type'] === 'meuble' && ($issues['blocking'] || $issues['warnings'])): ?>
<div class="card">
    <h3>Contrôle avant génération du bail</h3>
    <?php if ($issues['blocking']): ?>
        <p class="small" style="color:#b91c1c;font-weight:600">⛔ À corriger — la génération du bail est bloquée tant que ces points ne sont pas réglés :</p>
        <ul class="small">
            <?php foreach ($issues['blocking'] as $b): ?><li style="color:#b91c1c"><?= e($b) ?></li><?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="small" style="color:#15803d;font-weight:600">✓ Toutes les données obligatoires sont présentes.</p>
    <?php endif; ?>
    <?php if ($issues['warnings']): ?>
        <p class="small" style="font-weight:600">⚠️ À vérifier :</p>
        <ul class="small muted">
            <?php foreach ($issues['warnings'] as $w): ?><li><?= e($w) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="grid grid-4 mb">
    <div class="stat"><div class="label">Loyer HC</div><div class="value"><?= euros($l['rent_amount']) ?></div></div>
    <div class="stat"><div class="label">Charges</div><div class="value"><?= euros($l['charges_amount']) ?></div></div>
    <div class="stat"><div class="label">Loyer CC</div><div class="value"><?= euros((float)$l['rent_amount']+(float)$l['charges_amount']) ?></div></div>
    <div class="stat"><div class="label">Dépôt garantie</div><div class="value"><?= euros($l['deposit_amount']) ?></div></div>
</div>

<?php if (Lease::chargesDetail($l)): ?>
<div class="card mb"><h3>Détail des charges</h3><?= render_template('partials/charges_detail', ['lease' => $l]) ?></div>
<?php endif; ?>
<?php $depDue = Lease::depositDue($l); $termEnd = Lease::currentTermEnd($l); ?>
<div class="grid grid-2col mb">
    <div class="card">
        <h3>Durée du bail</h3>
        <p>Du <strong><?= fdate($l['start_date']) ?></strong><?= $l['end_date'] ? ' au <strong>' . fdate($l['end_date']) . '</strong> (période initiale)' : '' ?><br>
        <?php if (!empty($l['auto_renew']) && $l['status'] === 'active'): ?>
            <span class="badge badge-paid">Renouvelable automatiquement</span>
            <?php if ($termEnd && $termEnd !== $l['end_date']): ?><span class="small muted"> · période en cours jusqu'au <?= fdate($termEnd) ?></span><?php endif; ?>
        <?php elseif ($l['status'] === 'active'): ?>
            <span class="badge badge-pending">Sans tacite reconduction</span>
        <?php else: ?>
            <span class="badge badge-pending">Bail terminé</span>
        <?php endif; ?></p>

        <?php if (!empty($l['termination_date'])):
            $edlOut = Inspection::forLease((int) $l['id'])['sortie'] ?? null;
            $endPast = $l['termination_date'] < date('Y-m-d'); ?>
            <div class="flash <?= $endPast ? 'flash-error' : '' ?>" style="<?= $endPast ? '' : 'background:#fffbeb;color:#92400e;border:1px solid #fde68a' ?>">
                <strong><?= $endPast ? 'Bail terminé le ' : 'Fin du bail le ' ?><?= fdate($l['termination_date']) ?></strong>
                — <?= e(Lease::TERMINATION_REASONS[$l['termination_reason']] ?? 'Autre motif') ?>
                <?= $l['notice_date'] ? '<br><span class="small">Congé reçu le ' . fdate($l['notice_date']) . '</span>' : '' ?>
                <?= $l['termination_notes'] ? '<br><span class="small">' . e($l['termination_notes']) . '</span>' : '' ?>
            </div>
            <p class="small"><strong>Étapes de sortie :</strong></p>
            <ul class="small" style="margin-top:0">
                <li>État des lieux de sortie :
                    <?php if ($edlOut): ?><a href="<?= url('/edl/' . $edlOut['id']) ?>">ouvrir</a>
                    <?php else: ?><form method="post" action="<?= url('/baux/' . $l['id'] . '/edl/sortie') ?>" class="inline-form"><?= csrf_field() ?>
                        <button class="btn btn-sm btn-primary">+ Commencer l'état des lieux de sortie</button></form><?php endif; ?></li>
                <?php if ((float) $l['deposit_amount'] > 0): ?>
                    <li>Restitution du dépôt (<?= euros($l['deposit_amount']) ?>) au plus tard le <strong><?= fdate(Lease::depositRefundDue($l)) ?></strong>
                        si l'état de sortie est conforme à l'entrée, sinon le <?= fdate(Lease::depositRefundDue($l, true)) ?>.</li>
                <?php endif; ?>
                <li>Dernier loyer calculé au prorata jusqu'au <?= fdate($l['termination_date']) ?> (onglet Loyers).</li>
            </ul>
            <form method="post" action="<?= url('/baux/' . $l['id'] . '/fin') ?>" class="inline-form" onsubmit="return confirm('Annuler la fin du bail ? Le bail redevient en cours.')">
                <?= csrf_field() ?><button class="btn btn-sm" name="action" value="cancel">Annuler la fin du bail</button></form>
        <?php endif; ?>

        <details class="mt" <?= !empty($l['termination_date']) ? '' : '' ?>>
            <summary class="btn btn-sm <?= empty($l['termination_date']) ? 'btn-danger' : '' ?>" style="list-style:none;display:inline-flex">
                <?= empty($l['termination_date']) ? '⏹ Mettre fin au bail' : '✏️ Modifier la fin du bail' ?></summary>
            <?php
            $termEnds = Lease::termEnds($l);
            $reason0 = $l['termination_reason'] ?: 'conge_locataire';
            ?>
            <form method="post" action="<?= url('/baux/' . $l['id'] . '/fin') ?>" class="mt" id="fin-bail"
                  data-meuble="<?= $l['lease_type'] === 'meuble' ? 1 : 0 ?>" data-terms="<?= e(json_encode($termEnds)) ?>">
                <?= csrf_field() ?>
                <div class="field"><label>Motif</label>
                    <select name="termination_reason">
                        <?php foreach (Lease::TERMINATION_REASONS as $k => $lbl): ?>
                            <option value="<?= $k ?>" <?= $reason0 === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="form-grid">
                    <div class="field"><label>Congé reçu / envoyé le</label><input type="date" name="notice_date" value="<?= e($l['notice_date'] ?: date('Y-m-d')) ?>"></div>
                    <div class="field"><label>Date de fin du bail</label><input type="date" name="termination_date" value="<?= e($l['termination_date'] ?? '') ?>" required>
                        <span class="hint" data-hint></span></div>
                </div>
                <div class="field"><label>Remarque (facultatif)</label><input name="termination_notes" value="<?= e($l['termination_notes'] ?? '') ?>" maxlength="255" placeholder="Ex. : préavis réduit — mutation professionnelle"></div>
                <p class="small muted">Les échéances non payées après la date de fin sont supprimées et le dernier mois est calculé au prorata.
                    Le contrat signé n'est pas modifié.</p>
                <button class="btn btn-danger" onclick="return confirm('Enregistrer la fin du bail ?')">Enregistrer la fin du bail</button>
            </form>
            <script>
            (function () {
                var f = document.getElementById('fin-bail');
                var meuble = f.dataset.meuble === '1', terms = JSON.parse(f.dataset.terms || '[]');
                var reason = f.elements.termination_reason, notice = f.elements.notice_date, end = f.elements.termination_date, hint = f.querySelector('[data-hint]');
                function iso(d) { return d.toISOString().slice(0, 10); }
                function addMonths(s, n, minusDay) {
                    var d = new Date(s + 'T12:00:00'); d.setMonth(d.getMonth() + n); if (minusDay) d.setDate(d.getDate() - 1); return iso(d);
                }
                function fr(s) { return s.split('-').reverse().join('/'); }
                function suggest(force) {
                    var r = reason.value, n = notice.value || iso(new Date()), s = null, h = '';
                    if (r === 'conge_locataire') {
                        var m = meuble ? 1 : 3;
                        s = addMonths(n, m, true);
                        h = 'Préavis du locataire : ' + m + ' mois' + (meuble ? '' : ' (1 mois en zone tendue ou cas prévus par la loi)') + ' → fin le ' + fr(s) + '.';
                    } else if (r === 'conge_bailleur') {
                        var lim = addMonths(n, meuble ? 3 : 6, false);
                        s = terms.filter(function (t) { return t >= lim; })[0] || null;
                        h = 'Congé du bailleur : au moins ' + (meuble ? 3 : 6) + ' mois avant l\'échéance du bail' + (s ? ' → fin à l\'échéance du ' + fr(s) + '.' : ' — indiquez la date d\'échéance.');
                    if (!s && force) end.value = '';
                    } else {
                        h = 'Date libre (accord des deux parties).';
                    }
                    hint.textContent = h;
                    if (s && (force || !end.value)) end.value = s;
                }
                reason.addEventListener('change', function () { suggest(true); });
                notice.addEventListener('change', function () { suggest(true); });
                suggest(false);
            })();
            </script>
        </details>
    </div>
    <div class="card" id="depot">
        <h3>Dépôt de garantie — <?= euros($l['deposit_amount']) ?></h3>
        <?php if ((float) $l['deposit_amount'] <= 0): ?>
            <p class="muted">Aucun dépôt de garantie prévu.</p>
        <?php elseif (!empty($l['deposit_paid_date'])): ?>
            <p><span class="badge badge-paid">✔ Encaissé le <?= fdate($l['deposit_paid_date']) ?></span></p>
            <form method="post" action="<?= url('/baux/'.$l['id'].'/depot') ?>" class="inline-form" onsubmit="return confirm('Annuler l\'encaissement du dépôt ?')">
                <?= csrf_field() ?><input type="hidden" name="action" value="cancel"><button class="btn btn-sm">Annuler</button></form>
        <?php else: ?>
            <p>À verser au plus tard le <strong><?= fdate($depDue) ?></strong> (jour du début du bail)
                <?= $depDue && $depDue < date('Y-m-d') ? ' <span class="badge badge-late">En retard</span>' : ' <span class="badge badge-pending">À recevoir</span>' ?></p>
            <form method="post" action="<?= url('/baux/'.$l['id'].'/depot') ?>" class="actions">
                <?= csrf_field() ?>
                <input type="date" name="paid_date" value="<?= date('Y-m-d') ?>" style="width:auto" required>
                <button class="btn btn-primary">✔ Marquer comme encaissé</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php $gType = $l['guarantee_type'] ?? ($guarants ? 'garant' : 'aucune'); ?>
<div class="card">
    <h3>Garantie</h3>
    <?php if ($gType === 'visale'): ?>
        <p><strong>Visale (Action Logement)</strong>
            — visa n° <?= e($l['visale_visa_number'] ?: '— à renseigner') ?>
            <?php if (!empty($l['visale_visa_expiry'])): ?> · valable jusqu'au <?= fdate($l['visale_visa_expiry']) ?><?php endif; ?>
            <?php if ($l['visale_max_rent'] !== null && $l['visale_max_rent'] !== ''): ?> · loyer max. couvert <?= euros($l['visale_max_rent']) ?><?php endif; ?>
            <br>Contrat de cautionnement n° <?= e($l['visale_contract_number'] ?: '— à signer sur visale.fr') ?></p>
    <?php elseif ($guarants): ?>
        <p><strong>Caution solidaire</strong> — <?= e(implode(' et ', array_map(fn($g) => $g['name'], $guarants))) ?></p>
    <?php else: ?>
        <p class="muted">Aucune garantie. <a href="<?= url('/baux/'.$l['id'].'/edit') ?>">Ajouter un garant ou Visale</a></p>
    <?php endif; ?>
</div>
</section>

<section class="tab-panel" id="loyers">
<div class="card">
    <h3>Ajouter une échéance de loyer</h3>
    <form method="post" action="<?= url('/baux/'.$l['id'].'/echeance') ?>" class="actions">
        <?= csrf_field() ?>
        <select name="month">
            <?php for ($m=1;$m<=12;$m++): ?><option value="<?= $m ?>" <?= $m==(int)date('n')?'selected':'' ?>><?= ucfirst(moisFr($m)) ?></option><?php endfor; ?>
        </select>
        <select name="year">
            <?php $cy=(int)date('Y'); for ($y=$cy-2;$y<=$cy+1;$y++): ?><option <?= $y==$cy?'selected':'' ?>><?= $y ?></option><?php endfor; ?>
        </select>
        <button class="btn btn-primary">Ajouter</button>
        <span class="hint">Astuce : utilisez « Générer les loyers dus » depuis l'onglet Loyers pour créer automatiquement toutes les échéances.</span>
    </form>
</div>

<h2>Historique des loyers</h2>
<?php if (!$payments): ?>
    <div class="card empty">Aucune échéance enregistrée pour ce bail.</div>
<?php else: ?>
<div class="table-wrap"><table>
    <thead><tr><th>Période</th><th class="num">Montant</th><th>Statut</th><th>Payé le</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($payments as $pay): $total=(float)$pay['amount_rent']+(float)$pay['amount_charges']; ?>
        <tr>
            <td><?= ucfirst(moisFr((int)$pay['period_month'])).' '.$pay['period_year'] ?></td>
            <td class="num"><?= euros($total) ?></td>
            <td><span class="badge badge-<?= $pay['status']==='paid'?'paid':'pending' ?>"><?= $pay['status']==='paid'?'Payé':'En attente' ?></span></td>
            <td><?= fdate($pay['paid_date']) ?></td>
            <td class="right actions" style="justify-content:flex-end">
                <?php if ($pay['status']==='paid'): ?>
                    <a href="<?= url('/quittance/'.$pay['id']) ?>" class="btn btn-sm btn-primary" target="_blank">🧾 Quittance</a>
                    <a href="<?= url('/quittance/'.$pay['id']).'#email' ?>" class="btn btn-sm" target="_blank" title="Envoyer la quittance par email"><?= !empty($pay['emailed_at']) ? '✔ ' : '' ?>📧 Email</a>
                    <form class="inline-form" method="post" action="<?= url('/loyers/'.$pay['id'].'/annuler') ?>"><?= csrf_field() ?><button class="btn btn-sm">Annuler</button></form>
                <?php else: ?>
                    <form class="inline-form" method="post" action="<?= url('/loyers/'.$pay['id'].'/paye') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-primary">Marquer payé</button></form>
                <?php endif; ?>
                <a href="<?= url('/loyers/'.$pay['id'].'/modifier') ?>" class="btn btn-sm">✏️ Modifier</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
</section>

<section class="tab-panel" id="signature">
<?php
$sigAll    = LeaseSignature::forLease((int) $l['id']);
$sigValid  = $sigAll ? LeaseSignature::valid($l, $settings) : [];
$sigDone   = LeaseSignature::isSigned($l, $settings);
$offline   = !empty($l['signed_offline_date']);
$tenantDocsMissing = $offline ? [] : Checklist::missingTenantDocs($l);
$signedPdf = LeaseSignature::signedPdf((int) $l['id']);
$sigLink   = $_SESSION['sign_link_' . (int) $l['id']] ?? null;
$blocked   = $l['lease_type'] === 'meuble' && $issues['blocking'];
?>
<h2>Signature du bail</h2>
<div class="card">
    <?php if ($offline): ?>
        <div class="flash flash-success">✔ Bail signé le <?= fdate($l['signed_offline_date']) ?> (signature hors application, déclarée par vous).
            <form method="post" action="<?= url('/baux/'.$l['id'].'/signe-hors-ligne') ?>" class="inline-form" onsubmit="return confirm('Retirer la déclaration de signature ?')">
                <?= csrf_field() ?><input type="hidden" name="remove" value="1"><button class="btn btn-sm">Retirer</button></form></div>
    <?php elseif ($sigAll && count($sigValid) < count($sigAll)): ?>
        <div class="flash flash-error">
            <strong>Les signatures ne correspondent plus à la version actuelle du contrat</strong> (il a changé depuis la signature :
            mise en page, informations du bien, du locataire ou du bailleur…).
            <?php foreach ($sigAll as $role => $sg): ?><br>• <?= e(LeaseSignature::ROLES[$role] ?? $role) ?> : signé par <?= e($sg['signer_name']) ?> le <?= e(date('d/m/Y à H:i', strtotime($sg['signed_at']))) ?><?php endforeach; ?>
            <?php if ($signedPdf): ?><br><a href="<?= url('/baux/'.$l['id'].'/bail-signe') ?>" target="_blank">📄 Voir le bail signé archivé</a> pour comparer.<?php endif; ?>
            <form method="post" action="<?= url('/baux/'.$l['id'].'/signatures/revalider') ?>" class="mt"
                  onsubmit="return confirm('Confirmez-vous que le contrat n\'a pas changé sur le fond (loyer, durée, conditions) ? Les signatures existantes seront rattachées à la version actuelle, sans rien redemander au locataire.')">
                <?= csrf_field() ?>
                <button class="btn btn-primary btn-sm">✔ Le contrat n'a pas changé sur le fond : revalider les signatures</button>
                <span class="small">Rien n'est redemandé au locataire. L'empreinte d'origine est conservée comme preuve.</span>
            </form>
        </div>
    <?php endif; ?>
    <?php if ($sigValid && ($changed = LeaseSignature::changedSinceSignature($l, $settings))): ?>
        <div class="flash flash-success small">ℹ️ Modifié depuis la signature : <?= e(implode(', ', $changed)) ?>.
            Le bail signé garde les informations d'origine et les signatures restent valables.
            Pour un contrat à jour, cliquez sur « Annuler les signatures » puis faites signer à nouveau.</div>
    <?php endif; ?>
    <?php if ($tenantDocsMissing && !isset($sigValid['locataire'])): ?>
        <div class="flash flash-error small">🔒 Le locataire pourra signer quand vous aurez validé ses documents
            (<a href="#checklist" data-tab-link="checklist">onglet « Checklist »</a>) : <?= e(implode(', ', $tenantDocsMissing)) ?>.</div>
    <?php endif; ?>
    <?php if ($blocked): ?>
        <p class="small" style="color:#b91c1c">Corrigez d'abord les points bloquants du contrôle ci-dessus pour pouvoir faire signer le bail.</p>
    <?php endif; ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Partie</th><th>État</th><th></th></tr></thead>
        <tbody>
        <?php foreach (LeaseSignature::ROLES as $role => $label): $sg = $sigValid[$role] ?? null; ?>
            <tr>
                <td><?= $label ?></td>
                <td><?php if ($sg): ?>
                        <span class="badge badge-paid">Signé</span> par <?= e($sg['signer_name']) ?> le <?= e(date('d/m/Y à H:i', strtotime($sg['signed_at']))) ?>
                    <?php elseif ($offline): ?><span class="badge badge-paid">Signé</span> hors application le <?= fdate($l['signed_offline_date']) ?>
                    <?php else: ?><span class="badge badge-pending">À signer</span><?php endif; ?></td>
                <td class="right">
                    <?php if (!$sg && !$blocked && !$offline && !($role === 'locataire' && $tenantDocsMissing)): ?>
                        <a class="btn btn-sm btn-primary" href="<?= url('/baux/'.$l['id'].'/signer/'.$role) ?>">
                            <?= $role === 'bailleur' ? '✍️ Signer' : '✍️ Faire signer sur cet appareil' ?></a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>

    <?php if (!$sigDone && !isset($sigValid['locataire']) && !$blocked && !$tenantDocsMissing): ?>
        <form method="post" action="<?= url('/baux/'.$l['id'].'/lien-signature') ?>" class="mt">
            <?= csrf_field() ?>
            <p><strong>Faire signer le locataire à distance</strong> <span class="muted small">— il reçoit un lien personnel, lit le bail et signe sur son téléphone ou son ordinateur.</span></p>
            <div class="actions" style="flex-wrap:wrap">
                <input type="email" name="to" value="<?= e($l['email'] ?? '') ?>" placeholder="email du locataire" style="max-width:280px">
                <label class="small" style="font-weight:400"><input type="checkbox" name="copy" value="1" checked style="width:auto"> m'envoyer une copie</label>
                <button class="btn btn-primary" name="send" value="1">📧 Envoyer le lien par email</button>
                <button class="btn" name="send" value="">🔗 Créer le lien seulement</button>
            </div>
        </form>
        <?php if ($sigLink): ?>
            <p class="small mt">Lien de signature (valable <?= LeaseSignature::TOKEN_DAYS ?> jours) :
                <input readonly value="<?= e($sigLink) ?>" onclick="this.select()" style="width:100%"></p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="actions mt">
        <?php if ($signedPdf): ?>
            <a class="btn btn-primary" href="<?= url('/baux/'.$l['id'].'/bail-signe') ?>" target="_blank">📄 Bail signé (PDF archivé le <?= e(date('d/m/Y', strtotime($signedPdf['created_at']))) ?>)</a>
        <?php endif; ?>
        <?php if ($sigAll): ?>
            <form method="post" action="<?= url('/baux/'.$l['id'].'/signatures/reset') ?>" class="inline-form" onsubmit="return confirm('Annuler les signatures pour faire signer à nouveau ?')">
                <?= csrf_field() ?><button class="btn btn-sm">Annuler les signatures</button></form>
        <?php endif; ?>
    </div>
    <?php if (!$sigDone): ?>
    <details class="mt">
        <summary class="small"><strong>Bail déjà signé sur papier ou ailleurs ?</strong> Déclarez-le signé, sans rien demander au locataire.</summary>
        <form method="post" action="<?= url('/baux/'.$l['id'].'/signe-hors-ligne') ?>" enctype="multipart/form-data" class="mt" style="display:flex;gap:.6rem;flex-wrap:wrap;align-items:flex-end">
            <?= csrf_field() ?>
            <div class="field" style="margin:0"><label>Date de signature</label><input type="date" name="signed_offline_date" value="<?= e($l['signature_date'] ?: $l['start_date']) ?>" required></div>
            <div class="field" style="margin:0"><label>Bail signé scanné (PDF, facultatif)</label><input type="file" name="signed_pdf" accept="application/pdf"></div>
            <button class="btn btn-primary">Déclarer le bail signé</button>
        </form>
    </details>
    <?php endif; ?>
    <p class="small muted mt">Signature électronique simple (art. 1366-1367 du Code civil) : date, heure, adresse IP, navigateur et
        empreinte du contrat sont enregistrés comme preuve. Le PDF signé est archivé dès que les deux parties ont signé.</p>
</div>
</section>

<section class="tab-panel" id="liasse">
<?php
$docIssues = PropertyDocument::issues((int) $l['property_id'], $l['signature_date'] ?: $l['start_date']);
$docs = PropertyDocument::current((int) $l['property_id']);
$guarantsList = Lease::guarantors($l);
?>
<h2>Dossier du locataire (liasse)</h2>
<div class="card">
    <p class="small muted">Tous les documents à remettre au locataire, en un seul envoi :</p>
    <ol class="small">
        <li><?= $l['lease_type'] === 'meuble' ? 'Contrat de location meublée et inventaire du mobilier' : 'Contrat de location' ?>
            — <?= $sigDone ? '<strong>version signée</strong>' : '<em>non signé</em>' ?></li>
        <?php foreach ($guarantsList as $g): ?><li>Acte de cautionnement — <?= e($g['name']) ?></li><?php endforeach; ?>
        <?php foreach ($docs as $d): ?><li><?= e(PropertyDocument::label($d)) ?><?= $d['doc_date'] ? ' (du ' . fdate($d['doc_date']) . ')' : '' ?></li><?php endforeach; ?>
        <li>Bordereau de remise des documents (à faire signer par le locataire)</li>
    </ol>
    <?php if ($docIssues): ?>
        <div class="flash flash-error small"><strong>Documents du logement à compléter :</strong><br><?= implode('<br>', array_map('e', $docIssues)) ?>
            <br><a href="<?= url('/biens/'.$l['property_id'].'#documents') ?>">Ajouter les documents sur la fiche du logement</a></div>
    <?php endif; ?>
    <div class="actions">
        <a class="btn btn-primary" href="<?= url('/baux/'.$l['id'].'/liasse') ?>">⬇️ Télécharger le dossier (ZIP)</a>
    </div>
    <form method="post" action="<?= url('/baux/'.$l['id'].'/liasse/email') ?>" class="mt" onsubmit="var b=this.querySelector('button');b.disabled=true;b.textContent='Envoi en cours…'">
        <?= csrf_field() ?>
        <p><strong>Envoyer le dossier par email</strong></p>
        <div class="form-grid">
            <div class="field"><label>Destinataire</label><input type="email" name="to" required value="<?= e($l['email'] ?? '') ?>"></div>
            <div class="field"><label>Objet</label><input name="subject" required value="Votre dossier de location — <?= e(trim(($l['address'] ?? '') . ' ' . ($l['city'] ?? '')) ?: $l['property_label']) ?>"></div>
        </div>
        <div class="field"><label>Message</label><textarea name="message" rows="5">Bonjour <?= e($l['first_name']) ?>,

Veuillez trouver ci-joint votre dossier de location : le bail et les documents obligatoires relatifs au logement.

Cordialement,
<?= e(trim((string) ($settings['mail_from_name'] ?? '')) ?: ($settings['landlord_name'] ?? '')) ?></textarea></div>
        <label class="small" style="font-weight:400"><input type="checkbox" name="copy" value="1" checked style="width:auto"> M'envoyer une copie</label>
        <div class="mt"><button class="btn">📧 Envoyer le dossier</button></div>
    </form>
</div>
</section>

<section class="tab-panel" id="edl">
<h2>États des lieux</h2>
<p class="muted small">Saisie sur place (téléphone ou tablette), signature des deux parties sur l'appareil ou à distance depuis
    l'espace locataire. Les pièces, clés et l'inventaire viennent du <a href="<?= url('/biens/'.$l['property_id'].'#edl') ?>">modèle d'état des lieux du logement</a> ;
    l'état des lieux de sortie reprend celui d'entrée.</p>
<div class="table-wrap"><table>
    <thead><tr><th>Document</th><th>Date</th><th>État</th><th></th></tr></thead>
    <tbody>
    <?php foreach (Inspection::KINDS as $kind => $label): $ed = $edls[$kind] ?? null; ?>
        <tr>
            <td><strong><?= e($label) ?></strong></td>
            <td><?= $ed && $ed['inspected_at'] ? e(date('d/m/Y H:i', strtotime($ed['inspected_at']))) : '—' ?></td>
            <td><?php if (!$ed): ?><span class="muted">Non commencé</span>
                <?php else: $edSig = Inspection::valid($ed, $l, $settings); [$edDone, $edTotal] = Inspection::progress($ed); ?>
                    <?php if (count($edSig) === count(Inspection::ROLES)): ?><span class="badge badge-paid">Signé</span>
                    <?php elseif ($edSig): ?><span class="badge badge-pending">Signé par <?= e(implode(' et ', array_map(fn($r) => mb_strtolower(Inspection::ROLES[$r]), array_keys($edSig)))) ?></span>
                    <?php else: ?><span class="badge badge-pending">En cours — <?= $edDone ?>/<?= $edTotal ?></span><?php endif; ?>
                    <?php if ($ed['shared_at']): ?><span class="badge badge-active">Espace locataire</span><?php endif; ?>
                <?php endif; ?></td>
            <td class="right">
                <?php if ($ed): ?>
                    <a class="btn btn-sm btn-primary" href="<?= url('/edl/'.$ed['id']) ?>">Ouvrir</a>
                    <a class="btn btn-sm" href="<?= url('/edl/'.$ed['id'].'/document/pdf') ?>" target="_blank">PDF</a>
                <?php else: ?>
                    <form method="post" action="<?= url('/baux/'.$l['id'].'/edl/'.$kind) ?>" class="inline-form"><?= csrf_field() ?>
                        <button class="btn btn-sm btn-primary">+ Commencer</button></form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
</section>

<?php if ($l['lease_type'] === 'meuble'): ?>
<section class="tab-panel" id="inventaire">
<?php if ($l['lease_type'] === 'meuble'):
    $invRows = Inventory::rows($l);
    [$invDone, $invTotal] = Inventory::progress($invRows); ?>
<h2>Inventaire du mobilier (annexe 1)</h2>
<p class="muted small">Cochez la présence de chaque élément et notez son état (à faire lors de l'état des lieux d'entrée).
    L'annexe 1 du contrat est imprimée avec vos réponses ; les lignes non renseignées restent à cocher à la main.
    — <?= $invDone ?>/<?= $invTotal ?> renseigné(s)</p>
<form method="post" action="<?= url('/baux/'.$l['id'].'/inventaire') ?>" class="card">
    <?= csrf_field() ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Élément</th><th style="white-space:nowrap">Présent</th><th>État / observations</th></tr></thead>
        <tbody>
        <?php foreach ($invRows as $r): $k = e($r['key']); ?>
            <tr>
                <td><?php if ($r['free']): ?>
                        <input name="inv_label[<?= $k ?>]" value="<?= e($r['label']) ?>" placeholder="Autre élément (à préciser)">
                    <?php else: ?><?= e($r['label']) ?><?php endif; ?></td>
                <td style="white-space:nowrap">
                    <?php foreach (['oui' => 'Oui', 'non' => 'Non'] as $v => $lbl): ?>
                        <label style="display:inline-flex;align-items:center;gap:.25rem;margin-right:.6rem;font-weight:400">
                            <input type="radio" name="present[<?= $k ?>]" value="<?= $v ?>" <?= $r['present'] === $v ? 'checked' : '' ?> style="width:auto"> <?= $lbl ?>
                        </label>
                    <?php endforeach; ?>
                    <?php if ($r['present'] !== null): ?>
                        <label style="display:inline-flex;align-items:center;gap:.25rem;font-weight:400" class="muted small">
                            <input type="radio" name="present[<?= $k ?>]" value="" style="width:auto"> effacer
                        </label>
                    <?php endif; ?>
                </td>
                <td><input name="inv_notes[<?= $k ?>]" value="<?= e($r['notes']) ?>" placeholder="ex. bon état, neuf, rayure…"></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <div class="actions mt">
        <button class="btn btn-primary">Enregistrer l'inventaire</button>
        <button type="button" class="btn" onclick="this.form.querySelectorAll('input[type=radio][value=oui]').forEach(function(r){r.checked=true})">Tout cocher « Oui »</button>
    </div>
</form>
<?php endif; ?>
</section>

<?php endif; ?>

<section class="tab-panel" id="checklist">
<h2>Checklist de conformité</h2>
<p class="muted small">Vérifiez que tout est en règle côté bailleur et que le locataire a bien fourni toutes les pièces.</p>

<form method="post" action="<?= url('/baux/'.$l['id'].'/checklist') ?>" class="card">
    <?= csrf_field() ?>
    <div class="checklist-head">
        <div class="progress-bar" title="<?= $done ?>/<?= $total ?>">
            <span style="width:<?= $pct ?>%"></span>
        </div>
        <strong><?= $done ?>/<?= $total ?></strong>
        <?php if ($total > 0 && $done === $total): ?><span class="badge badge-paid">Complet ✓</span><?php endif; ?>
    </div>

    <?php foreach (Checklist::GROUPS as $gkey => $glabel):
        $items = array_filter($applicable, fn($i) => $i['group'] === $gkey);
        if (!$items) continue; ?>
        <h3><?= e($glabel) ?></h3>
        <div class="checklist">
            <?php foreach ($items as $item): ?>
                <label class="check-item">
                    <input type="checkbox" name="items[]" value="<?= e($item['key']) ?>"
                        <?= in_array($item['key'], $checked, true) ? 'checked' : '' ?>>
                    <span><?= e($item['label']) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <div class="mt"><button class="btn btn-primary">Enregistrer la checklist</button></div>
</form>

<form method="post" action="<?= url('/baux/'.$l['id'].'/delete') ?>" onsubmit="return confirm('Supprimer ce bail et tout son historique ?')" class="mt">
    <?= csrf_field() ?><button class="btn btn-danger btn-sm">Supprimer le bail</button>
</form>
</section>

</div>
