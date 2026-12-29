<?php
// config.php is replaced by helpers_communaute.php bridge (already loaded by CommunauteController)
// Keep this require_once for standalone compatibility
if (!class_exists('config')) {
    require_once __DIR__ . '/../helpers_communaute.php';
}
require_once __DIR__ . '/../Model/Publication.php';
require_once __DIR__ . '/ModerationIA.php';

class PublicationController
{
    public const DOSSIER_IMAGES = __DIR__ . '/../uploads/publications/';
    private const TRIS = [
        'recent'    => 'p.date_publication DESC',
        'utiles'    => 'nb_utile DESC, p.date_publication DESC',
        'adoptees'  => 'nb_adoptee DESC, p.date_publication DESC',
        'verifiees' => 'p.verifiee DESC, p.date_publication DESC',
    ];

    /** Requête de base : publication + catégorie + auteur + compteurs (jointures). */
    private function selectBase(): string
    {
        return "SELECT p.*, c.nom AS categorie, u." . COL_NOM_UTILISATEUR . " AS auteur,
                    (SELECT COUNT(*) FROM reaction r WHERE r.id_publication = p.id_publication AND r.type = 'utile') AS nb_utile,
                    (SELECT COUNT(*) FROM reaction r WHERE r.id_publication = p.id_publication AND r.type = 'adoptee') AS nb_adoptee,
                    (SELECT COUNT(*) FROM commentaire co WHERE co.id_publication = p.id_publication) AS nb_commentaires,
                    (SELECT COUNT(*) FROM signalement s WHERE s.id_publication = p.id_publication AND s.statut = 'en_attente') AS nb_signalements
                FROM publication p
                JOIN categorie c ON c.id_categorie = p.id_categorie
                LEFT JOIN " . TABLE_UTILISATEUR . " u ON u." . COL_ID_UTILISATEUR . " = p.id_utilisateur";
    }

    /** Front Office : publications visibles, avec recherche, filtre par catégorie et tri. */
    public function listPublicationsPubliees(?int $idCategorie = null, string $recherche = '', string $tri = 'recent'): array
    {
        $sql = $this->selectBase() . " WHERE p.statut = 'publiee'";
        $params = [];
        if ($idCategorie) {
            $sql .= ' AND p.id_categorie = :categorie';
            $params['categorie'] = $idCategorie;
        }
        if ($recherche !== '') {
            $sql .= ' AND (p.titre LIKE :q1 OR p.contenu LIKE :q2)';
            $params['q1'] = '%' . $recherche . '%';
            $params['q2'] = '%' . $recherche . '%';
        }
        $sql .= ' ORDER BY ' . (self::TRIS[$tri] ?? self::TRIS['recent']);

        $req = config::getConnexion()->prepare($sql);
        $req->execute($params);
        return $req->fetchAll();
    }

    /** Back Office : toutes les publications, filtrables par statut. */
    public function listToutesPublications(?string $statut = null): array
    {
        $sql = $this->selectBase();
        $params = [];
        if (in_array($statut, ['en_attente', 'publiee', 'refusee'], true)) {
            $sql .= ' WHERE p.statut = :statut';
            $params['statut'] = $statut;
        }
        $sql .= ' ORDER BY p.date_publication DESC';
        $req = config::getConnexion()->prepare($sql);
        $req->execute($params);
        return $req->fetchAll();
    }

    public function listPublicationsUtilisateur(int $idUtilisateur): array
    {
        $req = config::getConnexion()->prepare(
            $this->selectBase() . ' WHERE p.id_utilisateur = :id ORDER BY p.date_publication DESC'
        );
        $req->execute(['id' => $idUtilisateur]);
        return $req->fetchAll();
    }

    public function getPublication(int $id): ?array
    {
        $req = config::getConnexion()->prepare($this->selectBase() . ' WHERE p.id_publication = :id');
        $req->execute(['id' => $id]);
        $publication = $req->fetch();
        return $publication ?: null;
    }

