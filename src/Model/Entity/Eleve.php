<?php


class Eleve{

    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private DateTime $date_naissance;
    private string $matricule;
    private int $responsable_id;


    public function __construct(
    ?int $id = null,
    string $nom = '',
    string $prenom = '',
    string $date_naissance = '',
    string $matricule = '',
    string $telephone = '',
    ?int $responsable_id = null

   
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->date_naissance = $date_naissance;
        $this->telephone = $telephone;
        $this->responsable_id = $responsable_id;
        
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
    public function getMatricule(){
        return $this->matricule;
    }
    public function getTelephone(){
        return $this->telephone;
    }
    public function getResponsableId(){
        return $this->responsable_id;
    }
    public function getDateNaiss(){
        return $this->date_naissance;
    }

}