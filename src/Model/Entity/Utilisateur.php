<?php

class Utilisateur{

    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $mot_de_passe;
    private ?int $role_id;

    public function __construct(
        ?int $id = null,
        string $nom = '',
        string $prenom = '',
        string $email = '',
        string $mot_de_passe = '',
        ?int $role_id = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->mot_de_passe = $mot_de_passe;
        $this->role_id = $role_id;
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
    public function getEmail(){
        return $this->email;
    }
    public function getPassword(){
        return $this->mot_de_passe;
    }
    public function getRoleId(){
        return $this->role_id;
    }

    // FIX: toEntity() manquant, ajouté (utilisé par Evaluation ci-dessous).
    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->utilisateur_id ?? $obj->id ?? null,
            nom: $obj->nom_utilisateur ?? $obj->nom ?? '',
            prenom: $obj->prenom_utilisateur ?? $obj->prenom ?? '',
            email: $obj->email ?? '',
            mot_de_passe: $obj->mot_de_passe ?? '',
            role_id: $obj->role_id ?? null
        );
    }

}
