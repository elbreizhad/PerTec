<?php /** @var array $property */ /** @var array $ind */ /** @var array $leases */
$p = $property;
$expenses = Expense::forProperty((int) $p['id']);
$expensesTotal = Expense::totalForProperty((int) $p['id']); ?>
<div class="page-head">
    <div>
        <h1><?= e($p['label']) ?></h1>
        <p class="muted"><?= e(trim(($p['address'] ?: '').' '.($p['postal_code'] ?: '').' '.($p['city'] ?: ''))) ?: e(ucfirst($p['type'])) ?></p>
    </div>
    <div class="actions">
        <a href="<?= url('/biens/'.$p['id'].'/edit') ?>" class="btn">⚙ Configurer</a>
        <a href="<?= url('/baux/new?bien='.$p['id']) ?>" class="btn btn-primary">+ Nouveau bail</a>
    </div>
</div>

<?php
// Compteurs des onglets
$tabDocIssues = count(PropertyDocument::issues((int) $p['id']));
$tabCosts = count(PropertyCost::forProperty((int) $p['id'], (int) ($_GET['annee'] ?? date('Y'))));
?>
<div data-tabs>
<nav class="tabs">
    <a href="#apercu">Vue d'ensemble</a>
    <a href="#baux">Location <span class="tab-count"><?= count($leases) ?></span></a>
    <a href="#documents">Documents &amp; état des lieux<?php if ($tabDocIssues): ?> <span class="tab-count tab-alert" title="Documents manquants ou expirés"><?= $tabDocIssues ?> ⚠</span><?php endif; ?></a>
    <a href="#finances">Dépenses &amp; charges</a>
</nav>

<section class="tab-panel" id="apercu">
<div class="grid grid-4 mb">
    <div class="stat"><div class="label">Coût total</div><div class="value"><?= euros($ind['total_cost']) ?></div></div>
    <div class="stat"><div class="label">Rentab. brute</div><div class="value"><?= number_format($ind['gross_yield'],2,',',' ') ?> %</div></div>
    <div class="stat"><div class="label">Rentab. nette</div><div class="value"><?= number_format($ind['net_yield'],2,',',' ') ?> %</div></div>
    <div class="stat"><div class="label">Cash-flow / mois</div><div class="value <?= $ind['cashflow_monthly']>=0?'pos':'neg' ?>"><?= euros($ind['cashflow_monthly']) ?></div></div>
</div>

