<!-- pages/dashboard.php : tableau de bord administrateur. Variables : $stats, $recent, $byRegion, $rdvStats, $rdvParMois, $topExperts -->
<section class="page-content">
    <h2 class="text-primary mb-1">Tableau de bord</h2>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item">Back Office</li>
        <li class="breadcrumb-item active" aria-current="page">Tableau de bord</li>
    </ol></nav>

    <div class="row g-3 mb-4">
        <?php
        $cards = [
            ['Utilisateurs',   $stats['total'],         'bi-people',      'text-primary'],
            ['Agriculteurs',   $stats['agriculteurs'],  'bi-person',      'text-success'],
            ['Administrateurs', $stats['admins'],       'bi-shield-lock', 'text-danger'],
            ['Comptes bloqués', $stats['bloques'],      'bi-slash-circle', 'text-secondary'],
            ['Exploitations',  $stats['exploitations'], 'bi-house-door',  'text-primary'],
            ['Parcelles',      $stats['parcelles'],     'bi-grid-3x3-gap', 'text-primary'],
            ['Surface totale', number_format($stats['surface'], 1, ',', ' ') . ' ha', 'bi-rulers', 'text-primary'],
        ];
        foreach ($cards as [$label, $value, $icon, $cls]): ?>
            <div class="col-6 col-lg-3">
                <div class="card p-3 h-100">
                    <div class="d-flex align-items-center">
                        <i class="bi <?= e($icon) ?> fs-2 me-3 <?= e($cls) ?>"></i>
                        <div><div class="fs-4 fw-bold"><?= e($value) ?></div><div class="text-muted small"><?= e($label) ?></div></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ============================================================ -->
    <!-- Section Rendez-vous                                          -->
    <!-- ============================================================ -->
    <h5 class="mb-3 mt-4 text-primary"><i class="bi bi-calendar-check me-2"></i>Statistiques Rendez-vous</h5>

    <?php if ($rdvStats['en_retard'] > 0): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-clock-history fs-5"></i>
            <span><strong><?= $rdvStats['en_retard'] ?> rendez-vous en retard</strong> — date passée, statut non mis à jour.
                <a href="<?= url('rendez-vous-bo') ?>&statut=en_attente" class="alert-link ms-2">Voir →</a>
            </span>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <?php
        $rdvCards = [
            ['Total RDV',       $rdvStats['total'],      'bi-calendar2',        'text-primary'],
            ['En attente',      $rdvStats['en_attente'], 'bi-hourglass-split',  'text-warning'],
            ['Confirmés',       $rdvStats['confirme'],   'bi-calendar-check',   'text-success'],
            ['Annulés',         $rdvStats['annule'],     'bi-x-circle',         'text-secondary'],
            ['Terminés',        $rdvStats['termine'],    'bi-check2-circle',    'text-info'],
            ['Conseils',        $rdvStats['conseils'],   'bi-lightbulb',        'text-warning'],
            ['Conseils appliqués', $rdvStats['appliques'], 'bi-patch-check',   'text-success'],
            ['En retard',       $rdvStats['en_retard'],  'bi-clock-history',    'text-danger'],
        ];
        foreach ($rdvCards as [$label, $value, $icon, $cls]): ?>
            <div class="col-6 col-xl-3">
                <div class="card p-3 h-100">
                    <div class="d-flex align-items-center">
                        <i class="bi <?= e($icon) ?> fs-2 me-3 <?= e($cls) ?>"></i>
                        <div><div class="fs-4 fw-bold"><?= e($value) ?></div><div class="text-muted small"><?= e($label) ?></div></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Taux application conseils -->
    <?php if ($rdvStats['conseils'] > 0):
        $tauxApp = (int) round($rdvStats['appliques'] / $rdvStats['conseils'] * 100); ?>
        <div class="card p-3 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-semibold">Taux d'application des conseils</span>
                <strong><?= $tauxApp ?>%</strong>
            </div>
            <div class="progress" style="height:10px;">
                <div class="progress-bar bg-success" style="width:<?= $tauxApp ?>%" role="progressbar" aria-valuenow="<?= $tauxApp ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <!-- Répartition par statut (barres) -->
        <?php if ($rdvStats['total'] > 0): ?>
        <div class="col-lg-6">
            <div class="card p-3 h-100">
                <h6 class="mb-3">Répartition par statut</h6>
                <?php
                $statuts = [
                    'en_attente' => ['label' => 'En attente', 'color' => 'bg-warning',   'val' => $rdvStats['en_attente']],
                    'confirme'   => ['label' => 'Confirmés',  'color' => 'bg-success',   'val' => $rdvStats['confirme']],
                    'annule'     => ['label' => 'Annulés',    'color' => 'bg-secondary', 'val' => $rdvStats['annule']],
                    'termine'    => ['label' => 'Terminés',   'color' => 'bg-primary',   'val' => $rdvStats['termine']],
                ];
                foreach ($statuts as $s): ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= $s['label'] ?></span>
                            <strong><?= $s['val'] ?> (<?= $rdvStats['total'] > 0 ? round($s['val'] / $rdvStats['total'] * 100) : 0 ?>%)</strong>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar <?= $s['color'] ?>" style="width:<?= $rdvStats['total'] > 0 ? round($s['val'] / $rdvStats['total'] * 100) : 0 ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Top experts -->
        <?php if (!empty($topExperts)): ?>
        <div class="col-lg-6">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Top experts sollicités</h6>
                    <a href="<?= url('rendez-vous-bo') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Voir tout</a>
                </div>
                <?php $maxExp = max(array_column($topExperts, 'n')); ?>
                <?php foreach ($topExperts as $exp): ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= e($exp['expert_nom']) ?></span>
                            <strong><?= (int) $exp['n'] ?> RDV</strong>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-info" style="width:<?= round($exp['n'] / $maxExp * 100) ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- RDV par mois -->
    <?php if (!empty($rdvParMois)): ?>
    <div class="card p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">Évolution mensuelle des rendez-vous (12 derniers mois)</h6>
        </div>
        <?php $maxMois = max($rdvParMois); ?>
        <div class="d-flex align-items-end gap-2" style="height:80px;">
            <?php foreach ($rdvParMois as $mois => $n): ?>
                <div class="d-flex flex-column align-items-center flex-fill" title="<?= e($mois) ?> : <?= (int)$n ?> RDV">
                    <div class="bg-primary rounded-top w-100" style="height:<?= max(4, (int)round($n / $maxMois * 70)) ?>px;"></div>
                    <div class="text-muted" style="font-size:9px;writing-mode:vertical-lr;transform:rotate(180deg);"><?= e(substr($mois, 5)) ?>/<?= e(substr($mois, 2, 2)) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- ============================================================ -->
    <!-- Section Utilisateurs                                         -->
    <!-- ============================================================ -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Dernières inscriptions</h5>
                    <a href="<?= url('utilisateurs') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Tout voir</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Inscrit le</th></tr></thead>
                        <tbody>
                        <?php foreach ($recent as $u): ?>
                            <tr>
                                <td class="fw-semibold"><a href="<?= url('utilisateur-show', ['id' => $u->getId()]) ?>" class="text-decoration-none"><?= e($u->getNom()) ?></a></td>
                                <td><?= e($u->getEmail()) ?></td>
                                <td><span class="badge <?= $u->getRole() === 'administrateur' ? 'text-bg-danger' : 'text-bg-success' ?>"><?= e($u->getRole()) ?></span></td>
                                <td><?= e($u->getCreatedAt()) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card p-3 h-100">
                <h5 class="mb-3">Agriculteurs par région</h5>
                <?php if (!$byRegion): ?>
                    <p class="text-muted mb-0">Aucune donnée.</p>
                <?php else: $max = max($byRegion); ?>
                    <?php foreach ($byRegion as $region => $n): ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small"><span><?= e($region) ?></span><strong><?= (int) $n ?></strong></div>
                            <div class="progress" style="height:8px;"><div class="progress-bar bg-success" style="width: <?= (int) round($n / $max * 100) ?>%"></div></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
