<?php



class Responsable{

    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;


    public function __construct(
    ?int $id = null,
    string $nom = '',
    string $prenom = '',
    string $telephone = ''
   
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        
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
    public function getTelephone(){
        return $this->telephone;
    }

}

