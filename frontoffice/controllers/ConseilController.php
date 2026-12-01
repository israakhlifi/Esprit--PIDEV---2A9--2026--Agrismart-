<?php
/**
 * frontoffice/controllers/ConseilController.php
 * CRUD des conseils d'un rendez-vous appartenant à l'agriculteur connecté.
 * Architecture MVC – POO – PDO – validation PHP + JS.
 *
 * Règle métier : on ne peut pas ajouter un conseil à un RDV annulé.
 * Un conseil «appliqué» ne peut pas être supprimé (il faut d'abord le démarquer).
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/RendezVousController.php';

class ConseilController extends Controller
{
    private PDO $db;
    private RendezVousController $rdvCtrl;

    public function __construct()
    {
        $this->db      = Database::getConnexion();
        $this->rdvCtrl = new RendezVousController();
    }

    // ----------------------------------------------------------------
    // Liste des conseils d'un rendez-vous (?rdv=ID)
    // ----------------------------------------------------------------
    public function index(): void
    {
        $user = $this->requireLogin();
        $rdv  = $this->ownedRdv((int) ($_GET['rdv'] ?? 0), $user);
        $this->render('conseils', compact('rdv'));
    }

    // ----------------------------------------------------------------
    // Formulaire de création ou de modification (?rdv=N[&id=N])
    // ----------------------------------------------------------------
    public function form(): void
    {
        $user    = $this->requireLogin();
        $rdv     = $this->ownedRdv((int) ($_GET['rdv'] ?? $_POST['rdv_id'] ?? 0), $user);
        $id      = (int) ($_GET['id'] ?? 0);
        $conseil = null;

        if ($id) {
            foreach ($rdv->getConseils() as $c) {
                if ($c->getId() === $id) {
                    $conseil = $c;
                }
            }
            if (!$conseil) {
                flash('Conseil introuvable.', 'danger');
                redirect('conseils', ['rdv' => $rdv->getId()]);
            }
        }

        // Règle métier : impossible d'ajouter un conseil à un RDV annulé.
        if (!$id && !$rdv->peutAjouterConseil()) {
            flash('Impossible d\'ajouter un conseil à un rendez-vous annulé.', 'danger');
            redirect('conseils', ['rdv' => $rdv->getId()]);
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre     = trim((string) ($_POST['titre']      ?? ''));
            $contenu   = trim((string) ($_POST['contenu']    ?? ''));
            $priorite  = (string) ($_POST['priorite'] ?? 'moyenne');
            $dateSuivi = trim((string) ($_POST['date_suivi'] ?? ''));
            $applique  = !empty($_POST['applique']) ? 1 : 0;

            // --- Validation PHP ---
            if (mb_strlen($titre) < 3 || mb_strlen($titre) > 150) {
                $errors['titre'] = 'Le titre doit contenir entre 3 et 150 caractères.';
            }
            if (mb_strlen($contenu) < 10 || mb_strlen($contenu) > 2000) {
                $errors['contenu'] = 'Le contenu doit contenir entre 10 et 2 000 caractères.';
            }
            if (!in_array($priorite, Conseil::PRIORITES, true)) {
                $errors['priorite'] = 'Priorité invalide.';
            }
            if ($dateSuivi !== '' && !$this->validerDate($dateSuivi)) {
                $errors['date_suivi'] = 'Format de date invalide (attendu : AAAA-MM-JJ).';
            }

            if (!$errors) {
                $dtSuivi = $dateSuivi !== '' ? $dateSuivi : null;

                if ($id) {
                    $stmt = $this->db->prepare(
                        'UPDATE conseil SET titre=:ti, contenu=:co, priorite=:pr, date_suivi=:ds, applique=:ap
                         WHERE id=:id AND rendez_vous_id=:rdv'
                    );
                    $stmt->execute([
                        'ti' => $titre, 'co' => $contenu, 'pr' => $priorite,
                        'ds' => $dtSuivi, 'ap' => $applique, 'id' => $id, 'rdv' => $rdv->getId(),
                    ]);
                    flash('Conseil modifié.');
                } else {
                    // Deuxième vérification côté contrôleur (défense en profondeur)
                    if (!$rdv->peutAjouterConseil()) {
                        flash('Impossible d\'ajouter un conseil à un rendez-vous annulé.', 'danger');
                        redirect('conseils', ['rdv' => $rdv->getId()]);
                    }
                    $stmt = $this->db->prepare(
                        'INSERT INTO conseil (rendez_vous_id, titre, contenu, priorite, date_suivi, applique)
                         VALUES (:rdv, :ti, :co, :pr, :ds, :ap)'
                    );
                    $stmt->execute([
                        'rdv' => $rdv->getId(), 'ti' => $titre, 'co' => $contenu,
                        'pr'  => $priorite,     'ds' => $dtSuivi, 'ap' => $applique,
                    ]);
                    flash('Conseil ajouté.');
                }
                redirect('conseils', ['rdv' => $rdv->getId()]);
            }
        }

        $priorites = Conseil::PRIORITES;
        $this->render('conseil_form', compact('rdv', 'conseil', 'errors', 'priorites'));
    }

    // ----------------------------------------------------------------
    // Suppression (POST uniquement)
    // ----------------------------------------------------------------
    public function delete(): void
    {
        $user = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('rendez-vous');
        }
        $rdv = $this->ownedRdv((int) ($_POST['rdv_id'] ?? 0), $user);
        $id  = (int) ($_POST['id'] ?? 0);

        // Règle métier : un conseil marqué comme appliqué ne peut pas être supprimé directement.
        $stmt = $this->db->prepare('SELECT applique FROM conseil WHERE id=:id AND rendez_vous_id=:rdv LIMIT 1');
        $stmt->execute(['id' => $id, 'rdv' => $rdv->getId()]);
        $row = $stmt->fetch();
        if (!$row) {
            flash('Conseil introuvable.', 'danger');
            redirect('conseils', ['rdv' => $rdv->getId()]);
        }
        if ((bool) $row['applique']) {
            flash('Ce conseil est marqué comme appliqué. Décochez-le avant de le supprimer.', 'warning');
            redirect('conseils', ['rdv' => $rdv->getId()]);
        }

        $stmt = $this->db->prepare('DELETE FROM conseil WHERE id=:id AND rendez_vous_id=:rdv');
        $stmt->execute(['id' => $id, 'rdv' => $rdv->getId()]);
        flash('Conseil supprimé.');
        redirect('conseils', ['rdv' => $rdv->getId()]);
    }

    // ----------------------------------------------------------------
    // Marquer/démarquer un conseil comme appliqué (POST)
    // ----------------------------------------------------------------
    public function toggle(): void
    {
        $user = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('rendez-vous');
        }
        $rdv = $this->ownedRdv((int) ($_POST['rdv_id'] ?? 0), $user);
        $id  = (int) ($_POST['id'] ?? 0);
        $val = !empty($_POST['applique']) ? 1 : 0;

        $stmt = $this->db->prepare(
            'UPDATE conseil SET applique=:ap WHERE id=:id AND rendez_vous_id=:rdv'
        );
        $stmt->execute(['ap' => $val, 'id' => $id, 'rdv' => $rdv->getId()]);
        flash($val ? 'Conseil marqué comme appliqué.' : 'Conseil démarqué.');
        redirect('conseils', ['rdv' => $rdv->getId()]);
    }

    // ----------------------------------------------------------------
    // Garde d'accès : charge un RDV et vérifie qu'il appartient à l'utilisateur
    // ----------------------------------------------------------------
    private function ownedRdv(int $id, Agriculteur $user): RendezVous
    {
        $rdv = $id ? $this->rdvCtrl->findOwned($id, $user->getId()) : null;
        if (!$rdv) {
            flash('Rendez-vous introuvable.', 'danger');
            redirect('rendez-vous');
        }
        return $rdv;
    }

    // ----------------------------------------------------------------
    private function validerDate(string $v): bool
    {
        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) !== false;
    }
}
