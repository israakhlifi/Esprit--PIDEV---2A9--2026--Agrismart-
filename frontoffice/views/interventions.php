<?php $pageTitle='Interventions'; $currentPage='cultures'; ?>
<!DOCTYPE html><html lang="fr"><head><?php require_once __DIR__.'/includes/head.php'; ?></head><body>
<?php require_once __DIR__.'/includes/spinner.php'; require_once __DIR__.'/includes/navbar.php'; ?>
<section class="container py-5">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><a href="<?= url('cultures') ?>" class="text-decoration-none">← Mes cultures</a><h2 class="text-primary mt-2 mb-1">Interventions : <?= e($culture->getNom()) ?></h2><p class="text-muted mb-0">Irrigation, fertilisation et autres opérations.</p></div><a class="btn btn-primary rounded-pill" href="<?= url('intervention-form',['culture'=>$culture->getId()]) ?>">Ajouter une intervention</a></div>
<?php if(!$interventions): ?><div class="alert alert-info">Aucune intervention enregistrée pour cette culture.</div><?php else: ?>
<div class="card p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Date</th><th>Type</th><th>Description</th><th>Quantité</th><th>Actions</th></tr></thead><tbody>
<?php foreach($interventions as $i): ?><tr><td><?= e($i['date_intervention']) ?></td><td><?= e(ucfirst($i['type_intervention'])) ?></td><td><?= e($i['description']) ?></td><td><?= $i['quantite']!==null?e($i['quantite'].' '.$i['unite']):'—' ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?= url('intervention-form',['culture'=>$culture->getId(),'id'=>$i['id']]) ?>">Modifier</a>
<form method="post" class="d-inline js-confirm" data-confirm="Supprimer cette intervention ?" action="<?= url('intervention-delete') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><input type="hidden" name="culture_id" value="<?= $culture->getId() ?>"><button class="btn btn-sm btn-outline-danger">Supprimer</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php require_once __DIR__.'/includes/footer.php'; require_once __DIR__.'/includes/scripts.php'; ?></body></html>
