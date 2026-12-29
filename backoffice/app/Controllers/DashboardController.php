<?php
require_once __DIR__ . '/../../../config/database.php';

/** Tableau de bord administrateur : statistiques globales. */
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $db = Database::getConnexion();

        $stats = [
            'total'         => users()->countAll(),
            'agriculteurs'  => users()->countByRole(Utilisateur::ROLE_AGRICULTEUR),
            'admins'        => users()->countByRole(Utilisateur::ROLE_ADMIN),
            'bloques'       => users()->countBlocked(),
            'exploitations' => (int) $db->query('SELECT COUNT(*) FROM exploitation')->fetchColumn(),
            'parcelles'     => (int) $db->query('SELECT COUNT(*) FROM parcelle')->fetchColumn(),
            'surface'       => (float) $db->query('SELECT COALESCE(SUM(surface), 0) FROM parcelle')->fetchColumn(),
        ];

        // --- Statistiques rendez-vous ---
        $rdvStats = [
            'total'      => (int) $db->query('SELECT COUNT(*) FROM rendez_vous')->fetchColumn(),
            'en_attente' => (int) $db->query("SELECT COUNT(*) FROM rendez_vous WHERE statut='en_attente'")->fetchColumn(),
            'confirme'   => (int) $db->query("SELECT COUNT(*) FROM rendez_vous WHERE statut='confirme'")->fetchColumn(),
            'annule'     => (int) $db->query("SELECT COUNT(*) FROM rendez_vous WHERE statut='annule'")->fetchColumn(),
            'termine'    => (int) $db->query("SELECT COUNT(*) FROM rendez_vous WHERE statut='termine'")->fetchColumn(),
            'conseils'   => (int) $db->query('SELECT COUNT(*) FROM conseil')->fetchColumn(),
            'appliques'  => (int) $db->query('SELECT COUNT(*) FROM conseil WHERE applique=1')->fetchColumn(),
            'en_retard'  => (int) $db->query(
                "SELECT COUNT(*) FROM rendez_vous WHERE statut NOT IN ('termine','annule') AND date_heure < DATE_SUB(NOW(), INTERVAL 1 DAY)"
            )->fetchColumn(),
        ];

        // Répartition RDV par mois (12 derniers mois)
        $stmtMois = $db->query(
            "SELECT DATE_FORMAT(date_heure, '%Y-%m') AS mois, COUNT(*) AS n
             FROM rendez_vous
             WHERE date_heure >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY mois ORDER BY mois ASC"
        );
        $rdvParMois = $stmtMois->fetchAll(PDO::FETCH_KEY_PAIR);

        // Top 5 experts les plus demandés
        $stmtExperts = $db->query(
            "SELECT expert_nom, COUNT(*) AS n FROM rendez_vous GROUP BY expert_nom ORDER BY n DESC LIMIT 5"
        );
        $topExperts = $stmtExperts->fetchAll();

        $recent   = users()->recent(5);
        $byRegion = users()->countByRegion();

        $this->render('dashboard', compact('stats', 'recent', 'byRegion', 'rdvStats', 'rdvParMois', 'topExperts'), 'Tableau de bord', 'dashboard');
    }
}