<?php [$cfgDone, $cfgTotal, $cfgMissing] = Property::completeness($p); $cfgWarn = Property::warnings($p); ?>
<?php if ($cfgMissing || $cfgWarn): ?>
<div class="card config-card mb">
    <div style="display:flex;justify-content:space-between;gap:1rem;align-items:center;flex-wrap:wrap">
        <h3 style="margin:0">Configuration du bien : <?= $cfgDone ?> / <?= $cfgTotal ?> informations obligatoires</h3>
        <a href="<?= url('/biens/'.$p['id'].'/edit#etape-' . ($cfgMissing[0]['step'] ?? 1)) ?>" class="btn btn-primary btn-sm">Compléter →</a>
    </div>
    <div class="progress"><span style="width:<?= $cfgTotal ? round($cfgDone * 100 / $cfgTotal) : 100 ?>%"></span></div>
    <?php foreach ($cfgWarn as $w): ?><div class="flash flash-error">⚠️ <?= e($w) ?></div><?php endforeach; ?>
    <?php if ($cfgMissing): ?>
    <p class="small muted" style="margin:0 0 .3rem">À renseigner pour un bail conforme :</p>
    <div class="tasks">
        <?php foreach ($cfgMissing as $c): ?>
            <div class="task task-ko"><span class="task-ico">✘</span>
                <div class="task-body"><a href="<?= url('/biens/'.$p['id'].'/edit#etape-' . $c['step']) ?>"><strong><?= e($c['label']) ?></strong></a><?php if ($c['hint']): ?><span class="small"><?= e($c['hint']) ?></span><?php endif; ?></div></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="grid grid-2col">
    <div class="card">
        <h3>Caractéristiques</h3>
        <dl class="kv">
            <dt>Type</dt><dd><?= e(ucfirst($p['type'])) ?></dd>
            <dt>Surface</dt><dd><?= $p['surface_m2'] ? e($p['surface_m2']).' m²' : '—' ?></dd>
            <dt>Pièces</dt><dd><?= $p['rooms'] ?: '—' ?></dd>
            <dt>Date d'achat</dt><dd><?= fdate($p['purchase_date']) ?></dd>
            <dt>Compteur d'eau</dt><dd><?= !empty($p['water_meter']) ? e($p['water_meter']) : '—' ?></dd>
            <dt>PDL Enedis</dt><dd><?= !empty($p['enedis_pdl']) ? e($p['enedis_pdl']) : '—' ?></dd>
            <?php if (!empty($p['habitat_type'])): ?><dt>Habitat</dt><dd><?= e(Property::choice(Property::HABITAT, $p['habitat_type'])) ?><?= !empty($p['legal_regime']) ? ' — ' . e(mb_strtolower(Property::choice(Property::REGIMES, $p['legal_regime']))) : '' ?></dd><?php endif; ?>
            <?php if (!empty($p['construction_period'])): ?><dt>Construction</dt><dd><?= e(Property::choice(Property::PERIODS, $p['construction_period'])) ?></dd><?php endif; ?>
            <?php if (!empty($p['dpe_class'])): ?><dt>DPE</dt><dd><span class="dpe-tag dpe-<?= strtolower($p['dpe_class']) ?>"><span><?= e($p['dpe_class']) ?></span></span><?= !empty($p['ges_class']) ? ' GES ' . e($p['ges_class']) : '' ?></dd><?php endif; ?>
        </dl>
    </div>
    <div class="card">
        <h3>Détail de l'investissement</h3>
        <dl class="kv">
            <dt>Prix d'achat</dt><dd><?= euros($p['purchase_price']) ?></dd>
            <dt>Frais de notaire</dt><dd><?= euros($p['notary_fees']) ?></dd>
            <dt>Frais d'agence</dt><dd><?= euros($p['agency_fees']) ?></dd>
            <dt>Travaux</dt><dd><?= euros($p['works_cost']) ?></dd>
            <dt>Autres frais</dt><dd><?= euros($p['other_costs']) ?></dd>
            <dt><strong>Total</strong></dt><dd><strong><?= euros($ind['total_cost']) ?></strong></dd>
        </dl>
    </div>
    <div class="card">
        <h3>Financement & charges</h3>
        <dl class="kv">
            <dt>Emprunt</dt><dd><?= euros($p['loan_amount']) ?> à <?= number_format((float)$p['loan_rate'],2,',',' ') ?> %</dd>
            <dt>Mensualité</dt><dd><?= euros($p['loan_monthly']) ?></dd>
            <dt>Taxe foncière</dt><dd><?= euros($p['property_tax']) ?>/an</dd>
            <dt>Assurance PNO</dt><dd><?= euros($p['insurance_year']) ?>/an</dd>
            <dt>Charges non récup.</dt><dd><?= euros($p['charges_year']) ?>/an</dd>
            <dt>Charges totales</dt><dd><?= euros($ind['annual_charges']) ?>/an</dd>
        </dl>
    </div>
    <div class="card">
        <h3>Rendement</h3>
        <dl class="kv">
            <dt>Loyer mensuel</dt><dd><?= euros($ind['monthly_rent']) ?></dd>
            <dt>Loyers annuels</dt><dd><?= euros($ind['annual_rent']) ?></dd>
            <dt>Cash-flow annuel</dt><dd><?= euros($ind['cashflow_annual']) ?></dd>
        </dl>
        <?php if ($p['notes']): ?><p class="small muted mt"><?= nl2br(e($p['notes'])) ?></p><?php endif; ?>
    </div>
</div>
</section>

<section class="tab-panel" id="finances">
<div class="card fin-links">
    <span class="small muted">Chiffres de ce bien :</span>
    <a href="<?= url('/bilan/'.$p['id']) ?>" class="btn btn-sm">📒 Bilan</a>
    <a href="<?= url('/projection/'.$p['id']) ?>" class="btn btn-sm">📈 Projection</a>
    <a href="<?= url('/biens/'.$p['id'].'/fiscalite') ?>" class="btn btn-sm">📊 Fiscalité LMNP</a>
