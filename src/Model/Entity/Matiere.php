<?php

class Matiere{

    private int $id;
    private string $nom_matiere;


    public function __construct(
    ?int $id = null,
    string $nom_matiere = ''
   
    ) {
        $this->id = $id;
        $this->nom_matiere = $nom_matiere;
        
    }

    public function getId(){
        return $this->id;
    }
    public function getMatiere(){
        return $this->nom_matiere;
    }

}

