<?php
class Commentaire
{
    private ?int $idCommentaire;
    private string $contenu;
    private ?string $dateCommentaire;
    private int $idPublication;
    private int $idUtilisateur;

    public function __construct(string $contenu, int $idPublication, int $idUtilisateur, ?int $idCommentaire = null, ?string $dateCommentaire = null)
    {
        $this->contenu = $contenu;
        $this->idPublication = $idPublication;
        $this->idUtilisateur = $idUtilisateur;
        $this->idCommentaire = $idCommentaire;
        $this->dateCommentaire = $dateCommentaire;
    }

    public function getIdCommentaire(): ?int { return $this->idCommentaire; }
    public function getContenu(): string { return $this->contenu; }
    public function getDateCommentaire(): ?string { return $this->dateCommentaire; }
    public function getIdPublication(): int { return $this->idPublication; }
    public function getIdUtilisateur(): int { return $this->idUtilisateur; }

    public function setContenu(string $contenu): void { $this->contenu = $contenu; }
}
