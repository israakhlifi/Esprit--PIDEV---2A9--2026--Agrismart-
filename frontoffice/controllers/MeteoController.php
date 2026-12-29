<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/ExploitationController.php';
require_once __DIR__ . '/../../core/MeteoService.php';

/** Module Météo (Membre 3) : prévisions 7 jours, alertes agricoles et conseil d'irrigation (logique dans core/MeteoService.php). */
class MeteoController extends Controller
{
    public function index(): void
    {
        $user = $this->requireLogin();
        $exploitations = (new ExploitationController())->listFor($user->getId());

        // Exploitation choisie : ?exploitation=ID (doit appartenir à l'agriculteur), sinon la première.
        $selected = null;
        $wanted = (int) ($_GET['exploitation'] ?? 0);
        foreach ($exploitations as $ex) {
            if ($wanted === $ex->getId() || ($selected === null && !$wanted)) {
                $selected = $ex;
            }
        }
        if ($wanted && $selected === null) {
            flash('Exploitation introuvable.', 'danger');
            redirect('meteo');
        }

        $meteo = null;
        $error = null;
        $place = null;
        $alerts = [];
        $advice = [];
        if ($selected) {
            try {
                $place = MeteoService::geocode($selected->getLocalisation(), $user->getRegion());
                if ($place === null) {
                    $error = "Impossible de localiser « " . $selected->getLocalisation()
                           . " ». Précisez le nom de la ville ou du gouvernorat dans l'exploitation.";
                } else {
                    $meteo = MeteoService::forecast($place['latitude'], $place['longitude']);
                    $alerts = MeteoService::buildAlerts($meteo['days']);
                    $advice = MeteoService::buildAdvice($meteo['days']);
                }
            } catch (RuntimeException $e) {
                $error = "Le service météo est momentanément indisponible. Réessayez dans quelques instants.";
            }
        }

        $this->render('meteo', compact('exploitations', 'selected', 'place', 'meteo', 'alerts', 'advice', 'error'));
    }
}
