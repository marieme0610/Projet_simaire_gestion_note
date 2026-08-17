<?php

class Role{

    private int $id;
    private string $nom_role;


    public function __construct(
    ?int $id = null,
    string $nom_role = ''
   
    ) {
        $this->id = $id;
        $this->nom_role = $nom_role;
        
    }

    public function getId(){
        return $this->id;
    }
    public function getRole(){
        return $this->nom_role;
    }

}

