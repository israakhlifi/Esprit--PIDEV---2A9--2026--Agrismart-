<?php $pageTitle='Mes cultures'; $currentPage='cultures'; ?>
<!DOCTYPE html><html lang="fr"><head><?php require_once __DIR__.'/includes/head.php'; ?></head><body>
<?php require_once __DIR__.'/includes/spinner.php'; require_once __DIR__.'/includes/navbar.php'; ?>
<section class="container py-5">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div><h2 class="text-primary mb-1">Mes cultures</h2><p class="text-muted mb-0">Suivez les cultures de vos parcelles et leurs interventions.</p></div>
  <a class="btn btn-primary rounded-pill" href="<?= url('culture-form') ?>"><i class="bi bi-plus-lg"></i> Ajouter une culture</a>
 </div>
 <?php if (!$cultures): ?><div class="alert alert-info">Aucune culture pour le moment. Ajoutez votre première culture.</div>
 <?php else: ?><div class="card p-3"><div class="table-responsive"><table class="table align-middle">
 <thead><tr><th>Culture</th><th>Parcelle / exploitation</th><th>Semis</th><th>Récolte prévue</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
 <?php foreach($cultures as $c): ?><tr>
 <td><strong><?= e($c['nom']) ?></strong><br><small class="text-muted"><?= e($c['type_culture']) ?></small></td>
 <td><?= e($c['parcelle_nom']) ?><br><small class="text-muted"><?= e($c['exploitation_nom']) ?></small></td>
 <td><?= e($c['date_semis']) ?></td><td><?= e($c['date_recolte_prevue'] ?: 'Non définie') ?></td>
 <td><span class="badge text-bg-<?= $c['statut']==='terminee'?'secondary':($c['statut']==='en_cours'?'success':'warning') ?>"><?= e($c['statut']) ?></span></td>
 <td class="text-nowrap">
 <a class="btn btn-sm btn-outline-success" href="<?= url('interventions',['culture'=>$c['id']]) ?>">Interventions</a>
 <a class="btn btn-sm btn-outline-secondary" href="<?= url('culture-form',['id'=>$c['id']]) ?>">Modifier</a>
 <form method="post" action="<?= url('culture-delete') ?>" class="d-inline js-confirm" data-confirm="Supprimer cette culture et ses interventions ?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button></form>
 </td></tr><?php endforeach; ?>
 </tbody></table></div></div><?php endif; ?>
</section>
<?php require_once __DIR__.'/includes/footer.php'; require_once __DIR__.'/includes/scripts.php'; ?></body></html>
