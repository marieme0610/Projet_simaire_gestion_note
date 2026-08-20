<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "inscriptions"
 */
class Inscription
{
    private int $id;
    private string $dateInscription;
    private int $eleveId;
    private ?int $classeId;
    private int $niveauId;
    private int $anneScolaireId;
    private int $statutId;
    private int $etablissement;
    private ?int $bourseId;

    public function __construct(int $id, string $dateInscription, int $eleveId, ?int $classeId = null, int $niveauId, int $anneScolaireId, int $statutId, int $etablissement, ?int $bourseId = null)
    {
        $this->id = $id;
        $this->dateInscription = $dateInscription;
        $this->eleveId = $eleveId;
        $this->classeId = $classeId;
        $this->niveauId = $niveauId;
        $this->anneScolaireId = $anneScolaireId;
        $this->statutId = $statutId;
        $this->etablissement = $etablissement;
        $this->bourseId = $bourseId;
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

    public function getDateInscription(): string
    {
        return $this->dateInscription;
    }

    public function setDateInscription(string $dateInscription): self
    {
        $this->dateInscription = $dateInscription;
        return $this;
    }

    public function getEleveId(): int
    {
        return $this->eleveId;
    }

    public function setEleveId(int $eleveId): self
    {
        $this->eleveId = $eleveId;
        return $this;
    }

    public function getClasseId(): ?int
    {
        return $this->classeId;
    }

    public function setClasseId(?int $classeId): self
    {
        $this->classeId = $classeId;
        return $this;
    }

    public function getNiveauId(): int
    {
        return $this->niveauId;
    }

    public function setNiveauId(int $niveauId): self
    {
        $this->niveauId = $niveauId;
        return $this;
    }

    public function getAnneScolaireId(): int
    {
        return $this->anneScolaireId;
    }

    public function setAnneScolaireId(int $anneScolaireId): self
    {
        $this->anneScolaireId = $anneScolaireId;
        return $this;
    }

    public function getStatutId(): int
    {
        return $this->statutId;
    }

    public function setStatutId(int $statutId): self
    {
        $this->statutId = $statutId;
        return $this;
    }

    public function getEtablissement(): int
    {
        return $this->etablissement;
    }

    public function setEtablissement(int $etablissement): self
    {
        $this->etablissement = $etablissement;
        return $this;
    }

    public function getBourseId(): ?int
    {
        return $this->bourseId;
    }

    public function setBourseId(?int $bourseId): self
    {
        $this->bourseId = $bourseId;
        return $this;
    }
}
