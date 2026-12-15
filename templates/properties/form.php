<?php
/** @var array|null $property */
$p = $property;
$val = fn($k, $d = '') => e((string) ($p[$k] ?? $d));
$isEdit = $p !== null;
$action = $isEdit ? url('/biens/' . $p['id']) : url('/biens');

/** Liste déroulante. */
$select = function (string $name, array $list, string $placeholder = '— choisir —') use ($p): string {
    $cur = (string) ($p[$name] ?? '');
    $h = '<select name="' . e($name) . '"><option value="">' . e($placeholder) . '</option>';
    foreach ($list as $k => $lbl) $h .= '<option value="' . e((string) $k) . '"' . ($cur === (string) $k ? ' selected' : '') . '>' . e($lbl) . '</option>';
    return $h . '</select>';
};
/** Suggestions cliquables ajoutées au champ texte. */
$chips = function (string $target, array $items): string {
    $h = '<div class="chips" data-target="' . e($target) . '">';
    foreach ($items as $it) $h .= '<button type="button" class="chip">+ ' . e($it) . '</button>';
    return $h . '</div>';
};
/** Marque « obligatoire dans le bail ». */
$req = '<span class="req-badge" title="Mention obligatoire du bail">bail</span>';
// Documents déjà déposés (le plus récent de chaque type).
$docTypes = PropertyDocument::types();
$current = [];
if ($isEdit) foreach (PropertyDocument::current((int) $p['id']) as $d) if ($d['doc_type'] !== 'autre') $current[$d['doc_type']] = $d;
$others = $isEdit ? array_values(array_filter(PropertyDocument::current((int) $p['id']), fn($d) => $d['doc_type'] === 'autre')) : [];
$rules = Property::documentRules((string) ($p['construction_period'] ?? ''), ($p['legal_regime'] ?? '') === 'copropriete');
$warnings = $isEdit ? Property::warnings($p) : [];
?>
<div class="page-head">
    <div>
        <h1><?= $isEdit ? 'Configurer « ' . e($p['label']) . ' »' : 'Nouveau bien' ?></h1>
        <p class="muted small">Les champs marqués <span class="req-badge">bail</span> sont des mentions obligatoires du contrat de location (décret n° 2015-587).
            Aucun champ n'est bloquant : <strong>💾 Enregistrer</strong> garde ce qui est rempli à n'importe quelle étape, vous complétez le reste plus tard.</p>
    </div>
    <a href="<?= $isEdit ? url('/biens/'.$p['id']) : url('/biens') ?>" class="btn">Annuler</a>
</div>

