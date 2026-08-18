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
// CREATE TABLE matiereClasses (
//     id SERIAL PRIMARY KEY,
//     classe_id INT NOT NULL REFERENCES classes(id),
//     matiere_id INT NOT NULL REFERENCES matieres(id)
// );
// CREATE TABLE classes (
//     id SERIAL PRIMARY KEY,
//     nom_niveau VARCHAR(50) NOT NULL
// );
class Classe{
    private string $nom_niveau;
    private string $nom_classe;
    private ?int $id;
    private array $matiereClasses;
    private array $inscriptions;
    public function __construct(
        string $nom_niveau,
        ?int $id = null
    )
    {
        $this->nom_niveau = $nom_niveau;
        $this->nom_classe = $nom_niveau;
        $this->id = $id; 
        $this->matiereClasses = []; 
        $this->inscriptions = [];                  
    }
    public function getId(): ?int
    {
        return $this->id;       
    }
    public function getNomNiveau(): string
    {
        return $this->nom_niveau;       
    }
    public function getNomClasse(): string
    {
        return $this->nom_classe;       
    }
    public function setNomClasse(string $nom_classe): void
    {
        $this->nom_classe = $nom_classe;
    }
    public function setNomNiveau(string $nom_niveau): void
    {
        $this->nom_niveau = $nom_niveau;
    }
    public function getMatiereClasses(): array
    {
        return $this->matiereClasses;
    }
    public function addMatiereClasse(MatiereClasse $matiereClasse): void
    {
        $this->matiereClasses[] = $matiereClasse;
    }
    public function getInscriptions(): array
    {
        return $this->inscriptions;
    }
    public function addInscription(Inscription $inscription): void
    {
        $this->inscriptions[] = $inscription;
    }
}
