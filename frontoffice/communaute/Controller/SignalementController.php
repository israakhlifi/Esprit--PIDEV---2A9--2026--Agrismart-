<?php
if (!class_exists('config')) { require_once __DIR__ . '/../helpers_communaute.php'; }
require_once __DIR__ . '/../Model/Signalement.php';

class SignalementController
{
    /**
     * @return ?string null si le signalement est enregistré, sinon le message d'erreur
     */
    public function addSignalement(Signalement $signalement): ?string
    {
        if (!in_array($signalement->getMotif(), Signalement::MOTIFS, true)) {
            return 'Choisissez un motif de signalement.';
        }
        $db = config::getConnexion();
        $req = $db->prepare(
            "SELECT COUNT(*) FROM signalement
             WHERE id_publication = :publication AND id_utilisateur = :utilisateur AND statut = 'en_attente'"
        );
        $req->execute([
            'publication' => $signalement->getIdPublication(),
            'utilisateur' => $signalement->getIdUtilisateur(),
        ]);
        if ((int) $req->fetchColumn() > 0) {
            return 'Vous avez déjà signalé cette publication.';
        }
        $db->prepare(
            'INSERT INTO signalement (motif, date_signalement, statut, id_publication, id_utilisateur)
             VALUES (:motif, :date, :statut, :publication, :utilisateur)'
        )->execute([
            'motif'       => $signalement->getMotif(),
            'date'        => date('Y-m-d H:i:s'),
            'statut'      => 'en_attente',
            'publication' => $signalement->getIdPublication(),
            'utilisateur' => $signalement->getIdUtilisateur(),
        ]);
        return null;
    }

    public function listSignalements(?string $statut = null): array
    {
        $sql = "SELECT s.*, p.titre, p.statut AS statut_publication, u." . COL_NOM_UTILISATEUR . " AS auteur
                FROM signalement s
                JOIN publication p ON p.id_publication = s.id_publication
                LEFT JOIN " . TABLE_UTILISATEUR . " u ON u." . COL_ID_UTILISATEUR . " = s.id_utilisateur";
        $params = [];
        if (in_array($statut, ['en_attente', 'traite', 'rejete'], true)) {
            $sql .= ' WHERE s.statut = :statut';
            $params['statut'] = $statut;
        }
        $sql .= ' ORDER BY s.date_signalement DESC';
        $req = config::getConnexion()->prepare($sql);
        $req->execute($params);
        return $req->fetchAll();
    }

    public function compterEnAttente(): int
    {
        return (int) config::getConnexion()
            ->query("SELECT COUNT(*) FROM signalement WHERE statut = 'en_attente'")
            ->fetchColumn();
    }

    /** Signalement justifié : la publication est masquée et tous ses signalements sont traités. */
    public function masquerPublication(int $idSignalement): void
    {
        $db = config::getConnexion();
        $req = $db->prepare('SELECT id_publication, motif FROM signalement WHERE id_signalement = :id');
        $req->execute(['id' => $idSignalement]);
        $signalement = $req->fetch();
        if (!$signalement) {
            return;
        }
        $db->prepare(
            "UPDATE publication SET statut = 'refusee', motif_ia = :motif WHERE id_publication = :publication"
        )->execute([
            'motif'       => 'Masquée suite à un signalement : ' . $signalement['motif'],
            'publication' => $signalement['id_publication'],
        ]);
        $db->prepare(
            "UPDATE signalement SET statut = 'traite' WHERE id_publication = :publication AND statut = 'en_attente'"
        )->execute(['publication' => $signalement['id_publication']]);
    }

    /** Signalement non justifié : la publication reste en ligne. */
    public function rejeterSignalement(int $idSignalement): void
    {
        config::getConnexion()
            ->prepare("UPDATE signalement SET statut = 'rejete' WHERE id_signalement = :id")
            ->execute(['id' => $idSignalement]);
    }

    public function deleteSignalement(int $idSignalement): void
    {
        config::getConnexion()
            ->prepare('DELETE FROM signalement WHERE id_signalement = :id')
            ->execute(['id' => $idSignalement]);
    }
}
