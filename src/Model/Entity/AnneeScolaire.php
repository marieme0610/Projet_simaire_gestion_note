<?php

class AnneeScolaire{

    private int $id;
    private string $annee_interval;
    private int $actif;


    public function __construct(
    ?int $id = null,
    string $annee_interval = '',
    int $actif = null
   
    ) {
        $this->id = $id;
        $this->annee_interval = $annee_interval;
        $this->actif = $actif;
        
    }

    public function getId(){
        return $this->id;
    }
    public function getAnneeInterval(){
        return $this->annee_interval;
    }
     public function getActif(){
        return $this->actif;
    }


}

