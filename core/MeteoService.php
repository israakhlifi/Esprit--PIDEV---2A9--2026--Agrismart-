<?php
/**
 * core/MeteoService.php - service météo partagé par le Front Office et le Back Office.
 * Source : Open-Meteo (gratuit, sans clé API). Appels faits côté SERVEUR (cURL) : la Content-Security-Policy du site
 * n'a donc pas besoin d'être assouplie ; réponses mises en cache 30 min (fichier temporaire).
 */
class MeteoService
{
    private const GEOCODE_URL  = 'https://geocoding-api.open-meteo.com/v1/search';
    private const FORECAST_URL = 'https://api.open-meteo.com/v1/forecast';
    private const CACHE_TTL    = 1800;   // secondes
    private const TIMEOUT      = 6;      // secondes (connexion + réponse)

    // Seuils des alertes agricoles
    private const SEUIL_GEL      = 2.0;   // °C (minimale)
    private const SEUIL_CHALEUR  = 38.0;  // °C (maximale)
    private const SEUIL_VENT     = 40.0;  // km/h
    private const SEUIL_PLUIE    = 20.0;  // mm / jour

    // ------------------------------------------------------------------ Appels API (avec cache)

    /** Localise un texte libre (« Route de Sfax, Sidi Bouzid ») : essaie le texte entier, puis chaque segment, puis la région. */
    public static function geocode(string $localisation, string $region = ''): ?array
    {
        $candidates = [trim($localisation)];
        $parts = array_map('trim', explode(',', $localisation));
        foreach (array_reverse($parts) as $p) {
            $candidates[] = $p;
        }
        if ($region !== '') {
            $candidates[] = $region;
        }
        foreach (array_unique(array_filter($candidates)) as $name) {
            $data = self::httpJson(self::GEOCODE_URL, [
                'name' => mb_substr($name, 0, 100), 'count' => 1, 'language' => 'fr', 'format' => 'json', 'countryCode' => 'TN',
            ]);
            if (!empty($data['results'][0])) {
                $r = $data['results'][0];
                return [
                    'nom'       => (string) $r['name'],
                    'admin'     => (string) ($r['admin1'] ?? ''),
                    'pays'      => (string) ($r['country'] ?? ''),
                    'latitude'  => (float) $r['latitude'],
                    'longitude' => (float) $r['longitude'],
                ];
            }
        }
        return null;
    }

    public static function forecast(float $lat, float $lon): array
    {
        $data = self::httpJson(self::FORECAST_URL, [
            'latitude' => round($lat, 4), 'longitude' => round($lon, 4),
            'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m',
            'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,precipitation_probability_max,'
                     . 'wind_speed_10m_max,et0_fao_evapotranspiration',
            'timezone' => 'auto', 'forecast_days' => 7, 'wind_speed_unit' => 'kmh',
        ]);
        if (empty($data['current']) || empty($data['daily']['time'])) {
            throw new RuntimeException('Réponse météo invalide.');
        }
        $c = $data['current'];
        $d = $data['daily'];
        $days = [];
        foreach ($d['time'] as $i => $date) {
            $days[] = [
                'date'   => (string) $date,
                'code'   => (int) ($d['weather_code'][$i] ?? 0),
                'tmax'   => (float) ($d['temperature_2m_max'][$i] ?? 0),
                'tmin'   => (float) ($d['temperature_2m_min'][$i] ?? 0),
                'pluie'  => (float) ($d['precipitation_sum'][$i] ?? 0),
                'proba'  => (int) ($d['precipitation_probability_max'][$i] ?? 0),
                'vent'   => (float) ($d['wind_speed_10m_max'][$i] ?? 0),
                'et0'    => (float) ($d['et0_fao_evapotranspiration'][$i] ?? 0),
            ];
        }
        return [
            'current' => [
                'temp'     => (float) ($c['temperature_2m'] ?? 0),
                'ressenti' => (float) ($c['apparent_temperature'] ?? 0),
                'humidite' => (int) ($c['relative_humidity_2m'] ?? 0),
                'pluie'    => (float) ($c['precipitation'] ?? 0),
                'vent'     => (float) ($c['wind_speed_10m'] ?? 0),
                'code'     => (int) ($c['weather_code'] ?? 0),
                'heure'    => (string) ($c['time'] ?? ''),
            ],
            'days' => $days,
        ];
    }

