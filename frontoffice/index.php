<?php
/**
 * AgriSmart - Front Office (Agriculteur) - point d'entrée / routeur.
 * Test local : php -S localhost:8000   puis   http://localhost:8000/index.php?page=home
 */
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/security.php';
secure_session_start('AGRISMART_FO');   // cookie de session propre au Front Office
send_security_headers();

require_once __DIR__ . '/../models/bootstrap.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/controllers/Controller.php';

// clé de page => [Controller, méthode]
$routes = [
    'home'              => ['HomeController',         'index'],
    'login'             => ['AuthController',         'login'],
    'register'          => ['AuthController',         'register'],
    'logout'            => ['AuthController',         'logout'],
    'dashboard'         => ['DashboardController',    'index'],
    'profile'           => ['ProfileController',      'index'],
    'profile-password'  => ['ProfileController',      'password'],
    'profile-delete'    => ['ProfileController',      'delete'],
    'exploitations'     => ['ExploitationController', 'index'],
    'exploitation-form' => ['ExploitationController', 'form'],
    'exploitation-delete' => ['ExploitationController', 'delete'],
    'parcelles'         => ['ParcelleController',     'index'],
    'parcelle-form'     => ['ParcelleController',     'form'],
    'parcelle-delete'   => ['ParcelleController',     'delete'],
    // --- Membre 2 : Rendez-vous et Conseils ---
    'rendez-vous'        => ['RendezVousController', 'index'],
    'rendez-vous-form'   => ['RendezVousController', 'form'],
    'rendez-vous-delete' => ['RendezVousController', 'delete'],
    'conseils'           => ['ConseilController',    'index'],
    'conseil-form'       => ['ConseilController',    'form'],
    'conseil-delete'     => ['ConseilController',    'delete'],
    'conseil-toggle'     => ['ConseilController',    'toggle'],
    // Chatbot agricole (Membre 2) — les endpoints reply/reset sont AJAX (JSON), exclus du csrf_guard global
    'chatbot'            => ['ChatbotController',    'index'],
    'chatbot-reply'      => ['ChatbotController',    'reply'],
    'chatbot-reset'      => ['ChatbotController',    'reset'],
    // 'meteo'         => ['MeteoController',        'index'],   // Membre 3
];

$page = (string) ($_GET['page'] ?? 'home');

// CSRF guard : toutes les requêtes POST sauf les endpoints AJAX du chatbot
// (ceux-ci envoient le token dans le corps JSON et le vérifient dans le contrôleur)
$ajaxRoutes = ['chatbot-reply', 'chatbot-reset'];
if (!in_array($page, $ajaxRoutes, true)) {
    csrf_guard();
}

if (!isset($routes[$page])) {
    http_response_code(404);
    (new Controller404())->index();
    exit;
}

[$class, $method] = $routes[$page];
require_once __DIR__ . "/controllers/$class.php";
(new $class())->$method();
