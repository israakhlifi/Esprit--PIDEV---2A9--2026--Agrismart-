<?php
/** pages/conseils.php – liste admin de tous les conseils */
$rows = $result['rows'];
$qs   = array_filter($filters, fn($v) => $v !== '' && $v !== null);
?>
<section class="page-content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-primary mb-0"><i class="bi bi-lightbulb me-2"></i>Gestion des conseils</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Back Office</li>
                <li class="breadcrumb-item active" aria-current="page">Conseils</li>
            </ol></nav>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card p-3 mb-4">
        <form method="get" action="index.php" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="conseils-bo">
            <div class="col-md-4">
                <label class="form-label small">Recherche (titre, sujet RDV, agriculteur)</label>
                <input type="search" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Rechercher...">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Priorité</label>
                <select name="priorite" class="form-select">
                    <option value="">Toutes</option>
                    <?php foreach (Conseil::PRIORITES_LABELS as $val => $label): ?>
                        <option value="<?= e($val) ?>"<?= $filters['priorite'] === $val ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Appliqué</label>
                <select name="applique" class="form-select">
                    <option value="">Tous</option>
                    <option value="1"<?= $filters['applique'] === 1 ? ' selected' : '' ?>>Oui</option>
                    <option value="0"<?= $filters['applique'] === 0 ? ' selected' : '' ?>>Non</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100" type="submit"><i class="bi bi-funnel"></i> Filtrer</button>
            </div>
            <?php if ($qs): ?>
                <div class="col-md-2">
                    <a href="<?= url('conseils-bo') ?>" class="btn btn-outline-secondary w-100">Réinitialiser</a>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tableau -->
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Rendez-vous</th>
                        <th>Agriculteur</th>
                        <th>Priorité</th>
                        <th>Suivi</th>
                        <th>Appliqué</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Aucun conseil trouvé.</td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $row): $c = Conseil::fromArray($row); ?>
                    <tr>
                        <td><?= $c->getId() ?></td>
                        <td>
                            <span class="fw-semibold"><?= e($c->getTitre()) ?></span><br>
                            <small class="text-muted"><?= e(mb_substr($c->getContenu(), 0, 70)) . (mb_strlen($c->getContenu()) > 70 ? '…' : '') ?></small>
                        </td>
                        <td>
                            <a href="<?= url('rdv-show', ['id' => $c->getRendezVousId()]) ?>" class="text-primary text-decoration-none small">
                                <?= e($row['rdv_sujet'] ?? '—') ?>
                            </a>
                        </td>
                        <td><?= e($row['agriculteur_nom'] ?? '—') ?></td>
                        <td><span class="badge <?= e($c->getPrioriteBadgeClass()) ?>"><?= e($c->getPrioriteLabel()) ?></span></td>
                        <td><?= $c->getDateSuivi() ? e(date('d/m/Y', strtotime($c->getDateSuivi()))) : '—' ?></td>
                        <td>
                            <span class="badge <?= $c->isApplique() ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                <?= $c->isApplique() ? 'Oui' : 'Non' ?>
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                    title="Supprimer"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-id="<?= $c->getId() ?>"
                                    data-nom="<?= e($c->getTitre()) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small"><?= (int) $result['total'] ?> conseil(s) · page <?= (int) $result['page'] ?>/<?= (int) $result['pages'] ?></div>
            <?php if ($result['pages'] > 1): ?>
                <nav aria-label="Pagination"><ul class="pagination pagination-sm mb-0">
                    <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                        <li class="page-item<?= $i === $result['page'] ? ' active' : '' ?>">
                            <a class="page-link" href="<?= e(url('conseils-bo', $qs + ['p' => $i])) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul></nav>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Modale de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?= url('conseil-delete-bo') ?>" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                Supprimer le conseil <strong id="deleteName"></strong> ? Cette action est irréversible.
            </div>
            <div class="modal-footer">
                <input type="hidden" name="id" id="deleteId">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </div>
        </form>
    </div>
</div>
