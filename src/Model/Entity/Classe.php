<?php

class Classe{

    private int $id;
    private string $nom_niveau;


    public function __construct(
    ?int $id = null,
    string $nom_niveau = ''
   
    ) {
        $this->id = $id;
        $this->nom_niveau = $nom_niveau;
        
    }

    public function getId(){
        return $this->id;
    }
    public function getClass(){
        return $this->nom_niveau;
    }

}

