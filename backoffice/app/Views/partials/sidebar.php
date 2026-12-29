<?php
$currentPage = $currentPage ?? '';
$menu = [
    // --- Général ---
    ['key' => 'dashboard',    'label' => 'Tableau de bord',  'icon' => 'bi-speedometer2',   'route' => 'dashboard'],
    ['key' => 'utilisateurs', 'label' => 'Utilisateurs',     'icon' => 'bi-people',          'route' => 'utilisateurs'],

    // --- Israa : RDV & Conseils ---
    ['sep' => 'Rendez-vous & Conseils'],
    ['key' => 'rendez-vous',  'label' => 'Rendez-vous',      'icon' => 'bi-calendar-check',  'route' => 'rendez-vous-bo'],
    ['key' => 'conseils',     'label' => 'Conseils',         'icon' => 'bi-lightbulb',       'route' => 'conseils-bo'],

    // --- Beya : Suivi agricole & Météo ---
    ['sep' => 'Suivi agricole & Météo'],
    ['key' => 'cultures-bo',      'label' => 'Cultures',         'icon' => 'bi-flower2',        'route' => 'cultures-bo'],
    ['key' => 'interventions-bo', 'label' => 'Interventions',    'icon' => 'bi-tools',          'route' => 'interventions-bo'],
    ['key' => 'meteo-bo',         'label' => 'Météo',            'icon' => 'bi-cloud-sun',      'route' => 'meteo-bo'],

    // --- Communauté ---
    ['sep' => 'Communauté'],
    ['key' => 'communaute-publications',  'label' => 'Publications',   'icon' => 'bi-newspaper',      'route' => 'communaute-publications-bo'],
    ['key' => 'communaute-signalements',  'label' => 'Signalements',   'icon' => 'bi-flag',           'route' => 'communaute-signalements-bo'],
    ['key' => 'communaute-categories',    'label' => 'Catégories',     'icon' => 'bi-tags',           'route' => 'communaute-categories-bo'],
    ['key' => 'communaute-stats',         'label' => 'Statistiques',   'icon' => 'bi-bar-chart-line', 'route' => 'communaute-statistiques-bo'],

    // --- Admin ---
    ['sep' => 'Mon compte'],
    ['key' => 'profil',       'label' => 'Mon profil',       'icon' => 'bi-person-circle',   'route' => 'profil'],
];
?>
    <!-- ======== sidebar-nav start =========== -->
    <aside class="sidebar-nav-wrapper">
        <div class="navbar-logo">
            <a href="<?= url('dashboard') ?>" class="text-white text-decoration-none d-flex align-items-center gap-2">
                <img src="app/Views/assets/img/logo.png" alt="AgriSmart logo" height="40" style="object-fit:contain;mix-blend-mode:screen;">
                <span style="font-size:1.3rem;font-weight:700;line-height:1;">
                    <span style="color:#6abf7a">Agri</span><span style="color:#e8e8e8">Smart</span>
                    <small style="display:block;font-size:.6rem;color:rgba(255,255,255,.5);font-weight:400;">Back Office</small>
                </span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <ul class="list-unstyled">
                <?php foreach ($menu as $item): ?>
                    <?php if (isset($item['sep'])): ?>
                        <li class="nav-item-sep">
                            <span><?= e($item['sep']) ?></span>
                        </li>
                    <?php else: ?>
                        <li class="nav-item<?= isActive($item['key'], $currentPage) ?>">
                            <a href="<?= url($item['route']) ?>">
                                <i class="bi <?= e($item['icon']) ?>"></i>
                                <span><?= e($item['label']) ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <li class="nav-item mt-2">
                    <form method="post" action="<?= url('logout') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-link-nav">
                            <i class="bi bi-box-arrow-left"></i><span>Déconnexion</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </aside>
    <!-- ======== sidebar-nav end =========== -->