    public function compterParStatut(): array
    {
        $resultat = ['en_attente' => 0, 'publiee' => 0, 'refusee' => 0];
        $lignes = config::getConnexion()
            ->query('SELECT statut, COUNT(*) AS nb FROM publication GROUP BY statut')
            ->fetchAll();
        foreach ($lignes as $ligne) {
            $resultat[$ligne['statut']] = (int) $ligne['nb'];
        }
        return $resultat;
    }

    /** Contrôle de saisie côté serveur. Retourne un tableau d'erreurs (vide si tout est correct). */
    public function valider(array $donnees): array
    {
        require_once __DIR__ . '/CategorieController.php';
        $erreurs = [];
        $titre = trim($donnees['titre'] ?? '');
        $contenu = trim($donnees['contenu'] ?? '');
        $idCategorie = (int) ($donnees['id_categorie'] ?? 0);

        if (mb_strlen($titre) < 5 || mb_strlen($titre) > 150) {
            $erreurs['titre'] = 'Le titre doit contenir entre 5 et 150 caractères.';
        }
        if (mb_strlen($contenu) < 20 || mb_strlen($contenu) > 5000) {
            $erreurs['contenu'] = 'La description doit contenir entre 20 et 5000 caractères.';
        }
        if ($idCategorie <= 0 || !(new CategorieController())->getCategorie($idCategorie)) {
            $erreurs['id_categorie'] = 'Choisissez une catégorie.';
        }
        return $erreurs;
    }

    /**
     * Enregistre l'image envoyée et retourne son nom de fichier (ou null si aucune image).
     * @throws InvalidArgumentException si le fichier n'est pas valide
     */
    public static function uploaderImage(?array $fichier): ?string
    {
        if (!$fichier || ($fichier['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException("Erreur lors de l'envoi de l'image.");
        }
        if ($fichier['size'] > 2 * 1024 * 1024) {
            throw new InvalidArgumentException("L'image ne doit pas dépasser 2 Mo.");
        }
        $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) || @getimagesize($fichier['tmp_name']) === false) {
            throw new InvalidArgumentException("Formats acceptés : JPG, PNG ou WEBP.");
        }
        if (!is_dir(self::DOSSIER_IMAGES)) {
            mkdir(self::DOSSIER_IMAGES, 0775, true);
        }
        $nom = uniqid('pub_', true) . '.' . $extension;
        if (!move_uploaded_file($fichier['tmp_name'], self::DOSSIER_IMAGES . $nom)) {
            throw new InvalidArgumentException("Impossible d'enregistrer l'image.");
        }
        return $nom;
    }

    public static function supprimerImage(?string $nom): void
    {
        if ($nom && is_file(self::DOSSIER_IMAGES . basename($nom))) {
            unlink(self::DOSSIER_IMAGES . basename($nom));
        }
    }

    /**
     * Ajoute une publication après analyse par le filtre IA.
     * @return array{id: int, statut: string, motif: ?string}
     */
    public function addPublication(Publication $publication): array
    {
        $analyse = ModerationIA::analyser($publication->getTitre(), $publication->getContenu());
        $db = config::getConnexion();
        $req = $db->prepare(
            'INSERT INTO publication (titre, contenu, image, date_publication, statut, verifiee, motif_ia, id_categorie, id_utilisateur)
             VALUES (:titre, :contenu, :image, :date, :statut, 0, :motif, :categorie, :utilisateur)'
        );
        $req->execute([
            'titre'       => $publication->getTitre(),
            'contenu'     => $publication->getContenu(),
            'image'       => $publication->getImage(),
            'date'        => date('Y-m-d H:i:s'),
            'statut'      => $analyse['statut'],
            'motif'       => $analyse['motif'],
            'categorie'   => $publication->getIdCategorie(),
            'utilisateur' => $publication->getIdUtilisateur(),
        ]);
        return ['id' => (int) $db->lastInsertId()] + $analyse;
    }

