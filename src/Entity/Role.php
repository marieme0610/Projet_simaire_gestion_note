<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "roles"
 */
class Role
{
    private int $id;
    private string $nomRole;

    public function __construct(int $id, string $nomRole)
    {
        $this->id = $id;
        $this->nomRole = $nomRole;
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

    public function getNomRole(): string
    {
        return $this->nomRole;
    }

    public function setNomRole(string $nomRole): self
    {
        $this->nomRole = $nomRole;
        return $this;
    }
}
