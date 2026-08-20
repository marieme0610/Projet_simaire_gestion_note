<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "transferes"
 */
class Transfere
{
    private int $id;
    private ?string $typeTransfere;
    private ?string $etablissement;
    private int $inscriptionId;

    public function __construct(int $id, ?string $typeTransfere = null, ?string $etablissement = null, int $inscriptionId)
    {
        $this->id = $id;
        $this->typeTransfere = $typeTransfere;
        $this->etablissement = $etablissement;
        $this->inscriptionId = $inscriptionId;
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

    public function getTypeTransfere(): ?string
    {
        return $this->typeTransfere;
    }

    public function setTypeTransfere(?string $typeTransfere): self
    {
        $this->typeTransfere = $typeTransfere;
        return $this;
    }

    public function getEtablissement(): ?string
    {
        return $this->etablissement;
    }

    public function setEtablissement(?string $etablissement): self
    {
        $this->etablissement = $etablissement;
        return $this;
    }

    public function getInscriptionId(): int
    {
        return $this->inscriptionId;
    }

    public function setInscriptionId(int $inscriptionId): self
    {
        $this->inscriptionId = $inscriptionId;
        return $this;
    }
}
