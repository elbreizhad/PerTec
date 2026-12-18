<?php
/**
 * Prospection › Envois programmés (inclus par prospection.php).
 * Export pour Claude, import des e-mails préparés, relecture, validation et suivi des envois.
 * Variables reçues : $programmes, $enAttente, $aValider, $jeton.
 */
$passageCron = @filemtime(pertec_data_subdir('prospection') . '/dernier-cron.txt');
$adresseCron = rtrim(SITE_URL, '/') . '/cron-prospection?cle=' . prospection_cle_cron();
$faits = array_values(array_filter($programmes, fn($g) => in_array($g['statut'], ['envoye', 'annule'], true)));
usort($faits, fn($a, $b) => ($b['maj'] ?? $b['t']) <=> ($a['maj'] ?? $a['t']));
$faits = array_slice($faits, 0, 30);
?>
            <div class="card">
                <h2>Préparer les relances avec Claude</h2>
                <ol class="pr-etapes">
                    <li><b>Exportez les prospects</b> : activité, site, notes et e-mails déjà envoyés, sans adresse e-mail ni téléphone.
                        <a class="btn btn-small btn-primary" href="prospection.php?export=relances" download>⬇ Exporter pour Claude</a></li>
                    <li><b>Donnez le fichier à Claude</b> : il analyse les réactions, prépare un e-mail par prospect à recontacter et propose une date d'envoi. Il vous rend un fichier JSON (le format attendu est décrit dans l'export).</li>
                    <li><b>Importez le fichier rendu</b> : les e-mails arrivent ci-dessous « à valider ». Rien ne part sans votre validation, sauf si vous cochez « Valider directement ».
                        <form method="post" enctype="multipart/form-data" class="pr-note">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="importer_envois">
                            <input type="file" name="fichier" accept=".json,application/json" required>
                            <label class="pr-check"><input type="checkbox" name="valider" value="1"> Valider directement (les e-mails partent à leur date sans relecture)</label>
                            <button class="btn btn-small btn-primary">Importer les e-mails préparés</button>
                        </form></li>
                </ol>
                <p class="stats-note">Les e-mails validés partent à leur date, en semaine de 8 h à 19 h (une date en dehors part à la prochaine heure ouvrée), 5 au plus par passage. Un envoi est annulé tout seul si le prospect demande à ne plus être contacté, passe en « Devis envoyé », « Gagné » ou « Perdu », est archivé, ou envoie une demande depuis le site entre-temps.</p>
            </div>

            <div class="card">
                <div class="pr-titre-actions">
                    <h2>À envoyer <span class="pr-gris-txt"><?= count($enAttente) ?></span></h2>
                    <?php if ($aValider): ?>
                        <form method="post" onsubmit="return confirm('Programmer les <?= $aValider ?> e-mail(s) à valider, tels quels ?')">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="prog_valider_tout">
                            <button class="btn btn-small btn-primary">Tout valider (<?= $aValider ?>)</button>
                        </form>
                    <?php endif; ?>
                </div>
                <?php if (!$enAttente): ?>
                    <p class="pr-gris-txt">Aucun envoi en attente. Exportez, faites préparer les e-mails, puis importez le fichier.</p>
                <?php endif; ?>
                <?php foreach ($enAttente as $g): $p = $g['prospect']; $bloque = prospection_envoi_bloque($p); $depart = prospection_depart_effectif($g['t']); ?>
                    <article class="pr-prog" id="g-<?= e($g['id']) ?>">
                        <header>
                            <span class="pr-tag pr-prog-<?= e($g['statut']) ?>"><?= e(PROSPECTION_PROGRAMMES[$g['statut']]) ?></span>
                            <a href="prospection.php?id=<?= e($p['id']) ?>"><b><?= e($p['nom']) ?></b></a>
                            <span class="pr-gris-txt"><?= e(trim($p['commune'] . ' · ' . (PROSPECTION_ETAPES[$p['etape']] ?? ''))) ?> · à <?= e($p['email'] ?: '(pas d\'e-mail)') ?><?= $g['relance'] ? ' · relance' : '' ?><?= $g['pixel'] ? '' : ' · ouverture non suivie' ?></span>
                        </header>
                        <?php if ($bloque !== ''): ?><p class="alert alert-error">Ne partira pas : <?= e($bloque) ?>.</p><?php endif; ?>
                        <?php if (($g['raison'] ?? '') !== ''): ?><p class="alert alert-error"><?= e($g['raison']) ?></p><?php endif; ?>
                        <?php if (($g['note'] ?? '') !== ''): ?><p class="pr-prog-note"><b>Pourquoi :</b> <?= e($g['note']) ?></p><?php endif; ?>
                        <?php if ($g['statut'] === 'envoi'): ?>
                            <p class="pr-gris-txt">Envoi en cours…</p>
                        <?php else: ?>
                        <form method="post" class="form-grid">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="prog_maj"><input type="hidden" name="gid" value="<?= e($g['id']) ?>">
                            <div class="form-group"><label for="o-<?= e($g['id']) ?>">Objet</label><input id="o-<?= e($g['id']) ?>" name="objet" value="<?= e($g['objet']) ?>" maxlength="150"></div>
                            <div class="form-group"><label for="q-<?= e($g['id']) ?>">Envoyer le</label><input id="q-<?= e($g['id']) ?>" name="quand" type="datetime-local" value="<?= e(date('Y-m-d\TH:i', $g['t'])) ?>">
                                <?php if ($depart !== $g['t']): ?><small class="form-hint">Hors heures d'envoi : partira le <?= e(date('d/m à H:i', $depart)) ?>.</small><?php endif; ?></div>
                            <div class="form-group full-width"><label for="t-<?= e($g['id']) ?>">Message</label><textarea id="t-<?= e($g['id']) ?>" name="texte" rows="12"><?= e($g['texte']) ?></textarea></div>
                            <div class="form-actions">
                                <?php if ($g['statut'] !== 'valide'): ?><button class="btn btn-small btn-primary" name="valider" value="1"<?= $bloque !== '' ? ' disabled' : '' ?>>Valider et programmer</button><?php endif; ?>
                                <button class="btn btn-small btn-secondary">Enregistrer<?= $g['statut'] === 'valide' ? ' les modifications' : ' sans valider' ?></button>
                            </div>
                        </form>
                        <div class="pr-prog-actions">
                            <form method="post" class="pr-inline" onsubmit="return confirm('Envoyer cet e-mail tout de suite à <?= e($p['email']) ?> ?')">
                                <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="prog_envoyer"><input type="hidden" name="gid" value="<?= e($g['id']) ?>">
                                <button class="btn btn-small btn-secondary"<?= $bloque !== '' ? ' disabled' : '' ?>>Envoyer maintenant</button>
                            </form>
                            <form method="post" class="pr-inline">
                                <input type="hidden" name="jeton" value="<?= e($jeton) ?>"><input type="hidden" name="action" value="prog_annuler"><input type="hidden" name="gid" value="<?= e($g['id']) ?>">
                                <button class="btn btn-small btn-danger">Annuler cet envoi</button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="card">
                <h2>Départ automatique</h2>
                <p>Dernier passage de la tâche planifiée : <b><?= $passageCron ? e(date('d/m/Y à H:i', $passageCron)) : 'jamais' ?></b>.</p>
                <p class="stats-note">Pour que les e-mails partent à l'heure, créez chez votre hébergeur une tâche planifiée (« cron ») qui appelle cette adresse toutes les 15 minutes. Sans elle, les envois partent quand même à la première visite du site après l'heure prévue. Gardez cette adresse pour vous : elle contient une clé secrète.</p>
                <input class="pr-copie" readonly value="<?= e($adresseCron) ?>" onclick="this.select()" aria-label="Adresse de la tâche planifiée">
            </div>

            <?php if ($faits): ?>
            <div class="card">
                <h2>Derniers envois</h2>
                <ul class="pr-suivi">
                    <?php foreach ($faits as $g): ?>
                        <li>
                            <b><span class="pr-tag pr-prog-<?= e($g['statut']) ?>"><?= e(PROSPECTION_PROGRAMMES[$g['statut']]) ?></span> <a href="prospection.php?id=<?= e($g['prospect']['id']) ?>"><?= e($g['prospect']['nom']) ?></a> · <?= e($g['objet']) ?></b>
                            <small><?= e(date('d/m/Y H:i', (int) ($g['maj'] ?? $g['t']))) ?><?= ($g['raison'] ?? '') !== '' ? ' · ' . e($g['raison']) : '' ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
