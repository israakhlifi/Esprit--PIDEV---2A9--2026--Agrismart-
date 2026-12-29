<?php
$pageTitle  = 'Modifier la publication';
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
    <a href="<?= url('communaute-mes') ?>" class="btn btn-outline-secondary btn-sm rounded-pill mb-4">
        <i class="bi bi-arrow-left me-1"></i>Mes publications
    </a>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="text-primary mb-4">Modifier la publication</h2>

            <?php if ($existante['verifiee']): ?>
                <div class="alert alert-warning mb-4">
                    <i class="bi bi-award me-2"></i>Cette pratique est vérifiée. Après modification, elle perdra son badge jusqu'à une nouvelle vérification par un expert.
                </div>
            <?php endif; ?>

            <?php require_once __DIR__ . '/form_publication.php'; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php require_once __DIR__ . '/../includes/scripts.php'; ?>
</body>
</html>
