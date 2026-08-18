<?php

// CREATE TABLE etablissements(
//         id SERIAL PRIMARY KEY,
//         nom VARCHAR(50) NOT NULL
// );
class Etablissement{

    private ?int $id;
    private string $nom; 
    private array $inscriptions; 
    public function __construct(
        ?int $id = null,
        string $nom = ''
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->inscriptions = [];
    }
    public function getId(): ?int{
        
        return $this->id;
    }
    public function getNom(): string{
        return $this->nom;
    }
    public function getInscriptions(): array{
        return $this->inscriptions;
    
}

    public function addInscription(Inscription $inscription): void{
        $this->inscriptions[] = $inscription;
    }
}