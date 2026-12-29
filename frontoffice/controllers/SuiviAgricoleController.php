<?php
require_once __DIR__ . '/../../config/database.php';

/**
 * Module de Beya : cultures et interventions.
 * CRUD Front Office, requêtes PDO préparées et contrôle de propriété via
 * parcelle -> exploitation -> agriculteur connecté.
 */
class SuiviAgricoleController extends Controller
{
    private PDO $db;
    private const STATUTS = ['planifiee', 'en_cours', 'terminee'];
    private const TYPES_INTERVENTION = ['irrigation', 'fertilisation', 'traitement', 'autre'];

    public function __construct() { $this->db = Database::getConnexion(); }

    /** READ cultures : jointure parcelle/exploitation pour ne montrer que les cultures du propriétaire. */
    public function cultures(): void
    {
        $user = $this->requireLogin();
        $stmt = $this->db->prepare(
            'SELECT c.*, p.nom AS parcelle_nom, e.nom AS exploitation_nom
             FROM culture c
             INNER JOIN parcelle p ON p.id = c.parcelle_id
             INNER JOIN exploitation e ON e.id = p.exploitation_id
             WHERE e.agriculteur_id = :uid ORDER BY c.date_semis DESC, c.id DESC'
        );
        $stmt->execute(['uid' => $user->getId()]);
        $cultures = $stmt->fetchAll();
        $this->render('cultures', compact('cultures'));
    }

    /** CREATE / UPDATE culture. */
    public function cultureForm(): void
    {
        $user = $this->requireLogin();
        $parcelles = $this->ownedParcelles($user->getId());
        $id = (int)($_GET['id'] ?? 0);
        $culture = $id ? $this->findOwnedCulture($id, $user->getId()) : null;
        if ($id && !$culture) { flash('Culture introuvable.', 'danger'); redirect('cultures'); }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $parcelleId = (int)($_POST['parcelle_id'] ?? 0);
            $nom = trim((string)($_POST['nom'] ?? ''));
            $type = trim((string)($_POST['type_culture'] ?? ''));
            $semis = trim((string)($_POST['date_semis'] ?? ''));
            $recolte = trim((string)($_POST['date_recolte_prevue'] ?? ''));
            $statut = (string)($_POST['statut'] ?? 'planifiee');

            if (!$this->parcelleBelongsTo($parcelleId, $user->getId())) $errors['parcelle_id'] = 'Choisissez une de vos parcelles.';
            if (mb_strlen($nom) < 2 || mb_strlen($nom) > 100) $errors['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
            if (mb_strlen($type) < 2 || mb_strlen($type) > 80) $errors['type_culture'] = 'Le type de culture est obligatoire (80 caractères maximum).';
            if (!$this->validDate($semis)) $errors['date_semis'] = 'Date de semis invalide.';
            if ($recolte !== '' && !$this->validDate($recolte)) $errors['date_recolte_prevue'] = 'Date de récolte invalide.';
            if ($recolte !== '' && $this->validDate($semis) && $recolte < $semis) $errors['date_recolte_prevue'] = 'La récolte prévue doit être après le semis.';
            if (!in_array($statut, self::STATUTS, true)) $errors['statut'] = 'Statut invalide.';

            if (!$errors) {
                $params = ['p' => $parcelleId, 'n' => $nom, 't' => $type, 's' => $semis, 'r' => ($recolte ?: null), 'st' => $statut];
                if ($id) {
                    $stmt = $this->db->prepare('UPDATE culture SET parcelle_id=:p, nom=:n, type_culture=:t, date_semis=:s, date_recolte_prevue=:r, statut=:st WHERE id=:id');
                    $params['id'] = $id;
                    $stmt->execute($params);
                    flash('Culture modifiée.');
                } else {
                    $stmt = $this->db->prepare('INSERT INTO culture (parcelle_id, nom, type_culture, date_semis, date_recolte_prevue, statut) VALUES (:p,:n,:t,:s,:r,:st)');
                    $stmt->execute($params);
                    flash('Culture ajoutée.');
                }
                redirect('cultures');
            }
        }
        $this->render('culture_form', compact('culture', 'parcelles', 'errors'));
    }

