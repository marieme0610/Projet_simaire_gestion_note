<?php

require_once(dirname(__DIR__)."/Entity/Classe.php");
require_once(dirname(__DIR__)."/Entity/Matiere.php");

// FIX: fichier vide dans le projet, alors que Classe::addMatiereClasse()
// utilise déjà "MatiereClasse" comme type-hint et que la table
// matiereClasses existe. Ajout sans risque : rien n'appelait cette
// classe jusqu'ici (le type-hint n'était jamais déclenché faute
// d'appel), donc aucun comportement existant ne change.
//
// CREATE TABLE matiereClasses (
//     id SERIAL PRIMARY KEY,
//     classe_id INT NOT NULL REFERENCES classes(id),
//     matiere_id INT NOT NULL REFERENCES matieres(id)
// );

class MatiereClasse{

    private ?int $id;
    private Classe $classe;
    private Matiere $matiere;

    public function __construct(
        Classe $classe,
        Matiere $matiere,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->classe = $classe;
        $this->matiere = $matiere;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getClasse(): Classe
    {
        return $this->classe;
    }
    public function getMatiere(): Matiere
    {
        return $this->matiere;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            classe: Classe::toEntity($obj),
            matiere: Matiere::toEntity($obj),
            id: $obj->matiere_classe_id ?? $obj->id ?? null
        );
    }

}
