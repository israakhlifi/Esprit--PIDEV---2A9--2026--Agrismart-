<?php
/**
 * Formulaire partagé ajout/modification — template Israa (Bootstrap 5).
 * Variables attendues : $valeurs, $erreurs, $categories, $libelleBouton, $imageActuelle (optionnel).
 */
$imageActuelle = $imageActuelle ?? null;

// Action du formulaire : ajouter ou modifier
$formAction = isset($id) ? url('communaute-modifier', ['id' => $id]) : url('communaute-ajouter');
?>
<form method="post" action="<?= $formAction ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <!-- Titre -->
    <div class="mb-3">
        <label for="titre" class="form-label fw-semibold">Titre de la pratique <span class="text-danger">*</span></label>
        <input type="text" id="titre" name="titre" class="form-control <?= isset($erreurs['titre']) ? 'is-invalid' : '' ?>"
               value="<?= e($valeurs['titre'] ?? '') ?>"
               placeholder="Ex. : Irriguer tôt le matin pour limiter l'évaporation"
               required minlength="5" maxlength="150">
        <?php if (!empty($erreurs['titre'])): ?>
            <div class="invalid-feedback"><?= e($erreurs['titre']) ?></div>
        <?php endif; ?>
    </div>

    <!-- Catégorie -->
    <div class="mb-3">
        <label for="id_categorie" class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
        <select id="id_categorie" name="id_categorie" class="form-select <?= isset($erreurs['id_categorie']) ? 'is-invalid' : '' ?>" required>
            <option value="">Choisir une catégorie…</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id_categorie'] ?>"
                    <?= (int)($valeurs['id_categorie'] ?? 0) === (int)$cat['id_categorie'] ? 'selected' : '' ?>>
                    <?= e($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($erreurs['id_categorie'])): ?>
            <div class="invalid-feedback"><?= e($erreurs['id_categorie']) ?></div>
        <?php endif; ?>
    </div>

    <!-- Contenu -->
    <div class="mb-3">
        <label for="contenu" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
        <textarea id="contenu" name="contenu" rows="6"
                  class="form-control <?= isset($erreurs['contenu']) ? 'is-invalid' : '' ?>"
                  placeholder="Décrivez la pratique, comment vous l'appliquez et les résultats obtenus…"
                  required minlength="20" maxlength="5000"><?= e($valeurs['contenu'] ?? '') ?></textarea>
        <div class="form-text text-end" id="contenu-counter"></div>
        <?php if (!empty($erreurs['contenu'])): ?>
            <div class="invalid-feedback"><?= e($erreurs['contenu']) ?></div>
        <?php endif; ?>
    </div>

    <!-- Image -->
    <div class="mb-4">
        <label for="image" class="form-label fw-semibold">Photo (facultative)</label>
        <?php if ($imageActuelle): ?>
            <div class="mb-2 d-flex align-items-center gap-3">
                <img src="<?= COMMUNAUTE_UPLOADS_URL . e($imageActuelle) ?>"
                     alt="Photo actuelle" style="height:80px;width:120px;object-fit:cover;border-radius:6px;">
                <label class="form-check-label d-flex align-items-center gap-2">
                    <input type="checkbox" name="supprimer_image" value="1" class="form-check-input">
                    Supprimer la photo actuelle
                </label>
            </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" class="form-control <?= isset($erreurs['image']) ? 'is-invalid' : '' ?>"
               accept=".jpg,.jpeg,.png,.webp">
        <div class="form-text">JPG, PNG ou WEBP · 2 Mo maximum</div>
        <?php if (!empty($erreurs['image'])): ?>
            <div class="invalid-feedback"><?= e($erreurs['image']) ?></div>
        <?php endif; ?>
    </div>

    <div class="d-flex gap-2">
        <a href="<?= url('communaute-mes') ?>" class="btn btn-outline-secondary rounded-pill px-4">Annuler</a>
        <button class="btn btn-primary rounded-pill px-5" type="submit"><?= e($libelleBouton) ?></button>
    </div>
</form>

<script>
(function() {
    var ta = document.getElementById('contenu');
    var counter = document.getElementById('contenu-counter');
    function updateCount() {
        var n = ta.value.length;
        counter.textContent = n + ' / 5000 caractères';
        counter.className = n > 4800 ? 'form-text text-end text-danger' : 'form-text text-end text-muted';
    }
    ta.addEventListener('input', updateCount);
    updateCount();
})();
</script>
