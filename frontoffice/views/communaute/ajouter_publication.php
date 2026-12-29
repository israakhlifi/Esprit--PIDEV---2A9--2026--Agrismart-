<?php
$pageTitle  = 'Partager une pratique';
$currentPage = 'communaute';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once __DIR__ . '/../includes/head.php'; ?>
    <link rel="stylesheet" href="css/communaute.css">
</head>
<body>
<?php require_once __DIR__ . '/../includes/spinner.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5" style="max-width:720px">
    <a href="<?= url('communaute') ?>" class="btn btn-outline-secondary btn-sm rounded-pill mb-4">
        <i class="bi bi-arrow-left me-1"></i>Retour à la communauté
    </a>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="text-primary mb-1">Partager une bonne pratique</h2>
            <p class="text-muted mb-4">Inspirez la communauté avec votre expérience agricole.</p>

            <div class="alert alert-info d-flex gap-2 align-items-start mb-4">
                <i class="bi bi-robot fs-5 flex-shrink-0"></i>
                <span>Avant publication, le filtre IA vérifie votre texte. Les conseils sensibles (produits chimiques, dosages) sont d'abord validés par un expert agronome.</span>
            </div>

            <?php require_once __DIR__ . '/form_publication.php'; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php require_once __DIR__ . '/../includes/scripts.php'; ?>
</body>
</html>
