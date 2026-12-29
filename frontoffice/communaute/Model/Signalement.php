<?php
class Signalement
{
    public const MOTIFS = [
        'Information incorrecte',
        'Pratique dangereuse',
        'Langage inapproprié',
        'Publicité ou spam',
        'Hors sujet',
    ];

    private ?int $idSignalement;
    private string $motif;
    private string $statut;
    private int $idPublication;
    private int $idUtilisateur;

    public function __construct(string $motif, int $idPublication, int $idUtilisateur, string $statut = 'en_attente', ?int $idSignalement = null)
    {
        $this->motif = $motif;
        $this->idPublication = $idPublication;
        $this->idUtilisateur = $idUtilisateur;
        $this->statut = $statut;
        $this->idSignalement = $idSignalement;
    }

    public function getIdSignalement(): ?int { return $this->idSignalement; }
    public function getMotif(): string { return $this->motif; }
    public function getStatut(): string { return $this->statut; }
    public function getIdPublication(): int { return $this->idPublication; }
    public function getIdUtilisateur(): int { return $this->idUtilisateur; }

    public function setStatut(string $statut): void { $this->statut = $statut; }
}
