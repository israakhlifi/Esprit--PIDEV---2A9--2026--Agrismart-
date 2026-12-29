<section class="page-content">
<div class="container-fluid">

<h2 class="text-primary mb-4">Statistiques de la communauté</h2>

<?php $t = $stats['totaux']; ?>
<div class="row g-3 mb-5">
    <?php
    $cards = [
        ['Pratiques adoptées',    $stats['adoptions'],     'bi-seedling',     'text-success'],
        ['Publications en ligne', $t['publiees'],          'bi-check-circle', 'text-primary'],
        ['Pratiques vérifiées',   $t['verifiees'],         'bi-patch-check',  'text-info'],
        ['En attente',            $t['en_attente'],        'bi-hourglass',    'text-warning'],
        ['Refusées',              $t['refusees'],          'bi-x-circle',     'text-danger'],
        ['Commentaires',          $stats['commentaires'],  'bi-chat-dots',    'text-secondary'],
    ];
    foreach ($cards as [$label, $value, $icon, $cls]): ?>
        <div class="col-6 col-lg-2">
            <div class="card p-3 h-100 text-center">
                <i class="bi <?= e($icon) ?> fs-1 mb-2 <?= e($cls) ?>"></i>
                <div class="fs-3 fw-bold"><?= (int)$value ?></div>
                <div class="text-muted small"><?= e($label) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Publications par catégorie -->
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="mb-3">Publications par catégorie</h5>
            <?php $max = max(1, ...array_map(fn($c) => (int)$c['nb'], $stats['par_categorie'] ?: [['nb' => 0]])); ?>
            <?php foreach ($stats['par_categorie'] as $c): ?>
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span><?= e($c['nom']) ?></span><strong><?= (int)$c['nb'] ?></strong>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar bg-success" style="width:<?= round((int)$c['nb'] / $max * 100) ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Top pratiques adoptées -->
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="mb-3">Top 5 pratiques adoptées</h5>
            <?php if (!$stats['top_adoptees']): ?>
                <p class="text-muted">Aucune publication pour le moment.</p>
            <?php else: ?>
                <ol class="ps-3">
                    <?php foreach ($stats['top_adoptees'] as $pub): ?>
                        <li class="mb-2">
                            <span><?= e($pub['titre']) ?></span>
                            <span class="badge bg-success ms-1">🌱 <?= (int)$pub['nb_adoptee'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>
    </div>
</div>

</div></section>
