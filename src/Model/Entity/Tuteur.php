<?php



class Tuteur{

    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private array $eleves;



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

    public function getEleve():array
    {
    return $this->eleves;
    }

    public function addEleve( Eleve $eleve):void
    {
        $this->Eleves[] = $eleve;
   }

}

