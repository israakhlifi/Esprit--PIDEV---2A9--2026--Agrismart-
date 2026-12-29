<?php
/**
 * AgriSmart - Front Office (Agriculteur) - point d'entrée / routeur.
 * Intégration complète : Israa (Auth/Exploitations/Parcelles/RDV/Conseils/Chatbot)
 *                       + Beya (Cultures/Interventions/Météo)
 *                       + Communauté
 * Accès : http://localhost/agrismart-integration/frontoffice/index.php?page=home
 */
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/security.php';
secure_session_start('AGRISMART_FO');
send_security_headers();

require_once __DIR__ . '/../models/bootstrap.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/controllers/Controller.php';

// clé de page => [Controller, méthode]
$routes = [
    // ---- Accueil & Auth (Israa) ----
    'home'                => ['HomeController',         'index'],
    'login'               => ['AuthController',         'login'],
    'register'            => ['AuthController',         'register'],
    'logout'              => ['AuthController',         'logout'],

    // ---- Profil & Tableau de bord (Israa) ----
    'dashboard'           => ['DashboardController',    'index'],
    'profile'             => ['ProfileController',      'index'],
    'profile-password'    => ['ProfileController',      'password'],
    'profile-delete'      => ['ProfileController',      'delete'],

    // ---- Exploitations & Parcelles (Israa) ----
    'exploitations'          => ['ExploitationController', 'index'],
    'exploitation-form'      => ['ExploitationController', 'form'],
    'exploitation-delete'    => ['ExploitationController', 'delete'],
    'parcelles'              => ['ParcelleController',     'index'],
    'parcelle-form'          => ['ParcelleController',     'form'],
    'parcelle-delete'        => ['ParcelleController',     'delete'],

    // ---- Rendez-vous & Conseils (Israa) ----
    'rendez-vous'            => ['RendezVousController', 'index'],
    'rendez-vous-form'       => ['RendezVousController', 'form'],
    'rendez-vous-delete'     => ['RendezVousController', 'delete'],
    'conseils'               => ['ConseilController',    'index'],
    'conseil-form'           => ['ConseilController',    'form'],
    'conseil-delete'         => ['ConseilController',    'delete'],
    'conseil-toggle'         => ['ConseilController',    'toggle'],

    // ---- Chatbot IA (Israa) — endpoints AJAX, CSRF géré dans le contrôleur ----
    'chatbot'                => ['ChatbotController',    'index'],
    'chatbot-reply'          => ['ChatbotController',    'reply'],
    'chatbot-reset'          => ['ChatbotController',    'reset'],

    // ---- Cultures & Interventions (Beya) ----
    'cultures'               => ['SuiviAgricoleController', 'cultures'],
    'culture-form'           => ['SuiviAgricoleController', 'cultureForm'],
    'culture-delete'         => ['SuiviAgricoleController', 'cultureDelete'],
    'interventions'          => ['SuiviAgricoleController', 'interventions'],
    'intervention-form'      => ['SuiviAgricoleController', 'interventionForm'],
    'intervention-delete'    => ['SuiviAgricoleController', 'interventionDelete'],

    // ---- Météo (Beya) ----
    'meteo'                  => ['MeteoController', 'index'],

    // ---- Communauté ----
    'communaute'             => ['CommunauteController', 'index'],
    'communaute-publication' => ['CommunauteController', 'show'],
    'communaute-ajouter'     => ['CommunauteController', 'ajouter'],
    'communaute-modifier'    => ['CommunauteController', 'modifier'],
    'communaute-mes'         => ['CommunauteController', 'mes'],
];

$page = (string) ($_GET['page'] ?? 'home');

// CSRF guard : toutes les requêtes POST sauf les endpoints AJAX du chatbot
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
