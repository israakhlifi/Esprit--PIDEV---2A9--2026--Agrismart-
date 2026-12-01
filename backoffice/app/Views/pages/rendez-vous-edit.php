<?php
/**
 * pages/rendez-vous-edit.php
 * Formulaire de modification d'un rendez-vous (admin).
 * Variables reçues : $rdv (RendezVous), $errors (array), $statuts (array)
 */
?>
<section class="page-content">
    <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url('rendez-vous-bo') ?>">Rendez-vous</a></li>
        <li class="breadcrumb-item"><a href="<?= url('rdv-show', ['id' => $rdv->getId()]) ?>"><?= e($rdv->getSujet()) ?></a></li>
        <li class="breadcrumb-item active">Modifier</li>
    </ol></nav>

    <div class="card p-4" style="max-width:720px;">
        <h4 class="text-primary mb-4"><i class="bi bi-pencil me-2"></i>Modifier le rendez-vous</h4>

        <?php if (!empty($errors['global'])): ?>
            <div class="alert alert-danger"><?= e($errors['global']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('rdv-edit', ['id' => $rdv->getId()]) ?>" novalidate data-validate>
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $rdv->getId() ?>">

            <div class="row g-3">
                <!-- Expert -->
                <div class="col-md-6">
                    <label for="expert_nom" class="form-label">Expert / Conseiller</label>
                    <input type="text" id="expert_nom" name="expert_nom"
                           data-rules="required|min:2|max:100"
                           value="<?= e($_POST['expert_nom'] ?? $rdv->getExpertNom()) ?>"
                           class="form-control<?= isset($errors['expert_nom']) ? ' is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= e($errors['expert_nom'] ?? '') ?></div>
                </div>

                <!-- Statut -->
                <div class="col-md-6">
                    <label for="statut" class="form-label">Statut</label>
                    <select id="statut" name="statut"
                            data-rules="required"
                            class="form-select<?= isset($errors['statut']) ? ' is-invalid' : '' ?>">
                        <?php foreach ($statuts as $s): ?>
                            <option value="<?= e($s) ?>"
                                <?= (($_POST['statut'] ?? $rdv->getStatut()) === $s) ? ' selected' : '' ?>>
                                <?= e(RendezVous::STATUTS_LABELS[$s]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e($errors['statut'] ?? '') ?></div>
                </div>

                <!-- Date et heure -->
                <div class="col-md-6">
                    <label for="date_heure" class="form-label">Date et heure</label>
                    <?php
                    $dtVal = $_POST['date_heure'] ?? date('Y-m-d\TH:i', strtotime($rdv->getDateHeure()));
                    ?>
                    <input type="datetime-local" id="date_heure" name="date_heure"
                           data-rules="required"
                           value="<?= e($dtVal) ?>"
                           class="form-control<?= isset($errors['date_heure']) ? ' is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= e($errors['date_heure'] ?? '') ?></div>
                </div>

                <!-- Lieu -->
                <div class="col-md-6">
                    <label for="lieu" class="form-label">Lieu <span class="text-muted">(optionnel)</span></label>
                    <input type="text" id="lieu" name="lieu"
                           data-rules="max:150"
                           value="<?= e($_POST['lieu'] ?? $rdv->getLieu()) ?>"
                           class="form-control<?= isset($errors['lieu']) ? ' is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= e($errors['lieu'] ?? '') ?></div>
                </div>

                <!-- Sujet -->
                <div class="col-12">
                    <label for="sujet" class="form-label">Sujet</label>
                    <input type="text" id="sujet" name="sujet"
                           data-rules="required|min:5|max:255"
                           value="<?= e($_POST['sujet'] ?? $rdv->getSujet()) ?>"
                           class="form-control<?= isset($errors['sujet']) ? ' is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= e($errors['sujet'] ?? '') ?></div>
                </div>

                <!-- Notes -->
                <div class="col-12">
                    <label for="notes" class="form-label">Notes <span class="text-muted">(optionnel)</span></label>
                    <textarea id="notes" name="notes" rows="3"
                              data-rules="max:1000"
                              class="form-control<?= isset($errors['notes']) ? ' is-invalid' : '' ?>"><?= e($_POST['notes'] ?? $rdv->getNotes()) ?></textarea>
                    <div class="invalid-feedback"><?= e($errors['notes'] ?? '') ?></div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-3">
                <button type="submit" class="btn btn-primary rounded-pill px-5">Enregistrer</button>
                <a href="<?= url('rdv-show', ['id' => $rdv->getId()]) ?>" class="btn btn-link">Annuler</a>
            </div>
        </form>
    </div>
</section>
