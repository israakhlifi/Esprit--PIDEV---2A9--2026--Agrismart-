<?php
/**
 * backoffice/app/Controllers/RendezVousController.php
 * Gestion des rendez-vous côté Back Office (admin uniquement).
 * Consultation, filtrage, modification du statut, suppression.
 */
require_once dirname(__DIR__, 3) . '/config/database.php';

class RendezVousController extends Controller
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    // ----------------------------------------------------------------
    // Liste + filtres
    // ----------------------------------------------------------------
    public function index(): void
    {
        $this->requireAdmin();

        $q      = trim((string) ($_GET['q']      ?? ''));
        $statut = trim((string) ($_GET['statut']  ?? ''));
        $page   = max(1, (int) ($_GET['p'] ?? 1));
        $perPage = 15;
        $offset  = ($page - 1) * $perPage;

        $where  = ['1=1'];
        $params = [];

        if ($q !== '') {
            $where[]      = '(u.nom LIKE :q OR r.sujet LIKE :q OR r.expert_nom LIKE :q)';
            $params['q']  = '%' . $q . '%';
        }
        if ($statut !== '' && in_array($statut, RendezVous::STATUTS, true)) {
            $where[]          = 'r.statut = :statut';
            $params['statut'] = $statut;
        }

        $sql = 'FROM rendez_vous r
                JOIN utilisateur u ON u.id = r.agriculteur_id
                WHERE ' . implode(' AND ', $where);

        $stmtCount = $this->db->prepare('SELECT COUNT(*) ' . $sql);
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetchColumn();
        $pages = max(1, (int) ceil($total / $perPage));

        $stmtRows = $this->db->prepare(
            'SELECT r.*, u.nom AS agriculteur_nom ' . $sql .
            ' ORDER BY r.date_heure DESC LIMIT :lim OFFSET :off'
        );
        // PDO ne tolère pas les paramètres nommés pour LIMIT/OFFSET avec EMULATE_PREPARES=false
        foreach ($params as $k => $v) {
            $stmtRows->bindValue(':' . $k, $v);
        }
        $stmtRows->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $stmtRows->bindValue(':off', $offset,  PDO::PARAM_INT);
        $stmtRows->execute();
        $rows = $stmtRows->fetchAll();

        $rdvList = array_map(fn(array $r) => RendezVous::fromArray($r), $rows);
        // Ajouter le nom agriculteur sur chaque objet via propriété dynamique n'est pas possible (pur modèle)
        // On passe les lignes brutes + les objets ensemble pour la vue
        $filters = compact('q', 'statut');
        $result  = compact('rows', 'rdvList', 'total', 'page', 'pages');

        $this->render('rendez-vous', compact('result', 'filters'), 'Rendez-vous', 'rendez-vous');
    }

    // ----------------------------------------------------------------
    // Fiche détail + conseils d'un rendez-vous (?id=N)
    // ----------------------------------------------------------------
    public function show(): void
    {
        $this->requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        $rdv = $this->findById($id);
        if (!$rdv) {
            flash('Rendez-vous introuvable.', 'danger');
            redirect('rendez-vous-bo');
        }
        // Agriculteur propriétaire
        $stmtUser = $this->db->prepare('SELECT nom, email FROM utilisateur WHERE id=:a LIMIT 1');
        $stmtUser->execute(['a' => $rdv->getAgriculteurId()]);
        $agriculteur = $stmtUser->fetch() ?: ['nom' => '—', 'email' => '—'];

        $this->render('rendez-vous-show', compact('rdv', 'agriculteur'), 'Détail rendez-vous', 'rendez-vous');
    }

    // ----------------------------------------------------------------
    // Changement de statut rapide (POST, admin)
    // ----------------------------------------------------------------
    public function statut(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('rendez-vous-bo');
        }
        $id     = (int) ($_POST['id'] ?? 0);
        $statut = (string) ($_POST['statut'] ?? '');
        if (!in_array($statut, RendezVous::STATUTS, true)) {
            flash('Statut invalide.', 'danger');
            redirect('rendez-vous-bo');
        }
        $stmt = $this->db->prepare('UPDATE rendez_vous SET statut=:s WHERE id=:id');
        $stmt->execute(['s' => $statut, 'id' => $id]);
        flash('Statut mis à jour.');
        redirect('rendez-vous-bo');
    }

    // ----------------------------------------------------------------
    // Suppression (POST, admin)
    // ----------------------------------------------------------------
    public function delete(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('rendez-vous-bo');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $this->db->prepare('DELETE FROM rendez_vous WHERE id=:id');
        $stmt->execute(['id' => $id]);
        flash($stmt->rowCount() > 0 ? 'Rendez-vous supprimé.' : 'Rendez-vous introuvable.', $stmt->rowCount() > 0 ? 'success' : 'danger');
        redirect('rendez-vous-bo');
    }

    // ----------------------------------------------------------------
    // Accès aux données
    // ----------------------------------------------------------------
    private function findById(int $id): ?RendezVous
    {
        $stmt = $this->db->prepare('SELECT * FROM rendez_vous WHERE id=:id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $rdv = RendezVous::fromArray($row);
        // Charger les conseils
        $stmtC = $this->db->prepare('SELECT * FROM conseil WHERE rendez_vous_id=:id ORDER BY priorite DESC, id ASC');
        $stmtC->execute(['id' => $id]);
        $rdv->setConseils(array_map(fn(array $r) => Conseil::fromArray($r), $stmtC->fetchAll()));
        return $rdv;
    }
}