    /** GET JSON avec cache fichier ; lève RuntimeException si le service est injoignable. */
    public static function httpJson(string $base, array $params): array
    {
        $url = $base . '?' . http_build_query($params);
        $cache = sys_get_temp_dir() . '/agrismart_meteo_' . md5($url) . '.json';
        if (is_file($cache) && time() - filemtime($cache) < self::CACHE_TTL) {
            $cached = json_decode((string) file_get_contents($cache), true);
            if (is_array($cached)) {
                return $cached;
            }
        }
        if (!function_exists('curl_init')) {
            throw new RuntimeException('Extension cURL absente.');
        }
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => self::TIMEOUT,
            CURLOPT_TIMEOUT        => self::TIMEOUT,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT      => 'AgriSmart/1.0 (projet ESPRIT)',
        ]);
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        $data = is_string($body) ? json_decode($body, true) : null;
        if ($status !== 200 || !is_array($data)) {
            // Données périmées valables en secours si l'API est en panne
            if (is_file($cache)) {
                $stale = json_decode((string) file_get_contents($cache), true);
                if (is_array($stale)) {
                    return $stale;
                }
            }
            throw new RuntimeException('Service météo indisponible (HTTP ' . $status . ').');
        }
        @file_put_contents($cache, $body, LOCK_EX);
        return $data;
    }

    // ------------------------------------------------------------------ Règles métier agricoles

    /** Alertes par jour : gel, canicule, vent fort, fortes pluies. */
    public static function buildAlerts(array $days): array
    {
        $alerts = [];
        foreach ($days as $d) {
            $label = self::dayLabel($d['date']);
            if ($d['tmin'] <= self::SEUIL_GEL) {
                $alerts[] = ['danger', 'bi-snow', "$label : risque de gel (min " . self::num($d['tmin']) . " °C). Protégez les jeunes plants."];
            }
            if ($d['tmax'] >= self::SEUIL_CHALEUR) {
                $alerts[] = ['danger', 'bi-thermometer-sun', "$label : forte chaleur (max " . self::num($d['tmax']) . " °C). Arrosez tôt le matin ou le soir."];
            }
            if ($d['vent'] >= self::SEUIL_VENT) {
                $alerts[] = ['warning', 'bi-wind', "$label : vent fort (" . self::num($d['vent']) . " km/h). Évitez les traitements par pulvérisation."];
            }
            if ($d['pluie'] >= self::SEUIL_PLUIE) {
                $alerts[] = ['warning', 'bi-cloud-rain-heavy', "$label : fortes pluies (" . self::num($d['pluie']) . " mm). Reportez fertilisation et traitements."];
            }
        }
        return $alerts;
    }

    /** Conseils : irrigation (bilan pluie − évapotranspiration sur 3 jours) et meilleurs jours de traitement. */
    public static function buildAdvice(array $days): array
    {
        $advice = [];
        $next = array_slice($days, 0, 3);
        $pluie = array_sum(array_column($next, 'pluie'));
        $et0 = array_sum(array_column($next, 'et0'));
        if ($pluie >= $et0 || $pluie >= 10) {
            $advice[] = ['success', 'bi-droplet-fill', "Irrigation non nécessaire : " . self::num($pluie) . " mm de pluie attendus sur 3 jours pour " . self::num($et0) . " mm d'évapotranspiration."];
        } else {
            $deficit = $et0 - $pluie;
            $advice[] = ['primary', 'bi-droplet', "Irrigation recommandée : déficit hydrique estimé à " . self::num($deficit) . " mm sur 3 jours (pluie " . self::num($pluie) . " mm, évapotranspiration " . self::num($et0) . " mm)."];
        }
        $good = [];
        foreach ($days as $d) {
            if ($d['vent'] < 20 && $d['pluie'] < 1) {
                $good[] = self::dayLabel($d['date']);
            }
        }
        $advice[] = $good
            ? ['success', 'bi-bandaid', 'Jours favorables aux traitements (vent faible, pas de pluie) : ' . implode(', ', array_slice($good, 0, 4)) . '.']
            : ['warning', 'bi-bandaid', 'Aucun jour idéal pour traiter cette semaine (vent ou pluie).'];
        return $advice;
    }

    // ------------------------------------------------------------------ Aides d'affichage (utilisées par la vue)

    public static function num(float $v): string
    {
        return rtrim(rtrim(number_format($v, 1, ',', ''), '0'), ',');
    }

    public static function dayLabel(string $date): string
    {
        static $jours = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
        $t = strtotime($date);
        return $jours[(int) date('w', $t)] . ' ' . date('d/m', $t);
    }

    /** Code météo WMO -> [libellé, icône Bootstrap Icons]. */
    public static function condition(int $code): array
    {
        return match (true) {
            $code === 0                      => ['Ciel dégagé', 'bi-sun'],
            $code === 1                      => ['Plutôt dégagé', 'bi-brightness-high'],
            $code === 2                      => ['Partiellement nuageux', 'bi-cloud-sun'],
            $code === 3                      => ['Couvert', 'bi-clouds'],
            in_array($code, [45, 48], true)  => ['Brouillard', 'bi-cloud-fog2'],
            $code >= 51 && $code <= 57       => ['Bruine', 'bi-cloud-drizzle'],
            $code >= 61 && $code <= 67       => ['Pluie', 'bi-cloud-rain'],
            $code >= 71 && $code <= 77       => ['Neige', 'bi-cloud-snow'],
            $code >= 80 && $code <= 82       => ['Averses', 'bi-cloud-rain-heavy'],
            $code === 85 || $code === 86     => ['Averses de neige', 'bi-cloud-snow'],
            $code >= 95                      => ['Orage', 'bi-cloud-lightning-rain'],
            default                          => ['Variable', 'bi-cloud'],
        };
    }
}
