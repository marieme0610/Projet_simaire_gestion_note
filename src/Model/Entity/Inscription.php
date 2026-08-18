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

class Inscription{

    private int $id;
    private string $date_inscription;
    private Eleve $eleve;
    private Classe $classe;
    private AnneeScolaire $annee_scolaire;
    private Statut $statut;
    private Etablissement $etablissement;
    private array $transferes;
    private array $statuts;

    public function __construct(
        Eleve $eleve,
        Classe $classe,
        AnneeScolaire $annee_scolaire,
        Statut $statut,
        Etablissement $etablissement,
        ?int $id = null,
        ?string $date_inscription = null
    ) {
        $this->id = $id;
        $this->date_inscription = $date_inscription ?? date('Y-m-d');
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->annee_scolaire = $annee_scolaire;
        $this->statut = $statut;
        $this->etablissement = $etablissement;
        $this->transferes = [];
        $this->statuts = [];
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getDateInscription(): string
    {
        return $this->date_inscription;
    }
    public function getEleve(): Eleve
    {
        return $this->eleve;

}
public function getClasse(): Classe
{
    return $this->classe;
}

public function getAnneeScolaire(): AnneeScolaire
{
    return $this->annee_scolaire;
}
public function getStatut(): Statut
{
    return $this->statut;
}
public function getEtablissement(): Etablissement
{
    return $this->etablissement;
}
public function getTransfere(): array
{
    return $this->transferes;
}
public function addTransfere(Transfere $transfere): void
{
    $this->transferes[] = $transfere;
}
public function getStatuts(): array
{
    return $this->statuts;
}
public function addStatut(Statut $statut): void
{
    $this->statuts[] = $statut;
}
}       