</div>
<div id="depenses">
<h2>Dépenses &amp; travaux <span class="muted small">(<?= count($expenses) ?>)</span></h2>
<p class="muted small">Achat, travaux, aménagement, mobilier… Ces montants s'ajoutent au coût total d'acquisition
et alimentent les amortissements LMNP.</p>

<div class="card">
    <form method="post" action="<?= url('/biens/'.$p['id'].'/depenses') ?>" class="expense-form">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field">
                <label>Catégorie</label>
                <select name="category">
                    <?php foreach (Expense::CATEGORIES as $val => $lbl): ?>
                        <option value="<?= e($val) ?>"><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field"><label>Libellé</label><input name="label" placeholder="Ex : Réfection salle de bain" required></div>
            <div class="field"><label>Montant (€)</label><input name="amount" required></div>
            <div class="field"><label>Date</label><input type="date" name="expense_date"></div>
        </div>
        <button class="btn btn-primary">+ Ajouter la dépense</button>
    </form>
</div>

<?php if ($expenses): ?>
<div class="table-wrap"><table>
    <thead><tr><th>Date</th><th>Catégorie</th><th>Libellé</th><th class="num">Montant</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($expenses as $ex): ?>
        <tr>
            <td><?= fdate($ex['expense_date']) ?></td>
            <td><?= e(Expense::CATEGORIES[$ex['category']] ?? $ex['category']) ?></td>
            <td><?= e($ex['label']) ?></td>
            <td class="num"><?= euros($ex['amount']) ?></td>
            <td class="right">
                <form class="inline-form" method="post" action="<?= url('/depenses/'.$ex['id'].'/delete') ?>" onsubmit="return confirm('Supprimer cette dépense ?')"><?= csrf_field() ?><button class="btn btn-sm btn-danger">×</button></form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3">Total des dépenses</th><th class="num"><?= euros($expensesTotal) ?></th><th></th></tr></tfoot>
</table></div>
<?php else: ?>
    <div class="card empty">Aucune dépense enregistrée pour ce bien.</div>
<?php endif; ?>
</div>

<div id="charges" class="mt">
<?php
$cy = (int) date('Y');
$costYear = (int) ($_GET['annee'] ?? $cy);
$costs = PropertyCost::forProperty((int) $p['id'], $costYear);
$costTot = array_sum(array_column($costs, 'amount'));
$costRec = array_sum(array_column($costs, 'recoverable'));
?>
<div class="page-head">
    <h2 style="margin:0">Charges et impôts réels <span class="muted small">(<?= $tabCosts ?>)</span></h2>
    <form method="get" action="<?= url('/biens/'.$p['id']) ?>#charges" class="actions">
        <select name="annee" onchange="this.form.submit()">
            <?php for ($y = $cy + 1; $y >= $cy - 6; $y--): ?><option <?= $y === $costYear ? 'selected' : '' ?>><?= $y ?></option><?php endfor; ?>
        </select>
    </form>
</div>
<p class="muted small">Saisissez les appels de charges du syndic, la régularisation annuelle et l'avis de taxe foncière.
    Ces montants réels remplacent les estimations dans le bilan annuel et la fiscalité LMNP, et servent à la régularisation des charges du locataire.</p>
<?php if ($costs): ?>
<div class="table-wrap"><table>
    <thead><tr><th>Date</th><th>Nature</th><th class="num">Montant</th><th class="num">dont récupérable</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($costs as $c): ?>
        <tr>
            <td><?= $c['cost_date'] ? fdate($c['cost_date']) : '—' ?></td>
            <td><?= e(PropertyCost::label($c)) ?><?= $c['notes'] ? '<br><span class="small muted">' . e($c['notes']) . '</span>' : '' ?></td>
            <td class="num"><?= euros($c['amount']) ?></td>
            <td class="num"><?= (float) $c['recoverable'] != 0.0 ? euros($c['recoverable']) : '—' ?></td>
            <td class="right"><form class="inline-form" method="post" action="<?= url('/biens/'.$p['id'].'/couts/'.$c['id'].'/delete') ?>" onsubmit="return confirm('Supprimer cette ligne ?')">
                <?= csrf_field() ?><button class="btn btn-sm btn-danger">×</button></form></td>
        </tr>
    <?php endforeach; ?>
        <tr class="total"><td colspan="2"><strong>Total <?= $costYear ?></strong></td><td class="num"><strong><?= euros($costTot) ?></strong></td><td class="num"><strong><?= euros($costRec) ?></strong></td><td></td></tr>
    </tbody>
