<?php
/**
 * Liste des prospects, lisible d'un coup d'œil : une ligne par entreprise,
 * filtres rapides (étape, métier, réaction aux e-mails, potentiel) et tri.
 * Incluse par prospection.php (vue par défaut).
 */
if (!isset($prospects, $aujourdhui)) { http_response_code(404); exit; }

$etapesActives = ['todo', 'contact', 'relance', 'devis'];
$lignes = [];
$fil = [];
foreach ($prospects as $p) {
    $score = prospection_score($p)[0];
    $famille = prospection_famille($p);
    $ouv = prospection_ouvertures_reelles($p);
    $signal = $p['clics'] ? 'clic' : ($ouv ? 'vu' : ($p['envois'] ? 'nonvu' : 'jamais'));
    $appeler = prospection_a_appeler($p);
    $relancer = prospection_a_relancer($p);
    $actif = in_array($p['etape'], $etapesActives, true);
    $retard = $actif && $p['action'] !== '' && $p['action'] <= $aujourdhui;
    $reactions = prospection_activites($p, true);
    $derniere = $reactions[0]['t'] ?? 0;
    $lignes[] = compact('p', 'score', 'famille', 'signal', 'actif', 'retard', 'derniere', 'ouv', 'appeler', 'relancer');
    foreach ($reactions as $r) if ($r['t'] >= strtotime('-30 days')) $fil[] = $r + ['p' => $p];
}
usort($fil, fn($a, $b) => $b['t'] <=> $a['t']);
usort($lignes, fn($a, $b) => [$b['score'], $a['p']['action']] <=> [$a['score'], $b['p']['action']]);

$compte = fn(callable $f) => count(array_filter($lignes, $f));
$chipsEtape = ['actifs' => ['En cours', $compte(fn($l) => $l['actif'])], 'appeler' => ['☎ À appeler', $compte(fn($l) => $l['appeler'])], 'relancer' => ['↻ À relancer', $compte(fn($l) => $l['relancer'])], 'afaire' => ['À faire aujourd\'hui', $compte(fn($l) => $l['retard'])]];
foreach (PROSPECTION_ETAPES as $k => $nom) $chipsEtape[$k] = [$nom, $compte(fn($l) => $l['p']['etape'] === $k)];
$chipsEtape['tous'] = ['Tous', count($lignes)];