<form method="post" action="<?= $action ?>" class="wizard" id="wizard" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="_step" value="1">

    <ol class="wiz-nav">
        <?php foreach (Property::STEPS as $n => $lbl): ?>
            <li><a href="#etape-<?= $n ?>" data-goto="<?= $n ?>"><span class="wiz-num"><?= $n ?></span><span class="wiz-lbl"><?= e($lbl) ?></span></a></li>
        <?php endforeach; ?>
    </ol>

    <!-- 1. Le logement -->
    <section class="wiz-step" id="etape-1" data-step="1">
    <fieldset>
        <legend>1. Le logement</legend>
        <div class="form-grid">
            <div class="field"><label>Nom du bien</label><input name="label" value="<?= $val('label') ?>" placeholder="Ex : Studio rue Victor Hugo"><span class="hint">Pour vous repérer (n'apparaît pas dans le bail).</span></div>
            <div class="field">
                <label>Type de bien</label>
                <select name="type" id="prop-type">
                    <?php foreach (Property::TYPES as $t): ?>
                        <option value="<?= e($t) ?>" <?= ($p['type'] ?? 'appartement')===$t?'selected':'' ?>><?= e(ucfirst($t)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="field" data-need="Adresse du logement"><label>Adresse <?= $req ?></label><input name="address" value="<?= $val('address') ?>" placeholder="N° et rue"></div>
        <div class="form-grid">
            <div class="field" data-need="Code postal"><label>Code postal <?= $req ?></label><input name="postal_code" value="<?= $val('postal_code') ?>" inputmode="numeric" maxlength="10"></div>
            <div class="field" data-need="Ville"><label>Ville <?= $req ?></label><input name="city" value="<?= $val('city') ?>"></div>
            <div class="field"><label>Étage / situation</label><input name="floor" value="<?= $val('floor') ?>" placeholder="Ex : 1er étage, porte gauche, bâtiment B"></div>
        </div>
        <div class="form-grid" data-home>
            <div class="field" data-need="Type d'habitat"><label>Type d'habitat <?= $req ?></label><?= $select('habitat_type', Property::HABITAT) ?></div>
            <div class="field" data-need="Régime juridique de l'immeuble"><label>Régime juridique <?= $req ?></label><?= $select('legal_regime', Property::REGIMES) ?>
                <span class="hint">Copropriété : immeuble avec syndic.</span></div>
            <div class="field" data-need="Période de construction"><label>Période de construction <?= $req ?></label><?= $select('construction_period', Property::PERIODS) ?>
                <span class="hint">Détermine les diagnostics à fournir (plomb, amiante).</span></div>
        </div>
    </fieldset>
    </section>

    <!-- 2. Description -->
    <section class="wiz-step" id="etape-2" data-step="2">
    <fieldset>
        <legend>2. Description du logement</legend>
        <div class="form-grid">
            <div class="field" data-need="Surface habitable" data-home><label>Surface habitable (m²) <?= $req ?></label><input name="surface_m2" value="<?= $val('surface_m2') ?>" inputmode="decimal"><span class="hint">Loi Boutin (hors murs, cloisons, gaines, < 1,80 m).</span></div>
            <div class="field" data-need="Nombre de pièces principales" data-home><label>Pièces principales <?= $req ?></label><input name="rooms" value="<?= $val('rooms') ?>" inputmode="numeric"><span class="hint">Séjour et chambres (hors cuisine, salle d'eau).</span></div>
        </div>
        <div data-home>
        <div class="field" data-need="Éléments d'équipement du logement"><label>Éléments d'équipement <?= $req ?></label>
            <textarea name="equipment" id="f-equipment" rows="2" placeholder="Ex : cuisine équipée (plaques, four, réfrigérateur), salle d'eau avec douche, WC séparés"><?= $val('equipment') ?></textarea>
            <?= $chips('f-equipment', ['Cuisine équipée', 'Kitchenette', 'Salle d\'eau avec douche', 'Salle de bains avec baignoire', 'WC séparés', 'Lave-linge', 'Double vitrage', 'Volets roulants', 'Interphone', 'Digicode']) ?></div>
        <div class="field"><label>Autres parties du logement</label>
            <input name="other_parts" id="f-other" value="<?= $val('other_parts') ?>" placeholder="Ex : balcon, terrasse, grenier, jardin">
            <?= $chips('f-other', ['Balcon', 'Terrasse', 'Loggia', 'Grenier', 'Jardin privatif', 'Mezzanine']) ?></div>
        <div class="field"><label>Locaux et équipements accessoires à usage privatif</label>
            <input name="private_annexes" id="f-annex" value="<?= $val('private_annexes') ?>" placeholder="Ex : cave, place de stationnement en sous-sol">
            <?= $chips('f-annex', ['Cave', 'Place de stationnement', 'Garage', 'Box', 'Cellier']) ?></div>
        <div class="field"><label>Locaux, parties et équipements à usage commun</label>
            <input name="common_areas" id="f-common" value="<?= $val('common_areas') ?>" placeholder="Ex : ascenseur, local vélos, espaces verts">
            <?= $chips('f-common', ['Ascenseur', 'Local vélos', 'Local poubelles', 'Espaces verts', 'Gardiennage', 'Interphone']) ?></div>
        <div class="field" data-need="Accès aux technologies de l'information"><label>Accès aux technologies de l'information <?= $req ?></label>
            <input name="tic_access" id="f-tic" value="<?= $val('tic_access') ?>" placeholder="Ex : raccordement à la fibre optique">
            <?= $chips('f-tic', ['Fibre optique', 'ADSL / VDSL', 'Câble', 'Antenne TV collective', 'Aucun raccordement']) ?></div>
        </div>
    </fieldset>
    </section>

    <!-- 3. Énergie et compteurs -->
    <section class="wiz-step" id="etape-3" data-step="3">
    <fieldset data-home>
        <legend>3. Énergie</legend>
        <div class="form-grid">
            <div class="field" data-need="Mode de production du chauffage"><label>Chauffage <?= $req ?></label><?= $select('heating_mode', Property::MODES) ?></div>
            <div class="field"><label>Énergie du chauffage</label><?= $select('heating_energy', Property::ENERGIES) ?></div>
            <div class="field" data-need="Mode de production d'eau chaude"><label>Eau chaude <?= $req ?></label><?= $select('hot_water_mode', Property::MODES) ?></div>
            <div class="field"><label>Énergie de l'eau chaude</label><?= $select('hot_water_energy', Property::ENERGIES) ?></div>
        </div>
        <div class="form-grid">
            <div class="field" data-need="Classe énergie du DPE"><label>Classe énergie (DPE) <?= $req ?></label>
                <div class="dpe-pick" data-name="dpe_class">
                    <?php foreach (Property::DPE as $c): ?>
                        <label class="dpe-<?= strtolower($c) ?>"><input type="radio" name="dpe_class" value="<?= $c ?>" <?= ($p['dpe_class'] ?? '') === $c ? 'checked' : '' ?>><span><?= $c ?></span></label>
                    <?php endforeach; ?>
                </div>
                <div class="dpe-warn" id="dpe-warn"></div>
            </div>
            <div class="field"><label>Classe climat (GES)</label>
                <div class="dpe-pick">
                    <?php foreach (Property::DPE as $c): ?>
                        <label class="ges-<?= strtolower($c) ?>"><input type="radio" name="ges_class" value="<?= $c ?>" <?= ($p['ges_class'] ?? '') === $c ? 'checked' : '' ?>><span><?= $c ?></span></label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="form-grid">
            <div class="field"><label>Dépenses d'énergie estimées : de (€/an)</label><input name="energy_cost_min" value="<?= $val('energy_cost_min') ?>" inputmode="numeric"></div>
            <div class="field"><label>à (€/an)</label><input name="energy_cost_max" value="<?= $val('energy_cost_max') ?>" inputmode="numeric"></div>
            <div class="field"><label>Prix de l'énergie de référence (année)</label><input name="energy_cost_year" value="<?= $val('energy_cost_year') ?>" inputmode="numeric" placeholder="<?= date('Y') - 1 ?>"><span class="hint">Les trois valeurs figurent sur le DPE.</span></div>
        </div>
    </fieldset>
    <fieldset>
        <legend>Compteurs</legend>
        <p class="hint">Visibles par le locataire dans son espace (ouverture des contrats d'eau et d'électricité).</p>
        <div class="form-grid">
            <div class="field"><label>N° compteur d'eau</label><input name="water_meter" value="<?= $val('water_meter') ?>"></div>
            <div class="field"><label>PDL Enedis (point de livraison)</label><input name="enedis_pdl" value="<?= $val('enedis_pdl') ?>" inputmode="numeric" placeholder="14 chiffres">
                <span class="hint">Figure sur le compteur Linky et les factures d'électricité.</span></div>
        </div>
    </fieldset>
    </section>

    <!-- 4. Achat et financement -->
    <section class="wiz-step" id="etape-4" data-step="4">
    <fieldset>
        <legend>4. Coût d'acquisition (investissement)</legend>
        <div class="form-grid">
            <div class="field"><label>Date d'achat</label><input type="date" name="purchase_date" value="<?= $val('purchase_date') ?>"></div>
            <div class="field"><label>Prix d'achat (€)</label><input name="purchase_price" value="<?= $val('purchase_price','0') ?>" inputmode="decimal"></div>
            <div class="field"><label>Frais de notaire (€)</label><input name="notary_fees" value="<?= $val('notary_fees','0') ?>" inputmode="decimal"></div>
            <div class="field"><label>Frais d'agence (€)</label><input name="agency_fees" value="<?= $val('agency_fees','0') ?>" inputmode="decimal"></div>
            <div class="field"><label>Travaux (€)</label><input name="works_cost" value="<?= $val('works_cost','0') ?>" inputmode="decimal"></div>
            <div class="field"><label>Autres frais (€)</label><input name="other_costs" value="<?= $val('other_costs','0') ?>" inputmode="decimal"></div>
        </div>
    </fieldset>
    <fieldset>
        <legend>Financement</legend>
        <p class="hint">Laissez à 0 si le bien a été payé comptant.</p>
        <div class="form-grid">
            <div class="field"><label>Capital emprunté (€)</label><input name="loan_amount" id="loan-amount" value="<?= $val('loan_amount','0') ?>" inputmode="decimal"></div>
            <div class="field"><label>Taux annuel (%)</label><input name="loan_rate" id="loan-rate" value="<?= $val('loan_rate','0') ?>" inputmode="decimal"></div>
            <div class="field"><label>Durée (mois)</label><input name="loan_duration_months" id="loan-months" value="<?= $val('loan_duration_months','0') ?>" inputmode="numeric"></div>
            <div class="field"><label>Mensualité (€, assurance incl.)</label><input name="loan_monthly" id="loan-monthly" value="<?= $val('loan_monthly','0') ?>" inputmode="decimal">
                <span class="hint" id="loan-calc"></span></div>
            <div class="field"><label>Date de la 1re échéance</label><input type="date" name="loan_start_date" value="<?= $val('loan_start_date') ?>">
                <span class="hint">Vide = le mois qui suit l'achat. À renseigner en cas de différé.</span></div>
        </div>
    </fieldset>
    </section>

    <!-- 5. Charges et fiscalité -->
    <section class="wiz-step" id="etape-5" data-step="5">
    <fieldset>
        <legend>5. Charges annuelles récurrentes</legend>
        <div class="form-grid">
            <div class="field"><label>Taxe foncière (€/an)</label><input name="property_tax" value="<?= $val('property_tax','0') ?>" inputmode="decimal"></div>
            <div class="field"><label>Assurance PNO (€/an)</label><input name="insurance_year" value="<?= $val('insurance_year','0') ?>" inputmode="decimal"><span class="hint">Obligatoire en copropriété.</span></div>
            <div class="field"><label>Charges copro non récup. (€/an)</label><input name="charges_year" value="<?= $val('charges_year','0') ?>" inputmode="decimal"></div>
            <div class="field"><label>Frais de gestion (% du loyer)</label><input name="mgmt_fees_pct" value="<?= $val('mgmt_fees_pct','0') ?>" inputmode="decimal"></div>
        </div>
    </fieldset>
    <fieldset data-home>
        <legend>Encadrement des loyers</legend>
        <div class="form-grid">
            <div class="field" data-need="Zone d'encadrement des loyers (oui / non)"><label>Le logement est-il en zone d'encadrement des loyers ? <?= $req ?></label>
                <select name="rent_control" id="rent-control">
                    <option value="">— choisir —</option>
                    <option value="0" <?= isset($p['rent_control']) && $p['rent_control'] !== null && (int) $p['rent_control'] === 0 ? 'selected' : '' ?>>Non</option>
                    <option value="1" <?= (int) ($p['rent_control'] ?? 0) === 1 ? 'selected' : '' ?>>Oui</option>
                </select>
                <span class="hint">Paris, Lille, Lyon, Villeurbanne, Montpellier, Bordeaux, Grenoble, Plaine Commune, Est Ensemble, Pays basque…</span></div>
            <div class="field" data-rent-ref data-need="Loyer de référence"><label>Loyer de référence (€/m²) <?= $req ?></label><input name="rent_reference" value="<?= $val('rent_reference') ?>" inputmode="decimal"></div>
            <div class="field" data-rent-ref data-need="Loyer de référence majoré"><label>Loyer de référence majoré (€/m²) <?= $req ?></label><input name="rent_reference_max" value="<?= $val('rent_reference_max') ?>" inputmode="decimal">
</div>
        </div>
    </fieldset>
    <fieldset>
        <legend>Paramètres fiscaux LMNP</legend>
        <p class="hint">Utilisés pour le calcul des amortissements et du résultat en location meublée.</p>
        <div class="form-grid">
            <div class="field">
                <label>Régime fiscal</label>
                <select name="tax_regime">
                    <option value="reel" <?= ($p['tax_regime'] ?? 'reel')==='reel'?'selected':'' ?>>Réel</option>
                    <option value="micro" <?= ($p['tax_regime'] ?? '')==='micro'?'selected':'' ?>>Micro-BIC</option>
                </select>
            </div>
            <div class="field"><label>Part du terrain (%)</label><input name="land_share_pct" value="<?= $val('land_share_pct','15') ?>"><p class="hint">Non amortissable (souvent 10–20 %).</p></div>
            <div class="field"><label>Amort. bâti (ans)</label><input name="amort_years_building" value="<?= $val('amort_years_building','30') ?>"></div>
            <div class="field"><label>Amort. mobilier (ans)</label><input name="amort_years_furniture" value="<?= $val('amort_years_furniture','7') ?>"></div>
            <div class="field"><label>Amort. travaux (ans)</label><input name="amort_years_works" value="<?= $val('amort_years_works','10') ?>"></div>
            <div class="field"><label>Frais de comptable (€/an)</label><input name="accountant_fees" value="<?= $val('accountant_fees','0') ?>"></div>
        </div>
    </fieldset>
    </section>

    <!-- 6. Documents à remettre au locataire -->
    <section class="wiz-step" id="etape-6" data-step="6">
    <fieldset>
        <legend>6. Documents à remettre au locataire</legend>
        <p class="hint" style="margin-top:0">Diagnostics et documents joints au bail (dossier de diagnostic technique, art. 3-3 de la loi du 6 juillet 1989).
            Ils sont ajoutés automatiquement au dossier du locataire et à son espace. PDF, JPG ou PNG — <?= e(ini_get('upload_max_filesize')) ?> maximum par fichier.
            La liste s'adapte à la période de construction et au régime de l'immeuble (étape 1).</p>
        <div class="doc-rows" data-home>
        <?php foreach ($rules + ['autre' => 'si_concerne'] as $type => $rule):
            [$label, $help, , $months] = $docTypes[$type];
            $d = $current[$type] ?? null;
            $exp = $d ? PropertyDocument::expiry($d) : null;
            $expired = $exp !== null && $exp < date('Y-m-d');
            $valid = $d && !$expired;
            $base = ['dpe' => 'obligatoire', 'erp' => 'obligatoire', 'notice' => 'obligatoire'][$type] ?? 'si_concerne'; ?>
            <div class="doc-row" data-doc="<?= e($type) ?>" data-rule="<?= e((string) $rule) ?>" data-valid="<?= $valid ? '1' : '0' ?>">
                <div class="doc-row-head">
                    <span class="doc-state"><?= $valid ? '✔' : '✘' ?></span>
                    <div class="doc-row-title">
                        <strong><?= e($type === 'autre' ? 'Autre document (facultatif)' : $label) ?></strong>
                        <span class="doc-badge"><?= $rule === 'obligatoire' ? 'obligatoire' : ($rule === null ? 'non concerné' : 'si concerné') ?></span>
                        <div class="small muted"><?= e($help) ?></div>
                        <?php if ($d): ?>
                            <div class="small">Déposé : <a href="<?= url('/biens/' . $p['id'] . '/documents/' . $d['id']) ?>" target="_blank"><?= e($d['filename']) ?></a>
                                <?= $d['doc_date'] ? ' — du ' . fdate($d['doc_date']) : '' ?>
                                <?php if ($exp): ?> — <span class="badge badge-<?= $expired ? 'late' : 'paid' ?>"><?= $expired ? 'expiré le ' : 'valable jusqu\'au ' ?><?= fdate($exp) ?></span><?php endif; ?></div>
                        <?php endif; ?>
                        <?php if ($type === 'autre' && $others): ?>
                            <div class="small">Déjà déposés : <?php foreach ($others as $i => $o): ?><?= $i ? ', ' : '' ?><a href="<?= url('/biens/' . $p['id'] . '/documents/' . $o['id']) ?>" target="_blank"><?= e(PropertyDocument::label($o)) ?></a><?php endforeach; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="doc-row-inputs"<?= $type !== 'autre' && !$valid ? ' data-need="' . e($label) . ' (document à déposer)"' : '' ?>>
                    <?php if ($type === 'autre'): ?>
                        <input name="doc_title[autre]" placeholder="Intitulé (ex. attestation d'entretien chaudière)">
                    <?php endif; ?>
                    <label class="doc-file"><span><?= $d ? 'Remplacer' : 'Choisir le fichier' ?></span>
                        <input type="file" name="doc_file[<?= e($type) ?>]" accept="application/pdf,image/jpeg,image/png"></label>
                    <?php if ($months): ?>
                        <label class="doc-date small">Date du diagnostic <input type="date" name="doc_date[<?= e($type) ?>]"></label>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <?php if ($isEdit): ?><p class="small muted">Tous les documents (y compris les anciennes versions) : <a href="<?= url('/biens/' . $p['id']) ?>#documents">onglet « Documents légaux »</a>.</p><?php endif; ?>
    </fieldset>
    </section>

    <!-- 7. Vérification -->
    <section class="wiz-step" id="etape-7" data-step="7">
    <fieldset>
        <legend>7. Vérification</legend>
        <div id="wiz-recap"></div>
        <?php foreach ($warnings as $w): ?><div class="flash flash-error">⚠️ <?= e($w) ?></div><?php endforeach; ?>
        <div class="field mt"><label>Notes</label><textarea name="notes"><?= $val('notes') ?></textarea></div>
    </fieldset>
    </section>

    <div class="wiz-bar">
        <button type="button" class="btn" id="wiz-prev">← Précédent</button>
        <span class="wiz-spacer"></span>
        <button type="submit" class="btn" name="_after" value="stay" id="wiz-save-now" title="Enregistre ce qui est rempli, même incomplet, et reste sur cette étape">💾 Enregistrer</button>
        <button type="button" class="btn btn-primary" id="wiz-next">Suivant →</button>
        <button type="submit" class="btn btn-primary" name="_after" value="finish" id="wiz-finish">✔ Terminer</button>
    </div>
</form>

<?php if ($isEdit): ?>
<form id="delete-prop" method="post" action="<?= url('/biens/'.$p['id'].'/delete') ?>" class="mt" style="text-align:right"><?= csrf_field() ?>
    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce bien et ses baux/loyers associés ?')">Supprimer ce bien</button></form>
<?php endif; ?>

<script>
(function () {
    var form = document.getElementById('wizard');
    var steps = [].slice.call(form.querySelectorAll('.wiz-step'));
    var links = [].slice.call(form.querySelectorAll('[data-goto]'));
    var max = steps.length, cur = 1;
    form.classList.add('wiz-on');

    function isHome() {
        return ['parking', 'terrain', 'local commercial'].indexOf(document.getElementById('prop-type').value) < 0;
    }
    function filled(field) {
        if (field.closest('.doc-row')) { var fi = field.querySelector('input[type=file]'); return !!(fi && fi.files && fi.files.length); }
        var els = field.querySelectorAll('input,select,textarea');
        for (var i = 0; i < els.length; i++) {
            var el = els[i];
            if (el.type === 'radio') { if (el.checked) return true; continue; }
            if (el.value.trim() !== '' && !(el.tagName === 'INPUT' && /^0([.,]0*)?$/.test(el.value.trim()) && el.inputMode !== 'text')) return true;
        }
        return false;
    }
    function relevant(field) {
        if (field.closest('[data-home]') && !isHome()) return false;
        var row = field.closest('.doc-row');
        if (row) return row.getAttribute('data-rule') === 'obligatoire';
        if (field.hasAttribute('data-rent-ref') && document.getElementById('rent-control').value !== '1') return false;
        return true;
    }
    function missing(step) {
        return [].slice.call((step || form).querySelectorAll('[data-need]')).filter(function (f) { return relevant(f) && !filled(f); });
    }
    // Documents à fournir selon la période de construction et le régime de l'immeuble (cf. Property::documentRules).
    function docRules() {
        var period = form.querySelector('[name=construction_period]').value;
        var copro = form.querySelector('[name=legal_regime]').value === 'copropriete';
        var before97 = ['avant_1949', '1949_1974', '1975_1989'].indexOf(period) >= 0;
        var rules = { dpe: 'obligatoire', erp: 'obligatoire', notice: 'obligatoire',
            crep: period === 'avant_1949' ? 'obligatoire' : '',
            amiante: before97 ? 'obligatoire' : (period === '1990_2005' || period === '' ? 'si_concerne' : ''),
            electricite: 'si_concerne', gaz: 'si_concerne', copro: copro ? 'si_concerne' : '', bruit: 'si_concerne', autre: 'si_concerne' };
        form.querySelectorAll('.doc-row').forEach(function (row) {
            var r = rules[row.getAttribute('data-doc')] || '';
            row.setAttribute('data-rule', r);
            row.classList.toggle('doc-na', r === '');
            row.querySelector('.doc-badge').textContent = r === 'obligatoire' ? 'obligatoire' : (r ? 'si concerné' : 'non concerné');
            var fi = row.querySelector('input[type=file]'), chosen = fi.files && fi.files.length;
            var ok = chosen || row.getAttribute('data-valid') === '1';
            row.classList.toggle('doc-ok', !!ok);
            row.classList.toggle('doc-ko', !ok && r === 'obligatoire');
            row.querySelector('.doc-state').textContent = ok ? '✔' : (r === 'obligatoire' ? '✘' : '–');
            row.querySelector('.doc-file span').textContent = chosen ? '📎 ' + fi.files[0].name : (row.getAttribute('data-valid') === '1' || row.querySelector('a') ? 'Remplacer' : 'Choisir le fichier');
        });
    }
    function refresh() {
        docRules();
        form.querySelectorAll('[data-home]').forEach(function (el) { el.hidden = !isHome(); });
        form.querySelectorAll('[data-rent-ref]').forEach(function (el) { el.hidden = document.getElementById('rent-control').value !== '1'; });
        steps.forEach(function (s, i) {
            var n = missing(s).length, li = links[i].parentNode;
            var has = [].slice.call(s.querySelectorAll('[data-need]')).some(relevant);
            li.classList.toggle('done', has && n === 0);
            li.classList.toggle('todo', has && n > 0);
            links[i].title = n ? n + ' mention(s) du bail à compléter' : '';
        });
        var all = missing(), box = document.getElementById('wiz-recap');
        if (!all.length) {
            box.innerHTML = '<div class="flash flash-success">✔ Toutes les mentions obligatoires du bail et les documents obligatoires sont renseignés.</div>';
        } else {
            var h = '<p><strong>' + all.length + ' élément(s) obligatoire(s) à compléter</strong> (vous pouvez enregistrer et y revenir plus tard) :</p><div class="tasks">';
            all.forEach(function (f) {
                var st = f.closest('.wiz-step').getAttribute('data-step');
                h += '<div class="task task-ko"><span class="task-ico">✘</span><div class="task-body">' + f.getAttribute('data-need').replace(/</g, '&lt;') + ' — <a href="#etape-' + st + '" data-goto="' + st + '">étape ' + st + '</a></div></div>';
            });
            box.innerHTML = h + '</div>';
        }
        var dpe = form.querySelector('input[name=dpe_class]:checked'), w = document.getElementById('dpe-warn');
        var msg = { G: 'Logement non décent depuis le 1er janvier 2025 : il ne peut plus être loué (nouveau bail, renouvellement) sans travaux.',
                    F: 'Loyer gelé (pas de révision) et location interdite à partir du 1er janvier 2028 sans travaux.',
                    E: 'Location interdite à partir du 1er janvier 2034 sans travaux.' };
        w.textContent = dpe && msg[dpe.value] ? '⚠️ ' + msg[dpe.value] : '';
    }
    function show(n, scroll) {
        cur = Math.max(1, Math.min(max, n));
        steps.forEach(function (s, i) { s.hidden = i + 1 !== cur; });
        links.forEach(function (a, i) { a.parentNode.classList.toggle('current', i + 1 === cur); });
        document.getElementById('wiz-prev').style.visibility = cur > 1 ? 'visible' : 'hidden';
        document.getElementById('wiz-next').hidden = cur === max;
        document.getElementById('wiz-finish').hidden = cur !== max;
        form.querySelector('[name=_step]').value = cur;
        if (history.replaceState) history.replaceState(null, '', '#etape-' + cur);
        if (scroll) form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        refresh();
    }
    form.addEventListener('click', function (e) {
        var g = e.target.closest('[data-goto]');
        if (g) { e.preventDefault(); show(+g.getAttribute('data-goto'), true); return; }
        var chip = e.target.closest('.chip');
        if (chip) {
            var t = document.getElementById(chip.parentNode.getAttribute('data-target'));
            var txt = chip.textContent.replace(/^\+\s*/, '');
            dirty = true;
            if (t.value.toLowerCase().indexOf(txt.toLowerCase()) < 0) t.value = t.value.trim() ? t.value.trim().replace(/[,;.]$/, '') + ', ' + txt.charAt(0).toLowerCase() + txt.slice(1) : txt;
            refresh();
        }
    });
    document.getElementById('wiz-prev').onclick = function () { show(cur - 1, true); };
    document.getElementById('wiz-next').onclick = function () { show(cur + 1, true); };
    form.addEventListener('input', refresh);
    form.addEventListener('change', refresh);
    // Modifications non enregistrées : on prévient avant de quitter la page.
    var dirty = false;
    form.addEventListener('input', function () { dirty = true; });
    form.addEventListener('change', function () { dirty = true; });
    form.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

    // Mensualité indicative (hors assurance) à partir du capital, du taux et de la durée.
    function n(id) { return parseFloat((document.getElementById(id).value || '0').replace(/\s/g, '').replace(',', '.')) || 0; }
    function loanCalc() {
        var c = n('loan-amount'), r = n('loan-rate') / 1200, m = n('loan-months'), out = document.getElementById('loan-calc');
        if (c > 0 && m > 0) {
            var x = r > 0 ? c * r / (1 - Math.pow(1 + r, -m)) : c / m;
            out.textContent = 'Calcul hors assurance : ' + x.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €/mois';
        } else out.textContent = '';
    }
    ['loan-amount', 'loan-rate', 'loan-months'].forEach(function (id) { document.getElementById(id).addEventListener('input', loanCalc); });
    loanCalc();

    var m = /^#etape-(\d)$/.exec(location.hash);
    show(m ? +m[1] : 1, false);
})();
</script>
