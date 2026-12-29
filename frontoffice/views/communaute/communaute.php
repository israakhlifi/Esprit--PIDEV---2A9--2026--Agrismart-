<?php
$pageTitle  = 'Communauté';
$currentPage = 'communaute';

/** Construit un lien de filtre en gardant la recherche et le tri courants. */
function lienFiltre(?int $categorie, string $recherche, string $tri): string
{
    $params = array_filter(['page' => 'communaute', 'categorie' => $categorie, 'q' => $recherche, 'tri' => $tri]);
    return 'index.php?' . http_build_query($params);
}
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

<!-- Hero communauté — même style que les autres pages du site -->
<header class="hero">
    <div class="container text-center">
        <p class="tagline mb-2">Partage · Entraide · Bonnes pratiques</p>
        <h1 class="display-4 mb-3">La communauté <span class="text-ochre">AgriSmart</span></h1>
        <p class="lead mb-4">Partagez ce qui marche sur votre exploitation et inspirez-vous des pratiques durables des autres agriculteurs.</p>
        <a class="btn btn-ochre btn-lg rounded-pill px-5" href="<?= url('communaute-ajouter') ?>">
            <i class="bi bi-plus-circle me-2"></i>Partager une pratique
        </a>
    </div>
</header>

<div class="container py-4">

    <!-- Barre de filtres -->
    <form class="row g-2 mb-4 mt-4" method="get" action="index.php">
        <input type="hidden" name="page" value="communaute">
        <?php if ($idCategorie): ?>
            <input type="hidden" name="categorie" value="<?= $idCategorie ?>">
        <?php endif; ?>
        <div class="col-md-6 col-lg-7">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="search" name="q" class="form-control"
                       placeholder="Rechercher une pratique (irrigation, compost…)"
                       value="<?= e($recherche) ?>">
            </div>
        </div>
        <div class="col-md-3 col-lg-3">
            <select name="tri" class="form-select" onchange="this.form.submit()">
                <option value="recent"   <?= $tri === 'recent'   ? 'selected' : '' ?>>Plus récentes</option>
                <option value="utiles"   <?= $tri === 'utiles'   ? 'selected' : '' ?>>Plus utiles</option>
                <option value="adoptees" <?= $tri === 'adoptees' ? 'selected' : '' ?>>Plus adoptées</option>
                <option value="verifiees"<?= $tri === 'verifiees'? 'selected' : '' ?>>Vérifiées d'abord</option>
            </select>
        </div>
        <div class="col-md-3 col-lg-2">
            <button class="btn btn-primary w-100 rounded-pill" type="submit">Rechercher</button>
        </div>
    </form>

    <!-- Chips catégories -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a class="btn btn-sm rounded-pill <?= $idCategorie === null ? 'btn-primary' : 'btn-outline-secondary' ?>"
           href="<?= e(lienFiltre(null, $recherche, $tri)) ?>">Toutes</a>
        <?php foreach ($categories as $cat): ?>
            <a class="btn btn-sm rounded-pill <?= $idCategorie === (int)$cat['id_categorie'] ? 'btn-primary' : 'btn-outline-secondary' ?>"
               href="<?= e(lienFiltre((int)$cat['id_categorie'], $recherche, $tri)) ?>">
                <?= e($cat['nom']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Mes publications link -->
    <?php if (isLoggedIn()): ?>
    <div class="d-flex justify-content-end mb-3">
        <a href="<?= url('communaute-mes') ?>" class="btn btn-outline-primary btn-sm rounded-pill">
            <i class="bi bi-person-lines-fill me-1"></i>Mes publications
        </a>
    </div>
    <?php endif; ?>

    <!-- Grille de publications -->
    <?php if (!$publications): ?>
        <div class="text-center py-5">
            <i class="bi bi-chat-square-text fs-1 text-muted mb-3 d-block"></i>
            <p class="text-muted">Aucune publication ne correspond à votre recherche.</p>
            <a class="btn btn-primary rounded-pill" href="<?= url('communaute-ajouter') ?>">Soyez le premier à partager</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($publications as $pub): ?>
                <div class="col-md-6 col-lg-4">
                    <a class="card h-100 text-decoration-none text-dark shadow-sm hover-lift"
                       href="<?= url('communaute-publication', ['id' => (int)$pub['id_publication']]) ?>">
                        <!-- Image ou emoji -->
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light"
                             style="height:160px;overflow:hidden;">
                            <?php if ($pub['image']): ?>
                                <img src="<?= COMMUNAUTE_UPLOADS_URL . e($pub['image']) ?>"
                                     alt="" style="width:100%;height:160px;object-fit:cover;">
                            <?php else: ?>
                                <span style="font-size:3.5rem">🌱</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                <span class="badge bg-success"><?= e($pub['categorie']) ?></span>
                                <?php if ($pub['verifiee']): ?>
                                    <span class="badge bg-info text-dark">✔ Vérifiée</span>
                                <?php endif; ?>
                            </div>
                            <h5 class="card-title"><?= e($pub['titre']) ?></h5>
                            <p class="card-text text-muted small"><?= e(extrait($pub['contenu'])) ?></p>
                        </div>
                        <div class="card-footer bg-transparent d-flex justify-content-between align-items-center small text-muted">
                            <span><?= e($pub['auteur'] ?? 'Agriculteur') ?> · <?= date('d/m/Y', strtotime($pub['date_publication'])) ?></span>
                            <span>
                                👍 <?= (int)$pub['nb_utile'] ?>
                                🌱 <?= (int)$pub['nb_adoptee'] ?>
                                💬 <?= (int)$pub['nb_commentaires'] ?>
                            </span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php require_once __DIR__ . '/../includes/scripts.php'; ?>
</body>
</html>
