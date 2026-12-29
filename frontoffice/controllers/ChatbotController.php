<?php
/**
 * frontoffice/controllers/ChatbotController.php
 * Chatbot agricole intelligent pour l'agriculteur connecté.
 *
 * Fonctionne sans API externe : base de connaissances PHP locale.
 * Règles métier avancées :
 *   - Les réponses sont personnalisées selon la région de l'agriculteur.
 *   - Le contexte de la conversation est conservé en session (historique).
 *   - Les mots-clés déclenchent des réponses spécialisées (maladies, irrigation, sol, météo, RDV, conseils).
 *   - Réponse AJAX (JSON) pour une UX fluide sans rechargement de page.
 */
class ChatbotController extends Controller
{
    // ----------------------------------------------------------------
    // Page principale du chatbot
    // ----------------------------------------------------------------
    public function index(): void
    {
        $user = $this->requireLogin();
        $this->render('chatbot', compact('user'));
    }

    // ----------------------------------------------------------------
    // Endpoint AJAX POST : reçoit {"message":"..."}, retourne {"reply":"..."}
    // ----------------------------------------------------------------
    public function reply(): void
    {
        $user = $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $raw     = file_get_contents('php://input');
        $payload = json_decode($raw, true);
        $message = trim((string) ($payload['message'] ?? ($_POST['message'] ?? '')));

        if (mb_strlen($message) === 0 || mb_strlen($message) > 500) {
            $this->jsonResponse(['reply' => 'Votre message est vide ou trop long (max 500 caractères).']);
            return;
        }

        // Historique session (max 20 échanges)
        if (!isset($_SESSION['chatbot_history'])) {
            $_SESSION['chatbot_history'] = [];
        }
        $_SESSION['chatbot_history'][] = ['role' => 'user', 'text' => $message];
        if (count($_SESSION['chatbot_history']) > 40) {
            array_splice($_SESSION['chatbot_history'], 0, 2);
        }

        $reply = $this->genererReponse($message, $user);

        $_SESSION['chatbot_history'][] = ['role' => 'bot', 'text' => $reply];

        $this->jsonResponse(['reply' => $reply]);
    }

    // ----------------------------------------------------------------
    // Effacer l'historique de conversation
    // ----------------------------------------------------------------
    public function reset(): void
    {
        $this->requireLogin();
        $_SESSION['chatbot_history'] = [];
        $this->jsonResponse(['ok' => true]);
    }

