<?php


class Eleve{

    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private DateTime $date_naissance;
    private string $matricule;
    private Tuteur $tuteur;
    private array $inscriptions;



    public function __construct(
    ?int $id = null,
    string $nom = '',
    string $prenom = '',
    string $matricule = '',
    string $telephone = '',

   
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->date_naissance = new DateTime;
        $this->telephone = $telephone;
        $this->tuteur = [];
        $this->inscriptions = [];

        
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

     public function getTuteur():array
    {
    return $this->tuteur;
    }

    public function addTuteur( Tuteur $tuteur):void
    {
            $this->tuteurs[] = $tuteur;
   }
    public function getInscription():array
    {
    return $this->inscription;
    }

    public function addInscription( Inscription $inscription):void
    {
            $this->inscriptions[] = $inscription;
   }

}