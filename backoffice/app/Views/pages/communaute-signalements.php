<section class="page-content">
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="text-primary mb-1">Signalements</h2>
        <p class="text-muted mb-0">Traitez les contenus signalés par la communauté.</p>
    </div>
    <?php if ($nbEnAttente > 0): ?>
        <span class="badge bg-danger fs-6"><i class="bi bi-flag me-1"></i><?= $nbEnAttente ?> en attente</span>
    <?php endif; ?>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <?php foreach (['en_attente' => 'En attente', 'traite' => 'Traités', 'rejete' => 'Rejetés', 'tous' => 'Tous'] as $cle => $libelle): ?>
        <a href="<?= url('communaute-signalements-bo', ['statut' => $cle]) ?>"
           class="btn btn-sm rounded-pill <?= $statut === $cle ? 'btn-primary' : 'btn-outline-secondary' ?>">
            <?= e($libelle) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="card"><div class="card-body table-responsive">
<table class="table align-middle">
    <thead><tr><th>Publication signalée</th><th>Motif</th><th>Signalé par</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (!$signalements): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">Aucun signalement.</td></tr>
    <?php endif; ?>
    <?php foreach ($signalements as $s): ?>
        <tr>
            <td>
                <strong><?= e($s['titre']) ?></strong>
                <?php $pubBadge = match($s['statut_publication']) { 'publiee'=>'bg-success','en_attente'=>'bg-warning text-dark','refusee'=>'bg-danger',default=>'bg-secondary' }; ?>
                <span class="badge <?= $pubBadge ?> ms-1"><?= e(libelleStatut($s['statut_publication'])) ?></span>
            </td>
            <td><?= e($s['motif']) ?></td>
            <td><?= e($s['auteur'] ?? '#'.$s['id_utilisateur']) ?></td>
            <td class="text-nowrap small"><?= e(formaterDate($s['date_signalement'])) ?></td>
            <td>
                <?php $sBadge = match($s['statut']) { 'en_attente'=>'bg-warning text-dark','traite'=>'bg-success','rejete'=>'bg-secondary',default=>'bg-secondary' }; ?>
                <span class="badge <?= $sBadge ?>"><?= e(libelleStatut($s['statut'])) ?></span>
            </td>
            <td class="text-nowrap">
                <div class="d-flex flex-wrap gap-1">
                    <?php if ($s['statut'] === 'en_attente'): ?>
                        <form method="post" class="js-confirm" data-confirm="Masquer cette publication pour tous les utilisateurs ?"
                              action="<?= url('communaute-signalements-bo', ['statut' => $statut]) ?>">
                            <?= csrf_field() ?><input type="hidden" name="action" value="masquer">
                            <input type="hidden" name="id_signalement" value="<?= (int)$s['id_signalement'] ?>">
                            <button class="btn btn-sm btn-danger rounded-pill">Masquer</button>
                        </form>
                        <form method="post" action="<?= url('communaute-signalements-bo', ['statut' => $statut]) ?>">
                            <?= csrf_field() ?><input type="hidden" name="action" value="rejeter">
                            <input type="hidden" name="id_signalement" value="<?= (int)$s['id_signalement'] ?>">
                            <button class="btn btn-sm btn-outline-secondary rounded-pill">Rejeter</button>
                        </form>
                    <?php else: ?>
                        <form method="post" class="js-confirm" data-confirm="Supprimer ce signalement ?"
                              action="<?= url('communaute-signalements-bo', ['statut' => $statut]) ?>">
                            <?= csrf_field() ?><input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id_signalement" value="<?= (int)$s['id_signalement'] ?>">
                            <button class="btn btn-sm btn-outline-danger rounded-pill">Supprimer</button>
                        </form>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div></div>

</div></section>
