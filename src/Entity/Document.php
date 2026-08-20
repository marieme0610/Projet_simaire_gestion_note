<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "documents"
 */
class Document
{
    private int $id;
    private int $inscriptionId;
    private int $typeDocumentId;
    private int $statutDocumentId;
    private ?string $nomFichier;
    private ?string $cheminFichier;
    private ?string $dateDepot;

    public function __construct(int $id, int $inscriptionId, int $typeDocumentId, int $statutDocumentId, ?string $nomFichier = null, ?string $cheminFichier = null, ?string $dateDepot = null)
    {
        $this->id = $id;
        $this->inscriptionId = $inscriptionId;
        $this->typeDocumentId = $typeDocumentId;
        $this->statutDocumentId = $statutDocumentId;
        $this->nomFichier = $nomFichier;
        $this->cheminFichier = $cheminFichier;
        $this->dateDepot = $dateDepot;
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

    public function getInscriptionId(): int
    {
        return $this->inscriptionId;
    }

    public function setInscriptionId(int $inscriptionId): self
    {
        $this->inscriptionId = $inscriptionId;
        return $this;
    }

    public function getTypeDocumentId(): int
    {
        return $this->typeDocumentId;
    }

    public function setTypeDocumentId(int $typeDocumentId): self
    {
        $this->typeDocumentId = $typeDocumentId;
        return $this;
    }

    public function getStatutDocumentId(): int
    {
        return $this->statutDocumentId;
    }

    public function setStatutDocumentId(int $statutDocumentId): self
    {
        $this->statutDocumentId = $statutDocumentId;
        return $this;
    }

    public function getNomFichier(): ?string
    {
        return $this->nomFichier;
    }

    public function setNomFichier(?string $nomFichier): self
    {
        $this->nomFichier = $nomFichier;
        return $this;
    }

    public function getCheminFichier(): ?string
    {
        return $this->cheminFichier;
    }

    public function setCheminFichier(?string $cheminFichier): self
    {
        $this->cheminFichier = $cheminFichier;
        return $this;
    }

    public function getDateDepot(): ?string
    {
        return $this->dateDepot;
    }

    public function setDateDepot(?string $dateDepot): self
    {
        $this->dateDepot = $dateDepot;
        return $this;
    }
}
