<?php
/**
 * CommunauteController — Adaptateur entre le routeur d'Israa et le module Communauté.
 * Il initialise les dépendances du module communauté, traite les actions POST,
 * puis délègue l'affichage à des vues qui utilisent le template d'Israa (navbar/footer Bootstrap).
 */

// Dépendances du module communauté
require_once __DIR__ . '/../communaute/helpers_communaute.php';
require_once __DIR__ . '/../communaute/Controller/PublicationController.php';
require_once __DIR__ . '/../communaute/Controller/CategorieController.php';
require_once __DIR__ . '/../communaute/Controller/CommentaireController.php';
require_once __DIR__ . '/../communaute/Controller/ReactionController.php';
require_once __DIR__ . '/../communaute/Controller/SignalementController.php';
require_once __DIR__ . '/../communaute/Model/Publication.php';
require_once __DIR__ . '/../communaute/Model/Commentaire.php';
require_once __DIR__ . '/../communaute/Model/Reaction.php';
require_once __DIR__ . '/../communaute/Model/Signalement.php';

class CommunauteController extends Controller
{
    private PublicationController $pubCtrl;
    private CategorieController   $catCtrl;

    public function __construct()
    {
        $this->pubCtrl = new PublicationController();
        $this->catCtrl = new CategorieController();
    }

    /** Page principale : liste des publications. */
    public function index(): void
    {
        $idCategorie = (isset($_GET['categorie']) && ctype_digit($_GET['categorie']))
            ? (int) $_GET['categorie'] : null;
        $recherche = trim($_GET['q'] ?? '');
        $tri       = $_GET['tri'] ?? 'recent';

        $publications = $this->pubCtrl->listPublicationsPubliees($idCategorie, $recherche, $tri);
        $categories   = $this->catCtrl->listCategories();

        $this->render('communaute/communaute', compact('publications', 'categories', 'idCategorie', 'recherche', 'tri'));
    }

    /** Détail d'une publication + commentaires + réactions. */
    public function show(): void
    {
        $id         = (int) ($_GET['id'] ?? 0);
        $utilisateur = $this->currentUserId();
        $pubCtrl     = $this->pubCtrl;
        $publication = $id > 0 ? $pubCtrl->getPublication($id) : null;

        $estAuteur = $publication && (int) $publication['id_utilisateur'] === $utilisateur;
        if (!$publication || ($publication['statut'] !== 'publiee' && !$estAuteur)) {
            http_response_code(404);
            $this->render('communaute/404_pub');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $publication['statut'] === 'publiee') {
            $action          = $_POST['action'] ?? '';
            $commentaireCtrl = new CommentaireController();
            $reactionCtrl    = new ReactionController();
            $signalementCtrl = new SignalementController();

            if ($action === 'reagir') {
                $reactionCtrl->basculerReaction(new Reaction($_POST['type'] ?? '', $id, $utilisateur));
            } elseif ($action === 'commenter') {
                $erreur = $commentaireCtrl->addCommentaire(new Commentaire($_POST['contenu'] ?? '', $id, $utilisateur));
                flash($erreur ?: 'Votre commentaire a été ajouté.', $erreur ? 'danger' : 'success');
                redirect('communaute-publication', ['id' => $id]);
            } elseif ($action === 'supprimer_commentaire') {
                $ok = $commentaireCtrl->deleteCommentaire((int)($_POST['id_commentaire'] ?? 0), $utilisateur);
                flash($ok ? 'Commentaire supprimé.' : 'Vous ne pouvez supprimer que vos propres commentaires.', $ok ? 'success' : 'danger');
                redirect('communaute-publication', ['id' => $id]);
            } elseif ($action === 'signaler') {
                $erreur = $signalementCtrl->addSignalement(new Signalement($_POST['motif'] ?? '', $id, $utilisateur));
                flash($erreur ?: 'Signalement transmis aux modérateurs.', $erreur ? 'danger' : 'success');
            }
            redirect('communaute-publication', ['id' => $id]);
        }

        $commentaireCtrl = new CommentaireController();
        $reactionCtrl    = new ReactionController();
        $commentaires    = $commentaireCtrl->listCommentaires($id);
        $mesReactions    = $reactionCtrl->reactionsUtilisateur($id, $utilisateur);

        $this->render('communaute/publication', compact('publication', 'commentaires', 'mesReactions', 'estAuteur', 'id', 'utilisateur'));
    }

    /** Formulaire d'ajout de publication. */
    public function ajouter(): void
    {
        $this->requireLogin();
        $categories = $this->catCtrl->listCategories();
        $valeurs    = [];
        $erreurs    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valeurs = [
                'titre'        => trim($_POST['titre'] ?? ''),
                'contenu'      => trim($_POST['contenu'] ?? ''),
                'id_categorie' => (int) ($_POST['id_categorie'] ?? 0),
            ];
            $erreurs = $this->pubCtrl->valider($valeurs);

            $image = null;
            if (!$erreurs) {
                try {
                    $image = $this->uploaderImageCommunaute($_FILES['image'] ?? null);
                } catch (InvalidArgumentException $ex) {
                    $erreurs['image'] = $ex->getMessage();
                }
            }

            if (!$erreurs) {
                $pub     = new Publication($valeurs['titre'], $valeurs['contenu'], $valeurs['id_categorie'], $this->currentUserId(), $image);
                $resultat = $this->pubCtrl->addPublication($pub);
                $this->flashModeration($resultat);
                if ($resultat['statut'] === 'publiee') {
                    redirect('communaute-publication', ['id' => $resultat['id']]);
                } else {
                    redirect('communaute-mes');
                }
            }
        }

