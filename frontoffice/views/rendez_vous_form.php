<?php
$editing     = $rdv !== null;
$pageTitle   = $editing ? 'Modifier un rendez-vous' : 'Nouveau rendez-vous';
$currentPage = 'rendez-vous';

// Helpers pour pré-remplissage : POST d'abord, sinon valeur du modèle, sinon vide
$val = fn(string $key, string $fallback = '') =>
    e((string) ($_POST[$key] ?? $fallback));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once __DIR__ . '/includes/head.php'; ?>
</head>
<body>
<?php require_once __DIR__ . '/includes/spinner.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= url('rendez-vous') ?>">Rendez-vous</a></li>
                    <li class="breadcrumb-item active"><?= $editing ? 'Modifier' : 'Nouveau' ?></li>
                </ol>
            </nav>

            <div class="card p-4 p-md-5">
                <h2 class="text-primary mb-4">
                    <i class="bi bi-calendar-plus me-2"></i><?= $editing ? 'Modifier le rendez-vous' : 'Nouveau rendez-vous' ?>
                </h2>

                <?php if (!empty($errors['global'])): ?>
                    <div class="alert alert-danger"><?= e($errors['global']) ?></div>
                <?php endif; ?>

                <form method="post"
                      action="<?= url('rendez-vous-form', $editing ? ['id' => $rdv->getId()] : []) ?>"
                      novalidate data-validate>
                    <?= csrf_field() ?>

                    <!-- Expert -->
                    <div class="mb-3">
                        <label for="expert_nom" class="form-label">Nom de l'expert / conseiller</label>
                        <input type="text" id="expert_nom" name="expert_nom"
                               data-rules="required|min:2|max:100"
                               value="<?= $val('expert_nom', $editing ? $rdv->getExpertNom() : '') ?>"
                               class="form-control<?= isset($errors['expert_nom']) ? ' is-invalid' : '' ?>"
                               placeholder="Ex. : Dr. Slim Ayari">
                        <div class="invalid-feedback"><?= e($errors['expert_nom'] ?? '') ?></div>
                    </div>

                    <!-- Date et heure -->
                    <div class="mb-3">
                        <label for="date_heure" class="form-label">Date et heure</label>
                        <?php
                        // Convertit "AAAA-MM-JJ HH:MM:SS" en "AAAA-MM-JJTHH:MM" pour l'input HTML
                        $dtVal = $_POST['date_heure'] ?? '';
                        if ($dtVal === '' && $editing) {
                            $dtVal = date('Y-m-d\TH:i', strtotime($rdv->getDateHeure()));
                        }
                        ?>
                        <input type="datetime-local" id="date_heure" name="date_heure"
                               data-rules="required"
                               value="<?= e($dtVal) ?>"
                               class="form-control<?= isset($errors['date_heure']) ? ' is-invalid' : '' ?>">
                        <div class="invalid-feedback"><?= e($errors['date_heure'] ?? '') ?></div>
                    </div>

                    <!-- Sujet -->
                    <div class="mb-3">
                        <label for="sujet" class="form-label">Sujet</label>
                        <input type="text" id="sujet" name="sujet"
                               data-rules="required|min:5|max:255"
                               value="<?= $val('sujet', $editing ? $rdv->getSujet() : '') ?>"
                               class="form-control<?= isset($errors['sujet']) ? ' is-invalid' : '' ?>"
                               placeholder="Ex. : Diagnostic phytosanitaire">
                        <div class="invalid-feedback"><?= e($errors['sujet'] ?? '') ?></div>
                    </div>

                    <!-- Lieu -->
                    <div class="mb-3">
                        <label for="lieu" class="form-label">Lieu <span class="text-muted">(optionnel)</span></label>
                        <input type="text" id="lieu" name="lieu"
                               data-rules="max:150"
                               value="<?= $val('lieu', $editing ? $rdv->getLieu() : '') ?>"
                               class="form-control<?= isset($errors['lieu']) ? ' is-invalid' : '' ?>"
                               placeholder="Ex. : En ligne, Délégation de Sidi Bouzid...">
                        <div class="invalid-feedback"><?= e($errors['lieu'] ?? '') ?></div>
                    </div>

                    <!-- Statut (uniquement en modification) -->
                    <?php if ($editing): ?>
                        <div class="mb-3">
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
                    <?php else: ?>
                        <input type="hidden" name="statut" value="en_attente">
                    <?php endif; ?>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label for="notes" class="form-label">Notes <span class="text-muted">(optionnel, max 1 000 caractères)</span></label>
                        <textarea id="notes" name="notes" rows="3"
                                  data-rules="max:1000"
                                  class="form-control<?= isset($errors['notes']) ? ' is-invalid' : '' ?>"
                                  placeholder="Remarques, documents à apporter..."><?= $val('notes', $editing ? $rdv->getNotes() : '') ?></textarea>
                        <div class="invalid-feedback"><?= e($errors['notes'] ?? '') ?></div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary rounded-pill px-5">Enregistrer</button>
                        <a href="<?= url('rendez-vous') ?>" class="btn btn-link">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php require_once __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
