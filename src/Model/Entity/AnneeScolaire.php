<?php

class AnneeScolaire{

    private int $id;
    private string $annee_interval;
    private int $actif;
    private array $inscriptions;



    public function __construct(
    string $annee_interval ,
    int $actif,
    ?int $id = null,
   
    ) {
        $this->id = $id;
        $this->annee_interval = $annee_interval;
        $this->actif = $actif;
        $this->inscriptions = [];
        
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

    public function getInscription():array{
    return $this->inscription;
   }

    public function addInscription( Inscription $inscription):void
    {
            $this->inscriptions[] = $inscription;
   }


}

