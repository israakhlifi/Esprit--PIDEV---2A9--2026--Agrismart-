<?php
/**
 * Routes Back Office — intégration complète.
 * clé de page => [Controller, méthode]
 */
return [
    // ---- Auth ----
    'login'              => ['AuthController', 'login'],
    'logout'             => ['AuthController', 'logout'],

    // ---- Tableau de bord & Utilisateurs (Israa / Koussay) ----
    'dashboard'          => ['DashboardController',    'index'],
    'utilisateurs'       => ['UtilisateursController', 'index'],
    'utilisateur-show'   => ['UtilisateursController', 'show'],
    'utilisateur-form'   => ['UtilisateursController', 'form'],
    'utilisateur-delete' => ['UtilisateursController', 'delete'],
    'utilisateur-toggle' => ['UtilisateursController', 'toggle'],
    'utilisateur-role'   => ['UtilisateursController', 'role'],

    // ---- Profil admin ----
    'profil'             => ['ProfilController', 'index'],
    'profil-password'    => ['ProfilController', 'password'],

    // ---- Rendez-vous & Conseils (Israa) ----
    'rendez-vous-bo'     => ['RendezVousController', 'index'],
    'rdv-show'           => ['RendezVousController', 'show'],
    'rdv-edit'           => ['RendezVousController', 'edit'],
    'rdv-statut'         => ['RendezVousController', 'statut'],
    'rdv-delete'         => ['RendezVousController', 'delete'],
    'conseils-bo'        => ['ConseilController',    'index'],
    'conseil-delete-bo'  => ['ConseilController',    'delete'],
    'conseil-toggle-bo'  => ['ConseilController',    'toggle'],

    // ---- Suivi agricole : Cultures & Interventions (Beya) ----
    'cultures-bo'              => ['SuiviAgricoleAdminController', 'cultures'],
    'culture-admin-form'       => ['SuiviAgricoleAdminController', 'cultureForm'],
    'culture-admin-delete'     => ['SuiviAgricoleAdminController', 'cultureDelete'],
    'interventions-bo'         => ['SuiviAgricoleAdminController', 'interventions'],
    'intervention-admin-form'  => ['SuiviAgricoleAdminController', 'interventionForm'],
    'intervention-admin-delete'=> ['SuiviAgricoleAdminController', 'interventionDelete'],

    // ---- Météo (Beya) ----
    'meteo-bo'                 => ['MeteoAdminController', 'index'],

    // ---- Communauté ----
    'communaute-publications-bo'  => ['CommunauteAdminController', 'publications'],
    'communaute-signalements-bo'  => ['CommunauteAdminController', 'signalements'],
    'communaute-statistiques-bo'  => ['CommunauteAdminController', 'statistiques'],
    'communaute-categories-bo'    => ['CommunauteAdminController', 'categories'],
];
