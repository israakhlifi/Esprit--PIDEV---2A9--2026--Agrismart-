<?php
/**
 * partials/sidebar.php : menu latéral (workshop BO étape 4).
 * Logique dynamique : $currentPage est comparé à la clé de chaque lien via isActive().
 * route = null  => module pas encore branché (désactivé, "bientôt").
 */
$currentPage = $currentPage ?? '';
$menu = [
    ['key' => 'dashboard',     'label' => 'Tableau de bord',  'icon' => 'bi-speedometer2', 'route' => 'dashboard',     'owner' => 'Membre 2'],
    ['key' => 'utilisateurs',  'label' => 'Utilisateurs',     'icon' => 'bi-people',          'route' => 'utilisateurs',   'owner' => 'Membre 1'],
    ['key' => 'rendez-vous',   'label' => 'Rendez-vous',       'icon' => 'bi-calendar-check',  'route' => 'rendez-vous-bo', 'owner' => 'Membre 2'],
    ['key' => 'conseils',      'label' => 'Conseils',          'icon' => 'bi-lightbulb',       'route' => 'conseils-bo',    'owner' => 'Membre 2'],
    ['key' => 'cultures',      'label' => 'Suivi agricole',    'icon' => 'bi-flower2',         'route' => null,             'owner' => 'Membre 3'],
];
?>
    <!-- ======== sidebar-nav start =========== -->
    <aside class="sidebar-nav-wrapper">
        <div class="navbar-logo">
            <a href="<?= url('dashboard') ?>" class="text-white text-decoration-none d-flex align-items-center gap-2">
                <img src="app/Views/assets/img/logo.png" alt="AgriSmart logo" height="48" style="object-fit:contain; mix-blend-mode:screen;">
                <span style="font-size:1.5rem;font-weight:700;line-height:1;align-self:center;"><span style="color:#6abf7a">Agri</span><span style="color:#e8e8e8">Smart</span></span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <ul class="list-unstyled">
                <?php foreach ($menu as $item): ?>
                    <li class="nav-item<?= isActive($item['key'], $currentPage) ?>">
                        <?php if ($item['route']): ?>
                            <a href="<?= url($item['route']) ?>"><i class="bi <?= e($item['icon']) ?>"></i><span><?= e($item['label']) ?></span></a>
                        <?php else: ?>
                            <a href="#" class="disabled" title="Module <?= e($item['owner']) ?> : bientôt disponible"><i class="bi <?= e($item['icon']) ?>"></i><span><?= e($item['label']) ?></span></a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </aside>
    <!-- ======== sidebar-nav end =========== -->
