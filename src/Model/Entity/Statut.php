<?php

// NOTE: si tu appliques le renommage "statuts" -> "statuts_inscriptions"
// et l'élargissement du CHECK ('Préinscription','En étude',...) qu'on a
// vu ensemble, aucune modification n'est nécessaire ici : l'entité reste
// générique (id + nom) et fonctionne quelles que soient la table et les
// valeurs autorisées. Seule StatutRepository::getAllStatut() devra
// requêter le nouveau nom de table.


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

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->statut_id ?? $obj->id ?? null,
            nom: $obj->nom_statut 
        );
    }
}