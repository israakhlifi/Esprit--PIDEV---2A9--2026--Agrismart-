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
    // Formulaire de modification d'un rendez-vous (GET affiche, POST enregistre)
    // ----------------------------------------------------------------
    public function edit(): void
    {
        // Ligne 1 : seul un admin peut accéder à cette méthode
        $this->requireAdmin();

        // Ligne 2 : on récupère l'id depuis l'URL (?id=N), 0 si absent
        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

        // Ligne 3 : on charge le RDV depuis la base, null si inexistant
        $rdv = $this->findById($id);

        // Ligne 4 : si le RDV n'existe pas → message d'erreur + retour liste
        if (!$rdv) {
            flash('Rendez-vous introuvable.', 'danger');
            redirect('rendez-vous-bo');
        }

        // Ligne 5 : tableau vide au départ, rempli si validation échoue
        $errors = [];

        // Ligne 6 : on traite le formulaire seulement si c'est un POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Ligne 7 : on nettoie chaque champ reçu du formulaire
            $expertNom = trim((string) ($_POST['expert_nom'] ?? ''));
            $dateHeure = trim((string) ($_POST['date_heure'] ?? ''));
            $sujet     = trim((string) ($_POST['sujet']      ?? ''));
            $lieu      = trim((string) ($_POST['lieu']       ?? ''));
            $statut    = (string) ($_POST['statut'] ?? 'en_attente');
            $notes     = trim((string) ($_POST['notes']      ?? ''));

            // Ligne 8 : validation du nom de l'expert (2 à 100 caractères)
            if (mb_strlen($expertNom) < 2 || mb_strlen($expertNom) > 100) {
                $errors['expert_nom'] = 'Le nom de l\'expert doit contenir entre 2 et 100 caractères.';
            }

            // Ligne 9 : validation de la date — on vérifie qu'elle est parseable
            $dtNormalisee = str_replace('T', ' ', $dateHeure);
            if (!$dtNormalisee || !strtotime($dtNormalisee)) {
                $errors['date_heure'] = 'Date et heure obligatoires.';
            }

            // Ligne 10 : validation du sujet (5 à 255 caractères)
            if (mb_strlen($sujet) < 5 || mb_strlen($sujet) > 255) {
                $errors['sujet'] = 'Le sujet doit contenir entre 5 et 255 caractères.';
            }

            // Ligne 11 : validation du lieu (optionnel, max 150 caractères)
            if (mb_strlen($lieu) > 150) {
                $errors['lieu'] = 'Le lieu ne peut pas dépasser 150 caractères.';
            }

            // Ligne 12 : validation du statut — doit être dans la liste autorisée
            if (!in_array($statut, RendezVous::STATUTS, true)) {
                $errors['statut'] = 'Statut invalide.';
            }

            // Ligne 13 : validation des notes (optionnel, max 1000 caractères)
            if (mb_strlen($notes) > 1000) {
                $errors['notes'] = 'Les notes ne peuvent pas dépasser 1 000 caractères.';
            }

            // Ligne 14 : si aucune erreur → on exécute l'UPDATE avec PDO préparé
            if (!$errors) {
                // Ligne 15 : requête UPDATE — on met à jour UNIQUEMENT le RDV avec cet id
                // Les paramètres nommés (:en, :dh...) empêchent toute injection SQL
                $stmt = $this->db->prepare(
                    'UPDATE rendez_vous
                     SET expert_nom=:en, date_heure=:dh, sujet=:su,
                         lieu=:li, statut=:st, notes=:no
                     WHERE id=:id'
                );
                $stmt->execute([
                    'en' => $expertNom,
                    'dh' => $dtNormalisee,
                    'su' => $sujet,
                    'li' => $lieu,
                    'st' => $statut,
                    'no' => $notes,
                    'id' => $id,
                ]);

                // Ligne 16 : message de succès stocké en session (affiché après redirect)
                flash('Rendez-vous modifié avec succès.');

                // Ligne 17 : redirection vers la fiche détail du RDV modifié
                redirect('rdv-show', ['id' => $id]);
            }
        }

        // Ligne 18 : on passe les statuts possibles à la vue pour le <select>
        $statuts = RendezVous::STATUTS;

        // Ligne 19 : on affiche le formulaire (avec erreurs si POST invalide)
        $this->render('rendez-vous-edit', compact('rdv', 'errors', 'statuts'), 'Modifier rendez-vous', 'rendez-vous');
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
