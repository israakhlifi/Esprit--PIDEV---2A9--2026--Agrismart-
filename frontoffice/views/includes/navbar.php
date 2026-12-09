<?php /* includes/navbar.php : barre de navigation.
         Variable attendue : $currentPage (clé de la page courante) -> ajoute .active au bon lien (workshop étape 5). */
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
                <a href="<?= url('exploitations') ?>" class="nav-item nav-link<?= navActive('exploitations', $currentPage) ?>">Mes exploitations</a>
                <a href="<?= url('rendez-vous') ?>" class="nav-item nav-link<?= navActive('rendez-vous', $currentPage) ?>">Rendez-vous</a>
                <a href="<?= url('profile') ?>" class="nav-item nav-link<?= navActive('profile', $currentPage) ?>">Mon profil</a>
                <!-- Membre 2 : Consultations / Membre 3 : Cultures, Météo, Chatbot -->
            <?php endif; ?>
        </div>
        <?php if (isLoggedIn()): ?>
            <form method="post" action="<?= url('logout') ?>" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-primary rounded-pill px-4 ms-lg-3">Déconnexion <i class="bi bi-box-arrow-right"></i></button>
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
