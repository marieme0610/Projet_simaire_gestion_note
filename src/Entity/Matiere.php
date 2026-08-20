<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "matieres"
 */
class Matiere
{
    private int $id;
    private string $nomMatiere;

    public function __construct(int $id, string $nomMatiere)
    {
        $this->id = $id;
        $this->nomMatiere = $nomMatiere;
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

    public function getNomMatiere(): string
    {
        return $this->nomMatiere;
    }

    public function setNomMatiere(string $nomMatiere): self
    {
        $this->nomMatiere = $nomMatiere;
        return $this;
    }
}
