<?php
class Publication
{
    private ?int $idPublication;
    private string $titre;
    private string $contenu;
    private ?string $image;
    private ?string $datePublication;
    private string $statut;
    private bool $verifiee;
    private ?string $motifIa;
    private int $idCategorie;
    private int $idUtilisateur;

    public function __construct(
        string $titre,
        string $contenu,
        int $idCategorie,
        int $idUtilisateur,
        ?string $image = null,
        ?int $idPublication = null,
        string $statut = 'en_attente',
        bool $verifiee = false,
        ?string $motifIa = null,
        ?string $datePublication = null
    ) {
        $this->titre = $titre;
        $this->contenu = $contenu;
        $this->idCategorie = $idCategorie;
        $this->idUtilisateur = $idUtilisateur;
        $this->image = $image;
        $this->idPublication = $idPublication;
        $this->statut = $statut;
        $this->verifiee = $verifiee;
        $this->motifIa = $motifIa;
        $this->datePublication = $datePublication;
    }

    public function getIdPublication(): ?int { return $this->idPublication; }
    public function getTitre(): string { return $this->titre; }
    public function getContenu(): string { return $this->contenu; }
    public function getImage(): ?string { return $this->image; }
    public function getDatePublication(): ?string { return $this->datePublication; }
    public function getStatut(): string { return $this->statut; }
    public function isVerifiee(): bool { return $this->verifiee; }
    public function getMotifIa(): ?string { return $this->motifIa; }
    public function getIdCategorie(): int { return $this->idCategorie; }
    public function getIdUtilisateur(): int { return $this->idUtilisateur; }

    public function setTitre(string $titre): void { $this->titre = $titre; }
    public function setContenu(string $contenu): void { $this->contenu = $contenu; }
    public function setImage(?string $image): void { $this->image = $image; }
    public function setDatePublication(?string $date): void { $this->datePublication = $date; }
    public function setStatut(string $statut): void { $this->statut = $statut; }
    public function setVerifiee(bool $verifiee): void { $this->verifiee = $verifiee; }
    public function setMotifIa(?string $motif): void { $this->motifIa = $motif; }
    public function setIdCategorie(int $id): void { $this->idCategorie = $id; }
    public function setIdUtilisateur(int $id): void { $this->idUtilisateur = $id; }
}
