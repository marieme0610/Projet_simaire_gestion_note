<?php


// CREATE TABLE classes (
//     id SERIAL PRIMARY KEY,
//     nom_classe VARCHAR(50) NOT NULL,
//     nom_niveau VARCHAR(50) NOT NULL
// );
// Rien à corriger ici : cette entité correspond déjà exactement à la
// table (aucune colonne manquante ou mal nommée).
class Classe{
    private string $nom_niveau;
    private string $nom_classe;
    private ?int $id;
    private array $matiereClasses;
    private array $inscriptions;
    public function __construct(
        string $nom_niveau,
        string $nom_classe = '',
        ?int $id = null
    )
    {
        $this->nom_niveau = $nom_niveau;
        $this->nom_classe = $nom_classe !== '' ? $nom_classe : $nom_niveau;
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

    public static function toEntity(stdClass $obj):self{
        return new self(
            nom_niveau: $obj->nom_niveau ?? '',
            nom_classe: $obj->nom_classe,
            id: $obj->classe_id ?? $obj->id ?? null
        );
    }
}
