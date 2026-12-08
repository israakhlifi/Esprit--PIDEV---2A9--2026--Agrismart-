<section class="page-content">
<div class="container-fluid">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div><h2>Météo des exploitations</h2><p class="text-muted mb-0">Prévisions à 7 jours, alertes et conseils pour chaque exploitation enregistrée.</p></div>
  <?php if ($exploitations): ?>
  <form method="get" action="index.php" class="d-flex gap-2">
   <input type="hidden" name="page" value="meteo">
   <select name="exploitation" class="form-select" aria-label="Exploitation">
    <?php foreach ($exploitations as $ex): ?><option value="<?= (int) $ex['id'] ?>"<?= $selected && (int) $selected['id'] === (int) $ex['id'] ? ' selected' : '' ?>><?= e($ex['nom']) ?> — <?= e($ex['agriculteur_nom']) ?> (<?= e($ex['localisation']) ?>)</option><?php endforeach; ?>
   </select>
   <button class="btn btn-primary" type="submit">Afficher</button>
  </form>
  <?php endif; ?>
 </div>

 <?php if (!$exploitations): ?>
  <div class="alert alert-info">Aucune exploitation enregistrée.</div>
 <?php elseif ($error): ?>
  <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> <?= e($error) ?></div>
 <?php elseif ($meteo): $cur = $meteo['current']; [$curLabel, $curIcon] = MeteoService::condition($cur['code']); ?>
  <div class="card mb-4"><div class="card-body"><div class="row align-items-center g-3">
   <div class="col-md-5">
    <h5 class="mb-1"><?= e($selected['nom']) ?></h5>
    <p class="mb-1 text-muted">Agriculteur : <?= e($selected['agriculteur_nom']) ?></p>
    <p class="mb-0 text-muted"><i class="bi bi-geo-alt"></i> <?= e($place['nom']) ?><?= $place['admin'] ? ', ' . e($place['admin']) : '' ?></p>
   </div>
   <div class="col-md-3 text-md-center">
    <i class="bi <?= e($curIcon) ?> fs-1 text-warning"></i>
    <div class="fs-1 fw-bold"><?= e(MeteoService::num($cur['temp'])) ?> °C</div>
    <div class="text-muted"><?= e($curLabel) ?> · ressenti <?= e(MeteoService::num($cur['ressenti'])) ?> °C</div>
   </div>
   <div class="col-md-4">
    <div><i class="bi bi-moisture"></i> Humidité : <strong><?= (int) $cur['humidite'] ?> %</strong></div>
    <div><i class="bi bi-wind"></i> Vent : <strong><?= e(MeteoService::num($cur['vent'])) ?> km/h</strong></div>
    <div><i class="bi bi-cloud-rain"></i> Pluie en cours : <strong><?= e(MeteoService::num($cur['pluie'])) ?> mm</strong></div>
   </div>
  </div></div></div>

  <?php foreach ($alerts as [$type, $icon, $msg]): ?>
   <div class="alert alert-<?= e($type) ?> py-2"><i class="bi <?= e($icon) ?>"></i> <?= e($msg) ?></div>
  <?php endforeach; ?>

  <div class="card mb-4"><div class="card-body table-responsive">
   <h5 class="mb-3">Prévisions sur 7 jours</h5>
   <table class="table align-middle mb-0"><thead><tr><th>Jour</th><th>Ciel</th><th>Min / Max</th><th>Pluie</th><th>Vent</th></tr></thead><tbody>
   <?php foreach ($meteo['days'] as $d): [$lab, $ico] = MeteoService::condition($d['code']); ?>
    <tr><td><?= e(MeteoService::dayLabel($d['date'])) ?></td>
     <td><i class="bi <?= e($ico) ?>"></i> <?= e($lab) ?></td>
     <td><?= e(MeteoService::num($d['tmin'])) ?>° / <strong><?= e(MeteoService::num($d['tmax'])) ?>°</strong></td>
     <td><?= e(MeteoService::num($d['pluie'])) ?> mm (<?= (int) $d['proba'] ?> %)</td>
     <td><?= e(MeteoService::num($d['vent'])) ?> km/h</td></tr>
   <?php endforeach; ?>
   </tbody></table>
  </div></div>

  <h5 class="mb-3">Conseils agricoles</h5>
  <?php foreach ($advice as [$type, $icon, $msg]): ?>
   <div class="alert alert-<?= e($type) ?> py-2"><i class="bi <?= e($icon) ?>"></i> <?= e($msg) ?></div>
  <?php endforeach; ?>
  <p class="small text-muted">Données : <a href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer">Open-Meteo</a>, actualisées toutes les 30 minutes.</p>
 <?php endif; ?>
</div></section>
