<?php $pageTitle = 'Météo'; $currentPage = 'meteo'; ?>
<!DOCTYPE html><html lang="fr"><head><?php require_once __DIR__ . '/includes/head.php'; ?></head><body>
<?php require_once __DIR__ . '/includes/spinner.php'; require_once __DIR__ . '/includes/navbar.php'; ?>
<section class="container py-5">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div><h2 class="text-primary mb-1">Météo de mes exploitations</h2><p class="text-muted mb-0">Prévisions à 7 jours, alertes et conseils d'irrigation pour la localisation de votre exploitation.</p></div>
  <?php if (count($exploitations) > 1): ?>
  <form method="get" action="index.php" class="d-flex gap-2">
   <input type="hidden" name="page" value="meteo">
   <select name="exploitation" class="form-select" aria-label="Exploitation">
    <?php foreach ($exploitations as $ex): ?><option value="<?= (int) $ex->getId() ?>"<?= $selected && $selected->getId() === $ex->getId() ? ' selected' : '' ?>><?= e($ex->getNom()) ?></option><?php endforeach; ?>
   </select>
   <button class="btn btn-primary rounded-pill" type="submit">Afficher</button>
  </form>
  <?php endif; ?>
 </div>

 <?php if (!$exploitations): ?>
  <div class="alert alert-info">Ajoutez d'abord une exploitation avec sa localisation pour consulter la météo. <a href="<?= url('exploitation-form') ?>">Ajouter une exploitation</a></div>
 <?php elseif ($error): ?>
  <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> <?= e($error) ?></div>
 <?php elseif ($meteo): $cur = $meteo['current']; [$curLabel, $curIcon] = MeteoService::condition($cur['code']); ?>
  <div class="card p-4 mb-4">
   <div class="row align-items-center g-3">
    <div class="col-md-5">
     <h5 class="text-primary mb-1"><?= e($selected->getNom()) ?></h5>
     <p class="text-muted mb-0"><i class="bi bi-geo-alt"></i> <?= e($place['nom']) ?><?= $place['admin'] ? ', ' . e($place['admin']) : '' ?></p>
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
   </div>
  </div>

  <?php foreach ($alerts as [$type, $icon, $msg]): ?>
   <div class="alert alert-<?= e($type) ?> py-2"><i class="bi <?= e($icon) ?>"></i> <?= e($msg) ?></div>
  <?php endforeach; ?>

  <h4 class="mt-4 mb-3">Prévisions sur 7 jours</h4>
  <div class="row row-cols-2 row-cols-md-4 row-cols-lg-7 g-3 mb-4">
   <?php foreach ($meteo['days'] as $d): [$lab, $ico] = MeteoService::condition($d['code']); ?>
    <div class="col"><div class="card p-3 h-100 text-center">
     <div class="fw-bold"><?= e(MeteoService::dayLabel($d['date'])) ?></div>
     <i class="bi <?= e($ico) ?> fs-2 text-primary" title="<?= e($lab) ?>"></i>
     <div class="small text-muted"><?= e($lab) ?></div>
     <div><strong><?= e(MeteoService::num($d['tmax'])) ?>°</strong> / <span class="text-muted"><?= e(MeteoService::num($d['tmin'])) ?>°</span></div>
     <div class="small"><i class="bi bi-droplet"></i> <?= e(MeteoService::num($d['pluie'])) ?> mm (<?= (int) $d['proba'] ?> %)</div>
     <div class="small"><i class="bi bi-wind"></i> <?= e(MeteoService::num($d['vent'])) ?> km/h</div>
    </div></div>
   <?php endforeach; ?>
  </div>

  <h4 class="mb-3">Conseils agricoles</h4>
  <?php foreach ($advice as [$type, $icon, $msg]): ?>
   <div class="alert alert-<?= e($type) ?> py-2"><i class="bi <?= e($icon) ?>"></i> <?= e($msg) ?></div>
  <?php endforeach; ?>
  <p class="small text-muted mt-3">Données : <a href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer">Open-Meteo</a>, actualisées toutes les 30 minutes.</p>
 <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; require_once __DIR__ . '/includes/scripts.php'; ?></body></html>
