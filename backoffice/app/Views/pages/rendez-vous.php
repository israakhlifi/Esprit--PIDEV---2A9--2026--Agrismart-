<?php
/** pages/rendez-vous.php – liste admin des rendez-vous avec filtres, statut, suppression */
$rows  = $result['rows'];
$qs    = array_filter($filters, fn($v) => $v !== '');
?>
<section class="page-content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-primary mb-0"><i class="bi bi-calendar-check me-2"></i>Gestion des rendez-vous</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Back Office</li>
                <li class="breadcrumb-item active" aria-current="page">Rendez-vous</li>
            </ol></nav>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card p-3 mb-4">
        <form method="get" action="index.php" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="rendez-vous-bo">
            <div class="col-md-5">
                <label class="form-label small">Recherche (sujet, expert, agriculteur)</label>
                <input type="search" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Rechercher...">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Statut</label>
                <select name="statut" class="form-select">
                    <option value="">Tous les statuts</option>
                    <?php foreach (RendezVous::STATUTS_LABELS as $val => $label): ?>
                        <option value="<?= e($val) ?>"<?= $filters['statut'] === $val ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100" type="submit"><i class="bi bi-funnel"></i> Filtrer</button>
            </div>
            <?php if ($qs): ?>
                <div class="col-md-2">
                    <a href="<?= url('rendez-vous-bo') ?>" class="btn btn-outline-secondary w-100">Réinitialiser</a>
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
                        <th>Agriculteur</th>
                        <th>Expert</th>
                        <th>Sujet</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Conseils</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Aucun rendez-vous trouvé.</td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $row): $rdv = RendezVous::fromArray($row); ?>
                    <tr>
                        <td><?= $rdv->getId() ?></td>
                        <td><?= e($row['agriculteur_nom'] ?? '—') ?></td>
                        <td><?= e($rdv->getExpertNom()) ?></td>
                        <td class="fw-semibold"><?= e($rdv->getSujet()) ?></td>
                        <td class="text-nowrap"><?= e(date('d/m/Y H\hi', strtotime($rdv->getDateHeure()))) ?></td>
                        <td>
                            <!-- Changement de statut rapide -->
                            <form method="post" action="<?= url('rdv-statut') ?>" class="m-0">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $rdv->getId() ?>">
                                <select name="statut" class="form-select form-select-sm" style="min-width:130px"
                                        aria-label="Statut" data-autosubmit>
                                    <?php foreach (RendezVous::STATUTS_LABELS as $val => $label): ?>
                                        <option value="<?= e($val) ?>"<?= $rdv->getStatut() === $val ? ' selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </td>
                        <td>
                            <?php
                            // Compter les conseils sans charger tous les objets
                            $stmtC = Database::getConnexion()->prepare('SELECT COUNT(*) FROM conseil WHERE rendez_vous_id=:id');
                            $stmtC->execute(['id' => $rdv->getId()]);
                            $nbConseils = (int) $stmtC->fetchColumn();
                            ?>
                            <?= $nbConseils ?>
                            <?= $nbConseils > 0 ? '<i class="bi bi-lightbulb text-warning"></i>' : '' ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('rdv-show', ['id' => $rdv->getId()]) ?>"
                               class="btn btn-sm btn-outline-primary rounded-pill" title="Détails"><i class="bi bi-eye"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill" title="Supprimer"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-id="<?= $rdv->getId() ?>"
                                    data-nom="<?= e($rdv->getSujet()) ?>">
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
            <div class="text-muted small"><?= (int) $result['total'] ?> rendez-vous · page <?= (int) $result['page'] ?>/<?= (int) $result['pages'] ?></div>
            <?php if ($result['pages'] > 1): ?>
                <nav aria-label="Pagination"><ul class="pagination pagination-sm mb-0">
                    <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                        <li class="page-item<?= $i === $result['page'] ? ' active' : '' ?>">
                            <a class="page-link" href="<?= e(url('rendez-vous-bo', $qs + ['p' => $i])) ?>"><?= $i ?></a>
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
        <form method="post" action="<?= url('rdv-delete') ?>" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                Supprimer le rendez-vous <strong id="deleteName"></strong> ?
                Tous les conseils associés seront également supprimés. Cette action est irréversible.
            </div>
            <div class="modal-footer">
                <input type="hidden" name="id" id="deleteId">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </div>
        </form>
    </div>
</div>
