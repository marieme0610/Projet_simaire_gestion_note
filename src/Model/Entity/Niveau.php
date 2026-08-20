<?php

// FIX: entité ajoutée en prévision de la table "niveaux" évoquée pour
// stocker le niveau (ex: "6ème") indépendamment de la classe, puisque
// classe_id est désormais nullable. Optionnelle et non utilisée par les
// repositories actuels -> ajout 100% sans risque pour l'existant.

class Niveau{

    private ?int $id;
    private string $nom_niveau;

    public function __construct(
        ?int $id = null,
        string $nom_niveau = ''
    ) {
        $this->id = $id;
        $this->nom_niveau = $nom_niveau;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getNomNiveau(): string
    {
        return $this->nom_niveau;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->niveau_id ?? null,
            nom_niveau: $obj->nom_niveau ?? ''
        );
    }
}
