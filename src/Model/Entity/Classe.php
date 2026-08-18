<?php

class Classe{

    private int $id;
    private string $nom_niveau;
    private array $inscriptions;



    public function __construct(
    ?int $id = null,
    string $nom_niveau = ''
   
    ) {
        $this->id = $id;
        $this->nom_niveau = $nom_niveau;
        $this->inscriptions = [];
        
    }

    public function getId(){
        return $this->id;
    }
    public function getClass(){
        return $this->nom_niveau;
    }

    public function getInscription():array
    {
    return $this->inscriptions;
    }

    public function addInscription( Inscription $inscription):void
    {
            $this->inscriptions[] = $inscription;
   }

}

