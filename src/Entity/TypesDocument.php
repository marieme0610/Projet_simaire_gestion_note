<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "types_documents"
 */
class TypesDocument
{
    private int $id;
    private string $nomType;
    private ?string $description;

    public function __construct(int $id, string $nomType, ?string $description = null)
    {
        $this->id = $id;
        $this->nomType = $nomType;
        $this->description = $description;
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

    public function getNomType(): string
    {
        return $this->nomType;
    }

    public function setNomType(string $nomType): self
    {
        $this->nomType = $nomType;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }
}
