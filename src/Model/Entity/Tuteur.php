<?php

class Tuteur{

    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    // FIX: email et adresse ajoutés (colonnes ajoutées à la table tuteurs).
    private string $email;
    private string $adresse;
    private array $eleves;

    public function __construct(
        ?int $id = null,
        string $nom = '',
        string $prenom = '',
        string $telephone = '',
        string $email = '',
        string $adresse = ''
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->adresse = $adresse;
        $this->eleves = [];
    }

    public function getId(){
        return $this->id;
    }
    public function getNom(){
        return $this->nom;
    }
    public function getPrenom(){
        return $this->prenom;
    }
    public function getTelephone()
    {
        return $this->telephone;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getAdresse()
    {
        return $this->adresse;
    }

    public function getEleve(): array
    {
        return $this->eleves;
    }

    public function addEleve(Eleve $eleve): void
    {
        // FIX: "$this->Eleves" (majuscule) créait une propriété dynamique
        // différente de "$this->eleves" -> getEleve() renvoyait toujours
        // un tableau vide, même après ajout.
        $this->eleves[] = $eleve;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->tuteur_id ?? null,
            nom: $obj->nom_tuteur ?? '',
            // FIX: prenom_tuteur est bien renvoyé par InscriptionRepository
            // mais n'était jamais lu ici -> getPrenom() renvoyait toujours
            // une chaîne vide.
            prenom: $obj->prenom_tuteur ?? '',
            telephone: $obj->telephone_tuteur ?? $obj->telephone ?? '',
            email: $obj->email_tuteur ?? '',
            adresse: $obj->adresse_tuteur ?? ''
        );
    }

}
