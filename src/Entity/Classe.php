<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "classes"
 */
class Classe
{
    private int $id;
    private string $nomClasse;
    private string $nomNiveau;

    public function __construct(int $id, string $nomClasse, string $nomNiveau)
    {
        $this->id = $id;
        $this->nomClasse = $nomClasse;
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

    public function getNomClasse(): string
    {
        return $this->nomClasse;
    }

    public function setNomClasse(string $nomClasse): self
    {
        $this->nomClasse = $nomClasse;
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
