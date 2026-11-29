<?php
$pageTitle   = 'Conseils – ' . e($rdv->getSujet());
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

    <!-- En-tête avec contexte du rendez-vous -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= url('rendez-vous') ?>">Rendez-vous</a></li>
                    <li class="breadcrumb-item active"><?= e($rdv->getSujet()) ?></li>
                </ol>
            </nav>
            <h1 class="h3 text-primary mb-0"><i class="bi bi-lightbulb me-2"></i>Conseils reçus</h1>
        </div>
        <div class="d-flex gap-2 mt-2 mt-md-0">
            <?php if ($rdv->peutAjouterConseil()): ?>
                <a href="<?= url('conseil-form', ['rdv' => $rdv->getId()]) ?>" class="btn btn-primary rounded-pill">
                    <i class="bi bi-plus-lg me-1"></i> Ajouter un conseil
                </a>
            <?php else: ?>
                <span class="btn btn-secondary rounded-pill disabled" title="Rendez-vous annulé">
                    <i class="bi bi-lock me-1"></i> Ajout impossible (RDV annulé)
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Fiche résumé du rendez-vous -->
    <div class="card p-3 mb-4 border-start border-4 border-primary">
        <div class="row g-2 small text-muted">
            <div class="col-sm-6 col-md-3">
                <i class="bi bi-person-badge text-primary me-1"></i>
                <strong>Expert :</strong> <?= e($rdv->getExpertNom()) ?>
            </div>
            <div class="col-sm-6 col-md-3">
                <i class="bi bi-clock text-primary me-1"></i>
                <strong>Date :</strong> <?= e(date('d/m/Y à H\hi', strtotime($rdv->getDateHeure()))) ?>
            </div>
            <?php if ($rdv->getLieu() !== ''): ?>
                <div class="col-sm-6 col-md-3">
                    <i class="bi bi-geo-alt text-primary me-1"></i>
                    <strong>Lieu :</strong> <?= e($rdv->getLieu()) ?>
                </div>
            <?php endif; ?>
            <div class="col-sm-6 col-md-3">
                <span class="badge <?= e($rdv->getStatutBadgeClass()) ?>"><?= e($rdv->getStatutLabel()) ?></span>
            </div>
        </div>
    </div>

    <!-- Liste des conseils -->
    <?php if (!$rdv->getConseils()): ?>
        <div class="card text-center py-5">
            <i class="bi bi-lightbulb fs-1 text-muted mb-3 d-block"></i>
            <p class="text-muted mb-3">Aucun conseil enregistré pour ce rendez-vous.</p>
            <?php if ($rdv->peutAjouterConseil()): ?>
                <a href="<?= url('conseil-form', ['rdv' => $rdv->getId()]) ?>" class="btn btn-primary rounded-pill px-4">Ajouter le premier conseil</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($rdv->getConseils() as $conseil): ?>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100 p-4 <?= $conseil->isApplique() ? 'border-success border-2' : '' ?>">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="text-primary mb-0 me-2"><?= e($conseil->getTitre()) ?></h6>
                            <span class="badge <?= e($conseil->getPrioriteBadgeClass()) ?> flex-shrink-0"><?= e($conseil->getPrioriteLabel()) ?></span>
                        </div>
                        <p class="small text-muted mb-3"><?= nl2br(e($conseil->getContenu())) ?></p>

                        <?php if ($conseil->getDateSuivi()): ?>
                            <p class="small mb-2">
                                <i class="bi bi-calendar-event text-primary me-1"></i>
                                Suivi prévu : <strong><?= e(date('d/m/Y', strtotime($conseil->getDateSuivi()))) ?></strong>
                            </p>
                        <?php endif; ?>

                        <?php if ($conseil->isApplique()): ?>
                            <p class="small text-success fw-semibold mb-3">
                                <i class="bi bi-check-circle-fill me-1"></i> Appliqué
                            </p>
                        <?php endif; ?>

                        <div class="d-flex flex-wrap gap-2 mt-auto pt-2">
                            <!-- Modifier -->
                            <a href="<?= url('conseil-form', ['rdv' => $rdv->getId(), 'id' => $conseil->getId()]) ?>"
                               class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <!-- Marquer / démarquer comme appliqué -->
                            <form method="post" action="<?= url('conseil-toggle') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="rdv_id"  value="<?= $rdv->getId() ?>">
                                <input type="hidden" name="id"      value="<?= $conseil->getId() ?>">
                                <input type="hidden" name="applique" value="<?= $conseil->isApplique() ? 0 : 1 ?>">
                                <button type="submit" class="btn btn-sm btn-outline-<?= $conseil->isApplique() ? 'warning' : 'success' ?> rounded-pill"
                                        title="<?= $conseil->isApplique() ? 'Démarquer' : 'Marquer comme appliqué' ?>">
                                    <i class="bi bi-<?= $conseil->isApplique() ? 'arrow-counterclockwise' : 'check-lg' ?>"></i>
                                </button>
                            </form>

                            <!-- Supprimer (bloqué si appliqué) -->
                            <?php if (!$conseil->isApplique()): ?>
                                <form method="post" action="<?= url('conseil-delete') ?>" class="d-inline js-confirm"
                                      data-confirm="Supprimer ce conseil ? Cette action est irréversible.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="rdv_id" value="<?= $rdv->getId() ?>">
                                    <input type="hidden" name="id"     value="<?= $conseil->getId() ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-sm btn-outline-danger rounded-pill disabled"
                                        title="Démarquez ce conseil avant de le supprimer">
                                    <i class="bi bi-lock"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php require_once __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
