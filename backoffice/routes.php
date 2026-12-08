<?php
/** clé de page => [Controller, méthode]. Décommenter une ligne quand son contrôleur et sa vue existent (workshop étape 11). */
return [
    // --- Authentification administrateur (seule page publique du Back Office) ---
    'login'              => ['AuthController', 'login'],
    'logout'             => ['AuthController', 'logout'],

    // --- Gestion des utilisateurs (CRUD + rôles + statut) ---
    'dashboard'          => ['DashboardController',    'index'],
    'utilisateurs'       => ['UtilisateursController', 'index'],
    'utilisateur-show'   => ['UtilisateursController', 'show'],
    'utilisateur-form'   => ['UtilisateursController', 'form'],
    'utilisateur-delete' => ['UtilisateursController', 'delete'],
    'utilisateur-toggle' => ['UtilisateursController', 'toggle'],
    'utilisateur-role'   => ['UtilisateursController', 'role'],

    // --- Profil de l'administrateur connecté ---
    'profil'             => ['ProfilController', 'index'],
    'profil-password'    => ['ProfilController', 'password'],

    // --- Membre 2 : experts, consultations ---
    // 'experts'         => ['ExpertsController',       'index'],
    // 'consultations'   => ['ConsultationsController', 'index'],

    // --- Membre 3 : suivi agricole (Beya) ---
    'cultures'               => ['SuiviAgricoleAdminController', 'cultures'],
    'culture-admin-form'     => ['SuiviAgricoleAdminController', 'cultureForm'],
    'culture-admin-delete'   => ['SuiviAgricoleAdminController', 'cultureDelete'],
    'interventions'          => ['SuiviAgricoleAdminController', 'interventions'],
    'intervention-admin-form'=> ['SuiviAgricoleAdminController', 'interventionForm'],
    'intervention-admin-delete'=> ['SuiviAgricoleAdminController', 'interventionDelete'],
    'meteo'                  => ['MeteoAdminController', 'index'],
];
