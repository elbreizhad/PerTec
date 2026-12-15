<?php
/**
 * Mentions du logement exigées par le bail type (décret n° 2015-587, annexe) :
 * type d'habitat, régime juridique, période de construction, équipements,
 * modes de chauffage et d'eau chaude, performance énergétique, annexes, TIC.
 * Lignes ajoutées au tableau de désignation des contrats (version 2 du modèle).
 * @var array $l bail (Lease::find)
 */
$bien = $l['_property'] ?? (Property::find((int) $l['property_id']) ?? []); // figé à la signature
$v = fn($k) => trim((string) ($bien[$k] ?? ''));
$preciser = 'à préciser';
$mode = function (string $modeKey, string $energyKey) use ($v, $preciser): string {
    if ($v($modeKey) === '') return $preciser;
    $out = Property::choice(Property::MODES, $v($modeKey));
    if ($v($energyKey) !== '') $out .= ' — ' . mb_strtolower(Property::choice(Property::ENERGIES, $v($energyKey)));
    return $out;
};
$energy = '';
if ($v('energy_cost_min') !== '' || $v('energy_cost_max') !== '') {
    $min = $v('energy_cost_min'); $max = $v('energy_cost_max');
    $energy = ($min !== '' && $max !== '' ? 'entre ' . number_format((float) $min, 0, ',', ' ') . ' € et ' . number_format((float) $max, 0, ',', ' ') . ' €'
        : number_format((float) ($min ?: $max), 0, ',', ' ') . ' €') . ' par an'
        . ($v('energy_cost_year') !== '' ? ' (prix de l\'énergie indexés au 1er janvier ' . e($v('energy_cost_year')) . ')' : '');
}
?>
    <?php if ($v('floor') !== ''): ?><tr><td>Étage / situation</td><td><?= e($v('floor')) ?></td></tr><?php endif; ?>
    <tr><td>Type d'habitat</td><td><?= e($v('habitat_type') !== '' ? Property::choice(Property::HABITAT, $v('habitat_type')) : $preciser) ?></td></tr>
    <tr><td>Régime juridique de l'immeuble</td><td><?= e($v('legal_regime') !== '' ? Property::choice(Property::REGIMES, $v('legal_regime')) : $preciser) ?></td></tr>
    <tr><td>Période de construction</td><td><?= e($v('construction_period') !== '' ? Property::choice(Property::PERIODS, $v('construction_period')) : $preciser) ?></td></tr>
    <?php if ($v('other_parts') !== ''): ?><tr><td>Autres parties du logement</td><td><?= e($v('other_parts')) ?></td></tr><?php endif; ?>
    <tr><td>Éléments d'équipement du logement</td><td><?= e($v('equipment') ?: $preciser) ?></td></tr>
    <tr><td>Production de chauffage</td><td><?= e($mode('heating_mode', 'heating_energy')) ?></td></tr>
    <tr><td>Production d'eau chaude sanitaire</td><td><?= e($mode('hot_water_mode', 'hot_water_energy')) ?></td></tr>
    <tr><td>Performance énergétique (DPE)</td><td><?= $v('dpe_class') !== '' ? 'Classe énergie ' . e($v('dpe_class')) . ($v('ges_class') !== '' ? ' — classe climat ' . e($v('ges_class')) : '') : $preciser ?></td></tr>
    <?php if ($energy !== ''): ?><tr><td>Dépenses annuelles d'énergie estimées</td><td><?= $energy ?> — pour un usage standard (DPE)</td></tr><?php endif; ?>
    <?php if ($v('private_annexes') !== ''): ?><tr><td>Locaux et équipements accessoires à usage privatif</td><td><?= e($v('private_annexes')) ?></td></tr><?php endif; ?>
    <?php if ($v('common_areas') !== ''): ?><tr><td>Locaux, parties et équipements à usage commun</td><td><?= e($v('common_areas')) ?></td></tr><?php endif; ?>
    <tr><td>Accès aux technologies de l'information et de la communication</td><td><?= e($v('tic_access') ?: $preciser) ?></td></tr>
    <?php if ((int) ($bien['rent_control'] ?? 0) === 1): ?>
    <tr><td>Encadrement des loyers</td><td>Loyer de référence : <?= $v('rent_reference') !== '' ? number_format((float) $v('rent_reference'), 2, ',', ' ') . ' €/m²' : $preciser ?> —
        loyer de référence majoré : <?= $v('rent_reference_max') !== '' ? number_format((float) $v('rent_reference_max'), 2, ',', ' ') . ' €/m²' : $preciser ?></td></tr>
    <?php endif; ?>
