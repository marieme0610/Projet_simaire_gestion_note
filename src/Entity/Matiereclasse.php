<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "matiereclasses"
 */
class Matiereclasse
{
    private int $id;
    private int $classeId;
    private int $matiereId;

    public function __construct(int $id, int $classeId, int $matiereId)
    {
        $this->id = $id;
        $this->classeId = $classeId;
        $this->matiereId = $matiereId;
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

    public function getClasseId(): int
    {
        return $this->classeId;
    }

    public function setClasseId(int $classeId): self
    {
        $this->classeId = $classeId;
        return $this;
    }

    public function getMatiereId(): int
    {
        return $this->matiereId;
    }

    public function setMatiereId(int $matiereId): self
    {
        $this->matiereId = $matiereId;
        return $this;
    }
}
