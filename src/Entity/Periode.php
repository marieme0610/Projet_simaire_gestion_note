<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "periodes"
 */
class Periode
{
    private int $id;
    private string $nomPeriode;

    public function __construct(int $id, string $nomPeriode)
    {
        $this->id = $id;
        $this->nomPeriode = $nomPeriode;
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

    public function getNomPeriode(): string
    {
        return $this->nomPeriode;
    }

    public function setNomPeriode(string $nomPeriode): self
    {
        $this->nomPeriode = $nomPeriode;
        return $this;
    }
}