</table></div>
<?php else: ?>
    <div class="card empty">Aucune charge réelle saisie pour <?= $costYear ?> : le bilan utilise les estimations de la fiche du bien.</div>
<?php endif; ?>
<form method="post" action="<?= url('/biens/'.$p['id'].'/couts') ?>" class="card">
    <?= csrf_field() ?>
    <h3>Ajouter une charge ou un impôt</h3>
    <div class="form-grid">
        <div class="field"><label>Nature</label>
            <select name="kind" id="cost-kind">
                <?php foreach (PropertyCost::KINDS as $k => [$label, $help]): ?>
                    <option value="<?= $k ?>" data-help="<?= e($help) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label>Date (appel, avis…)</label><input type="date" name="cost_date" id="cost-date"></div>
        <div class="field"><label>Année concernée</label><input type="number" name="year" id="cost-year" value="<?= $costYear ?>" min="2000" max="2100"></div>
        <div class="field"><label>Montant (€)</label><input name="amount" inputmode="decimal" required placeholder="ex. 312,50"></div>
        <div class="field"><label id="rec-label">dont récupérable sur le locataire (€)</label><input name="recoverable" id="cost-rec" inputmode="decimal" placeholder="0"></div>
        <div class="field"><label>Libellé (optionnel)</label><input name="label" placeholder="ex. Appel T1 2026"></div>
    </div>
    <p class="hint" id="cost-help"></p>
    <div class="field"><label>Note (optionnel)</label><input name="notes" maxlength="255"></div>
    <button class="btn btn-primary">Ajouter</button>
</form>
<script>
(function () {
    var k = document.getElementById('cost-kind'), help = document.getElementById('cost-help'), rec = document.getElementById('cost-rec'),
        lab = document.getElementById('rec-label'), d = document.getElementById('cost-date'), y = document.getElementById('cost-year');
    function upd() {
        help.textContent = k.options[k.selectedIndex].dataset.help || '';
        rec.disabled = k.value === 'assurance';
        lab.textContent = k.value === 'taxe_fonciere' ? 'dont TEOM — récupérable (€)' : 'dont récupérable sur le locataire (€)';
    }
    k.addEventListener('change', upd); upd();
    d.addEventListener('change', function () { if (d.value) y.value = d.value.slice(0, 4); });
})();
</script>
</div>
</section>

<section class="tab-panel" id="baux">
<?php $settingsAll = Setting::all(); ?>
<div class="page-head">
    <h2 style="margin:0">Location de ce bien</h2>
    <a href="<?= url('/baux/new?bien='.$p['id']) ?>" class="btn btn-sm">+ Nouveau bail</a>
</div>
<?php if (!$leases): ?>
    <div class="card empty">Aucun bail pour ce bien. <a href="<?= url('/baux/new?bien='.$p['id']) ?>">Créer le bail</a>.</div>
<?php else: ?>
<div class="table-wrap"><table>
    <thead><tr><th>Locataire</th><th>Début</th><th class="num">Loyer CC</th><th>Où en est-on ?</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($leases as $l): $ph = Lease::phase($l); ?>
        <tr>
            <td><a href="<?= url('/baux/'.$l['id']) ?>"><strong><?= e($l['first_name'].' '.$l['last_name']) ?></strong></a></td>
            <td><?= fdate($l['start_date']) ?></td>
            <td class="num"><?= euros((float)$l['rent_amount'] + (float)$l['charges_amount']) ?></td>
            <td><?php if ($ph['key'] !== 'termine' && ($full = Lease::find((int) $l['id']))): $j = Lease::journey($full, $settingsAll); $cur = $j['steps'][$j['current']]; ?>
                    <span class="mini-steps"><?php foreach ($j['steps'] as $st): ?><i class="ms-<?= $st['state'] ?>"></i><?php endforeach; ?></span>
                    <span class="small"><strong><?= e($cur['label']) ?></strong><?= $cur['note'] ? ' — ' . e($cur['note']) : '' ?></span>
                <?php else: ?><span class="badge badge-<?= $ph['badge'] ?>"><?= e($ph['label']) ?></span><?php endif; ?></td>
            <td class="right"><a href="<?= url('/baux/'.$l['id']) ?>" class="btn btn-sm">Ouvrir</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