    // ----------------------------------------------------------------
    // Moteur de réponses — base de connaissances locale
    // ----------------------------------------------------------------
    private function genererReponse(string $message, Agriculteur $user): string
    {
        $msg    = mb_strtolower($message);
        $region = $user->getRegion();

        // --- Salutations ---
        if ($this->contient($msg, ['bonjour', 'bonsoir', 'salut', 'salam', 'hi', 'hello'])) {
            return "Bonjour {$user->getNom()} 👋 ! Je suis votre assistant agricole AgriSmart. Je peux vous aider sur : les maladies des cultures, l'irrigation, la fertilisation, les types de sol, et bien plus. Que puis-je faire pour vous ?";
        }

        // --- Remerciements ---
        if ($this->contient($msg, ['merci', 'shokran', 'thank'])) {
            return "Avec plaisir ! N'hésitez pas si vous avez d'autres questions sur votre exploitation. 🌱";
        }

        // --- Rendez-vous ---
        if ($this->contient($msg, ['rendez-vous', 'rdv', 'expert', 'conseiller', 'consultation'])) {
            return "Pour planifier un rendez-vous avec un expert, rendez-vous dans la section <strong>Rendez-vous</strong> de votre espace. Vous pouvez décrire votre problème (sol, irrigation, maladies…) et l'expert vous guidera. 📅";
        }

        // --- Maladies & parasites ---
        if ($this->contient($msg, ['maladie', 'parasite', 'champignon', 'rouille', 'mildiou', 'virus', 'bactérie', 'insecte', 'puceron', 'doryphore'])) {
            return $this->repondreMailadie($msg, $region);
        }

        // --- Irrigation ---
        if ($this->contient($msg, ['irrigation', 'arrosage', 'eau', 'goutte', 'aspersion', 'sécheresse', 'humidité'])) {
            return $this->repondreIrrigation($msg, $region);
        }

        // --- Sol & fertilisation ---
        if ($this->contient($msg, ['sol', 'terre', 'engrais', 'fertilisation', 'azote', 'phosphore', 'potassium', 'ph', 'argile', 'sable', 'limon', 'calcaire', 'compost'])) {
            return $this->repondreSol($msg, $region);
        }

        // --- Cultures spécifiques ---
        if ($this->contient($msg, ['blé', 'orge', 'céréale'])) {
            return "🌾 Pour les <strong>céréales</strong> en Tunisie : semez en novembre-décembre. Apportez 100 kg/ha d'azote en deux fractions (tallage + montaison). Surveillez la rouille jaune et le piétin-échaudage dès mars.";
        }
        if ($this->contient($msg, ['olive', 'olivier'])) {
            return "🫒 <strong>Olivier</strong> : taille de formation tous les 3 ans, élagage annuel des gourmands. Irrigation déficitaire contrôlée en été (2–3 L/arbre/j). Traitez contre la mouche de l'olive (Bactrocera oleae) dès août avec des pièges jaunes.";
        }
        if ($this->contient($msg, ['tomate', 'poivron', 'concombre', 'courgette', 'serre'])) {
            return "🍅 <strong>Maraîchage sous serre</strong> : ventilez pour éviter les maladies fongiques. Fertilisation foliaire au calcium et magnésium. Rotation des cultures obligatoire tous les 2 ans pour éviter la fatigue du sol.";
        }
        if ($this->contient($msg, ['datte', 'palmier'])) {
            return "🌴 <strong>Palmier dattier</strong> : pollinisation manuelle en mars-avril. Besoin en eau : 100–150 L/arbre/j en été. Protégez des pucerons et du bayoud (Fusarium oxysporum) par désinfection des outils.";
        }

        // --- Météo / saison ---
        if ($this->contient($msg, ['météo', 'pluie', 'chaleur', 'gel', 'vent', 'sirocco', 'saison', 'automne', 'printemps', 'été', 'hiver'])) {
            return $this->repondreMétéo($msg, $region);
        }

        // --- Conseil / priorité ---
        if ($this->contient($msg, ['conseil', 'priorité', 'appliqué', 'suivi'])) {
            return "💡 Dans votre section <strong>Rendez-vous → Conseils</strong>, vous pouvez suivre chaque conseil reçu, le marquer comme appliqué, et planifier une date de suivi. Les conseils de priorité <em>haute</em> méritent une attention immédiate.";
        }

        // --- Réponse personnalisée par région ---
        if ($region !== '' && $this->contient($msg, ['région', 'zone', 'local', 'ici', 'gouvernorat'])) {
            return $this->repondreRegion($region);
        }

        // --- Aide générale ---
        if ($this->contient($msg, ['aide', 'help', 'que faire', 'comment', 'quel', 'quelle'])) {
            return "Je peux vous aider sur :\n• 🌿 <strong>Maladies & parasites</strong> (tapez le nom)\n• 💧 <strong>Irrigation & eau</strong>\n• 🌱 <strong>Sol & fertilisation</strong>\n• 🌾 <strong>Cultures</strong> (blé, olive, tomate, datte…)\n• ☀️ <strong>Météo & saisons</strong>\n• 📅 <strong>Rendez-vous avec un expert</strong>";
        }

        // --- Fallback ---
        return "Je n'ai pas encore de réponse précise sur « {$message} ». Pour ce sujet, je vous recommande de <a href='".url('rendez-vous-form')."'>planifier un rendez-vous</a> avec un expert AgriSmart. 🌱";
    }

