<?php

class Role{

    private ?int $id;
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

    // FIX: toEntity() manquant, ajouté (utilisé par Utilisateur ci-dessous).
    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->role_id ?? $obj->id ?? null,
            nom_role: $obj->nom_role ?? ''
        );
    }

}
