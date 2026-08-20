<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "bourses"
 */
class Bourse
{
    private int $id;
    private string $nomBourse;
    private float $tauxReduction;

    public function __construct(int $id, string $nomBourse, float $tauxReduction)
    {
        $this->id = $id;
        $this->nomBourse = $nomBourse;
        $this->tauxReduction = $tauxReduction;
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

    public function getNomBourse(): string
    {
        return $this->nomBourse;
    }

    public function setNomBourse(string $nomBourse): self
    {
        $this->nomBourse = $nomBourse;
        return $this;
    }

    public function getTauxReduction(): float
    {
        return $this->tauxReduction;
    }

    public function setTauxReduction(float $tauxReduction): self
    {
        $this->tauxReduction = $tauxReduction;
        return $this;
    }
}
