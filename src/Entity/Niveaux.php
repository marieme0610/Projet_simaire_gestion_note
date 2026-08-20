<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "niveaux"
 */
class Niveaux
{
    private int $id;
    private string $nomNiveau;

    public function __construct(int $id, string $nomNiveau)
    {
        $this->id = $id;
        $this->nomNiveau = $nomNiveau;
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

    public function getNomNiveau(): string
    {
        return $this->nomNiveau;
    }

    public function setNomNiveau(string $nomNiveau): self
    {
        $this->nomNiveau = $nomNiveau;
        return $this;
    }
}
