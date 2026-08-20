<?php

// FIX: entité ajoutée pour correspondre à la table "bourses" et à la
// colonne inscriptions.bourse_id du formulaire (étape "Responsable").
// Optionnelle, non encore sélectionnée par InscriptionRepository ->
// ajout 100% sans risque pour l'existant.

class Bourse{

    private ?int $id;
    private string $nom_bourse;
    private float $taux_reduction;

    public function __construct(
        ?int $id = null,
        string $nom_bourse = 'Aucune',
        float $taux_reduction = 0.0
    ) {
        $this->id = $id;
        $this->nom_bourse = $nom_bourse;
        $this->taux_reduction = $taux_reduction;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getNomBourse(): string
    {
        return $this->nom_bourse;
    }
    public function getTauxReduction(): float
    {
        return $this->taux_reduction;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->bourse_id ?? null,
            nom_bourse: $obj->nom_bourse ?? 'Aucune',
            taux_reduction: isset($obj->taux_reduction) ? (float)$obj->taux_reduction : 0.0
        );
    }
}
