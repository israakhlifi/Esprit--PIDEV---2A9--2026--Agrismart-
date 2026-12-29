<?php
$currentPage = $currentPage ?? '';
$menu = [
    ['key' => 'dashboard',    'label' => 'Tableau de bord',  'icon' => 'bi-speedometer2',   'route' => 'dashboard'],
    ['key' => 'utilisateurs', 'label' => 'Utilisateurs',     'icon' => 'bi-people',          'route' => 'utilisateurs'],

    ['sep' => 'Rendez-vous & Conseils'],
    ['key' => 'rendez-vous',  'label' => 'Rendez-vous',      'icon' => 'bi-calendar-check',  'route' => 'rendez-vous-bo'],
    ['key' => 'conseils',     'label' => 'Conseils',         'icon' => 'bi-lightbulb',       'route' => 'conseils-bo'],

    ['sep' => 'Suivi agricole'],
    ['key' => 'cultures-bo',      'label' => 'Cultures',      'icon' => 'bi-flower2',   'route' => 'cultures-bo'],
    ['key' => 'interventions-bo', 'label' => 'Interventions', 'icon' => 'bi-tools',     'route' => 'interventions-bo'],
    ['key' => 'meteo-bo',         'label' => 'Météo',         'icon' => 'bi-cloud-sun', 'route' => 'meteo-bo'],

    ['sep' => 'Communauté'],
    ['key' => 'communaute-publications',  'label' => 'Publications', 'icon' => 'bi-newspaper',      'route' => 'communaute-publications-bo'],
    ['key' => 'communaute-signalements',  'label' => 'Signalements', 'icon' => 'bi-flag',           'route' => 'communaute-signalements-bo'],
    ['key' => 'communaute-categories',    'label' => 'Catégories',   'icon' => 'bi-tags',           'route' => 'communaute-categories-bo'],
    ['key' => 'communaute-stats',         'label' => 'Statistiques', 'icon' => 'bi-bar-chart-line', 'route' => 'communaute-statistiques-bo'],

    ['sep' => 'Mon compte'],
    ['key' => 'profil', 'label' => 'Mon profil', 'icon' => 'bi-person-circle', 'route' => 'profil'],
];
?>
<aside class="sidebar-nav-wrapper">

    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="<?= url('dashboard') ?>" class="sidebar-logo-link">
            <div class="sidebar-logo-icon">
                <img src="app/Views/assets/img/logo.png" alt="AgriSmart" height="32" style="object-fit:contain;mix-blend-mode:screen;">
            </div>
            <span class="sidebar-logo-text">
                <span style="color:#6abf7a">Agri</span><span style="color:#fff">Smart</span>
            </span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <ul>
            <?php foreach ($menu as $item): ?>
                <?php if (isset($item['sep'])): ?>
                    <li class="sidebar-sep"><span><?= e($item['sep']) ?></span></li>
                <?php else: ?>
                    <li class="sidebar-item<?= $item['key'] === $currentPage ? ' active' : '' ?>">
                        <a href="<?= url($item['route']) ?>">
                            <span class="sidebar-item-icon"><i class="bi <?= e($item['icon']) ?>"></i></span>
                            <span class="sidebar-item-label"><?= e($item['label']) ?></span>
                            <?php if ($item['key'] === $currentPage): ?>
                                <span class="sidebar-item-dot"></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>

            <li class="sidebar-sep" style="margin-top:auto;"></li>
            <li class="sidebar-item sidebar-logout">
                <form method="post" action="<?= url('logout') ?>">
                    <?= csrf_field() ?>
                    <button type="submit">
                        <span class="sidebar-item-icon"><i class="bi bi-box-arrow-left"></i></span>
                        <span class="sidebar-item-label">Déconnexion</span>
                    </button>
                </form>
            </li>
        </ul>
    </nav>

</aside>
