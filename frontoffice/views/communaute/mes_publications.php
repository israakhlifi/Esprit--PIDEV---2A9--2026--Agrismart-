<?php
$pageTitle  = 'Mes publications';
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

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="text-primary mb-1">Mes publications</h2>
            <p class="text-muted mb-0">Gérez les pratiques que vous avez partagées avec la communauté.</p>
        </div>
        <a class="btn btn-primary rounded-pill" href="<?= url('communaute-ajouter') ?>">
            <i class="bi bi-plus-lg me-1"></i>Partager une pratique
        </a>
    </div>

    <?php if (!$publications): ?>
        <div class="text-center py-5">
            <i class="bi bi-journal-plus fs-1 text-muted d-block mb-3"></i>
            <p class="text-muted">Vous n'avez encore rien partagé.</p>
            <a class="btn btn-primary rounded-pill" href="<?= url('communaute-ajouter') ?>">Partager ma première pratique</a>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($publications as $pub): ?>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <?php
                            $badgeClass = match($pub['statut']) {
                                'publiee'    => 'bg-success',
                                'en_attente' => 'bg-warning text-dark',
                                'refusee'    => 'bg-danger',
                                default      => 'bg-secondary',
                            };
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= e(libelleStatut($pub['statut'])) ?></span>
                            <span class="badge bg-success bg-opacity-25 text-success"><?= e($pub['categorie']) ?></span>
                            <?php if ($pub['verifiee']): ?>
                                <span class="badge bg-info text-dark">✔ Vérifiée</span>
                            <?php endif; ?>
                        </div>

                        <h5 class="mb-1">
                            <a href="<?= url('communaute-publication', ['id' => (int)$pub['id_publication']]) ?>"
                               class="text-decoration-none text-dark">
                                <?= e($pub['titre']) ?>
                            </a>
                        </h5>
                        <p class="text-muted small mb-2">
                            <?= e(formaterDate($pub['date_publication'])) ?>
                            · 👍 <?= (int)$pub['nb_utile'] ?>
                            · 🌱 <?= (int)$pub['nb_adoptee'] ?>
                            · 💬 <?= (int)$pub['nb_commentaires'] ?>
                        </p>

                        <?php if ($pub['motif_ia']): ?>
                            <p class="small text-warning mb-2">
                                <i class="bi bi-robot me-1"></i><?= e($pub['motif_ia']) ?>
                            </p>
                        <?php endif; ?>

                        <div class="d-flex gap-2 mt-2">
                            <a class="btn btn-sm btn-outline-secondary rounded-pill"
                               href="<?= url('communaute-modifier', ['id' => (int)$pub['id_publication']]) ?>">
                                <i class="bi bi-pencil me-1"></i>Modifier
                            </a>
                            <form method="post" class="js-confirm" data-confirm="Supprimer définitivement cette publication ?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id_publication" value="<?= (int)$pub['id_publication'] ?>">
                                <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">
                                    <i class="bi bi-trash me-1"></i>Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php require_once __DIR__ . '/../includes/scripts.php'; ?>
</body>
</html>
