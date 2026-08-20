<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "evaluations"
 */
class Evaluation
{
    private int $id;
    private ?int $inscriptionId;
    private ?int $matiereId;
    private ?int $periodeId;
    private ?float $devoir1;
    private ?float $devoir2;
    private ?float $composition;
    private int $utilisateurId;
    private int $matiereClasseId;

    public function __construct(int $id, ?int $inscriptionId = null, ?int $matiereId = null, ?int $periodeId = null, ?float $devoir1 = null, ?float $devoir2 = null, ?float $composition = null, int $utilisateurId, int $matiereClasseId)
    {
        $this->id = $id;
        $this->inscriptionId = $inscriptionId;
        $this->matiereId = $matiereId;
        $this->periodeId = $periodeId;
        $this->devoir1 = $devoir1;
        $this->devoir2 = $devoir2;
        $this->composition = $composition;
        $this->utilisateurId = $utilisateurId;
        $this->matiereClasseId = $matiereClasseId;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getInscriptionId(): ?int
    {
        return $this->inscriptionId;
    }

    public function setInscriptionId(?int $inscriptionId): self
    {
        $this->inscriptionId = $inscriptionId;
        return $this;
    }

    public function getMatiereId(): ?int
    {
        return $this->matiereId;
    }

    public function setMatiereId(?int $matiereId): self
    {
        $this->matiereId = $matiereId;
        return $this;
    }

    public function getPeriodeId(): ?int
    {
        return $this->periodeId;
    }

    public function setPeriodeId(?int $periodeId): self
    {
        $this->periodeId = $periodeId;
        return $this;
    }

    public function getDevoir1(): ?float
    {
        return $this->devoir1;
    }

    public function setDevoir1(?float $devoir1): self
    {
        $this->devoir1 = $devoir1;
        return $this;
    }

    public function getDevoir2(): ?float
    {
        return $this->devoir2;
    }

    public function setDevoir2(?float $devoir2): self
    {
        $this->devoir2 = $devoir2;
        return $this;
    }

    public function getComposition(): ?float
    {
        return $this->composition;
    }

    public function setComposition(?float $composition): self
    {
        $this->composition = $composition;
        return $this;
    }

    public function getUtilisateurId(): int
    {
        return $this->utilisateurId;
    }

    public function setUtilisateurId(int $utilisateurId): self
    {
        $this->utilisateurId = $utilisateurId;
        return $this;
    }

    public function getMatiereClasseId(): int
    {
        return $this->matiereClasseId;
    }

    public function setMatiereClasseId(int $matiereClasseId): self
    {
        $this->matiereClasseId = $matiereClasseId;
        return $this;
    }
}
