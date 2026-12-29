<?php
if (!class_exists('config')) { require_once __DIR__ . '/../helpers_communaute.php'; }
require_once __DIR__ . '/../Model/Categorie.php';

class CategorieController
{
    public function listCategories(): array
    {
        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM publication p WHERE p.id_categorie = c.id_categorie) AS nb_publications
                FROM categorie c
                ORDER BY c.nom";
        return config::getConnexion()->query($sql)->fetchAll();
    }

    public function getCategorie(int $id): ?array
    {
        $req = config::getConnexion()->prepare('SELECT * FROM categorie WHERE id_categorie = :id');
        $req->execute(['id' => $id]);
        $categorie = $req->fetch();
        return $categorie ?: null;
    }

    public function nomExiste(string $nom, ?int $saufId = null): bool
    {
        $req = config::getConnexion()->prepare(
            'SELECT COUNT(*) FROM categorie WHERE LOWER(nom) = LOWER(:nom) AND id_categorie <> :id'
        );
        $req->execute(['nom' => $nom, 'id' => $saufId ?? 0]);
        return (int) $req->fetchColumn() > 0;
    }

    /** Contrôle de saisie côté serveur. Retourne un tableau d'erreurs (vide si tout est correct). */
    public function valider(array $donnees, ?int $saufId = null): array
    {
        $erreurs = [];
        $nom = trim($donnees['nom'] ?? '');
        $description = trim($donnees['description'] ?? '');

        if (mb_strlen($nom) < 3 || mb_strlen($nom) > 100) {
            $erreurs['nom'] = 'Le nom doit contenir entre 3 et 100 caractères.';
        } elseif (!preg_match('/^[\p{L}\s\'&,-]+$/u', $nom)) {
            $erreurs['nom'] = 'Le nom ne doit contenir que des lettres.';
        } elseif ($this->nomExiste($nom, $saufId)) {
            $erreurs['nom'] = 'Cette catégorie existe déjà.';
        }
        if (mb_strlen($description) > 255) {
            $erreurs['description'] = 'La description ne doit pas dépasser 255 caractères.';
        }
        return $erreurs;
    }

    public function addCategorie(Categorie $categorie): void
    {
        $req = config::getConnexion()->prepare(
            'INSERT INTO categorie (nom, description) VALUES (:nom, :description)'
        );
        $req->execute([
            'nom'         => $categorie->getNom(),
            'description' => $categorie->getDescription(),
        ]);
    }

    public function updateCategorie(Categorie $categorie, int $id): void
    {
        $req = config::getConnexion()->prepare(
            'UPDATE categorie SET nom = :nom, description = :description WHERE id_categorie = :id'
        );
        $req->execute([
            'nom'         => $categorie->getNom(),
            'description' => $categorie->getDescription(),
            'id'          => $id,
        ]);
    }

    /** Refuse la suppression si la catégorie contient encore des publications. */
    public function deleteCategorie(int $id): bool
    {
        $db = config::getConnexion();
        $req = $db->prepare('SELECT COUNT(*) FROM publication WHERE id_categorie = :id');
        $req->execute(['id' => $id]);
        if ((int) $req->fetchColumn() > 0) {
            return false;
        }
        $db->prepare('DELETE FROM categorie WHERE id_categorie = :id')->execute(['id' => $id]);
        return true;
    }
}
