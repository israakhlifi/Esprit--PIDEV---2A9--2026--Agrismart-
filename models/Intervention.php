<?php
/** Modèle métier Intervention : une intervention est rattachée à une culture. */
class Intervention
{
    private int $id = 0;
    private int $cultureId = 0;
    private string $type = '';
    private string $date = '';
    private string $description = '';
    private ?float $quantite = null;
    private string $unite = '';

    public function getId(): int { return $this->id; }
    public function getCultureId(): int { return $this->cultureId; }
    public function getType(): string { return $this->type; }
    public function getDate(): string { return $this->date; }
    public function getDescription(): string { return $this->description; }
    public function getQuantite(): ?float { return $this->quantite; }
    public function getUnite(): string { return $this->unite; }
    public function setId(int $v): void { $this->id = $v; }
    public function setCultureId(int $v): void { $this->cultureId = $v; }
    public function setType(string $v): void { $this->type = $v; }
    public function setDate(string $v): void { $this->date = $v; }
    public function setDescription(string $v): void { $this->description = $v; }
    public function setQuantite(?float $v): void { $this->quantite = $v; }
    public function setUnite(string $v): void { $this->unite = $v; }

    public static function fromArray(array $r): self {
        $o = new self();
        $o->setId((int)($r['id'] ?? 0));
        $o->setCultureId((int)($r['culture_id'] ?? 0));
        $o->setType((string)($r['type_intervention'] ?? ''));
        $o->setDate((string)($r['date_intervention'] ?? ''));
        $o->setDescription((string)($r['description'] ?? ''));
        $o->setQuantite(isset($r['quantite']) && $r['quantite'] !== '' ? (float)$r['quantite'] : null);
        $o->setUnite((string)($r['unite'] ?? ''));
        return $o;
    }
}