    /** DELETE culture en POST : les interventions associées sont supprimées en cascade. */
    public function cultureDelete(): void
    {
        $user = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('cultures');
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $this->db->prepare(
            'DELETE c FROM culture c
             INNER JOIN parcelle p ON p.id=c.parcelle_id
             INNER JOIN exploitation e ON e.id=p.exploitation_id
             WHERE c.id=:id AND e.agriculteur_id=:uid'
        );
        $stmt->execute(['id' => $id, 'uid' => $user->getId()]);
        flash($stmt->rowCount() ? 'Culture supprimée.' : 'Culture introuvable.', $stmt->rowCount() ? 'success' : 'danger');
        redirect('cultures');
    }

    /** READ interventions avec jointure culture -> parcelle -> exploitation. */
    public function interventions(): void
    {
        $user = $this->requireLogin();
        $cultureId = (int)($_GET['culture'] ?? 0);
        $culture = $this->findOwnedCulture($cultureId, $user->getId());
        if (!$culture) { flash('Culture introuvable.', 'danger'); redirect('cultures'); }
        $stmt = $this->db->prepare(
            'SELECT i.*, c.nom AS culture_nom
             FROM intervention i INNER JOIN culture c ON c.id=i.culture_id
             INNER JOIN parcelle p ON p.id=c.parcelle_id
             INNER JOIN exploitation e ON e.id=p.exploitation_id
             WHERE i.culture_id=:cid AND e.agriculteur_id=:uid
             ORDER BY i.date_intervention DESC, i.id DESC'
        );
        $stmt->execute(['cid' => $cultureId, 'uid' => $user->getId()]);
        $interventions = $stmt->fetchAll();
        $this->render('interventions', compact('culture', 'interventions'));
    }

    /** CREATE / UPDATE intervention. */
    public function interventionForm(): void
    {
        $user = $this->requireLogin();
        $cultureId = (int)($_GET['culture'] ?? $_POST['culture_id'] ?? 0);
        $culture = $this->findOwnedCulture($cultureId, $user->getId());
        if (!$culture) { flash('Culture introuvable.', 'danger'); redirect('cultures'); }
        $id = (int)($_GET['id'] ?? 0);
        $intervention = null;
        if ($id) {
            $stmt = $this->db->prepare('SELECT i.* FROM intervention i INNER JOIN culture c ON c.id=i.culture_id INNER JOIN parcelle p ON p.id=c.parcelle_id INNER JOIN exploitation e ON e.id=p.exploitation_id WHERE i.id=:id AND e.agriculteur_id=:uid');
            $stmt->execute(['id' => $id, 'uid' => $user->getId()]);
            $row = $stmt->fetch();
            if (!$row || (int)$row['culture_id'] !== $cultureId) { flash('Intervention introuvable.', 'danger'); redirect('interventions', ['culture' => $cultureId]); }
            $intervention = Intervention::fromArray($row);
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = (string)($_POST['type_intervention'] ?? '');
            $date = trim((string)($_POST['date_intervention'] ?? ''));
            $description = trim((string)($_POST['description'] ?? ''));
            $qRaw = trim(str_replace(',', '.', (string)($_POST['quantite'] ?? '')));
            $unite = trim((string)($_POST['unite'] ?? ''));
            if (!in_array($type, self::TYPES_INTERVENTION, true)) $errors['type_intervention'] = 'Choisissez un type d’intervention.';
            if (!$this->validDate($date) || $date < $culture->getDateSemis()) $errors['date_intervention'] = 'La date doit être valide et ne pas précéder le semis.';
            if (mb_strlen($description) < 5 || mb_strlen($description) > 500) $errors['description'] = 'La description doit contenir entre 5 et 500 caractères.';
            if ($qRaw !== '' && (!preg_match('/^\\d{1,8}(\\.\\d{1,2})?$/', $qRaw) || (float)$qRaw <= 0)) $errors['quantite'] = 'La quantité doit être un nombre positif.';
            if ($qRaw !== '' && ($unite === '' || mb_strlen($unite) > 30)) $errors['unite'] = 'Précisez une unité (30 caractères maximum).';
            if (!$id && $culture->getStatut() === 'terminee') $errors['general'] = 'Impossible d’ajouter une intervention à une culture terminée.';

            if (!$errors) {
                $params = ['c' => $cultureId, 't' => $type, 'd' => $date, 'desc' => $description, 'q' => ($qRaw !== '' ? $qRaw : null), 'u' => $unite];
                if ($id) {
                    $stmt = $this->db->prepare('UPDATE intervention SET type_intervention=:t, date_intervention=:d, description=:desc, quantite=:q, unite=:u WHERE id=:id AND culture_id=:c');
                    $params['id'] = $id;
                    $stmt->execute($params);
                    flash('Intervention modifiée.');
                } else {
                    $stmt = $this->db->prepare('INSERT INTO intervention (culture_id, type_intervention, date_intervention, description, quantite, unite) VALUES (:c,:t,:d,:desc,:q,:u)');
                    $stmt->execute($params);
                    flash('Intervention ajoutée.');
                }
                redirect('interventions', ['culture' => $cultureId]);
            }
        }
        $types = self::TYPES_INTERVENTION;
        $this->render('intervention_form', compact('culture', 'intervention', 'errors', 'types'));
    }

