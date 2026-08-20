<?php

namespace App\Entity;

/**
 * Entité générée automatiquement à partir de la table "eleves"
 */
class Eleve
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $dateNaissance;
    private ?string $telephone;
    private string $matricule;
    private int $tuteurId;
    private ?string $sexe;
    private ?string $lieuNaissance;

    public function __construct(int $id, string $nom, string $prenom, string $dateNaissance, ?string $telephone = null, string $matricule, int $tuteurId, ?string $sexe = null, ?string $lieuNaissance = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->telephone = $telephone;
        $this->matricule = $matricule;
        $this->tuteurId = $tuteurId;
        $this->sexe = $sexe;
        $this->lieuNaissance = $lieuNaissance;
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

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getDateNaissance(): string
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(string $dateNaissance): self
    {
        $this->dateNaissance = $dateNaissance;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }

    public function setMatricule(string $matricule): self
    {
        $this->matricule = $matricule;
        return $this;
    }

    public function getTuteurId(): int
    {
        return $this->tuteurId;
    }

    public function setTuteurId(int $tuteurId): self
    {
        $this->tuteurId = $tuteurId;
        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(?string $sexe): self
    {
        $this->sexe = $sexe;
        return $this;
    }

    public function getLieuNaissance(): ?string
    {
        return $this->lieuNaissance;
    }

    public function setLieuNaissance(?string $lieuNaissance): self
    {
        $this->lieuNaissance = $lieuNaissance;
        return $this;
    }
}
