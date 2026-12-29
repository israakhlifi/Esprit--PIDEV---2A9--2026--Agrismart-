<?php
/**
 * Filtre de modération automatique appliqué AVANT la publication.
 *
 * Il fonctionne par règles (listes de mots, liens, majuscules, répétitions),
 * donc sans connexion Internet ni clé d'API. Pour brancher plus tard une vraie
 * API d'IA (par exemple le chatbot du module de Beya), il suffit de remplacer
 * le contenu de analyser() : le reste du module ne change pas.
 *
 * Trois décisions possibles :
 *  - 'publiee'    : contenu correct, publié directement ;
 *  - 'en_attente' : conseil sensible (produits chimiques, dosages), validé par un expert ;
 *  - 'refusee'    : langage inapproprié, publicité ou spam.
 */
class ModerationIA
{
    private const MOTS_INTERDITS = [
        'idiot', 'imbecile', 'stupide', 'abruti', 'debile', 'connard', 'salaud',
        'ta gueule', 'escroc', 'arnaqueur', 'menteur',
    ];

    private const MOTS_PUBLICITE = [
        'gagnez', 'promo', 'promotion', 'achetez maintenant', 'cliquez ici',
        'offre speciale', '100% gratuit', 'contactez moi sur whatsapp', 'prix imbattable',
    ];

    private const MOTS_SENSIBLES = [
        'pesticide', 'pesticides', 'herbicide', 'herbicides', 'insecticide', 'insecticides',
        'fongicide', 'fongicides', 'glyphosate', 'phytosanitaire', 'phytosanitaires',
        'dose', 'doses', 'dosage', 'kg/ha', 'l/ha', 'litres par hectare',
        'traitement chimique', 'engrais chimique', 'engrais chimiques',
    ];

    /**
     * Analyse une publication complète (titre + contenu).
     * @return array{statut: string, motif: ?string}
     */
    public static function analyser(string $titre, string $contenu): array
    {
        $brut = $titre . ' ' . $contenu;
        $texte = self::normaliser($brut);

        $refus = self::detecterRefus($brut, $texte);
        if ($refus !== null) {
            return ['statut' => 'refusee', 'motif' => $refus];
        }

        if (self::contientUnMot($texte, self::MOTS_SENSIBLES)) {
            return [
                'statut' => 'en_attente',
                'motif'  => 'Conseil sensible (produits chimiques ou dosage) : validation par un expert requise.',
            ];
        }

        return ['statut' => 'publiee', 'motif' => null];
    }

    /**
     * Analyse un commentaire : il est accepté ou refusé (pas de file d'attente).
     * @return ?string null si le commentaire est accepté, sinon la raison du refus
     */
    public static function analyserCommentaire(string $contenu): ?string
    {
        return self::detecterRefus($contenu, self::normaliser($contenu));
    }

    private static function detecterRefus(string $brut, string $texte): ?string
    {
        if (self::contientUnMot($texte, self::MOTS_INTERDITS)) {
            return 'Langage inapproprié détecté.';
        }
        if (self::contientUnMot($texte, self::MOTS_PUBLICITE)) {
            return 'Contenu publicitaire détecté.';
        }
        if (preg_match('~(https?://|www\.)~i', $brut)) {
            return 'Les liens externes ne sont pas autorisés.';
        }
        if (preg_match('/(.)\1{6,}/u', $brut)) {
            return 'Texte répétitif (spam) détecté.';
        }
        $lettres = preg_replace('/[^\p{L}]/u', '', $brut);
        $majuscules = preg_replace('/[^\p{Lu}]/u', '', $brut);
        if (mb_strlen($lettres) >= 20 && mb_strlen($majuscules) / mb_strlen($lettres) > 0.6) {
            return 'Merci de ne pas écrire tout en majuscules.';
        }
        return null;
    }

    private static function contientUnMot(string $texte, array $mots): bool
    {
        foreach ($mots as $mot) {
            // (?:e?s)? : accepte aussi le pluriel et le féminin (idiot, idiots, idiote, idiotes)
            if (preg_match('~(?<![\p{L}\d])' . preg_quote($mot, '~') . '(?:e?s)?(?![\p{L}\d])~u', $texte)) {
                return true;
            }
        }
        return false;
    }

    /** Minuscules sans accents, pour comparer facilement. */
    private static function normaliser(string $texte): string
    {
        $texte = mb_strtolower($texte, 'UTF-8');
        return strtr($texte, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'œ' => 'oe',
        ]);
    }
}
