<?php

class Periode{

    private ?int $id;
    private string $nom_periode;

    public function __construct(
        ?int $id = null,
        string $nom_periode = ''
    ) {
        $this->id = $id;
        $this->nom_periode = $nom_periode;
    }

    public function getId(){
        return $this->id;
    }
    public function getPeriode(){
        return $this->nom_periode;
    }

    // FIX: toEntity() manquant, ajouté (utilisé par Evaluation ci-dessous).
    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->periode_id ?? $obj->id ?? null,
            nom_periode: $obj->nom_periode ?? ''
        );
    }

}
