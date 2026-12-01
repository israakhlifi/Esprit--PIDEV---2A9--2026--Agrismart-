<?php
/** pages/rendez-vous-show.php – fiche détail d'un rendez-vous avec ses conseils */
?>
<section class="page-content">
    <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url('rendez-vous-bo') ?>">Rendez-vous</a></li>
        <li class="breadcrumb-item active"><?= e($rdv->getSujet()) ?></li>
    </ol></nav>

    <div class="row g-4">
        <!-- Fiche RDV -->
        <div class="col-lg-5">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 class="text-primary mb-0"><?= e($rdv->getSujet()) ?></h4>
                    <span class="badge <?= e($rdv->getStatutBadgeClass()) ?>"><?= e($rdv->getStatutLabel()) ?></span>
                </div>
                <table class="table table-sm table-borderless mb-0">
                    <tr><th class="text-muted fw-normal w-40">Agriculteur</th><td><?= e($agriculteur['nom']) ?><br><small class="text-muted"><?= e($agriculteur['email']) ?></small></td></tr>
                    <tr><th class="text-muted fw-normal">Expert</th><td><?= e($rdv->getExpertNom()) ?></td></tr>
                    <tr><th class="text-muted fw-normal">Date</th><td><?= e(date('d/m/Y à H\hi', strtotime($rdv->getDateHeure()))) ?></td></tr>
                    <tr><th class="text-muted fw-normal">Lieu</th><td><?= $rdv->getLieu() !== '' ? e($rdv->getLieu()) : '—' ?></td></tr>
                    <tr><th class="text-muted fw-normal">Créé le</th><td><?= e(date('d/m/Y', strtotime($rdv->getCreatedAt()))) ?></td></tr>
                </table>
                <?php if ($rdv->getNotes() !== ''): ?>
                    <hr>
                    <p class="small text-muted mb-0"><strong>Notes :</strong> <?= nl2br(e($rdv->getNotes())) ?></p>
                <?php endif; ?>

                <!-- Changer le statut -->
                <hr>
                <form method="post" action="<?= url('rdv-statut') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $rdv->getId() ?>">
                    <label class="form-label small fw-semibold">Modifier le statut</label>
                    <div class="input-group">
                        <select name="statut" class="form-select form-select-sm">
                            <?php foreach (RendezVous::STATUTS_LABELS as $val => $label): ?>
                                <option value="<?= e($val) ?>"<?= $rdv->getStatut() === $val ? ' selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-outline-primary btn-sm" type="submit">Mettre à jour</button>
                    </div>
                </form>

                <div class="mt-3">
                    <a href="<?= url('rdv-edit', ['id' => $rdv->getId()]) ?>" class="btn btn-primary btn-sm rounded-pill mb-2">
                        <i class="bi bi-pencil me-1"></i>Modifier ce rendez-vous
                    </a><br>
                    <a href="<?= url('rendez-vous-bo') ?>" class="btn btn-link btn-sm ps-0">← Retour à la liste</a>
                </div>
            </div>
        </div>

        <!-- Conseils associés -->
        <div class="col-lg-7">
            <div class="card p-4">
                <h5 class="text-primary mb-3"><i class="bi bi-lightbulb me-2"></i>Conseils associés (<?= count($rdv->getConseils()) ?>)</h5>
                <?php if (!$rdv->getConseils()): ?>
                    <p class="text-muted">Aucun conseil pour ce rendez-vous.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead><tr><th>Titre</th><th>Priorité</th><th>Suivi prévu</th><th>Appliqué</th></tr></thead>
                            <tbody>
                            <?php foreach ($rdv->getConseils() as $c): ?>
                                <tr>
                                    <td>
                                        <span class="fw-semibold"><?= e($c->getTitre()) ?></span><br>
                                        <small class="text-muted"><?= e(mb_substr($c->getContenu(), 0, 80)) . (mb_strlen($c->getContenu()) > 80 ? '…' : '') ?></small>
                                    </td>
                                    <td><span class="badge <?= e($c->getPrioriteBadgeClass()) ?>"><?= e($c->getPrioriteLabel()) ?></span></td>
                                    <td><?= $c->getDateSuivi() ? e(date('d/m/Y', strtotime($c->getDateSuivi()))) : '—' ?></td>
                                    <td>
                                        <?php if ($c->isApplique()): ?>
                                            <span class="badge text-bg-success"><i class="bi bi-check-lg"></i> Oui</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-secondary">Non</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
