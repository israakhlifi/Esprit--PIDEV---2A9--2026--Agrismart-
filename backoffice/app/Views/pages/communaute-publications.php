<section class="page-content">
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="text-primary mb-1">Modération des publications</h2>
        <p class="text-muted mb-0">Publiez, refusez ou vérifiez les pratiques soumises par les agriculteurs.</p>
    </div>
    <a href="<?= url('communaute-signalements-bo') ?>" class="btn btn-outline-danger rounded-pill">
        <i class="bi bi-flag me-1"></i>Signalements
    </a>
</div>

<!-- Onglets statuts -->
<?php
$onglets = [
    'en_attente' => ['label' => 'En attente',  'badge' => $compteurs['en_attente'], 'color' => 'warning'],
    'publiee'    => ['label' => 'Publiées',     'badge' => $compteurs['publiee'],    'color' => 'success'],
    'refusee'    => ['label' => 'Refusées',     'badge' => $compteurs['refusee'],    'color' => 'danger'],
    'toutes'     => ['label' => 'Toutes',       'badge' => array_sum($compteurs),   'color' => 'secondary'],
];
?>
<div class="d-flex flex-wrap gap-2 mb-4">
    <?php foreach ($onglets as $cle => $o): ?>
        <a href="<?= url('communaute-publications-bo', ['statut' => $cle]) ?>"
           class="btn btn-sm rounded-pill <?= $statut === $cle ? 'btn-primary' : 'btn-outline-secondary' ?>">
            <?= e($o['label']) ?>
            <span class="badge bg-<?= $o['color'] ?> ms-1"><?= (int) $o['badge'] ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="card">
<div class="card-body table-responsive">
<table class="table align-middle">
    <thead><tr>
        <th>Publication</th><th>Catégorie</th><th>Auteur</th><th>Date</th><th>Statut</th><th>IA</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php if (!$publications): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Aucune publication dans cette liste.</td></tr>
    <?php endif; ?>
    <?php foreach ($publications as $pub): ?>
        <tr>
            <td style="max-width:260px">
                <strong><?= e($pub['titre']) ?></strong>
                <?php if ($pub['verifiee']): ?>
                    <span class="badge bg-info text-dark ms-1">✔ Vérifiée</span>
                <?php endif; ?>
                <?php if ($pub['nb_signalements']): ?>
                    <span class="badge bg-danger ms-1"><i class="bi bi-flag"></i> <?= (int)$pub['nb_signalements'] ?></span>
                <?php endif; ?>
                <p class="text-muted small mb-0 mt-1"><?= e(mb_strimwidth($pub['contenu'], 0, 100, '…')) ?></p>
            </td>
            <td><span class="badge bg-success bg-opacity-25 text-success"><?= e($pub['categorie']) ?></span></td>
            <td><?= e($pub['auteur'] ?? '#'.$pub['id_utilisateur']) ?></td>
            <td class="text-nowrap small"><?= date('d/m/Y', strtotime($pub['date_publication'])) ?></td>
            <td>
                <?php $badgeCls = match($pub['statut']) { 'publiee'=>'bg-success','en_attente'=>'bg-warning text-dark','refusee'=>'bg-danger',default=>'bg-secondary' }; ?>
                <span class="badge <?= $badgeCls ?>"><?= e(libelleStatut($pub['statut'])) ?></span>
            </td>
            <td class="small text-muted" style="max-width:160px"><?= e($pub['motif_ia'] ?? '—') ?></td>
            <td class="text-nowrap">
                <div class="d-flex flex-wrap gap-1">
                    <?php if ($pub['statut'] !== 'publiee'): ?>
                        <form method="post" action="<?= url('communaute-publications-bo', ['statut' => $statut]) ?>">
                            <?= csrf_field() ?><input type="hidden" name="action" value="publier">
                            <input type="hidden" name="id_publication" value="<?= (int)$pub['id_publication'] ?>">
                            <button class="btn btn-sm btn-success rounded-pill">Publier</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($pub['statut'] !== 'refusee'): ?>
                        <form method="post" action="<?= url('communaute-publications-bo', ['statut' => $statut]) ?>">
                            <?= csrf_field() ?><input type="hidden" name="action" value="refuser">
                            <input type="hidden" name="id_publication" value="<?= (int)$pub['id_publication'] ?>">
                            <button class="btn btn-sm btn-outline-warning rounded-pill">Refuser</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" action="<?= url('communaute-publications-bo', ['statut' => $statut]) ?>">
                        <?= csrf_field() ?><input type="hidden" name="action" value="verifier">
                        <input type="hidden" name="id_publication" value="<?= (int)$pub['id_publication'] ?>">
                        <button class="btn btn-sm btn-outline-info rounded-pill"><?= $pub['verifiee'] ? 'Retirer badge' : '✔ Vérifier' ?></button>
                    </form>
                    <form method="post" class="js-confirm" data-confirm="Supprimer définitivement ?"
                          action="<?= url('communaute-publications-bo', ['statut' => $statut]) ?>">
                        <?= csrf_field() ?><input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id_publication" value="<?= (int)$pub['id_publication'] ?>">
                        <button class="btn btn-sm btn-outline-danger rounded-pill">Supprimer</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div></div>

</div></section>
