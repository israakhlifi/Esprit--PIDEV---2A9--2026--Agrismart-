<?php
class Reaction
{
    public const TYPES = ['utile', 'adoptee'];

    private ?int $idReaction;
    private string $type;
    private int $idPublication;
    private int $idUtilisateur;

    public function __construct(string $type, int $idPublication, int $idUtilisateur, ?int $idReaction = null)
    {
        $this->type = $type;
        $this->idPublication = $idPublication;
        $this->idUtilisateur = $idUtilisateur;
        $this->idReaction = $idReaction;
    }

    public function getIdReaction(): ?int { return $this->idReaction; }
    public function getType(): string { return $this->type; }
    public function getIdPublication(): int { return $this->idPublication; }
    public function getIdUtilisateur(): int { return $this->idUtilisateur; }
}
