<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "statuts_inscriptions"
 */
class StatutsInscription
{
    private int $id;
    private ?string $nomStatut;

    public function __construct(int $id, ?string $nomStatut = null)
    {
        $this->id = $id;
        $this->nomStatut = $nomStatut;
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

    public function getNomStatut(): ?string
    {
        return $this->nomStatut;
    }

    public function setNomStatut(?string $nomStatut): self
    {
        $this->nomStatut = $nomStatut;
        return $this;
    }
}
