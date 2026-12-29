<?php
/**
 * CommunauteAdminController — Back Office : modération des publications,
 * gestion des catégories et traitement des signalements.
 */

// Chargement des dépendances du module communauté
require_once __DIR__ . '/../../../../frontoffice/communaute/helpers_communaute.php';
require_once __DIR__ . '/../../../../frontoffice/communaute/Controller/PublicationController.php';
require_once __DIR__ . '/../../../../frontoffice/communaute/Controller/CategorieController.php';
require_once __DIR__ . '/../../../../frontoffice/communaute/Controller/SignalementController.php';
require_once __DIR__ . '/../../../../frontoffice/communaute/Model/Publication.php';
require_once __DIR__ . '/../../../../frontoffice/communaute/Model/Categorie.php';

class CommunauteAdminController extends Controller
{
    private PublicationController $pubCtrl;
    private CategorieController   $catCtrl;
    private SignalementController $sigCtrl;

    public function __construct()
    {
        $this->pubCtrl = new PublicationController();
        $this->catCtrl = new CategorieController();
        $this->sigCtrl = new SignalementController();
    }

    /** Liste des publications avec modération. */
    public function publications(): void
    {
        $this->requireAdmin();
        $statut = $_GET['statut'] ?? 'en_attente';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id_publication'] ?? 0);
            switch ($_POST['action'] ?? '') {
                case 'publier':
                    $this->pubCtrl->changerStatut($id, 'publiee');
                    flash('Publication validée et mise en ligne.');
                    break;
                case 'refuser':
                    $this->pubCtrl->changerStatut($id, 'refusee', 'Refusée par un modérateur.');
                    flash('Publication refusée.', 'warning');
                    break;
                case 'verifier':
                    $this->pubCtrl->basculerVerification($id);
                    flash('Badge « Pratique vérifiée » mis à jour.');
                    break;
                case 'supprimer':
                    $this->pubCtrl->deletePublication($id);
                    flash('Publication supprimée.', 'warning');
                    break;
            }
            redirect('communaute-publications-bo', ['statut' => $statut]);
        }

        $compteurs   = $this->pubCtrl->compterParStatut();
        $publications = $this->pubCtrl->listToutesPublications($statut === 'toutes' ? null : $statut);
        $this->render('communaute-publications', compact('publications', 'compteurs', 'statut'), 'Modération publications', 'communaute-publications');
    }

    /** Statistiques communauté. */
    public function statistiques(): void
    {
        $this->requireAdmin();
        $stats = $this->pubCtrl->statistiques();
        $this->render('communaute-statistiques', compact('stats'), 'Statistiques communauté', 'communaute-stats');
    }

    /** Signalements. */
    public function signalements(): void
    {
        $this->requireAdmin();
        $statut = $_GET['statut'] ?? 'en_attente';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id_signalement'] ?? 0);
            switch ($_POST['action'] ?? '') {
                case 'masquer':
                    $this->sigCtrl->masquerPublication($id);
                    flash('Publication masquée et signalements traités.');
                    break;
                case 'rejeter':
                    $this->sigCtrl->rejeterSignalement($id);
                    flash('Signalement rejeté : publication reste en ligne.', 'info');
                    break;
                case 'supprimer':
                    $this->sigCtrl->deleteSignalement($id);
                    flash('Signalement supprimé.', 'warning');
                    break;
            }
            redirect('communaute-signalements-bo', ['statut' => $statut]);
        }

        $signalements = $this->sigCtrl->listSignalements($statut === 'tous' ? null : $statut);
        $nbEnAttente  = $this->sigCtrl->compterEnAttente();
        $this->render('communaute-signalements', compact('signalements', 'statut', 'nbEnAttente'), 'Signalements', 'communaute-signalements');
    }

    /** Catégories CRUD. */
    public function categories(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'supprimer') {
                $ok = $this->catCtrl->deleteCategorie((int)($_POST['id_categorie'] ?? 0));
                flash($ok ? 'Catégorie supprimée.' : 'Impossible de supprimer : des publications utilisent cette catégorie.', $ok ? 'success' : 'danger');
            } elseif (in_array($action, ['ajouter', 'modifier'], true)) {
                $donnees = ['nom' => trim($_POST['nom'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
                $id = (int)($_POST['id_categorie'] ?? 0);
                $erreurs = $this->catCtrl->valider($donnees, $id ?: null);
                if (!$erreurs) {
                    $obj = new Categorie($donnees['nom'], $donnees['description']);
                    if ($id) { $this->catCtrl->updateCategorie($obj, $id); flash('Catégorie modifiée.'); }
                    else     { $this->catCtrl->addCategorie($obj);         flash('Catégorie ajoutée.'); }
                } else {
                    flash(implode(' ', $erreurs), 'danger');
                }
            }
            redirect('communaute-categories-bo');
        }

        $categories = $this->catCtrl->listCategories();
        $this->render('communaute-categories', compact('categories'), 'Catégories', 'communaute-categories');
    }
}
