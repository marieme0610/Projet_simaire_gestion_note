<?php

// CREATE TABLE inscriptions (
//     id SERIAL PRIMARY KEY,
//     date_inscription DATE NOT NULL DEFAULT CURRENT_DATE,
//     eleve_id INT NOT NULL REFERENCES eleves(id),
//     classe_id INT NOT NULL REFERENCES classes(id),
//     anne_scolaire_id INT NOT NULL REFERENCES anneScolaires(id)
//     statut_id INT NOT NULL REFERENCES statuts(id),
//     etablissement INT NOT NULL REFERENCES etablissements(id)

// );

// CREATE TABLE statuts(
//     id SERIAL PRIMARY KEY,
//     nom VARCHAR(50) CHECK(nom IN('Inscrit','En attente','Non affecté'))
// )


class Statut{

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