</section>

<section class="tab-panel" id="documents">
<?php
$pid = (int) $property['id'];
$docTypes = PropertyDocument::types();
$allDocs = PropertyDocument::forProperty($pid);
$docIssues = PropertyDocument::issues($pid);
$currentIds = array_column(PropertyDocument::current($pid), 'id');
?>
<h2>Documents légaux du logement</h2>
<p class="muted small">Diagnostics et documents à remettre au locataire avec le bail. Ils sont ajoutés automatiquement au
    dossier du locataire (fiche du bail → « Dossier du locataire »). Formats acceptés : PDF, JPG, PNG — 10 Mo maximum.</p>
<?php if ($docIssues): ?>
    <div class="flash flash-error small"><?= implode('<br>', array_map('e', $docIssues)) ?></div>
<?php endif; ?>
<?php if ($allDocs): ?>
<div class="table-wrap"><table>
    <thead><tr><th>Document</th><th>Date</th><th>Valable jusqu'au</th><th>Fichier</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($allDocs as $d): $exp = PropertyDocument::expiry($d); $old = !in_array($d['id'], $currentIds, false); ?>
        <tr<?= $old ? ' class="muted"' : '' ?>>
            <td><?= e(PropertyDocument::label($d)) ?><?= $old ? ' <span class="small">(remplacé)</span>' : '' ?></td>
            <td><?= $d['doc_date'] ? fdate($d['doc_date']) : '—' ?></td>
            <td><?php if ($exp): ?><span class="badge badge-<?= $exp < date('Y-m-d') ? 'late' : 'paid' ?>"><?= fdate($exp) ?></span><?php else: ?>—<?php endif; ?></td>
            <td><a href="<?= url('/biens/'.$pid.'/documents/'.$d['id']) ?>" target="_blank"><?= e($d['filename']) ?></a>
                <span class="small muted">(<?= number_format($d['size'] / 1024, 0, ',', ' ') ?> Ko)</span></td>
            <td class="right"><form class="inline-form" method="post" action="<?= url('/biens/'.$pid.'/documents/'.$d['id'].'/delete') ?>" onsubmit="return confirm('Supprimer ce document ?')">
                <?= csrf_field() ?><button class="btn btn-sm btn-danger">×</button></form></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
<form method="post" action="<?= url('/biens/'.$pid.'/documents') ?>" enctype="multipart/form-data" class="card">
    <?= csrf_field() ?>
    <h3>Ajouter un document</h3>
    <div class="form-grid">
        <div class="field"><label>Type de document</label>
            <select name="doc_type" id="doc-type">
                <?php foreach ($docTypes as $k => [$label, $help, $req]): ?>
                    <option value="<?= $k ?>" data-help="<?= e($help) ?>"><?= e($label) ?><?= $req ? ' *' : '' ?></option>
                <?php endforeach; ?>
            </select>
            <span class="hint" id="doc-help"></span>
        </div>
        <div class="field"><label>Date du document / du diagnostic</label><input type="date" name="doc_date"></div>
        <div class="field" id="doc-title" style="display:none"><label>Intitulé</label><input name="title" placeholder="ex. Attestation d'entretien chaudière"></div>
        <div class="field"><label>Fichier</label><input type="file" name="file" accept="application/pdf,image/jpeg,image/png" required></div>
    </div>
    <p class="hint">* document obligatoire pour toute location. Ajouter un document du même type remplace le précédent dans le dossier du locataire.</p>
    <button class="btn btn-primary">Ajouter</button>
