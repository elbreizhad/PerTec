<?php /** @var array|null $lease */ /** @var array $properties */ /** @var array $tenants */
$l = $lease; $isEdit = $l !== null;
$val = fn($k, $d='') => e((string) ($l[$k] ?? $d));
$action = $isEdit ? url('/baux/'.$l['id']) : url('/baux');
?>
<div class="page-head">
    <h1><?= $isEdit ? 'Modifier le bail' : 'Nouveau bail' ?></h1>
    <a href="<?= $isEdit ? url('/baux/'.$l['id']) : url('/baux') ?>" class="btn">Annuler</a>
</div>

<?php if (!$properties || !$tenants): ?>
    <div class="flash flash-error">Vous devez avoir au moins un bien et un locataire.
        <?= !$properties ? '<a href="'.url('/biens/new').'">Créer un bien</a>' : '' ?>
        <?= !$tenants ? '<a href="'.url('/locataires/new').'">Créer un locataire</a>' : '' ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= $action ?>">
    <?= csrf_field() ?>
    <fieldset>
        <legend>Bien & locataire</legend>
        <div class="form-grid">
            <div class="field"><label>Bien *</label>
                <select name="property_id" required>
                    <?php foreach ($properties as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ((int)($l['property_id'] ?? ($_GET['bien'] ?? 0)))===(int)$p['id']?'selected':'' ?>><?= e($p['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field"><label>Locataire *</label>
                <select name="tenant_id" required>
                    <?php foreach ($tenants as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= ((int)($l['tenant_id']??0))===(int)$t['id']?'selected':'' ?>><?= e($t['first_name'].' '.$t['last_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </fieldset>

    <fieldset>
        <legend>Conditions du bail</legend>
        <div class="field">
            <label>Type de location</label>
            <select name="lease_type">
                <option value="vide" <?= ($l['lease_type']??'vide')==='vide'?'selected':'' ?>>Location vide (bail classique)</option>
                <option value="meuble" <?= ($l['lease_type']??'')==='meuble'?'selected':'' ?>>Location meublée (LMNP)</option>
            </select>
            <p class="hint">👉 Choisissez <strong>« Location meublée (LMNP) »</strong> pour générer un bail meublé
            (avec inventaire du mobilier) au lieu d'un bail de location vide.</p>
        </div>
        <div class="form-grid">
            <div class="field"><label>Date de début *</label><input type="date" name="start_date" value="<?= $val('start_date', date('Y-m-d')) ?>" required></div>
            <div class="field"><label>Fin de la période initiale</label><input type="date" name="end_date" value="<?= $val('end_date') ?>"></div>
            <div class="field"><label>&nbsp;</label>
                <label style="font-weight:400;display:flex;gap:.5rem;align-items:flex-start">
                    <input type="checkbox" name="auto_renew" value="1" <?= ($l['auto_renew'] ?? 1) ? 'checked' : '' ?> style="width:auto;margin-top:.25rem">
                    <span><strong>Renouvelable automatiquement</strong> (tacite reconduction)<br>
                    <span class="hint">Cas général. Décochez pour un bail étudiant de 9 mois. Quand le locataire donne congé, passez le bail en « Terminé » : la date de fin servira alors à la dernière échéance (prorata).</span></span>
                </label></div>
            <div class="field"><label>Loyer hors charges (€)</label><input name="rent_amount" value="<?= $val('rent_amount','0') ?>"></div>
            <div class="field"><label>Provision charges (€)</label><input name="charges_amount" value="<?= $val('charges_amount','0') ?>"></div>
            <div class="field"><label>Dépôt de garantie (€)</label><input name="deposit_amount" value="<?= $val('deposit_amount','0') ?>"></div>
            <div class="field"><label>Jour d'échéance</label><input type="number" min="1" max="28" name="payment_day" value="<?= $val('payment_day','1') ?>"></div>
            <div class="field"><label>Mode de charges</label>
                <select name="charge_type">
                    <option value="provisions" <?= ($l['charge_type'] ?? 'provisions')==='provisions'?'selected':'' ?>>Provisions + régularisation annuelle</option>
                    <option value="forfait" <?= ($l['charge_type'] ?? '')==='forfait'?'selected':'' ?>>Forfait de charges (sans régularisation)</option>
                </select>
            </div>
            <div class="field"><label>Date de signature</label><input type="date" name="signature_date" value="<?= $val('signature_date') ?>"><p class="hint">Sert à la mention « Fait à … le » et au calcul de l'indice IRL de référence.</p></div>
            <div class="field"><label>Statut</label>
                <select name="status">
                    <option value="active" <?= ($l['status']??'active')==='active'?'selected':'' ?>>Actif</option>
                    <option value="terminated" <?= ($l['status']??'')==='terminated'?'selected':'' ?>>Terminé</option>
                </select>
            </div>
        </div>
        <div class="field"><label>Adresse actuelle du locataire (optionnel)</label><textarea name="tenant_current_address" rows="2"><?= $val('tenant_current_address') ?></textarea></div>
        <div class="field"><label>Notes</label><textarea name="notes"><?= $val('notes') ?></textarea></div>
        <div class="field">
            <label>Équipements complémentaires (meublé — un par ligne)</label>
            <textarea name="furniture_extra" placeholder="Ex. Téléviseur&#10;Lave-linge&#10;Meuble TV&#10;Cabine de douche"><?= $val('furniture_extra') ?></textarea>
            <p class="hint">Ajoutés en annexe 1 (inventaire du mobilier) en plus des éléments obligatoires.</p>
        </div>
    </fieldset>

    <?php $chRows = Lease::chargesDetail($l ?? []); if (!$chRows) $chRows = [['nature' => 'eau', 'label' => '', 'amount' => '']]; ?>
    <fieldset>
        <legend>Détail des charges</legend>
        <p class="hint">Facultatif mais recommandé : la nature et le montant mensuel de chaque charge figurent dans le bail.
            Le total remplit automatiquement la provision (ou le forfait) de charges.</p>
        <div class="table-wrap"><table id="charges-detail">
            <thead><tr><th>Nature</th><th>Précision (facultatif)</th><th class="num">Montant / mois (€)</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($chRows as $r): ?>
                <tr>
                    <td><select name="charge_nature[]">
                        <?php foreach (Lease::CHARGE_NATURES as $k => $lbl): ?><option value="<?= $k ?>" <?= ($r['nature'] ?? '') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?>
                    </select></td>
                    <td><input name="charge_label[]" value="<?= e($r['label'] ?? '') ?>" placeholder="ex. selon relevé du compteur"></td>
                    <td><input name="charge_amount[]" class="ch-amount" inputmode="decimal" value="<?= e((string) ($r['amount'] ?? '')) ?>" style="text-align:right"></td>
                    <td><button type="button" class="btn btn-sm btn-danger ch-del" title="Retirer">×</button></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot><tr class="total"><td colspan="2"><button type="button" class="btn btn-sm" id="ch-add">+ Ajouter une charge</button></td>
                <td class="num"><strong id="ch-total"></strong></td><td></td></tr></tfoot>
        </table></div>
    </fieldset>
    <script>
    (function () {
        var tbody = document.querySelector('#charges-detail tbody'), total = document.getElementById('ch-total'),
            target = document.querySelector('input[name="charges_amount"]');
        var num = function (v) { return parseFloat(String(v).replace(/\s/g, '').replace(',', '.')) || 0; };
        function update() {
            var sum = 0, any = false;
            tbody.querySelectorAll('.ch-amount').forEach(function (i) { if (i.value.trim() !== '') { any = true; sum += num(i.value); } });
            total.textContent = any ? sum.toFixed(2).replace('.', ',') + ' €' : '';
            if (any && target) target.value = sum.toFixed(2);
        }
        document.getElementById('ch-add').addEventListener('click', function () {
            var row = tbody.rows[0].cloneNode(true);
            row.querySelectorAll('input').forEach(function (i) { i.value = ''; });
            row.querySelector('select').value = 'autre';
            tbody.appendChild(row);
        });
        tbody.addEventListener('click', function (e) {
            if (!e.target.classList.contains('ch-del')) return;
            if (tbody.rows.length > 1) e.target.closest('tr').remove();
            else e.target.closest('tr').querySelectorAll('input').forEach(function (i) { i.value = ''; });
            update();
        });
        tbody.addEventListener('input', update);
        update();
    })();
    </script>

    <?php
    // Type de garantie : valeur enregistrée, sinon « garant » si un garant est déjà saisi.
    $gType = $l['guarantee_type'] ?? (!empty($l['guarantor_name']) ? 'garant' : 'aucune');
    $gOpts = [
        'aucune' => ['Aucune garantie', 'Pas de caution sur ce bail.'],
        'garant' => ['Garant(s) — caution solidaire', 'Une ou deux personnes se portent caution (ex. les parents).'],
        'visale' => ['Visale (Action Logement)', 'Caution gratuite d\'Action Logement : le locataire a un visa Visale.'],
    ];
    ?>
    <fieldset>
        <legend>Type de garantie</legend>
        <p class="hint">Un seul type par bail : Visale ne peut pas être cumulé avec un garant personne physique.</p>
        <div class="form-grid">
            <?php foreach ($gOpts as $k => [$lbl, $desc]): ?>
                <label class="card" style="display:flex;gap:.6rem;align-items:flex-start;cursor:pointer;margin:0 0 .6rem;padding:.8rem;font-weight:400">
                    <input type="radio" name="guarantee_type" value="<?= $k ?>" <?= $gType === $k ? 'checked' : '' ?> style="width:auto;margin-top:.2rem">
                    <span><strong><?= $lbl ?></strong><br><span class="hint"><?= $desc ?></span></span>
                </label>
            <?php endforeach; ?>
        </div>
    </fieldset>

    <div data-guarantee="visale">
    <fieldset>
        <legend>Garantie Visale</legend>
        <p class="hint">Le locataire obtient son <strong>visa</strong> sur visale.fr et vous le transmet. Vous signez ensuite
            en ligne le <strong>contrat de cautionnement Visale</strong> (sur <a href="https://www.visale.fr" target="_blank" rel="noopener">visale.fr</a>,
            espace bailleur) <strong>avant la signature du bail</strong>. Le visa doit être valide le jour de la signature,
            et le loyer ne doit pas dépasser le montant maximum indiqué sur le visa.</p>
        <div class="form-grid">
            <div class="field"><label>Numéro de visa du locataire</label><input name="visale_visa_number" value="<?= $val('visale_visa_number') ?>" placeholder="ex. V123456789"></div>
            <div class="field"><label>Visa valable jusqu'au</label><input type="date" name="visale_visa_expiry" value="<?= $val('visale_visa_expiry') ?>"></div>
            <div class="field"><label>Loyer maximum couvert (€ charges comprises)</label><input name="visale_max_rent" value="<?= $val('visale_max_rent') ?>" placeholder="indiqué sur le visa"></div>
            <div class="field"><label>N° du contrat de cautionnement Visale</label><input name="visale_contract_number" value="<?= $val('visale_contract_number') ?>" placeholder="après signature sur visale.fr"></div>
        </div>
    </fieldset>
    </div>

    <div data-guarantee="garant">
    <fieldset>
        <legend>Garant n° 1 (caution solidaire)</legend>
        <p class="hint">Facultatif. Renseigné, un <strong>acte de cautionnement solidaire</strong> imprimable / PDF
            devient disponible sur la fiche du bail, et le bail y fait référence.</p>
        <div class="form-grid">
            <div class="field"><label>Nom et prénom du garant</label><input name="guarantor_name" value="<?= $val('guarantor_name') ?>"></div>
            <div class="field"><label>Montant maximal garanti (€, optionnel)</label><input name="guarantor_max_amount" value="<?= $val('guarantor_max_amount') ?>" placeholder="ex. 3 ans de loyer"></div>
        </div>
        <div class="field"><label>Adresse du garant</label><textarea name="guarantor_address" rows="2"><?= $val('guarantor_address') ?></textarea></div>
        <div class="form-grid">
            <div class="field"><label>Date de naissance</label><input type="date" name="guarantor_birth_date" value="<?= $val('guarantor_birth_date') ?>"></div>
            <div class="field"><label>Lieu de naissance</label><input name="guarantor_birth_place" value="<?= $val('guarantor_birth_place') ?>"></div>
            <div class="field"><label>Email</label><input type="email" name="guarantor_email" value="<?= $val('guarantor_email') ?>"></div>
            <div class="field"><label>Téléphone</label><input name="guarantor_phone" value="<?= $val('guarantor_phone') ?>"></div>
        </div>
        <div class="field"><label>Durée de l'engagement</label>
            <select name="guarantor_duration">
                <option value="indeterminee" <?= ($l['guarantor_duration'] ?? 'indeterminee')==='indeterminee'?'selected':'' ?>>Durée indéterminée (résiliable par le garant)</option>
                <option value="determinee" <?= ($l['guarantor_duration'] ?? '')==='determinee'?'selected':'' ?>>Durée déterminée (durée du bail initial + renouvellements)</option>
            </select>
        </div>
    </fieldset>

    <fieldset>
        <legend>Garant n° 2 (facultatif)</legend>
        <p class="hint">Pour un second garant (ex. les deux parents). Laissez vide s'il n'y en a qu'un.</p>
        <div class="form-grid">
            <div class="field"><label>Nom et prénom du garant</label><input name="guarantor2_name" value="<?= $val('guarantor2_name') ?>"></div>
            <div class="field"><label>Montant maximal garanti (€, optionnel)</label><input name="guarantor2_max_amount" value="<?= $val('guarantor2_max_amount') ?>"></div>
        </div>
        <div class="field"><label>Adresse du garant</label><textarea name="guarantor2_address" rows="2"><?= $val('guarantor2_address') ?></textarea></div>
        <div class="form-grid">
            <div class="field"><label>Date de naissance</label><input type="date" name="guarantor2_birth_date" value="<?= $val('guarantor2_birth_date') ?>"></div>
            <div class="field"><label>Lieu de naissance</label><input name="guarantor2_birth_place" value="<?= $val('guarantor2_birth_place') ?>"></div>
            <div class="field"><label>Email</label><input type="email" name="guarantor2_email" value="<?= $val('guarantor2_email') ?>"></div>
            <div class="field"><label>Téléphone</label><input name="guarantor2_phone" value="<?= $val('guarantor2_phone') ?>"></div>
        </div>
        <div class="field"><label>Durée de l'engagement</label>
            <select name="guarantor2_duration">
                <option value="indeterminee" <?= ($l['guarantor2_duration'] ?? 'indeterminee')==='indeterminee'?'selected':'' ?>>Durée indéterminée (résiliable par le garant)</option>
                <option value="determinee" <?= ($l['guarantor2_duration'] ?? '')==='determinee'?'selected':'' ?>>Durée déterminée (durée du bail initial + renouvellements)</option>
            </select>
        </div>
    </fieldset>

    </div>

    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Enregistrer' : 'Créer le bail' ?></button>
</form>

<script>
(function () {
    var startInput = document.querySelector('input[name="start_date"]');
    var endInput = document.querySelector('input[name="end_date"]');
    var typeSelect = document.querySelector('select[name="lease_type"]');
    var rentInput = document.querySelector('input[name="rent_amount"]');
    var depositInput = document.querySelector('input[name="deposit_amount"]');

    // Date de fin = date de début + 1 an - 1 jour (ne touche pas une date déjà saisie).
    startInput.addEventListener('change', function () {
        if (endInput.value || !startInput.value) return;
        var d = new Date(startInput.value + 'T00:00:00');
        d.setFullYear(d.getFullYear() + 1);
        d.setDate(d.getDate() - 1);
        endInput.value = d.toISOString().slice(0, 10);
    });

    // Dépôt de garantie suggéré : 2 mois hors charges en meublé, 1 mois en location vide.
    function suggestDeposit() {
        var rent = parseFloat(rentInput.value);
        if (!rent || (depositInput.value && parseFloat(depositInput.value) !== 0)) return;
        var months = typeSelect.value === 'meuble' ? 2 : 1;
        depositInput.value = (rent * months).toFixed(2);
    }
    rentInput.addEventListener('change', suggestDeposit);

    // Affiche uniquement les champs du type de garantie choisi.
    var gRadios = document.querySelectorAll('input[name="guarantee_type"]');
    function toggleGuarantee() {
        var chosen = (document.querySelector('input[name="guarantee_type"]:checked') || {}).value || 'aucune';
        document.querySelectorAll('[data-guarantee]').forEach(function (el) {
            el.style.display = el.dataset.guarantee === chosen ? '' : 'none';
        });
    }
    gRadios.forEach(function (r) { r.addEventListener('change', toggleGuarantee); });
    toggleGuarantee();
    typeSelect.addEventListener('change', suggestDeposit);
})();
</script>
