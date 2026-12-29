<!-- pages/dashboard.php -->
<section class="page-content">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-0" style="color:var(--as-leaf)">Tableau de bord</h2>
            <p class="text-muted mb-0 small">Vue d'ensemble de la plateforme AgriSmart</p>
        </div>
        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
            <i class="bi bi-circle-fill me-1" style="font-size:.5rem;vertical-align:middle;"></i>En ligne
        </span>
    </div>

    <!-- ══════════════════════════════════════════════
         SECTION 1 — Utilisateurs & Exploitations
    ══════════════════════════════════════════════ -->
    <div class="dash-section-label">
        <i class="bi bi-people"></i> Utilisateurs &amp; Exploitations
    </div>
    <div class="row g-3 mb-4">
        <?php
        $cards = [
            ['Utilisateurs',    $stats['total'],         'bi-people',       '#2C7A46', '#e8f5ee'],
            ['Agriculteurs',    $stats['agriculteurs'],  'bi-person-arms-up','#1a7abf', '#e3f1fb'],
            ['Administrateurs', $stats['admins'],        'bi-shield-lock',  '#dc3545', '#fdecea'],
            ['Comptes bloqués', $stats['bloques'],       'bi-slash-circle', '#6c757d', '#f0f0f0'],
            ['Exploitations',   $stats['exploitations'], 'bi-house-door',   '#e38a2f', '#fdf3e3'],
            ['Parcelles',       $stats['parcelles'],     'bi-grid-3x3-gap', '#5c35b5', '#ece6fb'],
            ['Surface totale',  number_format($stats['surface'],1,',',' ').' ha', 'bi-rulers', '#2C7A46', '#e8f5ee'],
        ];
        foreach ($cards as [$label, $value, $icon, $color, $bg]): ?>
            <div class="col-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="stat-card-icon" style="background:<?= $bg ?>;color:<?= $color ?>">
                        <i class="bi <?= e($icon) ?>"></i>
                    </div>
                    <div class="stat-card-body">
                        <div class="stat-card-value"><?= e($value) ?></div>
                        <div class="stat-card-label"><?= e($label) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ══════════════════════════════════════════════
         SECTION 2 — Rendez-vous & Conseils
    ══════════════════════════════════════════════ -->
    <div class="dash-section-label">
        <i class="bi bi-calendar-check"></i> Rendez-vous &amp; Conseils
    </div>

    <?php if ($rdvStats['en_retard'] > 0): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 rounded-3">
            <i class="bi bi-clock-history fs-5"></i>
            <span><strong><?= $rdvStats['en_retard'] ?> rendez-vous en retard</strong> — date passée, statut non mis à jour.
                <a href="<?= url('rendez-vous-bo') ?>&statut=en_attente" class="alert-link ms-2">Voir →</a>
            </span>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <?php
        $rdvCards = [
            ['Total RDV',          $rdvStats['total'],      'bi-calendar2',       '#2C7A46', '#e8f5ee'],
            ['En attente',         $rdvStats['en_attente'], 'bi-hourglass-split', '#e38a2f', '#fdf3e3'],
            ['Confirmés',          $rdvStats['confirme'],   'bi-calendar-check',  '#198754', '#e8f5ee'],
            ['Annulés',            $rdvStats['annule'],     'bi-x-circle',        '#6c757d', '#f0f0f0'],
            ['Terminés',           $rdvStats['termine'],    'bi-check2-circle',   '#0d6efd', '#e3edfd'],
            ['Conseils',           $rdvStats['conseils'],   'bi-lightbulb',       '#e38a2f', '#fdf3e3'],
            ['Conseils appliqués', $rdvStats['appliques'],  'bi-patch-check',     '#198754', '#e8f5ee'],
            ['En retard',          $rdvStats['en_retard'],  'bi-clock-history',   '#dc3545', '#fdecea'],
        ];
        foreach ($rdvCards as [$label, $value, $icon, $color, $bg]): ?>
            <div class="col-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="stat-card-icon" style="background:<?= $bg ?>;color:<?= $color ?>">
                        <i class="bi <?= e($icon) ?>"></i>
                    </div>
                    <div class="stat-card-body">
                        <div class="stat-card-value"><?= e($value) ?></div>
                        <div class="stat-card-label"><?= e($label) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($rdvStats['conseils'] > 0):
        $tauxApp = (int) round($rdvStats['appliques'] / $rdvStats['conseils'] * 100); ?>
        <div class="card p-3 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-semibold">Taux d'application des conseils</span>
                <strong class="text-success"><?= $tauxApp ?>%</strong>
            </div>
            <div class="progress" style="height:8px;border-radius:99px;">
                <div class="progress-bar bg-success" style="width:<?= $tauxApp ?>%;border-radius:99px;" role="progressbar"></div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <?php if ($rdvStats['total'] > 0): ?>
        <div class="col-lg-6">
            <div class="card p-4 h-100">
                <h6 class="fw-semibold mb-3">Répartition par statut</h6>
                <?php
                $statuts = [
                    ['En attente', 'bg-warning',   $rdvStats['en_attente']],
                    ['Confirmés',  'bg-success',   $rdvStats['confirme']],
                    ['Annulés',    'bg-secondary', $rdvStats['annule']],
                    ['Terminés',   'bg-primary',   $rdvStats['termine']],
                ];
                foreach ($statuts as [$label, $bar, $val]): $pct = $rdvStats['total'] > 0 ? round($val / $rdvStats['total'] * 100) : 0; ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= $label ?></span>
                            <strong><?= $val ?> (<?= $pct ?>%)</strong>
                        </div>
                        <div class="progress" style="height:7px;border-radius:99px;">
                            <div class="progress-bar <?= $bar ?>" style="width:<?= $pct ?>%;border-radius:99px;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($topExperts)): ?>
        <div class="col-lg-6">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0">Top experts sollicités</h6>
                    <a href="<?= url('rendez-vous-bo') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Voir tout</a>
                </div>
                <?php $maxExp = max(array_column($topExperts, 'n')); ?>
                <?php foreach ($topExperts as $exp): ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= e($exp['expert_nom']) ?></span>
                            <strong><?= (int)$exp['n'] ?> RDV</strong>
                        </div>
                        <div class="progress" style="height:7px;border-radius:99px;">
                            <div class="progress-bar bg-info" style="width:<?= round($exp['n']/$maxExp*100) ?>%;border-radius:99px;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($rdvParMois)): ?>
    <div class="card p-4 mb-4">
        <h6 class="fw-semibold mb-3">Évolution mensuelle des rendez-vous (12 derniers mois)</h6>
        <?php $maxMois = max($rdvParMois); ?>
        <div class="d-flex align-items-end gap-1" style="height:90px;">
            <?php foreach ($rdvParMois as $mois => $n): ?>
                <div class="d-flex flex-column align-items-center flex-fill" title="<?= e($mois) ?> : <?= (int)$n ?> RDV">
                    <div class="rounded-top w-100" style="background:var(--as-leaf);opacity:.8;height:<?= max(4,(int)round($n/$maxMois*70)) ?>px;transition:height .3s;"></div>
                    <div class="text-muted" style="font-size:9px;writing-mode:vertical-lr;transform:rotate(180deg);margin-top:2px;"><?= e(substr($mois,5)) ?>/<?= e(substr($mois,2,2)) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════
         SECTION 3 — Communauté
    ══════════════════════════════════════════════ -->
    <div class="dash-section-label">
        <i class="bi bi-people-fill"></i> Communauté
    </div>
    <div class="row g-3 mb-4">
        <?php
        $commCards = [
            ['Publications',     $communauteStats['publications_total'],    'bi-newspaper',    '#2C7A46', '#e8f5ee'],
            ['Publiées',         $communauteStats['publications_publiees'], 'bi-check-circle', '#198754', '#e8f5ee'],
            ['En attente',       $communauteStats['publications_attente'],  'bi-hourglass',    '#e38a2f', '#fdf3e3'],
            ['Refusées',         $communauteStats['publications_refusees'], 'bi-x-circle',     '#dc3545', '#fdecea'],
            ['Vérifiées',        $communauteStats['verifiees'],             'bi-patch-check',  '#0d6efd', '#e3edfd'],
            ['Commentaires',     $communauteStats['commentaires'],          'bi-chat-dots',    '#5c35b5', '#ece6fb'],
            ['Signalements',     $communauteStats['signalements_attente'],  'bi-flag',         '#dc3545', '#fdecea'],
            ['Catégories',       $communauteStats['categories'],            'bi-tags',         '#6c757d', '#f0f0f0'],
        ];
        foreach ($commCards as [$label, $value, $icon, $color, $bg]): ?>
            <div class="col-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="stat-card-icon" style="background:<?= $bg ?>;color:<?= $color ?>">
                        <i class="bi <?= e($icon) ?>"></i>
                    </div>
                    <div class="stat-card-body">
                        <div class="stat-card-value"><?= (int)$value ?></div>
                        <div class="stat-card-label"><?= e($label) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($communauteStats['publications_total'] > 0):
        $pctPub = round($communauteStats['publications_publiees'] / $communauteStats['publications_total'] * 100);
        $pctRef = round($communauteStats['publications_refusees'] / $communauteStats['publications_total'] * 100);
        $pctAtt = 100 - $pctPub - $pctRef;
    ?>
    <div class="card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-semibold mb-0">Répartition des publications</h6>
            <a href="<?= url('communaute-publications-bo') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Modérer</a>
        </div>
        <div class="d-flex rounded-3 overflow-hidden mb-2" style="height:14px;">
            <div class="bg-success" style="width:<?= $pctPub ?>%;transition:width .4s;" title="Publiées <?= $pctPub ?>%"></div>
            <div class="bg-warning" style="width:<?= $pctAtt ?>%;transition:width .4s;" title="En attente <?= $pctAtt ?>%"></div>
            <div class="bg-danger"  style="width:<?= $pctRef ?>%;transition:width .4s;" title="Refusées <?= $pctRef ?>%"></div>
        </div>
        <div class="d-flex gap-3 small text-muted">
            <span><span class="badge bg-success me-1">&nbsp;</span>Publiées <?= $pctPub ?>%</span>
            <span><span class="badge bg-warning me-1">&nbsp;</span>En attente <?= $pctAtt ?>%</span>
            <span><span class="badge bg-danger me-1">&nbsp;</span>Refusées <?= $pctRef ?>%</span>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════
         SECTION 4 — Suivi agricole
    ══════════════════════════════════════════════ -->
    <div class="dash-section-label">
        <i class="bi bi-flower2"></i> Suivi agricole
    </div>
    <div class="row g-3 mb-4">
        <?php
        $suiviCards = [
            ['Cultures totales',   $suiviStats['cultures'],      'bi-flower2',  '#2C7A46', '#e8f5ee'],
            ['En cours',           $suiviStats['en_cours'],      'bi-activity', '#198754', '#e8f5ee'],
            ['Interventions',      $suiviStats['interventions'], 'bi-tools',    '#e38a2f', '#fdf3e3'],
        ];
        foreach ($suiviCards as [$label, $value, $icon, $color, $bg]): ?>
            <div class="col-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="stat-card-icon" style="background:<?= $bg ?>;color:<?= $color ?>">
                        <i class="bi <?= e($icon) ?>"></i>
                    </div>
                    <div class="stat-card-body">
                        <div class="stat-card-value"><?= (int)$value ?></div>
                        <div class="stat-card-label"><?= e($label) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ══════════════════════════════════════════════
         SECTION 5 — Dernières inscriptions
    ══════════════════════════════════════════════ -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0">Dernières inscriptions</h6>
                    <a href="<?= url('utilisateurs') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Tout voir</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Inscrit le</th></tr></thead>
                        <tbody>
                        <?php foreach ($recent as $u): ?>
                            <tr>
                                <td class="fw-semibold">
                                    <a href="<?= url('utilisateur-show', ['id' => $u->getId()]) ?>" class="text-decoration-none text-dark">
                                        <?= e($u->getNom()) ?>
                                    </a>
                                </td>
                                <td class="text-muted small"><?= e($u->getEmail()) ?></td>
                                <td><span class="badge rounded-pill <?= $u->getRole() === 'administrateur' ? 'text-bg-danger' : 'text-bg-success' ?>"><?= e($u->getRole()) ?></span></td>
                                <td class="text-muted small"><?= e($u->getCreatedAt()) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card p-4 h-100">
                <h6 class="fw-semibold mb-3">Agriculteurs par région</h6>
                <?php if (!$byRegion): ?>
                    <p class="text-muted mb-0">Aucune donnée.</p>
                <?php else: $max = max($byRegion); ?>
                    <?php foreach ($byRegion as $region => $n): ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span><?= e($region) ?></span><strong><?= (int)$n ?></strong>
                            </div>
                            <div class="progress" style="height:7px;border-radius:99px;">
                                <div class="progress-bar bg-success" style="width:<?= round($n/$max*100) ?>%;border-radius:99px;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

</section>
