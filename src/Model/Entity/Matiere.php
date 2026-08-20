<?php

class Matiere{

    private ?int $id;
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

    // FIX: toEntity() manquant, ajouté (utilisé par Evaluation ci-dessous).
    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->matiere_id ?? $obj->id ?? null,
            nom_matiere: $obj->nom_matiere ?? ''
        );
    }

}
