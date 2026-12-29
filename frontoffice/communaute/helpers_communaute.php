<?php
/**
 * helpers_communaute.php
 * Adaptateur entre le module Communauté (autonome) et l'intégration AgriSmart.
 *
 * - Réutilise la connexion PDO d'Israa (Database::getConnexion()) via la classe `config`.
 * - Expose les fonctions utilitaires du module communauté (formaterDate, extrait, libelleStatut…).
 * - N'appelle PAS session_start() (déjà fait par le routeur principal).
 */

// Connexion : on réutilise Database::getConnexion() d'Israa sous l'alias 'config'
// (le code du module communauté appelle config::getConnexion())
if (!class_exists('config')) {
    // La classe Database est déjà chargée par models/bootstrap.php
    class config
    {
        public static function getConnexion(): PDO
        {
            return Database::getConnexion();
        }
    }
}

// Constantes de la table utilisateur — adaptées à la table d'Israa
// (colonne PK = 'id', pas 'id_utilisateur')
if (!defined('TABLE_UTILISATEUR')) {
    define('TABLE_UTILISATEUR', 'utilisateur');
}
if (!defined('COL_ID_UTILISATEUR')) {
    define('COL_ID_UTILISATEUR', 'id');          // ← 'id' dans la table d'Israa
}
if (!defined('COL_NOM_UTILISATEUR')) {
    define('COL_NOM_UTILISATEUR', 'nom');
}

// ---- Fonctions utilitaires communauté ----

function formaterDate(?string $date): string
{
    return $date ? date('d/m/Y à H:i', strtotime($date)) : '';
}

function libelleStatut(string $statut): string
{
    $libelles = [
        'en_attente' => 'En attente',
        'publiee'    => 'Publiée',
        'refusee'    => 'Refusée',
        'traite'     => 'Traité',
        'rejete'     => 'Rejeté',
    ];
    return $libelles[$statut] ?? $statut;
}

function extrait(string $texte, int $longueur = 160): string
{
    return mb_strimwidth($texte, 0, $longueur, '…', 'UTF-8');
}
