<?php
$pageTitle = 'Tableau de bord';
$currentPage = 'dashboard';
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
    <h2 class="text-primary mb-1">Bonjour, <?= e($user->getNom()) ?> 👋</h2>
    <p class="text-muted mb-4">Voici un aperçu de votre activité · Région : <?= e($user->getRegion()) ?></p>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card stat-card p-4 d-flex flex-row align-items-center">
                <div class="icon me-3"><i class="bi bi-house-door"></i></div>
                <div><div class="fs-2 fw-bold"><?= count($exploitations) ?></div><div class="text-muted">Exploitation(s)</div></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-4 d-flex flex-row align-items-center">
                <div class="icon me-3"><i class="bi bi-grid-3x3-gap"></i></div>
                <div><div class="fs-2 fw-bold"><?= $nbParcelles ?></div><div class="text-muted">Parcelle(s)</div></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-4 d-flex flex-row align-items-center">
                <div class="icon me-3"><i class="bi bi-rulers"></i></div>
                <div><div class="fs-2 fw-bold"><?= number_format($surface, 1, ',', ' ') ?> ha</div><div class="text-muted">Surface totale</div></div>
            </div>
        </div>
    </div>

    <!-- Alerte RDV en retard -->
    <?php if (!empty($rdvEnRetard)): ?>
        <div class="alert alert-danger d-flex align-items-start gap-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-4 mt-1 flex-shrink-0"></i>
            <div>
                <strong>Rendez-vous en retard<?= count($rdvEnRetard) > 1 ? 's' : '' ?> :</strong>
                <?php foreach ($rdvEnRetard as $rdv): ?>
                    <div class="mt-1 small">
                        <i class="bi bi-calendar-x me-1"></i>
                        <a href="<?= url('rendez-vous') ?>" class="fw-semibold text-dark">
                            <?= e($rdv->getSujet()) ?>
                        </a>
                        — <?= e($rdv->getExpertNom()) ?>,
                        le <?= e(date('d/m/Y à H\hi', strtotime($rdv->getDateHeure()))) ?>
                        <span class="badge text-bg-danger ms-1">En retard</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Alerte RDV proches (dans les 48 h) -->
    <?php if (!empty($rdvUrgents)): ?>
        <div class="alert alert-warning d-flex align-items-start gap-3 mb-4" role="alert">
            <i class="bi bi-bell-fill fs-4 mt-1 flex-shrink-0"></i>
            <div>
                <strong>Rappel — rendez-vous proche<?= count($rdvUrgents) > 1 ? 's' : '' ?> :</strong>
                <?php foreach ($rdvUrgents as $ru):
                    $delai = $ru->getDelaiEnJours(); ?>
                    <div class="mt-1 small">
                        <i class="bi bi-calendar-event me-1"></i>
                        <a href="<?= url('conseils', ['rdv' => $ru->getId()]) ?>" class="fw-semibold text-dark">
                            <?= e($ru->getSujet()) ?>
                        </a>
                        — <?= e($ru->getExpertNom()) ?>,
                        le <?= e(date('d/m/Y à H\hi', strtotime($ru->getDateHeure()))) ?>
                        <span class="badge text-bg-danger ms-1">
                            <?= $delai === 0 ? "aujourd'hui" : ($delai === 1 ? 'demain' : "dans {$delai} j") ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Accès rapide aux modules -->
    <div class="row g-3 mb-5">
        <div class="col-6 col-md-3">
            <a href="<?= url('cultures') ?>" class="card p-3 text-center text-decoration-none h-100 border-0 shadow-sm">
                <i class="bi bi-flower2 fs-2 text-primary mb-2 d-block"></i>
                <span class="fw-semibold">Mes cultures</span>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('meteo') ?>" class="card p-3 text-center text-decoration-none h-100 border-0 shadow-sm">
                <i class="bi bi-cloud-sun fs-2 text-warning mb-2 d-block"></i>
                <span class="fw-semibold">Météo</span>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('rendez-vous') ?>" class="card p-3 text-center text-decoration-none h-100 border-0 shadow-sm">
                <i class="bi bi-calendar-check fs-2 text-success mb-2 d-block"></i>
                <span class="fw-semibold">Rendez-vous</span>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('communaute') ?>" class="card p-3 text-center text-decoration-none h-100 border-0 shadow-sm">
                <i class="bi bi-people fs-2 text-danger mb-2 d-block"></i>
                <span class="fw-semibold">Communauté</span>
            </a>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Mes exploitations</h4>
        <a href="<?= url('exploitation-form') ?>" class="btn btn-primary rounded-pill"><i class="bi bi-plus-lg"></i> Ajouter</a>
    </div>
    <?php if (!$exploitations): ?>
        <div class="alert alert-info">Vous n'avez pas encore d'exploitation. Commencez par en ajouter une.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($exploitations as $ex): ?>
                <div class="col-md-6">
                    <div class="card p-4 h-100">
                        <h5 class="text-primary"><?= e($ex->getNom()) ?></h5>
                        <p class="text-muted mb-2"><i class="bi bi-geo-alt"></i> <?= e($ex->getLocalisation()) ?></p>
                        <p class="mb-3"><?= count($ex->getParcelles()) ?> parcelle(s) · <?= number_format($ex->calculerSurface(), 1, ',', ' ') ?> ha</p>
                        <a href="<?= url('parcelles', ['exploitation' => $ex->getId()]) ?>" class="btn btn-outline-primary btn-sm rounded-pill align-self-start">Voir les parcelles</a>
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
