<section class="page-content">
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="text-primary mb-1">Catégories</h2>
        <p class="text-muted mb-0">Gérez les catégories de publications de la communauté.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Liste des catégories -->
    <div class="col-lg-8">
        <div class="card">
        <div class="card-body table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nom</th><th>Description</th><th>Publications</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (!$categories): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Aucune catégorie.</td></tr>
            <?php endif; ?>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><strong><?= e($cat['nom']) ?></strong></td>
                    <td class="text-muted"><?= e($cat['description'] ?? '—') ?></td>
                    <td><span class="badge bg-primary"><?= (int)$cat['nb_publications'] ?></span></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-secondary rounded-pill"
                                onclick="editCategorie(<?= (int)$cat['id_categorie'] ?>, '<?= e(addslashes($cat['nom'])) ?>', '<?= e(addslashes($cat['description'] ?? '')) ?>')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="post" class="d-inline js-confirm" data-confirm="Supprimer cette catégorie ?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id_categorie" value="<?= (int)$cat['id_categorie'] ?>">
                            <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div></div>
    </div>

    <!-- Formulaire ajouter / modifier -->
    <div class="col-lg-4">
        <div class="card p-4">
            <h5 class="mb-3" id="form-titre-cat">Ajouter une catégorie</h5>
            <form method="post" id="form-cat">
                <?= csrf_field() ?>
                <input type="hidden" name="action" id="cat-action" value="ajouter">
                <input type="hidden" name="id_categorie" id="cat-id" value="0">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" id="cat-nom" class="form-control" required minlength="3" maxlength="100" placeholder="Ex. : Protection des cultures">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <input type="text" name="description" id="cat-desc" class="form-control" maxlength="255" placeholder="Description courte">
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary rounded-pill flex-fill" type="submit">Enregistrer</button>
                    <button class="btn btn-outline-secondary rounded-pill" type="button" onclick="resetForm()">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>

</div></section>

<script>
function editCategorie(id, nom, desc) {
    document.getElementById('cat-action').value = 'modifier';
    document.getElementById('cat-id').value = id;
    document.getElementById('cat-nom').value = nom;
    document.getElementById('cat-desc').value = desc;
    document.getElementById('form-titre-cat').textContent = 'Modifier la catégorie';
    document.getElementById('cat-nom').focus();
}
function resetForm() {
    document.getElementById('cat-action').value = 'ajouter';
    document.getElementById('cat-id').value = '0';
    document.getElementById('form-cat').reset();
    document.getElementById('form-titre-cat').textContent = 'Ajouter une catégorie';
}
</script>
