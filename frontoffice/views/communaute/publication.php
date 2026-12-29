<?php
$pageTitle  = e($publication['titre']);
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

<div class="container py-5" style="max-width:860px">

    <a href="<?= url('communaute') ?>" class="btn btn-outline-secondary btn-sm rounded-pill mb-4">
        <i class="bi bi-arrow-left me-1"></i>Retour à la communauté
    </a>

    <?php if ($publication['statut'] !== 'publiee'): ?>
        <div class="alert alert-info">
            <strong>Statut :</strong> <?= e(libelleStatut($publication['statut'])) ?>.
            <?= e($publication['motif_ia'] ?? '') ?>
            Seul vous pouvez voir cette publication pour l'instant.
        </div>
    <?php endif; ?>

    <!-- Article -->
    <article class="card shadow-sm mb-4">
        <?php if ($publication['image']): ?>
            <img src="<?= COMMUNAUTE_UPLOADS_URL . e($publication['image']) ?>"
                 alt="" class="card-img-top" style="max-height:400px;object-fit:cover;">
        <?php endif; ?>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-success fs-6"><?= e($publication['categorie']) ?></span>
                <?php if ($publication['verifiee']): ?>
                    <span class="badge bg-info text-dark fs-6">✔ Pratique vérifiée par un expert</span>
                <?php endif; ?>
            </div>
            <h1 class="h2 text-primary"><?= e($publication['titre']) ?></h1>
            <p class="text-muted small mb-4">
                Par <strong><?= e($publication['auteur'] ?? 'Agriculteur') ?></strong>,
                le <?= e(formaterDate($publication['date_publication'])) ?>
            </p>
            <div class="fs-5" style="white-space:pre-wrap"><?= e($publication['contenu']) ?></div>

            <?php if ($publication['statut'] === 'publiee'): ?>
            <hr class="mt-4">
            <div class="d-flex flex-wrap gap-2 align-items-center mt-3">
                <!-- Utile -->
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="reagir">
                    <input type="hidden" name="type" value="utile">
                    <button class="btn btn-sm <?= in_array('utile', $mesReactions, true) ? 'btn-primary' : 'btn-outline-primary' ?> rounded-pill" type="submit">
                        👍 Utile (<?= (int)$publication['nb_utile'] ?>)
                    </button>
                </form>
                <!-- Adopté -->
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="reagir">
                    <input type="hidden" name="type" value="adoptee">
                    <button class="btn btn-sm <?= in_array('adoptee', $mesReactions, true) ? 'btn-success' : 'btn-outline-success' ?> rounded-pill" type="submit">
                        🌱 J'ai adopté cette pratique (<?= (int)$publication['nb_adoptee'] ?>)
                    </button>
                </form>
                <!-- Modifier (auteur seulement) -->
                <?php if ($estAuteur): ?>
                    <a class="btn btn-sm btn-outline-secondary rounded-pill ms-auto"
                       href="<?= url('communaute-modifier', ['id' => $id]) ?>">
                        <i class="bi bi-pencil me-1"></i>Modifier
                    </a>
                <?php else: ?>
                    <!-- Signaler -->
                    <details class="ms-auto">
                        <summary class="btn btn-sm btn-outline-danger rounded-pill">Signaler</summary>
                        <div class="card mt-2 p-3" style="min-width:260px">
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="signaler">
                                <div class="mb-2">
                                    <select name="motif" class="form-select form-select-sm" required>
                                        <option value="">Choisir un motif…</option>
                                        <?php foreach (Signalement::MOTIFS as $motif): ?>
                                            <option value="<?= e($motif) ?>"><?= e($motif) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button class="btn btn-danger btn-sm w-100" type="submit">Envoyer</button>
                            </form>
                        </div>
                    </details>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </article>

    <?php if ($publication['statut'] === 'publiee'): ?>
    <!-- Commentaires -->
    <section id="commentaires" class="mb-4">
        <h3 class="mb-3">Commentaires (<?= count($commentaires) ?>)</h3>

        <?php foreach ($commentaires as $com): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <strong><?= e($com['auteur'] ?? 'Agriculteur') ?></strong>
                        <span class="text-muted small"><?= e(formaterDate($com['date_commentaire'])) ?></span>
                    </div>
                    <p class="mb-0"><?= e($com['contenu']) ?></p>
                    <?php if ((int)$com['id_utilisateur'] === $utilisateur): ?>
                        <form method="post" class="mt-2 js-confirm" data-confirm="Supprimer ce commentaire ?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="supprimer_commentaire">
                            <input type="hidden" name="id_commentaire" value="<?= (int)$com['id_commentaire'] ?>">
                            <button class="btn btn-link btn-sm text-danger p-0">Supprimer</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (!$commentaires): ?>
            <p class="text-muted">Aucun commentaire pour le moment. Posez une question ou partagez votre expérience.</p>
        <?php endif; ?>

        <!-- Formulaire commentaire -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Ajouter un commentaire</h5>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="commenter">
                    <div class="mb-3">
                        <textarea name="contenu" class="form-control" rows="3"
                                  placeholder="Votre commentaire…" required minlength="2" maxlength="1000"></textarea>
                    </div>
                    <button class="btn btn-primary rounded-pill" type="submit">Publier</button>
                </form>
            </div>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php require_once __DIR__ . '/../includes/scripts.php'; ?>
</body>
</html>
