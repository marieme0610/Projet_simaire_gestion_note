<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "annescolaires"
 */
class Annescolaire
{
    private int $id;
    private string $anneeInterval;
    private ?int $actif;

    public function __construct(int $id, string $anneeInterval, ?int $actif = null)
    {
        $this->id = $id;
        $this->anneeInterval = $anneeInterval;
        $this->actif = $actif;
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

    public function getAnneeInterval(): string
    {
        return $this->anneeInterval;
    }

    public function setAnneeInterval(string $anneeInterval): self
    {
        $this->anneeInterval = $anneeInterval;
        return $this;
    }

    public function getActif(): ?int
    {
        return $this->actif;
    }

    public function setActif(?int $actif): self
    {
        $this->actif = $actif;
        return $this;
    }
}
