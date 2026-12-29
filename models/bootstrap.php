<?php
/**
 * Charge les classes modèles partagées entre le Front Office et le Back Office.
 * Intégration complète : Israa + Beya (Culture, Intervention) + Communauté.
 */
require_once __DIR__ . '/Utilisateur.php';
require_once __DIR__ . '/Agriculteur.php';
require_once __DIR__ . '/Administrateur.php';
require_once __DIR__ . '/Parcelle.php';
require_once __DIR__ . '/Exploitation.php';
require_once __DIR__ . '/RendezVous.php';
require_once __DIR__ . '/Conseil.php';

// Module Beya : suivi agricole
require_once __DIR__ . '/Culture.php';
require_once __DIR__ . '/Intervention.php';
