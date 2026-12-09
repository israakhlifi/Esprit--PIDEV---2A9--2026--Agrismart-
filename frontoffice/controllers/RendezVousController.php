<?php
/**
 * frontoffice/controllers/RendezVousController.php
 * CRUD des rendez-vous de l'agriculteur connecté.
 * Architecture MVC – POO – PDO – validation PHP + JS.
 */
require_once __DIR__ . '/../../config/database.php';

class RendezVousController extends Controller
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    // ----------------------------------------------------------------
    // Liste des rendez-vous de l'agriculteur connecté
    // ----------------------------------------------------------------
    public function index(): void
    {
        $user = $this->requireLogin();
        $rendezVous = $this->listFor($user->getId());
        $this->render('rendez_vous', compact('rendezVous'));
    }

    // ----------------------------------------------------------------
    // Formulaire de création (?action=nouveau) ou de modification (?id=N)
    // ----------------------------------------------------------------
    public function form(): void
    {
        $user = $this->requireLogin();
        $id   = (int) ($_GET['id'] ?? 0);
        $rdv  = $id ? $this->findOwned($id, $user->getId()) : null;

        if ($id && !$rdv) {
            flash('Rendez-vous introuvable.', 'danger');
            redirect('rendez-vous');
        }

        // Règle métier : un RDV terminé ou annulé ne peut plus être modifié.
        if ($rdv && !$rdv->peutEtreModifie()) {
            flash('Ce rendez-vous ne peut plus être modifié (statut : ' . e($rdv->getStatutLabel()) . ').', 'warning');
            redirect('rendez-vous');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $expertNom  = trim((string) ($_POST['expert_nom']  ?? ''));
            $dateHeure  = trim((string) ($_POST['date_heure']  ?? ''));
            $sujet      = trim((string) ($_POST['sujet']       ?? ''));
            $lieu       = trim((string) ($_POST['lieu']        ?? ''));
            $statut     = (string) ($_POST['statut'] ?? 'en_attente');
            $notes      = trim((string) ($_POST['notes']       ?? ''));

            // --- Validation PHP (côté serveur, obligatoire) ---
            if (mb_strlen($expertNom) < 2 || mb_strlen($expertNom) > 100) {
                $errors['expert_nom'] = 'Le nom de l\'expert doit contenir entre 2 et 100 caractères.';
            }
            if (!$this->validerDateHeure($dateHeure)) {
                $errors['date_heure'] = 'Date et heure obligatoires (format attendu : JJ/MM/AAAA HH:MM ou AAAA-MM-JJ HH:MM).';
            } else {
                // Règle métier : interdire une date dans le passé lors d'une création
                if (!$id && strtotime($this->normaliserDateHeure($dateHeure)) < time()) {
                    $errors['date_heure'] = 'La date du rendez-vous ne peut pas être dans le passé.';
                }
            }

            // Règle métier avancée : annuler un RDV confirmé nécessite une raison dans les notes
            if ($rdv && $statut === 'annule') {
                $errAnnulation = $rdv->validerAnnulation($notes);
                if ($errAnnulation !== '') {
                    $errors['notes'] = $errAnnulation;
                }
            }
            if (mb_strlen($sujet) < 5 || mb_strlen($sujet) > 255) {
                $errors['sujet'] = 'Le sujet doit contenir entre 5 et 255 caractères.';
            }
            if (mb_strlen($lieu) > 150) {
                $errors['lieu'] = 'Le lieu ne peut pas dépasser 150 caractères.';
            }
            if (!in_array($statut, RendezVous::STATUTS, true)) {
                $errors['statut'] = 'Statut invalide.';
            }
            if (mb_strlen($notes) > 1000) {
                $errors['notes'] = 'Les notes ne peuvent pas dépasser 1 000 caractères.';
            }

            if (!$errors) {
                $dtNormalisee = $this->normaliserDateHeure($dateHeure);

                // ---- Règle métier : pas deux RDV à la même date/heure ----
                // Ligne A : on cherche si un RDV existe déjà pour cet agriculteur
                //           à la même date et heure exactes.
                // Ligne B : si c'est une modification (?id=N), on exclut le RDV
                //           en cours pour ne pas se bloquer soi-même.
                // Ligne C : PDO prépare la requête → aucune injection SQL possible.
                $sqlDoublon = 'SELECT COUNT(*) FROM rendez_vous
                               WHERE agriculteur_id = :a
                               AND date_heure = :dh';
                $paramsDoublon = ['a' => $user->getId(), 'dh' => $dtNormalisee];
                if ($id) {
                    // Ligne D : on exclut le RDV qu'on est en train de modifier
                    $sqlDoublon .= ' AND id != :id';
                    $paramsDoublon['id'] = $id;
                }
                $stmtDoublon = $this->db->prepare($sqlDoublon);
                $stmtDoublon->execute($paramsDoublon);
                // Ligne E : fetchColumn() retourne le COUNT(*) → 0 = pas de doublon
                if ((int) $stmtDoublon->fetchColumn() > 0) {
                    // Ligne F : on affiche une erreur claire sur le champ date_heure
                    $errors['date_heure'] = 'Vous avez déjà un rendez-vous prévu à cette date et heure. Choisissez un autre créneau.';
                }
            }

            if (!$errors) {
                $dtNormalisee = $this->normaliserDateHeure($dateHeure);
                if ($id) {
                    $stmt = $this->db->prepare(
                        'UPDATE rendez_vous SET expert_nom=:en, date_heure=:dh, sujet=:su, lieu=:li, statut=:st, notes=:no
                         WHERE id=:id AND agriculteur_id=:a'
                    );
                    $stmt->execute([
                        'en' => $expertNom, 'dh' => $dtNormalisee, 'su' => $sujet,
                        'li' => $lieu,      'st' => $statut,        'no' => $notes,
                        'id' => $id,        'a'  => $user->getId(),
                    ]);
                    flash('Rendez-vous modifié avec succès.');
                } else {
                    $stmt = $this->db->prepare(
                        'INSERT INTO rendez_vous (agriculteur_id, expert_nom, date_heure, sujet, lieu, statut, notes)
                         VALUES (:a, :en, :dh, :su, :li, :st, :no)'
                    );
                    $stmt->execute([
                        'a'  => $user->getId(), 'en' => $expertNom, 'dh' => $dtNormalisee,
                        'su' => $sujet,         'li' => $lieu,      'st' => $statut, 'no' => $notes,
                    ]);
                    flash('Rendez-vous créé avec succès.');
                }
                redirect('rendez-vous');
            }
        }

        $statuts = RendezVous::STATUTS;
        $this->render('rendez_vous_form', compact('rdv', 'errors', 'statuts'));
    }

    // ----------------------------------------------------------------
    // Suppression (POST uniquement, CSRF déjà vérifié par le routeur)
    // ----------------------------------------------------------------
    public function delete(): void
    {
        $user = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('rendez-vous');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $this->db->prepare('DELETE FROM rendez_vous WHERE id=:id AND agriculteur_id=:a');
        $stmt->execute(['id' => $id, 'a' => $user->getId()]);
        if ($stmt->rowCount() > 0) {
            flash('Rendez-vous supprimé (ainsi que ses conseils associés).');
        } else {
            flash('Rendez-vous introuvable.', 'danger');
        }
        redirect('rendez-vous');
    }

    // ----------------------------------------------------------------
    // Accès aux données
    // ----------------------------------------------------------------
    /** @return RendezVous[] */
    public function listFor(int $agriculteurId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM rendez_vous WHERE agriculteur_id=:a ORDER BY date_heure DESC'
        );
        $stmt->execute(['a' => $agriculteurId]);
        $list = array_map(fn(array $r) => RendezVous::fromArray($r), $stmt->fetchAll());
        $this->attachConseils($list);
        return $list;
    }

    /** Retourne le rendez-vous s'il appartient à cet agriculteur, null sinon. */
    public function findOwned(int $id, int $agriculteurId): ?RendezVous
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM rendez_vous WHERE id=:id AND agriculteur_id=:a LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'a' => $agriculteurId]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $rdv  = RendezVous::fromArray($row);
        $list = [$rdv];
        $this->attachConseils($list);
        return $rdv;
    }

    /** @param RendezVous[] $list */
    private function attachConseils(array $list): void
    {
        if (!$list) {
            return;
        }
        $ids   = array_map(fn(RendezVous $r) => $r->getId(), $list);
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt  = $this->db->prepare(
            'SELECT * FROM conseil WHERE rendez_vous_id IN (' . $marks . ') ORDER BY priorite DESC, id ASC'
        );
        $stmt->execute($ids);
        $byRdv = [];
        foreach ($stmt->fetchAll() as $row) {
            $byRdv[(int) $row['rendez_vous_id']][] = Conseil::fromArray($row);
        }
        foreach ($list as $rdv) {
            $rdv->setConseils($byRdv[$rdv->getId()] ?? []);
        }
    }

    // ----------------------------------------------------------------
    // Utilitaires privés
    // ----------------------------------------------------------------
    private function validerDateHeure(string $v): bool
    {
        if ($v === '') {
            return false;
        }
        // Accepte « AAAA-MM-JJ HH:MM » (HTML datetime-local) et « JJ/MM/AAAA HH:MM »
        return (bool) strtotime($this->normaliserDateHeure($v));
    }

    private function normaliserDateHeure(string $v): string
    {
        // JJ/MM/AAAA HH:MM → AAAA-MM-JJ HH:MM
        if (preg_match('#^(\d{2})/(\d{2})/(\d{4})\s(\d{2}:\d{2})$#', trim($v), $m)) {
            return "{$m[3]}-{$m[2]}-{$m[1]} {$m[4]}";
        }
        // datetime-local input envoie "AAAA-MM-JJTHH:MM"
        return str_replace('T', ' ', $v);
    }
}