    // ----------------------------------------------------------------
    // Réponses spécialisées
    // ----------------------------------------------------------------
    private function repondreMailadie(string $msg, string $region): string
    {
        if ($this->contient($msg, ['rouille'])) {
            return "🍂 <strong>Rouille jaune (Puccinia striiformis)</strong> : symptômes = pustules jaune-orangé sur les feuilles. Traitez avec du propiconazole (0,5 L/ha) dès les premiers symptômes. Prévenez par des variétés résistantes.";
        }
        if ($this->contient($msg, ['mildiou'])) {
            return "🍇 <strong>Mildiou</strong> : favorisé par l'humidité > 90% et les températures de 15–25°C. Traitez au cuivre (bouillie bordelaise) en préventif. Aérez vos cultures et évitez d'arroser le feuillage.";
        }
        if ($this->contient($msg, ['puceron'])) {
            return "🐛 <strong>Pucerons</strong> : installez des pièges jaunes collants. En traitement biologique : savon noir dilué (2%). En chimique : imidaclopride en application localisée. Favorisez les auxiliaires (coccinelles).";
        }
        $conseils = "🦠 Pour identifier et traiter une maladie, observez : la forme des lésions, la couleur, la localisation (feuille, tige, racine). ";
        if (in_array($region, ['Sfax', 'Gabès', 'Médenine', 'Tozeur', 'Kébili'], true)) {
            $conseils .= "Dans votre région aride, les maladies fongiques sont moins fréquentes mais les stress hydriques favorisent les pourritures racinaires.";
        } else {
            $conseils .= "Dans les régions humides du Nord, surveilles surtout les champignons en automne et au printemps.";
        }
        return $conseils . " Je vous recommande de consulter un expert via <strong>Rendez-vous</strong>.";
    }

    private function repondreIrrigation(string $msg, string $region): string
    {
        $aride = in_array($region, ['Sfax', 'Gabès', 'Médenine', 'Tozeur', 'Kébili', 'Gafsa', 'Sidi Bouzid', 'Kasserine'], true);

        if ($this->contient($msg, ['goutte'])) {
            return "💧 <strong>Irrigation goutte-à-goutte</strong> : économise 40–60% d'eau par rapport à l'aspersion. Positionnez les goutteurs à 30 cm de la plante. Filtrez l'eau pour éviter le colmatage (filtre 120 mesh minimum).";
        }

        $base = "💧 <strong>Irrigation</strong> : ";
        if ($aride) {
            $base .= "Dans votre région ({$region}), l'eau est précieuse. Privilégiez le goutte-à-goutte, arrosez tôt le matin pour limiter l'évaporation, et utilisez des sondes tensiométriques pour mesurer l'humidité du sol.";
        } else {
            $base .= "Dans votre région ({$region}), les pluies peuvent couvrir une partie des besoins. Calculez l'ETc (évapotranspiration de la culture) pour optimiser vos apports. Évitez le gaspillage en programmant l'irrigation la nuit ou tôt le matin.";
        }
        return $base;
    }

    private function repondreSol(string $msg, string $region): string
    {
        if ($this->contient($msg, ['ph', 'acidité', 'alcalin'])) {
            return "🧪 <strong>pH du sol</strong> : pH idéal pour la plupart des cultures = 6,0–7,0. Sol acide (pH < 6) → chaulage (calcaire broyé 1–3 t/ha). Sol alcalin (pH > 7,5) → soufre agricole ou matière organique.";
        }
        if ($this->contient($msg, ['argile', 'argileux'])) {
            return "🌍 <strong>Sol argileux</strong> : bonne rétention d'eau et de nutriments, mais risque d'asphyxie racinaire. Travaillez-le en conditions sèches, ajoutez du sable et de la matière organique pour l'alléger.";
        }
        if ($this->contient($msg, ['sable', 'sablonneux'])) {
            return "🏜️ <strong>Sol sablonneux</strong> : drainage rapide, faible rétention. Apportez du compost (20–30 t/ha/an) pour améliorer la structure. Fractionnez les apports d'engrais (risque de lessivage).";
        }
        if ($this->contient($msg, ['engrais', 'azote', 'npk'])) {
            return "🌱 <strong>Fertilisation NPK</strong> : basez-vous sur une analyse de sol (tous les 3–4 ans). Règle générale céréales : N 100–120 kg/ha, P 50 kg/ha, K 60 kg/ha. Fractionnez l'azote en 2–3 apports.";
        }
        return "🌱 <strong>Santé du sol</strong> : analysez votre sol tous les 3–4 ans (pH, MO, NPK). Pratiquez la rotation des cultures et incorporez de la matière organique (compost, engrais verts) pour maintenir la fertilité.";
    }

