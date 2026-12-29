<?php
if (!class_exists('config')) { require_once __DIR__ . '/../helpers_communaute.php'; }
require_once __DIR__ . '/../Model/Reaction.php';

class ReactionController
{
    /** Ajoute la réaction si elle n'existe pas, la retire sinon (bouton on/off). */
    public function basculerReaction(Reaction $reaction): void
    {
        if (!in_array($reaction->getType(), Reaction::TYPES, true)) {
            return;
        }
        $db = config::getConnexion();
        $params = [
            'publication' => $reaction->getIdPublication(),
            'utilisateur' => $reaction->getIdUtilisateur(),
            'type'        => $reaction->getType(),
        ];
        $req = $db->prepare(
            'DELETE FROM reaction WHERE id_publication = :publication AND id_utilisateur = :utilisateur AND type = :type'
        );
        $req->execute($params);
        if ($req->rowCount() === 0) {
            $db->prepare(
                'INSERT INTO reaction (type, date_reaction, id_publication, id_utilisateur)
                 VALUES (:type, :date, :publication, :utilisateur)'
            )->execute($params + ['date' => date('Y-m-d H:i:s')]);
        }
    }

    /** Types de réaction déjà donnés par l'utilisateur sur une publication. */
    public function reactionsUtilisateur(int $idPublication, int $idUtilisateur): array
    {
        $req = config::getConnexion()->prepare(
            'SELECT type FROM reaction WHERE id_publication = :publication AND id_utilisateur = :utilisateur'
        );
        $req->execute(['publication' => $idPublication, 'utilisateur' => $idUtilisateur]);
        return $req->fetchAll(PDO::FETCH_COLUMN);
    }
}
