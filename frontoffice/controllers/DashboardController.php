<?php
require_once __DIR__ . '/ExploitationController.php';
require_once __DIR__ . '/RendezVousController.php';

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = $this->requireLogin();

        // Exploitations & parcelles
        $exploitations = (new ExploitationController())->listFor($user->getId());
        $nbParcelles = 0;
        $surface = 0.0;
        foreach ($exploitations as $ex) {
            $nbParcelles += count($ex->getParcelles());
            $surface += $ex->calculerSurface();
        }

        // Alertes RDV proches (dans les 48 h) et RDV en retard
        $rendezVous  = (new RendezVousController())->listFor($user->getId());
        $rdvUrgents  = array_filter($rendezVous, fn($rdv) => $rdv->estUrgent());
        $rdvEnRetard = array_filter($rendezVous, fn($rdv) => $rdv->estEnRetard());

        $this->render('dashboard', compact('user', 'exploitations', 'nbParcelles', 'surface', 'rdvUrgents', 'rdvEnRetard'));
    }
}
