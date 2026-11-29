<?php
/**
 * models/Conseil.php
 * Modèle pur : attributs + getters/setters + fabrique statique.
 * Un conseil est toujours rattaché à un rendez-vous (FK rendez_vous_id).
 */
class Conseil
{
    public const PRIORITES = ['basse', 'moyenne', 'haute'];
    public const PRIORITES_LABELS = [
        'basse'   => 'Basse',
        'moyenne' => 'Moyenne',
        'haute'   => 'Haute',
    ];
    public const PRIORITES_BADGE = [
        'basse'   => 'text-bg-secondary',
        'moyenne' => 'text-bg-info',
        'haute'   => 'text-bg-danger',
    ];

    private int $id = 0;
    private int $rendezVousId = 0;
    private string $titre = '';
    private string $contenu = '';
    private string $priorite = 'moyenne';
    private ?string $dateSuivi = null;
    private bool $applique = false;
    private string $createdAt = '';

    // --- Getters ---
    public function getId(): int              { return $this->id; }
    public function getRendezVousId(): int    { return $this->rendezVousId; }
    public function getTitre(): string        { return $this->titre; }
    public function getContenu(): string      { return $this->contenu; }
    public function getPriorite(): string     { return $this->priorite; }
    public function getDateSuivi(): ?string   { return $this->dateSuivi; }
    public function isApplique(): bool        { return $this->applique; }
    public function getCreatedAt(): string    { return $this->createdAt; }

    // --- Setters ---
    public function setId(int $id): void                       { $this->id = $id; }
    public function setRendezVousId(int $id): void             { $this->rendezVousId = $id; }
    public function setTitre(string $titre): void              { $this->titre = $titre; }
    public function setContenu(string $contenu): void          { $this->contenu = $contenu; }
    public function setPriorite(string $priorite): void        { $this->priorite = $priorite; }
    public function setDateSuivi(?string $date): void          { $this->dateSuivi = $date ?: null; }
    public function setApplique(bool $applique): void          { $this->applique = $applique; }
    public function setCreatedAt(string $v): void              { $this->createdAt = $v; }

    // --- Règles métier ---

    /** Retourne le label lisible de la priorité. */
    public function getPrioriteLabel(): string
    {
        return self::PRIORITES_LABELS[$this->priorite] ?? $this->priorite;
    }

    /** Retourne la classe CSS Bootstrap badge de la priorité. */
    public function getPrioriteBadgeClass(): string
    {
        return self::PRIORITES_BADGE[$this->priorite] ?? 'text-bg-secondary';
    }

    // --- Fabrique ---
    public static function fromArray(array $r): self
    {
        $c = new self();
        $c->setId((int) ($r['id'] ?? 0));
        $c->setRendezVousId((int) ($r['rendez_vous_id'] ?? 0));
        $c->setTitre((string) ($r['titre'] ?? ''));
        $c->setContenu((string) ($r['contenu'] ?? ''));
        $c->setPriorite((string) ($r['priorite'] ?? 'moyenne'));
        $c->setDateSuivi(isset($r['date_suivi']) && $r['date_suivi'] !== '' ? (string) $r['date_suivi'] : null);
        $c->setApplique((bool) ($r['applique'] ?? false));
        $c->setCreatedAt((string) ($r['created_at'] ?? ''));
        return $c;
    }
}
