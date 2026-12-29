<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../core/MeteoService.php';

/** Back Office : météo de toutes les exploitations (administrateur). Logique météo dans core/MeteoService.php. */
class MeteoAdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $db = Database::getConnexion();
        $exploitations = $db->query('SELECT e.id, e.nom, e.localisation, u.nom AS agriculteur_nom, u.region AS agriculteur_region
            FROM exploitation e INNER JOIN utilisateur u ON u.id = e.agriculteur_id ORDER BY u.nom, e.nom')->fetchAll();

        $selected = null;
        $wanted = (int) ($_GET['exploitation'] ?? 0);
        foreach ($exploitations as $ex) {
            if ($wanted === (int) $ex['id'] || ($selected === null && !$wanted)) {
                $selected = $ex;
            }
        }
        if ($wanted && $selected === null) {
            flash('Exploitation introuvable.', 'danger');
            redirect('meteo-bo');
        }

        $meteo = null; $place = null; $error = null; $alerts = []; $advice = [];
        if ($selected) {
            try {
                $place = MeteoService::geocode((string) $selected['localisation'], (string) $selected['agriculteur_region']);
                if ($place === null) {
                    $error = "Impossible de localiser « " . $selected['localisation'] . " ».";
                } else {
                    $meteo = MeteoService::forecast($place['latitude'], $place['longitude']);
                    $alerts = MeteoService::buildAlerts($meteo['days']);
                    $advice = MeteoService::buildAdvice($meteo['days']);
                }
            } catch (RuntimeException $e) {
                $error = "Le service météo est momentanément indisponible. Réessayez dans quelques instants.";
            }
        }
        $this->render('meteo-bo', compact('exploitations', 'selected', 'place', 'meteo', 'alerts', 'advice', 'error'), 'Météo', 'meteo-bo');
    }
}
