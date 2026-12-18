<?php
/**
 * Prospection › Recherche automatique (inclus par prospection.php).
 * Variables reçues : $jeton.
 */
$chasse = chasse_charger();
$etat = chasse_avancement($chasse);
$params = $chasse['params'] ?? ['naf' => [], 'dep' => CHASSE_DEPARTEMENTS_DEFAUT, 'rayon' => 100, 'employeurs' => true, 'ans' => 2];
$nouvelle = !$chasse['params'];
$cibles = array_filter($chasse['candidats'], fn($c) => in_array($c['statut'], ['cible', 'ajoute'], true));
uasort($cibles, fn($a, $b) => [$a['statut'] === 'ajoute', $a['email_devine'], $a['km']] <=> [$b['statut'] === 'ajoute', $b['email_devine'], $b['km']]);
?>
            <div class="card">
                <h2>Trouver des prospects autour d'Évreux</h2>
                <p class="stats-note">L'outil parcourt l'annuaire public des entreprises (entreprises en activité, par métier et département), garde celles qui sont dans le rayon, puis cherche leur site et leur e-mail. Il retient les entreprises <b>sans site ou avec un site ancien</b> dont il a trouvé <b>une adresse e-mail</b>. Rien n'est ajouté au pipeline sans votre accord.</p>
                <form method="post" class="pr-chasse" <?= $nouvelle ? '' : 'hidden' ?> id="chasse-form">
                    <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="chasse_lancer">
                    <fieldset>
                        <legend>Métiers</legend>
                        <?php foreach (CHASSE_NAF as $famille => $codes): ?>
                            <div class="pr-chasse-groupe"><b><?= e($famille) ?></b>
                                <?php foreach ($codes as $code => [$libelle, $defaut]): ?>
                                    <label class="pr-check"><input type="checkbox" name="naf[]" value="<?= e($code) ?>" <?= ($nouvelle ? $defaut : in_array($code, $params['naf'], true)) ? 'checked' : '' ?>> <?= e($libelle) ?></label>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>
                    <fieldset>
                        <legend>Départements</legend>
                        <div class="pr-chasse-groupe">
                            <?php foreach (CHASSE_DEPARTEMENTS as $code => $nom): ?>
                                <label class="pr-check"><input type="checkbox" name="dep[]" value="<?= e($code) ?>" <?= in_array((string) $code, $params['dep'], true) ? 'checked' : '' ?>> <?= e($code . ' ' . $nom) ?></label>
                            <?php endforeach; ?>
                        </div>
                        <p class="stats-note">Seules les entreprises dont le siège est dans le rayon sont gardées. Paris et la petite couronne sont à environ 90 km : beaucoup d'entreprises, à cocher seulement si vous visez l'Île-de-France.</p>
                    </fieldset>
                    <div class="pr-chasse-options">
                        <label>Rayon <input type="number" name="rayon" value="<?= (int) $params['rayon'] ?>" min="5" max="200" step="5" style="width:6em"> km</label>
                        <label class="pr-check"><input type="checkbox" name="employeurs" value="1" <?= $params['employeurs'] ? 'checked' : '' ?>> Au moins 1 salarié (budget plus probable)</label>
                        <label>Créées depuis au moins <input type="number" name="ans" value="<?= (int) $params['ans'] ?>" min="0" max="30" style="width:4em"> an(s)</label>
                    </div>
                    <button class="btn btn-primary">Lancer la recherche</button>
                </form>
                <?php if (!$nouvelle): ?>
                    <p class="stats-note">Recherche lancée le <?= e(date('d/m/Y à H:i', (int) $chasse['debut'])) ?> · <?= count($params['naf']) ?> métier(s) · <?= count($params['dep']) ?> département(s) · <?= (int) $params['rayon'] ?> km<?= $params['employeurs'] ? ' · avec salariés' : '' ?><?= $params['ans'] ? ' · plus de ' . (int) $params['ans'] . ' an(s)' : '' ?>.
                        <button type="button" class="btn btn-small btn-secondary" onclick="document.getElementById('chasse-form').hidden=false;this.hidden=true">Nouvelle recherche</button></p>
                <?php endif; ?>
            </div>

            <?php if (!$nouvelle): ?>
            <div class="card" id="chasse-suivi">
                <h2>Avancement</h2>
                <p class="pr-chasse-ligne"><b>Annuaire</b> <progress id="ch-p1" max="1" value="0"></progress> <span id="ch-t1"></span></p>
                <p class="pr-chasse-ligne"><b>Sites et e-mails</b> <progress id="ch-p2" max="1" value="0"></progress> <span id="ch-t2"></span></p>
                <p id="ch-msg" class="stats-note" role="status"></p>
                <p>
                    <button type="button" class="btn btn-small btn-primary" id="ch-go">Continuer la recherche</button>
                    <button type="button" class="btn btn-small btn-secondary" id="ch-pause" hidden>Pause</button>
                    <a class="btn btn-small btn-secondary" href="prospection.php?vue=chasse" id="ch-maj">Afficher les prospects trouvés</a>
                </p>
                <p class="stats-note">La recherche avance tant que cette page est ouverte ; vous pouvez la mettre en pause et la reprendre plus tard, rien n'est perdu. Les entreprises les plus proches sont analysées en premier : les résultats arrivent au fil de l'eau.</p>
            </div>

            <div class="card">
                <div class="pr-titre-actions">
                    <h2>Prospects trouvés <span class="pr-gris-txt"><?= count($cibles) ?></span></h2>
                    <?php if ($cibles): ?><a class="btn btn-small btn-secondary" href="prospection.php?export=chasse" download>⬇ Exporter (CSV)</a><?php endif; ?>
                </div>
                <?php if (!$cibles): ?>
                    <p class="pr-gris-txt">Pas encore de prospect retenu : les résultats s'afficheront ici au fur et à mesure de l'analyse.</p>
                <?php else: ?>
                <form method="post">
                    <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="chasse_ajouter">
                    <p class="pr-chasse-actions">
                        <label class="pr-check"><input type="checkbox" id="ch-tous"> Tout cocher</label>
                        <button class="btn btn-small btn-primary">Ajouter la sélection au pipeline</button>
                    </p>
                    <div class="articles-table-wrap">
                    <table class="data-table pr-chasse-table">
                        <thead><tr><th></th><th>Entreprise</th><th>Lieu</th><th>Site</th><th>E-mail</th><th>Ce qu'on a vu</th></tr></thead>
                        <tbody>
                        <?php foreach ($cibles as $c): $ajoute = $c['statut'] === 'ajoute'; ?>
                            <tr class="<?= $ajoute ? 'pr-gris-txt' : '' ?>">
                                <td><?php if (!$ajoute): ?><input type="checkbox" name="siren[]" value="<?= e($c['siren']) ?>" class="ch-case" <?= $c['email_devine'] ? '' : 'checked' ?> aria-label="Choisir <?= e($c['nom']) ?>"><?php else: ?>✓<?php endif; ?></td>
                                <td><b><?= e($c['enseigne'] ?: $c['nom']) ?></b><br><small><?= e(chasse_naf_libelle($c['naf'])) ?><?= $c['effectif'] !== '' ? ' · ' . e($c['effectif']) : '' ?><?= $c['creation'] ? ' · depuis ' . e(substr($c['creation'], 0, 4)) : '' ?></small></td>
                                <td><?= e($c['commune']) ?><br><small><?= (int) $c['km'] ?> km</small></td>
                                <td><?php if ($c['site_url']): ?><a href="<?= e($c['site_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e(preg_replace('#^https?://(www\.)?#', '', rtrim($c['site_url'], '/'))) ?></a><br><?php endif; ?><span class="pr-tag"><?= e(PROSPECTION_SITES[$c['site']] ?? $c['site']) ?></span></td>
                                <td><?= e($c['email']) ?><?= $c['email_devine'] ? '<br><small class="pr-alerte-txt">deviné, à vérifier</small>' : '' ?></td>
                                <td><small><?= e(implode(' · ', array_slice($c['analyse']['constats'] ?? [], 0, 3))) ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                    <p class="stats-note">Les e-mails « devinés » (contact@ du nom de domaine de l'entreprise, qui reçoit des e-mails mais n'a pas de site) ne sont pas cochés : une adresse fausse revient en erreur et nuit à la réputation de vos envois. Vérifiez-les avant.</p>
                </form>
                <?php endif; ?>
                <form method="post" onsubmit="return confirm('Effacer cette recherche et ses résultats ? Les prospects déjà ajoutés au pipeline restent.')">
                    <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="chasse_vider">
                    <button class="btn btn-small btn-danger">Effacer la recherche</button>
                </form>
            </div>

            <script>
            (function () {
                var jeton = <?= json_encode($jeton) ?>, enCours = false, nbCibles = <?= count($cibles) ?>, erreurs = 0;
                var $ = function (id) { return document.getElementById(id); };
                function afficher(a) {
                    $('ch-p1').max = Math.max(1, a.annuaire.total); $('ch-p1').value = a.annuaire.lues;
                    $('ch-t1').textContent = a.annuaire.fini ? 'terminé · ' + a.candidats + ' entreprise(s) dans le rayon' : a.annuaire.lues + ' page(s) lue(s) sur environ ' + a.annuaire.total + ' · ' + a.candidats + ' entreprise(s) dans le rayon';
                    var faites = a.candidats - a.a_analyser;
                    $('ch-p2').max = Math.max(1, a.candidats); $('ch-p2').value = faites;
                    $('ch-t2').textContent = faites + ' / ' + a.candidats + ' analysée(s) · ' + (a.cibles + a.ajoutes) + ' prospect(s) retenu(s)';
                    $('ch-msg').textContent = a.erreur || (a.fini ? 'Recherche terminée.' : '');
                    if (a.cibles + a.ajoutes !== nbCibles) $('ch-maj').textContent = 'Afficher les prospects trouvés (' + (a.cibles + a.ajoutes) + ')';
                    $('ch-go').hidden = a.fini || enCours; $('ch-pause').hidden = a.fini || !enCours;
                }
                function etape() {
                    if (!enCours) return;
                    var f = new FormData(); f.append('jeton', jeton); f.append('action', 'chasse_etape');
                    fetch('prospection.php', { method: 'POST', body: f, credentials: 'same-origin' })
                        .then(function (r) { return r.json(); })
                        .then(function (a) {
                            erreurs = 0; afficher(a);
                            if (a.erreur) { enCours = false; afficher(a); setTimeout(function () { enCours = true; afficher(a); etape(); }, 60000); return; }
                            if (a.fini) { enCours = false; afficher(a); if (a.cibles !== nbCibles) location.href = 'prospection.php?vue=chasse'; return; }
                            setTimeout(etape, 300);
                        })
                        .catch(function () {
                            if (++erreurs > 5) { enCours = false; $('ch-msg').textContent = 'Le serveur ne répond plus : cliquez sur « Continuer » pour reprendre.'; $('ch-go').hidden = false; $('ch-pause').hidden = true; return; }
                            setTimeout(etape, 5000);
                        });
                }
                $('ch-go').onclick = function () { enCours = true; $('ch-go').hidden = true; $('ch-pause').hidden = false; etape(); };
                $('ch-pause').onclick = function () { enCours = false; $('ch-pause').hidden = true; $('ch-go').hidden = false; };
                if ($('ch-tous')) $('ch-tous').onchange = function () { document.querySelectorAll('.ch-case').forEach(function (c) { c.checked = this.checked; }, this); };
                afficher(<?= json_encode($etat, JSON_UNESCAPED_UNICODE) ?>);
                if (<?= json_encode(isset($_GET['go']) || !$etat['fini']) ?> && !<?= json_encode($etat['fini']) ?>) $('ch-go').click();
            })();
            </script>
            <?php endif; ?>