    private function repondreMétéo(string $msg, string $region): string
    {
        $aride = in_array($region, ['Sfax', 'Gabès', 'Médenine', 'Tozeur', 'Kébili', 'Gafsa'], true);
        if ($this->contient($msg, ['sirocco', 'chehili'])) {
            return "🌬️ <strong>Sirocco (Chéhili)</strong> : vent chaud et sec pouvant causer des stress hydriques importants. Anticipez en irriguant la veille, couvrez les cultures sensibles, et évitez tout traitement phytosanitaire pendant ces épisodes.";
        }
        if ($this->contient($msg, ['gel', 'gelée', 'froid'])) {
            return "❄️ <strong>Protection contre le gel</strong> : arrosez les cultures la nuit (l'eau gèle en libérant de la chaleur). Utilisez des voiles de forçage P17 sur les cultures sensibles. Plantez des espèces adaptées selon votre altitude.";
        }
        return $aride
            ? "☀️ Dans votre région aride ({$region}), l'été est très chaud et sec. Planifiez vos semis en automne-hiver et couvrez les sols (paillage) pour limiter l'évaporation en été."
            : "🌧️ Dans votre région ({$region}), les précipitations sont plus abondantes en automne et en hiver. Profitez-en pour recharger vos réserves d'eau et planifiez vos cultures d'automne en conséquence.";
    }

    private function repondreRegion(string $region): string
    {
        $data = [
            'Sidi Bouzid' => "🌾 <strong>Sidi Bouzid</strong> est le grenier à blé et à tomates de la Tunisie. Priorités : irrigation goutte-à-goutte, lutte contre la mouche blanche sur tomates, et rotation blé/jachère.",
            'Kairouan'    => "🌿 <strong>Kairouan</strong> : sol limoneux favorable aux céréales et à l'olivier. Veillez au drainage en hiver et à l'irrigation estivale des oliviers.",
            'Nabeul'      => "🍊 <strong>Nabeul (Cap Bon)</strong> : région d'agrumes, de fraises et de maraîchage sous serre. Attention au mildiou en automne et aux nématodes dans les serres.",
            'Sfax'        => "🫒 <strong>Sfax</strong> : première région oléicole de Tunisie. Focus sur la taille des oliviers, la gestion de l'irrigation déficitaire et la lutte contre la mouche de l'olive.",
            'Bizerte'     => "🌱 <strong>Bizerte</strong> : climat méditerranéen humide, idéal pour les cultures maraîchères et les agrumes. Surveillez les maladies fongiques au printemps.",
        ];
        return $data[$region]
            ?? "🗺️ Votre région <strong>{$region}</strong> a ses spécificités agricoles. Je vous recommande de consulter un expert local via la section Rendez-vous pour des conseils adaptés.";
    }

    // ----------------------------------------------------------------
    // Utilitaires
    // ----------------------------------------------------------------
    private function contient(string $haystack, array $needles): bool
    {
        foreach ($needles as $n) {
            if (mb_strpos($haystack, $n) !== false) {
                return true;
            }
        }
        return false;
    }

    private function jsonResponse(array $data): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
