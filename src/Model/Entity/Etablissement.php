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

    public static function toEntity(\stdClass $obj): self
    {
        return new self(
            id: $obj->etablissement_id ?? $obj->id ?? null,
            // FIX: fallback ajouté sur "nom" (colonne réelle de la table)
            // au cas où l'objet ne vient pas de la requête de listing
            // (qui alias en "ecole") mais d'une lecture directe de la
            // table etablissements.
            nom: $obj->ecole ?? $obj->nom ?? ''
        );
    }
}