        $libelleBouton = 'Publier';
        $this->render('communaute/ajouter_publication', compact('categories', 'valeurs', 'erreurs', 'libelleBouton'));
    }

    /** Formulaire de modification. */
    public function modifier(): void
    {
        $this->requireLogin();
        $id       = (int) ($_GET['id'] ?? 0);
        $existante = $id > 0 ? $this->pubCtrl->getPublication($id) : null;

        if (!$existante || (int) $existante['id_utilisateur'] !== $this->currentUserId()) {
            flash('Publication introuvable ou vous n\'en êtes pas l\'auteur.', 'danger');
            redirect('communaute-mes');
        }

        $categories   = $this->catCtrl->listCategories();
        $valeurs      = $existante;
        $erreurs      = [];
        $imageActuelle = $existante['image'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valeurs = [
                'titre'        => trim($_POST['titre'] ?? ''),
                'contenu'      => trim($_POST['contenu'] ?? ''),
                'id_categorie' => (int) ($_POST['id_categorie'] ?? 0),
            ];
            $erreurs = $this->pubCtrl->valider($valeurs);

            $nouvelleImage = null;
            if (!$erreurs) {
                try {
                    $nouvelleImage = $this->uploaderImageCommunaute($_FILES['image'] ?? null);
                } catch (InvalidArgumentException $ex) {
                    $erreurs['image'] = $ex->getMessage();
                }
            }

            if (!$erreurs) {
                $image = $imageActuelle;
                if ($nouvelleImage || !empty($_POST['supprimer_image'])) {
                    $this->supprimerImageCommunaute($imageActuelle);
                    $image = $nouvelleImage;
                }
                $pub = new Publication($valeurs['titre'], $valeurs['contenu'], $valeurs['id_categorie'], $this->currentUserId(), $image, $id);
                $resultat = $this->pubCtrl->updatePublication($pub, $id);
                $this->flashModeration($resultat);
                if ($resultat['statut'] === 'publiee') {
                    redirect('communaute-publication', ['id' => $id]);
                } else {
                    redirect('communaute-mes');
                }
            }
        }

        $libelleBouton = 'Enregistrer les modifications';
        $this->render('communaute/modifier_publication', compact('id', 'existante', 'categories', 'valeurs', 'erreurs', 'imageActuelle', 'libelleBouton'));
    }

    /** Mes publications. */
    public function mes(): void
    {
        $this->requireLogin();
        $utilisateur = $this->currentUserId();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $pid = (int) ($_POST['id_publication'] ?? 0);
            $pub = $this->pubCtrl->getPublication($pid);
            if ($pub && (int) $pub['id_utilisateur'] === $utilisateur) {
                $this->pubCtrl->deletePublication($pid);
                flash('Publication supprimée.');
            } else {
                flash('Suppression impossible.', 'danger');
            }
            redirect('communaute-mes');
        }

        $publications = $this->pubCtrl->listPublicationsUtilisateur($utilisateur);
        $this->render('communaute/mes_publications', compact('publications'));
    }

    // ---- helpers privés ----

    /** ID de l'utilisateur connecté (utilise la session d'Israa en priorité, sinon 1 par défaut). */
    private function currentUserId(): int
    {
        $user = currentUser();
        return $user ? $user->getId() : (int) ($_SESSION['id_utilisateur'] ?? 1);
    }

    /** Upload d'image vers le dossier communauté intégré. */
    private function uploaderImageCommunaute(?array $fichier): ?string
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
        $ext = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || @getimagesize($fichier['tmp_name']) === false) {
            throw new InvalidArgumentException("Formats acceptés : JPG, PNG ou WEBP.");
        }
        $dir = COMMUNAUTE_UPLOADS_DIR;
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $nom = uniqid('pub_', true) . '.' . $ext;
        if (!move_uploaded_file($fichier['tmp_name'], $dir . $nom)) {
            throw new InvalidArgumentException("Impossible d'enregistrer l'image.");
        }
        return $nom;
    }

    private function supprimerImageCommunaute(?string $nom): void
    {
        if ($nom) {
            $f = COMMUNAUTE_UPLOADS_DIR . basename($nom);
            if (is_file($f)) {
                unlink($f);
            }
        }
    }

    private function flashModeration(array $resultat): void
    {
        if ($resultat['statut'] === 'publiee') {
            flash('Votre pratique est publiée. Merci pour le partage !');
        } elseif ($resultat['statut'] === 'en_attente') {
            flash(($resultat['motif'] ?? '') . ' Elle sera visible après validation.', 'info');
        } else {
            flash('Publication refusée par le filtre IA : ' . ($resultat['motif'] ?? '') . ' Modifiez-la pour la resoumettre.', 'danger');
        }
    }
}
