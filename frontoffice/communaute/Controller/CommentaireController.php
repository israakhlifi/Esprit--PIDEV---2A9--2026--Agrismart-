<?php
if (!class_exists('config')) { require_once __DIR__ . '/../helpers_communaute.php'; }
require_once __DIR__ . '/../Model/Commentaire.php';
require_once __DIR__ . '/ModerationIA.php';

class CommentaireController
{
    public function listCommentaires(int $idPublication): array
    {
        $req = config::getConnexion()->prepare(
            "SELECT co.*, u." . COL_NOM_UTILISATEUR . " AS auteur
             FROM commentaire co
             LEFT JOIN " . TABLE_UTILISATEUR . " u ON u." . COL_ID_UTILISATEUR . " = co.id_utilisateur
             WHERE co.id_publication = :id
             ORDER BY co.date_commentaire ASC"
        );
        $req->execute(['id' => $idPublication]);
        return $req->fetchAll();
    }

    /**
     * Ajoute un commentaire après contrôle de saisie et filtre IA.
     * @return ?string null si ajouté, sinon le message d'erreur
     */
    public function addCommentaire(Commentaire $commentaire): ?string
    {
        $contenu = trim($commentaire->getContenu());
        if (mb_strlen($contenu) < 2 || mb_strlen($contenu) > 1000) {
            return 'Le commentaire doit contenir entre 2 et 1000 caractères.';
        }
        $refus = ModerationIA::analyserCommentaire($contenu);
        if ($refus !== null) {
            return 'Commentaire refusé par le filtre IA : ' . $refus;
        }
        $req = config::getConnexion()->prepare(
            'INSERT INTO commentaire (contenu, date_commentaire, id_publication, id_utilisateur)
             VALUES (:contenu, :date, :publication, :utilisateur)'
        );
        $req->execute([
            'contenu'     => $contenu,
            'date'        => date('Y-m-d H:i:s'),
            'publication' => $commentaire->getIdPublication(),
            'utilisateur' => $commentaire->getIdUtilisateur(),
        ]);
        return null;
    }

    /** Seul l'auteur du commentaire peut le supprimer. */
    public function deleteCommentaire(int $idCommentaire, int $idUtilisateur): bool
    {
        $req = config::getConnexion()->prepare(
            'DELETE FROM commentaire WHERE id_commentaire = :id AND id_utilisateur = :utilisateur'
        );
        $req->execute(['id' => $idCommentaire, 'utilisateur' => $idUtilisateur]);
        return $req->rowCount() > 0;
    }
}
