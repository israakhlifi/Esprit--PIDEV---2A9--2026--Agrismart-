<?php
$pageTitle  = 'Accueil';
$currentPage = 'home';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once __DIR__ . '/includes/head.php'; ?>
</head>
<body>
<?php require_once __DIR__ . '/includes/spinner.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<!-- ============================  HERO  ============================ -->
<header class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <p class="tagline mb-2">Transition écologique · Agriculture · Gestion durable des ressources</p>
                <h1 class="display-4 mb-3">Agri<span class="text-ochre">Smart</span></h1>
                <p class="lead mb-4">Cultivons mieux, gaspillons moins. Une plateforme web guidée par l'IA qui aide les agriculteurs à économiser l'eau, préserver les sols et produire durablement.</p>
                <?php if (isLoggedIn()): ?>
                    <a href="<?= url('dashboard') ?>" class="btn btn-ochre btn-lg rounded-pill px-5">Mon tableau de bord</a>
                <?php else: ?>
                    <a href="<?= url('register') ?>" class="btn btn-ochre btn-lg rounded-pill px-5 me-2">Commencer</a>
                    <a href="<?= url('login') ?>" class="btn btn-outline-light btn-lg rounded-pill px-5">Se connecter</a>
                <?php endif; ?>
            </div>
            <div class="col-lg-5 text-center">
                <img src="img/logo.png" alt="AgriSmart logo" style="max-height:220px;object-fit:contain;">
            </div>
        </div>
    </div>
</header>

<!-- ============================  CONSTATS  ============================ -->
<section class="container py-5 mt-4">
    <div class="text-center mb-5">
        <h2 class="text-primary">Pourquoi AgriSmart ?</h2>
        <p class="text-muted">Parce que chaque goutte et chaque graine comptent.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 p-4 stat-card">
                <div class="icon mb-3"><i class="bi bi-droplet-half"></i></div>
                <h5 class="text-primary">Pression sur l'eau</h5>
                <p class="mb-0">L'irrigation consomme beaucoup, et la ressource est limitée dans un climat de plus en plus sec.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 stat-card">
                <div class="icon mb-3"><i class="bi bi-tree"></i></div>
                <h5 class="text-primary">Sols fragilisés</h5>
                <p class="mb-0">Un excès d'engrais et de mauvaises pratiques appauvrissent la terre et la biodiversité.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 stat-card">
                <div class="icon mb-3"><i class="bi bi-tools"></i></div>
                <h5 class="text-primary">Outils peu accessibles</h5>
                <p class="mb-0">Beaucoup d'agriculteurs n'ont ni conseils fiables ni outils adaptés à leur taille.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================  MODULES  ============================ -->
<section class="container-fluid py-5" style="background:#f8faf6">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="text-primary">Tout ce dont vous avez besoin</h2>
            <p class="text-muted">4 modules intégrés pour accompagner votre exploitation au quotidien.</p>
        </div>
        <div class="row g-4">

            <!-- Module 1 : Israa – RDV & Conseils -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 p-4 text-center border-0 shadow-sm">
                    <div class="mb-3">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width:64px;height:64px;background:#e8f5e9">
                            <i class="bi bi-calendar-check fs-2 text-success"></i>
                        </span>
                    </div>
                    <h5 class="text-primary">Rendez-vous & Conseils</h5>
                    <p class="text-muted small mb-3">Prenez rendez-vous avec des experts agronomes et consultez leurs conseils personnalisés.</p>
                    <?php if (isLoggedIn()): ?>
                        <a href="<?= url('rendez-vous') ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-auto">Mes rendez-vous</a>
                    <?php else: ?>
                        <a href="<?= url('login') ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-auto">Commencer</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Module 2 : Beya – Cultures & Météo -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 p-4 text-center border-0 shadow-sm">
                    <div class="mb-3">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width:64px;height:64px;background:#e3f2fd">
                            <i class="bi bi-flower2 fs-2 text-primary"></i>
                        </span>
                    </div>
                    <h5 class="text-primary">Suivi des cultures</h5>
                    <p class="text-muted small mb-3">Gérez vos cultures, planifiez vos interventions (irrigation, fertilisation) et suivez la météo de vos exploitations.</p>
                    <?php if (isLoggedIn()): ?>
                        <a href="<?= url('cultures') ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-auto">Mes cultures</a>
                    <?php else: ?>
                        <a href="<?= url('login') ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-auto">Commencer</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Module 3 : Météo -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 p-4 text-center border-0 shadow-sm">
                    <div class="mb-3">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width:64px;height:64px;background:#fff9c4">
                            <i class="bi bi-cloud-sun fs-2 text-warning"></i>
                        </span>
                    </div>
                    <h5 class="text-primary">Météo agricole</h5>
                    <p class="text-muted small mb-3">Prévisions à 7 jours, alertes météo et conseils d'irrigation basés sur la localisation de vos exploitations.</p>
                    <?php if (isLoggedIn()): ?>
                        <a href="<?= url('meteo') ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-auto">Voir la météo</a>
                    <?php else: ?>
                        <a href="<?= url('login') ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-auto">Commencer</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Module 4 : Communauté -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 p-4 text-center border-0 shadow-sm">
                    <div class="mb-3">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width:64px;height:64px;background:#fce4ec">
                            <i class="bi bi-people fs-2 text-danger"></i>
                        </span>
                    </div>
                    <h5 class="text-primary">Communauté</h5>
                    <p class="text-muted small mb-3">Partagez vos bonnes pratiques agricoles, réagissez aux publications et échangez avec d'autres agriculteurs.</p>
                    <a href="<?= url('communaute') ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-auto">Explorer</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================  OBJECTIFS  ============================ -->