    /** DELETE intervention (POST uniquement). */
    public function interventionDelete(): void
    {
        $user = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('cultures');
        $id = (int)($_POST['id'] ?? 0);
        $cultureId = (int)($_POST['culture_id'] ?? 0);
        $stmt = $this->db->prepare(
            'DELETE i FROM intervention i
             INNER JOIN culture c ON c.id=i.culture_id
             INNER JOIN parcelle p ON p.id=c.parcelle_id
             INNER JOIN exploitation e ON e.id=p.exploitation_id
             WHERE i.id=:id AND i.culture_id=:cid AND e.agriculteur_id=:uid'
        );
        $stmt->execute(['id' => $id, 'cid' => $cultureId, 'uid' => $user->getId()]);
        flash($stmt->rowCount() ? 'Intervention supprimée.' : 'Intervention introuvable.', $stmt->rowCount() ? 'success' : 'danger');
        redirect('interventions', ['culture' => $cultureId]);
    }

    private function ownedParcelles(int $uid): array
    {
        $stmt = $this->db->prepare('SELECT p.id, p.nom, e.nom AS exploitation_nom FROM parcelle p INNER JOIN exploitation e ON e.id=p.exploitation_id WHERE e.agriculteur_id=:uid ORDER BY e.nom,p.nom');
        $stmt->execute(['uid' => $uid]);
        return $stmt->fetchAll();
    }

    private function parcelleBelongsTo(int $pid, int $uid): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM parcelle p INNER JOIN exploitation e ON e.id=p.exploitation_id WHERE p.id=:pid AND e.agriculteur_id=:uid');
        $stmt->execute(['pid' => $pid, 'uid' => $uid]);
        return (int)$stmt->fetchColumn() === 1;
    }

    private function findOwnedCulture(int $id, int $uid): ?Culture
    {
        $stmt = $this->db->prepare('SELECT c.* FROM culture c INNER JOIN parcelle p ON p.id=c.parcelle_id INNER JOIN exploitation e ON e.id=p.exploitation_id WHERE c.id=:id AND e.agriculteur_id=:uid');
        $stmt->execute(['id' => $id, 'uid' => $uid]);
        $row = $stmt->fetch();
        return $row ? Culture::fromArray($row) : null;
    }

    private function validDate(string $date): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}
