<?php
class Categorie
{
    private ?int $idCategorie;
    private string $nom;
    private ?string $description;

    public function __construct(string $nom, ?string $description = null, ?int $idCategorie = null)
    {
        $this->nom = $nom;
        $this->description = $description;
        $this->idCategorie = $idCategorie;
    }

    public function getIdCategorie(): ?int { return $this->idCategorie; }
    public function getNom(): string { return $this->nom; }
    public function getDescription(): ?string { return $this->description; }

    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setDescription(?string $description): void { $this->description = $description; }
}