<section class="container py-4">
    <div class="text-center mb-5"><h2 class="text-primary">Nos objectifs</h2></div>
    <div class="row g-4 text-center">
        <div class="col-md-6 col-lg-3"><div class="card h-100 p-4"><i class="bi bi-water fs-1 text-primary"></i><h5 class="mt-2">Ressources</h5><p class="mb-0">Réduire le gaspillage d'eau, d'engrais et d'énergie.</p></div></div>
        <div class="col-md-6 col-lg-3"><div class="card h-100 p-4"><i class="bi bi-flower1 fs-1 text-primary"></i><h5 class="mt-2">Sols &amp; biodiversité</h5><p class="mb-0">Encourager des pratiques agroécologiques.</p></div></div>
        <div class="col-md-6 col-lg-3"><div class="card h-100 p-4"><i class="bi bi-person-check fs-1 text-primary"></i><h5 class="mt-2">Accompagnement</h5><p class="mb-0">Offrir des conseils fiables et accessibles à tous.</p></div></div>
        <div class="col-md-6 col-lg-3"><div class="card h-100 p-4"><i class="bi bi-people fs-1 text-primary"></i><h5 class="mt-2">Communauté</h5><p class="mb-0">Partager les bonnes pratiques entre agriculteurs.</p></div></div>
    </div>
</section>

<!-- ============================  ETAPES  ============================ -->
<section class="container py-5">
    <div class="text-center mb-5"><h2 class="text-primary">Comment ça marche ?</h2></div>
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <?php
            $etapes = [
                "L'agriculteur crée son compte et décrit son exploitation (cultures, surface, région).",
                "Il renseigne ses parcelles : sol, irrigation, intrants, consommation d'eau.",
                "Il suit ses cultures et enregistre ses interventions (irrigation, fertilisation, traitement).",
                "L'IA analyse les données et propose un plan : irrigation, conseils météo, alertes.",
                "Un expert agronome répond aux rendez-vous et valide les conseils sensibles.",
                "La communauté partage ses bonnes pratiques et s'inspire mutuellement.",
            ];
            foreach ($etapes as $i => $texte): ?>
                <div class="d-flex align-items-center mb-3">
                    <div class="step-number me-3"><?= $i + 1 ?></div>
                    <p class="mb-0 fs-5"><?= e($texte) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================  CTA  ============================ -->
<?php if (!isLoggedIn()): ?>
<section class="container pb-4">
    <div class="bg-forest rounded-4 p-5 text-center">
        <h3 class="mb-3">Prêt à cultiver durablement ?</h3>
        <a href="<?= url('register') ?>" class="btn btn-ochre btn-lg rounded-pill px-5">Créer mon compte</a>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php require_once __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
