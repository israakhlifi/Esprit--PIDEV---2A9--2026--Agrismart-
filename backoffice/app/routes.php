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

    // --- Membre 2 : Rendez-vous et Conseils ---
    'rendez-vous-bo'     => ['RendezVousController', 'index'],
    'rdv-show'           => ['RendezVousController', 'show'],
    'rdv-edit'           => ['RendezVousController', 'edit'],
    'rdv-statut'         => ['RendezVousController', 'statut'],
    'rdv-delete'         => ['RendezVousController', 'delete'],
    'conseils-bo'        => ['ConseilController',    'index'],
    'conseil-delete-bo'  => ['ConseilController',    'delete'],
    'conseil-toggle-bo'  => ['ConseilController',    'toggle'],

    // --- Membre 3 : suivi agricole ---
    // 'cultures'        => ['CulturesController',      'index'],
];
