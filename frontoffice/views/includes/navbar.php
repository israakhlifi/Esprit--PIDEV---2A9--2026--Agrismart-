<?php /* includes/navbar.php : barre de navigation complète (tous modules intégrés).
         Variable attendue : $currentPage */
$currentPage = $currentPage ?? '';
$flash = flash();
?>
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow-sm sticky-top px-4 px-lg-5">
    <a href="<?= url('home') ?>" class="navbar-brand d-flex align-items-center">
        <img src="img/logo.png" alt="AgriSmart logo" height="48" class="me-2">
        <h1 class="m-0 fw-bold fs-2"><span style="color:#2C7A46">Agri</span><span style="color:#1a1a1a">Smart</span></h1>
    </a>
    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="<?= url('home') ?>" class="nav-item nav-link<?= navActive('home', $currentPage) ?>">Accueil</a>

            <?php if (isLoggedIn()): ?>
                <a href="<?= url('dashboard') ?>" class="nav-item nav-link<?= navActive('dashboard', $currentPage) ?>">Tableau de bord</a>

                <!-- Dropdown Mon exploitation -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle<?= in_array($currentPage, ['exploitations','parcelles','cultures','interventions'], true) ? ' active' : '' ?>"
                       href="#" role="button" data-bs-toggle="dropdown">
                        Mon exploitation
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item<?= navActive('exploitations', $currentPage) ?>" href="<?= url('exploitations') ?>">
                            <i class="bi bi-house-door me-2"></i>Exploitations</a></li>
                        <li><a class="dropdown-item<?= navActive('parcelles', $currentPage) ?>" href="<?= url('parcelles') ?>">
                            <i class="bi bi-grid-3x3-gap me-2"></i>Parcelles</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item<?= navActive('cultures', $currentPage) ?>" href="<?= url('cultures') ?>">
                            <i class="bi bi-flower2 me-2"></i>Mes cultures</a></li>
                        <li><a class="dropdown-item<?= navActive('interventions', $currentPage) ?>" href="<?= url('cultures') ?>">
                            <i class="bi bi-tools me-2"></i>Interventions</a></li>
                    </ul>
                </div>

                <!-- Dropdown Services -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle<?= in_array($currentPage, ['rendez-vous','conseils','meteo','chatbot'], true) ? ' active' : '' ?>"
                       href="#" role="button" data-bs-toggle="dropdown">
                        Services
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item<?= navActive('rendez-vous', $currentPage) ?>" href="<?= url('rendez-vous') ?>">
                            <i class="bi bi-calendar-check me-2"></i>Rendez-vous</a></li>
                        <li><a class="dropdown-item<?= navActive('conseils', $currentPage) ?>" href="<?= url('conseils') ?>">
                            <i class="bi bi-lightbulb me-2"></i>Conseils experts</a></li>
                        <li><a class="dropdown-item<?= navActive('meteo', $currentPage) ?>" href="<?= url('meteo') ?>">
                            <i class="bi bi-cloud-sun me-2"></i>Météo</a></li>
                        <li><a class="dropdown-item<?= navActive('chatbot', $currentPage) ?>" href="<?= url('chatbot') ?>">
                            <i class="bi bi-robot me-2"></i>Assistant IA</a></li>
                    </ul>
                </div>

                <!-- Communauté -->
                <a href="<?= url('communaute') ?>" class="nav-item nav-link<?= in_array($currentPage, ['communaute','communaute-publication','communaute-ajouter','communaute-modifier','communaute-mes'], true) ? ' active' : '' ?>">
                    <i class="bi bi-people me-1"></i>Communauté
                </a>

                <a href="<?= url('profile') ?>" class="nav-item nav-link<?= navActive('profile', $currentPage) ?>">
                    <i class="bi bi-person-circle me-1"></i>Profil
                </a>
            <?php endif; ?>
        </div>

        <?php if (isLoggedIn()): ?>
            <form method="post" action="<?= url('logout') ?>" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-primary rounded-pill px-4 ms-lg-3">
                    Déconnexion <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        <?php else: ?>
            <a href="<?= url('login') ?>" class="btn btn-outline-primary rounded-pill px-4 ms-lg-3<?= navActive('login', $currentPage) ?>">Connexion</a>
            <a href="<?= url('register') ?>" class="btn btn-primary rounded-pill px-4 ms-2">S'inscrire</a>
        <?php endif; ?>
    </div>
</nav>

<?php if ($flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mb-0" role="alert">
            <?= e($flash['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    </div>
<?php endif; ?>