$signaux = ['clic' => 'A cliqué', 'vu' => 'A ouvert', 'nonvu' => 'Pas encore ouvert', 'jamais' => 'Jamais écrit'];
$scoreClasse = fn(int $s) => $s >= 75 ? 'pr-s-haut' : ($s >= 55 ? 'pr-s-moyen' : 'pr-s-bas');
$familles = array_filter(PROSPECTION_FAMILLES, fn($k) => $compte(fn($l) => $l['famille'] === $k), ARRAY_FILTER_USE_KEY);
?>
                <details class="card pr-fil" id="pr-fil"<?= $fil ? ' open' : '' ?>>
                    <summary><h2>Dernières activités</h2><span class="pr-gris-txt"><?= $fil ? count($fil) . ' sur 30 jours' : 'aucune réaction ces 30 derniers jours' ?></span></summary>
                    <?php if ($fil): ?>
                        <ol class="pr-activite">
                            <?php foreach (array_slice($fil, 0, 40) as $i => $a): ?>
                                <li class="pr-act-<?= e($a['type']) ?>"<?= $i >= 8 ? ' data-plus hidden' : '' ?>>
                                    <span class="pr-act-ico" aria-hidden="true"><?= ACTIVITE_ICONES[$a['type']] ?></span>
                                    <span class="pr-act-txt"><a href="?id=<?= e($a['p']['id']) ?>"><?= e($a['p']['nom']) ?></a> <?= e(lcfirst($a['texte'])) ?><small><?= e($a['detail']) ?></small></span>
                                    <time datetime="<?= date('c', $a['t']) ?>"><?= e(quand_activite($a['t'])) ?></time>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                        <?php if (count($fil) > 8): ?><button type="button" class="btn btn-small btn-secondary" id="pr-fil-plus">Voir plus (<?= min(40, count($fil)) - 8 ?>)</button><?php endif; ?>
                    <?php endif; ?>
                </details>

                <div class="card pr-filtres" id="pr-filtres">
                    <div class="pr-chips" role="group" aria-label="Étape">
                        <?php foreach ($chipsEtape as $k => [$nom, $n]): if (!$n && !in_array($k, ['actifs', 'appeler', 'relancer', 'afaire', 'tous'], true)) continue; ?>
                            <button type="button" class="pr-chip<?= $k === 'actifs' ? ' actif' : '' ?><?= $k === 'afaire' && $n ? ' pr-chip-alerte' : '' ?><?= $k === 'appeler' && $n ? ' pr-chip-appeler' : '' ?><?= $k === 'relancer' && $n ? ' pr-chip-relancer' : '' ?>" data-etape="<?= e($k) ?>" aria-pressed="<?= $k === 'actifs' ? 'true' : 'false' ?>"><?= e($nom) ?> <span><?= $n ?></span></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="pr-outils">
                        <input type="search" id="pr-q" placeholder="Rechercher une entreprise ou une ville" aria-label="Rechercher">
                        <select id="pr-famille" aria-label="Métier">
                            <option value="">Tous les métiers</option>
                            <?php foreach ($familles as $k => $nom): ?><option value="<?= e($k) ?>"><?= e($nom) ?> (<?= $compte(fn($l) => $l['famille'] === $k) ?>)</option><?php endforeach; ?>
                        </select>
                        <select id="pr-signal" aria-label="Réaction à l'e-mail">
                            <option value="">Toutes les réactions</option>
                            <?php foreach ($signaux as $k => $nom): ?><option value="<?= e($k) ?>"><?= e($nom) ?> (<?= $compte(fn($l) => $l['signal'] === $k) ?>)</option><?php endforeach; ?>
                        </select>
                        <select id="pr-pot" aria-label="Potentiel">
                            <option value="">Tout potentiel</option>
                            <option value="fort">Potentiel fort</option>
                            <option value="moyen">Potentiel moyen</option>
                            <option value="faible">Potentiel faible</option>
                        </select>
                        <button type="button" class="btn btn-small btn-secondary" id="pr-raz">Effacer</button>
                    </div>
                </div>

                <p class="pr-compte" id="pr-compte" aria-live="polite"></p>

                <div class="card pr-liste-carte">
                    <table class="data-table pr-liste" id="pr-liste">
                        <thead>
                            <tr>
                                <th scope="col"><button type="button" data-tri="score">Score</button></th>
                                <th scope="col"><button type="button" data-tri="nom">Entreprise</button></th>
                                <th scope="col"><button type="button" data-tri="etape">Étape</button></th>
                                <th scope="col"><button type="button" data-tri="signal">E-mail</button></th>
                                <th scope="col"><button type="button" data-tri="action">À faire</button></th>
                                <th scope="col" class="pr-th">Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($lignes as $l): $p = $l['p'];
                            $lieu = trim($p['commune'] . (!empty($p['km']) ? ' · ' . $p['km'] . ' km' : ($p['cp'] ? ' (' . substr($p['cp'], 0, 2) . ')' : ''))); ?>
                            <tr data-etape="<?= e($p['etape']) ?>" data-actif="<?= $l['actif'] ? 1 : 0 ?>" data-afaire="<?= $l['retard'] ? 1 : 0 ?>" data-appeler="<?= $l['appeler'] ? 1 : 0 ?>" data-relancer="<?= $l['relancer'] ? 1 : 0 ?>"
                                data-famille="<?= e($l['famille']) ?>" data-signal="<?= e($l['signal']) ?>" data-pot="<?= e($p['potentiel'] ?? '') ?>"
                                data-score="<?= $l['score'] ?>" data-nom="<?= e(mb_strtolower($p['nom'])) ?>" data-action="<?= e($l['actif'] ? ($p['action'] ?: '9999') : '9999') ?>"
                                data-ordre="<?= array_search($p['etape'], array_keys(PROSPECTION_ETAPES), true) ?>" data-sig="<?= ['clic' => 0, 'vu' => 1, 'nonvu' => 2, 'jamais' => 3][$l['signal']] ?>" data-recent="<?= $l['derniere'] ?>"
                                data-q="<?= e(mb_strtolower($p['nom'] . ' ' . $p['enseigne'] . ' ' . $p['commune'] . ' ' . $p['cp'])) ?>">
                                <td data-label="Score"><span class="pr-s <?= $scoreClasse($l['score']) ?>"><?= $l['score'] ?></span></td>
                                <td class="pr-nom">
                                    <a href="?id=<?= e($p['id']) ?>"><?= e($p['nom']) ?></a><?php if ($l['appeler']): ?> <span class="pr-appeler" title="A cliqué, ou a ouvert au moins 3 fois sur plusieurs jours">☎ à appeler</span><?php endif; ?><?php if ($l['relancer']): ?> <span class="pr-relancer" title="Un seul e-mail, envoyé il y a plus de 5 jours, ouvert ou cliqué, sans réponse">↻ à relancer</span><?php endif; ?>
                                    <small><?= e(PROSPECTION_FAMILLES[$l['famille']]) ?><?= $lieu !== '' ? ' · ' . e($lieu) : '' ?><?php if (($p['potentiel'] ?? '') !== ''): ?> · <span class="pr-pot-txt pr-pot-<?= e($p['potentiel']) ?>-txt">potentiel <?= e($p['potentiel']) ?></span><?php endif; ?><?= $p['desabonne'] ? ' · <span class="pr-stop-txt">ne plus contacter</span>' : '' ?></small>
                                </td>
                                <td data-label="Étape"><span class="pr-etape pr-etape-<?= e($p['etape']) ?>"><?= e(PROSPECTION_ETAPES[$p['etape']]) ?></span></td>
                                <td data-label="E-mail"><?= match ($l['signal']) {
                                    'clic' => '<span class="pr-sig pr-sig-clic">● Cliqué ' . count($p['clics']) . '×</span>',
                                    'vu' => '<span class="pr-sig pr-sig-vu">● Vu ' . count($l['ouv']) . '×</span>',
                                    'nonvu' => '<span class="pr-sig pr-sig-non">○ Pas ouvert</span>',
                                    default => '<span class="pr-sig pr-sig-non">–</span>',
                                } ?><?php if ($l['derniere']): ?><small class="pr-sig-date"><?= e(quand_activite($l['derniere'])) ?></small><?php endif; ?></td>
                                <td data-label="À faire"><?php if (!$l['actif'] || $p['action'] === ''): ?><span class="pr-gris-txt">–</span><?php elseif ($l['retard']): ?><span class="pr-date pr-date-retard"><?= $p['action'] < $aujourdhui ? 'En retard · ' . e(date('d/m', strtotime($p['action']))) : 'Aujourd\'hui' ?></span><?php else: ?><span class="pr-date"><?= e(date('d/m', strtotime($p['action']))) ?></span><?php endif; ?></td>
                                <td data-label="Contact" class="pr-contact">
                                    <span class="<?= $p['email'] !== '' ? '' : 'pr-absent' ?>" title="<?= $p['email'] !== '' ? e($p['email']) : 'Pas d\'e-mail' ?>">✉</span>
                                    <?php if ($p['telephone'] !== ''): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $p['telephone'])) ?>" title="Appeler le <?= e($p['telephone']) ?>">☎</a><?php else: ?><span class="pr-absent" title="Pas de téléphone">☎</span><?php endif; ?>
                                    <?php if ($p['site_url'] !== ''): ?><a href="<?= e(preg_match('#^https?://#', $p['site_url']) ? $p['site_url'] : 'http://' . $p['site_url']) ?>" target="_blank" rel="noopener noreferrer" title="Voir le site">⌂</a><?php else: ?><span class="pr-absent" title="Pas de site">⌂</span><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="pr-vide" id="pr-vide" hidden>Aucun prospect ne correspond à ces filtres.</p>
                </div>

                <script>
                (function () {
                    var liste = document.getElementById('pr-liste'), corps = liste.tBodies[0];
                    var lignes = Array.prototype.slice.call(corps.rows);
                    var q = document.getElementById('pr-q'), fam = document.getElementById('pr-famille'),
                        sig = document.getElementById('pr-signal'), pot = document.getElementById('pr-pot');
                    var chips = document.querySelectorAll('.pr-chip');
                    var etat = { etape: 'actifs', q: '', famille: '', signal: '', pot: '', tri: 'score', sens: -1 };
                    try { var memo = JSON.parse(localStorage.getItem('pr-liste') || 'null'); if (memo) for (var k in etat) if (k in memo) etat[k] = memo[k]; } catch (e) {}

                    function appliquer() {
                        var n = 0, texte = etat.q.trim().toLowerCase();
                        lignes.forEach(function (tr) {
                            var d = tr.dataset, ok =
                                (etat.etape === 'tous' || (etat.etape === 'actifs' ? d.actif === '1' : etat.etape === 'afaire' ? d.afaire === '1' : etat.etape === 'appeler' ? d.appeler === '1' : etat.etape === 'relancer' ? d.relancer === '1' : d.etape === etat.etape)) &&
                                (!etat.famille || d.famille === etat.famille) && (!etat.signal || d.signal === etat.signal) &&
                                (!etat.pot || d.pot === etat.pot) && (!texte || d.q.indexOf(texte) !== -1);
                            tr.hidden = !ok; if (ok) n++;
                        });
                        var cle = { score: 'score', nom: 'nom', etape: 'ordre', signal: 'sig', action: 'action' }[etat.tri];
                        var num = etat.tri === 'score' || etat.tri === 'etape' || etat.tri === 'signal';
                        lignes.sort(function (a, b) {
                            var x = a.dataset[cle], y = b.dataset[cle];
                            var r = num ? (x - y) : x.localeCompare(y, 'fr');
                            return r * etat.sens || (etat.tri === 'signal' ? b.dataset.recent - a.dataset.recent : 0) || (b.dataset.score - a.dataset.score);
                        }).forEach(function (tr) { corps.appendChild(tr); });
                        document.getElementById('pr-compte').textContent = n + ' prospect' + (n > 1 ? 's' : '') + ' affiché' + (n > 1 ? 's' : '') + ' sur ' + lignes.length;
                        document.getElementById('pr-vide').hidden = n > 0;
                        chips.forEach(function (c) { var on = c.dataset.etape === etat.etape; c.classList.toggle('actif', on); c.setAttribute('aria-pressed', on); });
                        liste.querySelectorAll('[data-tri]').forEach(function (b) {
                            b.parentNode.setAttribute('aria-sort', b.dataset.tri === etat.tri ? (etat.sens < 0 ? 'descending' : 'ascending') : 'none');
                        });
                        q.value = etat.q; fam.value = etat.famille; sig.value = etat.signal; pot.value = etat.pot;
                        try { localStorage.setItem('pr-liste', JSON.stringify(etat)); } catch (e) {}
                    }
                    chips.forEach(function (c) { c.addEventListener('click', function () { etat.etape = c.dataset.etape; appliquer(); }); });
                    q.addEventListener('input', function () { etat.q = q.value; appliquer(); });
                    fam.addEventListener('change', function () { etat.famille = fam.value; appliquer(); });
                    sig.addEventListener('change', function () { etat.signal = sig.value; appliquer(); });
                    pot.addEventListener('change', function () { etat.pot = pot.value; appliquer(); });
                    document.getElementById('pr-raz').addEventListener('click', function () { etat.etape = 'actifs'; etat.q = etat.famille = etat.signal = etat.pot = ''; appliquer(); });
                    liste.querySelectorAll('[data-tri]').forEach(function (b) {
                        b.addEventListener('click', function () {
                            var t = b.dataset.tri;
                            etat.sens = etat.tri === t ? -etat.sens : (t === 'score' ? -1 : 1);
                            etat.tri = t; appliquer();
                        });
                    });
                    // Toute la ligne ouvre la fiche (sauf les liens téléphone et site)
                    corps.addEventListener('click', function (ev) {
                        if (ev.target.closest('a')) return;
                        var tr = ev.target.closest('tr'); if (tr) window.location = tr.querySelector('.pr-nom a').href;
                    });
                    var plus = document.getElementById('pr-fil-plus');
                    if (plus) plus.addEventListener('click', function () {
                        document.querySelectorAll('#pr-fil [data-plus]').forEach(function (li) { li.hidden = false; });
                        plus.remove();
                    });
                    appliquer();
                })();
                </script>
