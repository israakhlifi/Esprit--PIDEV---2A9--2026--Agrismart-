<?php
$pageTitle  = 'Publication introuvable';
$currentPage = 'communaute';
?>
<!DOCTYPE html>
<html lang="fr">
<head><?php require_once __DIR__ . '/../includes/head.php'; ?></head>
<body>
<?php require_once __DIR__ . '/../includes/spinner.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>
<div class="container py-5 text-center">
    <i class="bi bi-file-earmark-x fs-1 text-muted d-block mb-3"></i>
    <h2 class="text-muted">Publication introuvable</h2>
    <p>Cette publication n'existe pas ou n'est pas encore publiée.</p>
    <a href="<?= url('communaute') ?>" class="btn btn-primary rounded-pill">Retour à la communauté</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php require_once __DIR__ . '/../includes/scripts.php'; ?>
</body>
</html>