    /** Une publication modifiée repasse par le filtre IA et perd son badge « vérifiée ». */
    public function updatePublication(Publication $publication, int $id): array
    {
        $analyse = ModerationIA::analyser($publication->getTitre(), $publication->getContenu());
        $req = config::getConnexion()->prepare(
            'UPDATE publication
             SET titre = :titre, contenu = :contenu, image = :image, statut = :statut,
                 verifiee = 0, motif_ia = :motif, id_categorie = :categorie
             WHERE id_publication = :id'
        );
        $req->execute([
            'titre'     => $publication->getTitre(),
            'contenu'   => $publication->getContenu(),
            'image'     => $publication->getImage(),
            'statut'    => $analyse['statut'],
            'motif'     => $analyse['motif'],
            'categorie' => $publication->getIdCategorie(),
            'id'        => $id,
        ]);
        return ['id' => $id] + $analyse;
    }

    public function deletePublication(int $id): void
    {
        $publication = $this->getPublication($id);
        if (!$publication) {
            return;
        }
        $db = config::getConnexion();
        // Suppression explicite des éléments liés (en plus du ON DELETE CASCADE).
        foreach (['commentaire', 'reaction', 'signalement'] as $table) {
            $db->prepare("DELETE FROM $table WHERE id_publication = :id")->execute(['id' => $id]);
        }
        $db->prepare('DELETE FROM publication WHERE id_publication = :id')->execute(['id' => $id]);
        self::supprimerImage($publication['image']);
    }

    /** Back Office : publier / refuser une publication. */
    public function changerStatut(int $id, string $statut, ?string $motif = null): void
    {
        if (!in_array($statut, ['en_attente', 'publiee', 'refusee'], true)) {
            return;
        }
        $req = config::getConnexion()->prepare(
            'UPDATE publication SET statut = :statut, motif_ia = :motif WHERE id_publication = :id'
        );
        $req->execute(['statut' => $statut, 'motif' => $motif, 'id' => $id]);
    }

    /** Expert : ajoute ou retire le badge « Pratique vérifiée ». Une pratique vérifiée est publiée. */
    public function basculerVerification(int $id): void
    {
        $req = config::getConnexion()->prepare(
            "UPDATE publication
             SET statut = CASE WHEN verifiee = 0 THEN 'publiee' ELSE statut END,
                 motif_ia = CASE WHEN verifiee = 0 THEN NULL ELSE motif_ia END,
                 verifiee = 1 - verifiee
             WHERE id_publication = :id"
            // verifiee est modifié en DERNIER : MySQL évalue les SET de gauche à droite.
        );
        $req->execute(['id' => $id]);
    }

    /** Back Office : chiffres pour la page Statistiques. */
    public function statistiques(): array
    {
        $db = config::getConnexion();
        $totaux = $db->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(CASE WHEN statut = 'publiee' THEN 1 ELSE 0 END), 0) AS publiees,
                    COALESCE(SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END), 0) AS en_attente,
                    COALESCE(SUM(CASE WHEN statut = 'refusee' THEN 1 ELSE 0 END), 0) AS refusees,
                    COALESCE(SUM(verifiee), 0) AS verifiees
             FROM publication"
        )->fetch();

        $parCategorie = $db->query(
            "SELECT c.nom, COUNT(p.id_publication) AS nb
             FROM categorie c
             LEFT JOIN publication p ON p.id_categorie = c.id_categorie AND p.statut = 'publiee'
             GROUP BY c.id_categorie, c.nom
             ORDER BY nb DESC, c.nom"
        )->fetchAll();

        $adoptions = (int) $db->query("SELECT COUNT(*) FROM reaction WHERE type = 'adoptee'")->fetchColumn();
        $commentaires = (int) $db->query('SELECT COUNT(*) FROM commentaire')->fetchColumn();

        $top = $db->query(
            $this->selectBase() . " WHERE p.statut = 'publiee' ORDER BY nb_adoptee DESC, nb_utile DESC LIMIT 5"
        )->fetchAll();

        return [
            'totaux'        => array_map('intval', $totaux),
            'par_categorie' => $parCategorie,
            'adoptions'     => $adoptions,
            'commentaires'  => $commentaires,
            'top_adoptees'  => $top,
        ];
    }
}