</form>
<script>
(function () {
    var sel = document.getElementById('doc-type'), help = document.getElementById('doc-help'), title = document.getElementById('doc-title');
    function upd() { help.textContent = sel.options[sel.selectedIndex].dataset.help || ''; title.style.display = sel.value === 'autre' ? '' : 'none'; }
    sel.addEventListener('change', upd); upd();
})();
</script>




<?php $tpl = Inspection::template($p); ?>
<h2 id="edl" class="mt">Modèle d'état des lieux du logement</h2>
<p class="muted small">Pièces, clés et inventaire propres à ce logement : chaque nouvel état des lieux d'entrée part de ce modèle,
    et celui de sortie reprend l'état des lieux d'entrée. Les états des lieux déjà créés ne sont pas modifiés.
    <?= $tpl['custom'] ? '' : '<strong>Modèle par défaut</strong> — adaptez-le à ce logement puis enregistrez.' ?></p>
<form method="post" action="<?= url('/biens/'.$p['id'].'/modele-edl') ?>" class="card" id="edl-template">
    <?= csrf_field() ?>
    <div class="form-grid">
        <div class="field"><label>Résidence / bâtiment</label><input name="residence" value="<?= e($tpl['residence']) ?>" placeholder="ex. Résidence Les Tilleuls, bât. B"></div>
        <div class="field"><label>Désignation</label><input name="designation" value="<?= e($tpl['designation']) ?>" placeholder="Appartement meublé — 1er étage — 23 m² (loi Carrez)"></div>
        <div class="field"><label>Annexe privative</label><input name="annexe" value="<?= e($tpl['annexe']) ?>" placeholder="ex. Parking n° 12 (sous-sol)"></div>
        <div class="field"><label>Chauffage / eau chaude</label><input name="heating" value="<?= e($tpl['heating']) ?>" placeholder="Individuels électriques"></div>
    </div>
    <div class="form-grid">
        <div class="field"><label>Pièces et éléments</label>
            <textarea name="rooms" rows="16" style="font-family:monospace;font-size:.85rem"><?= e($tpl['rooms']) ?></textarea>
            <span class="hint">« # Nom de la pièce » puis un élément par ligne.</span></div>
        <div class="field"><label>Clés et accès</label>
            <textarea name="keys" rows="6" style="font-family:monospace;font-size:.85rem"><?= e($tpl['keys']) ?></textarea>
            <span class="hint">Une ligne par élément : « libellé | nombre remis ».</span></div>
    </div>
    <div class="field"><label>Inventaire du mobilier (location meublée)</label>
        <textarea name="inventory" rows="16" style="font-family:monospace;font-size:.85rem"><?= e($tpl['inventory']) ?></textarea>
        <span class="hint">« # Catégorie » puis une ligne par élément : « libellé | quantité | état (Neuf, Bon, Usagé, Dégradé) | observation ».
            Ex. : <code>Chaise coque | 3 | Bon</code></span></div>
    <div class="actions">
        <button class="btn btn-primary">Enregistrer le modèle</button>
        <button type="button" class="btn" data-fill="example">Charger l'exemple « studio meublé »</button>
        <button type="button" class="btn" data-fill="default">Revenir au modèle par défaut</button>
    </div>
</form>
<script>
(function () {
    var presets = <?= json_encode([
        'example' => ['rooms' => Inspection::EXAMPLE_ROOMS, 'keys' => Inspection::EXAMPLE_KEYS, 'inventory' => Inspection::EXAMPLE_INVENTORY],
        'default' => ['rooms' => Inspection::DEFAULT_ROOMS, 'keys' => Inspection::DEFAULT_KEYS, 'inventory' => Inspection::DEFAULT_INVENTORY],
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
    var form = document.getElementById('edl-template');
    form.querySelectorAll('[data-fill]').forEach(function (b) {
        b.addEventListener('click', function () {
            if (!confirm('Remplacer les pièces, les clés et l\'inventaire ci-dessus ? (rien n\'est enregistré tant que vous ne cliquez pas sur « Enregistrer le modèle »)')) return;
            var p = presets[b.dataset.fill];
            ['rooms', 'keys', 'inventory'].forEach(function (k) { form.elements[k].value = p[k]; });
        });
    });
})();
</script>
</section>

</div>
