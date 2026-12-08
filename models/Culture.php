<?php
/** Modèle métier Culture : une culture appartient à une parcelle. */
class Culture
{
    private int $id = 0;
    private int $parcelleId = 0;
    private string $nom = '';
    private string $typeCulture = '';
    private string $dateSemis = '';
    private ?string $dateRecoltePrevue = null;
    private string $statut = 'planifiee';

    public function getId(): int { return $this->id; }
    public function getParcelleId(): int { return $this->parcelleId; }
    public function getNom(): string { return $this->nom; }
    public function getTypeCulture(): string { return $this->typeCulture; }
    public function getDateSemis(): string { return $this->dateSemis; }
    public function getDateRecoltePrevue(): ?string { return $this->dateRecoltePrevue; }
    public function getStatut(): string { return $this->statut; }

    public function setId(int $v): void { $this->id = $v; }
    public function setParcelleId(int $v): void { $this->parcelleId = $v; }
    public function setNom(string $v): void { $this->nom = $v; }
    public function setTypeCulture(string $v): void { $this->typeCulture = $v; }
    public function setDateSemis(string $v): void { $this->dateSemis = $v; }
    public function setDateRecoltePrevue(?string $v): void { $this->dateRecoltePrevue = $v; }
    public function setStatut(string $v): void { $this->statut = $v; }

    public static function fromArray(array $r): self {
        $o = new self();
        $o->setId((int)($r['id'] ?? 0));
        $o->setParcelleId((int)($r['parcelle_id'] ?? 0));
        $o->setNom((string)($r['nom'] ?? ''));
        $o->setTypeCulture((string)($r['type_culture'] ?? ''));
        $o->setDateSemis((string)($r['date_semis'] ?? ''));
        $o->setDateRecoltePrevue(($r['date_recolte_prevue'] ?? null) ?: null);
        $o->setStatut((string)($r['statut'] ?? 'planifiee'));
        return $o;
    }
}
