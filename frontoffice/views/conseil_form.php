<?php
$editing     = $conseil !== null;
$pageTitle   = $editing ? 'Modifier un conseil' : 'Ajouter un conseil';
$currentPage = 'rendez-vous';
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
                    <li class="breadcrumb-item"><a href="<?= url('conseils', ['rdv' => $rdv->getId()]) ?>"><?= e($rdv->getSujet()) ?></a></li>
                    <li class="breadcrumb-item active"><?= $editing ? 'Modifier' : 'Ajouter' ?></li>
                </ol>
            </nav>

            <div class="card p-4 p-md-5">
                <h2 class="text-primary mb-4">
                    <i class="bi bi-lightbulb me-2"></i><?= $editing ? 'Modifier le conseil' : 'Ajouter un conseil' ?>
                </h2>

                <form method="post"
                      action="<?= url('conseil-form', ['rdv' => $rdv->getId(), 'id' => $editing ? $conseil->getId() : '']) ?>"
                      novalidate data-validate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="rdv_id" value="<?= $rdv->getId() ?>">

                    <!-- Titre -->
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre</label>
                        <input type="text" id="titre" name="titre"
                               data-rules="required|min:3|max:150"
                               value="<?= e((string) ($_POST['titre'] ?? ($editing ? $conseil->getTitre() : ''))) ?>"
                               class="form-control<?= isset($errors['titre']) ? ' is-invalid' : '' ?>"
                               placeholder="Ex. : Chaulage du sol argileux">
                        <div class="invalid-feedback"><?= e($errors['titre'] ?? '') ?></div>
                    </div>

                    <!-- Contenu -->
                    <div class="mb-3">
                        <label for="contenu" class="form-label">Contenu du conseil</label>
                        <textarea id="contenu" name="contenu" rows="5"
                                  data-rules="required|min:10|max:2000"
                                  class="form-control<?= isset($errors['contenu']) ? ' is-invalid' : '' ?>"
                                  placeholder="Décrivez le conseil en détail..."><?= e((string) ($_POST['contenu'] ?? ($editing ? $conseil->getContenu() : ''))) ?></textarea>
                        <div class="invalid-feedback"><?= e($errors['contenu'] ?? '') ?></div>
                    </div>

                    <div class="row g-3 mb-3">
                        <!-- Priorité -->
                        <div class="col-md-6">
                            <label for="priorite" class="form-label">Priorité</label>
                            <?php $curPriorite = (string) ($_POST['priorite'] ?? ($editing ? $conseil->getPriorite() : 'moyenne')); ?>
                            <select id="priorite" name="priorite"
                                    data-rules="required"
                                    class="form-select<?= isset($errors['priorite']) ? ' is-invalid' : '' ?>">
                                <?php foreach ($priorites as $p): ?>
                                    <option value="<?= e($p) ?>"<?= $curPriorite === $p ? ' selected' : '' ?>>
                                        <?= e(Conseil::PRIORITES_LABELS[$p]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= e($errors['priorite'] ?? '') ?></div>
                        </div>

                        <!-- Date de suivi -->
                        <div class="col-md-6">
                            <label for="date_suivi" class="form-label">Date de suivi <span class="text-muted">(optionnel)</span></label>
                            <input type="date" id="date_suivi" name="date_suivi"
                                   value="<?= e((string) ($_POST['date_suivi'] ?? ($editing && $conseil->getDateSuivi() ? $conseil->getDateSuivi() : ''))) ?>"
                                   class="form-control<?= isset($errors['date_suivi']) ? ' is-invalid' : '' ?>">
                            <div class="invalid-feedback"><?= e($errors['date_suivi'] ?? '') ?></div>
                        </div>
                    </div>

                    <!-- Appliqué -->
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                   id="applique" name="applique" value="1"
                                   <?= !empty($_POST['applique']) || ($editing && $conseil->isApplique()) ? ' checked' : '' ?>>
                            <label class="form-check-label" for="applique">
                                Ce conseil a été appliqué
                                <small class="text-muted">(un conseil appliqué ne peut pas être supprimé directement)</small>
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary rounded-pill px-5">Enregistrer</button>
                        <a href="<?= url('conseils', ['rdv' => $rdv->getId()]) ?>" class="btn btn-link">Annuler</a>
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
