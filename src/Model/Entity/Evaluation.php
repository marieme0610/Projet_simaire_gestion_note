<?php

require_once(dirname(__DIR__)."/Entity/Inscription.php");
require_once(dirname(__DIR__)."/Entity/Matiere.php");
require_once(dirname(__DIR__)."/Entity/Periode.php");
require_once(dirname(__DIR__)."/Entity/Utilisateur.php");
require_once(dirname(__DIR__)."/Entity/MatiereClasse.php");

// FIX: fichier vide dans le projet alors que la table "evaluations"
// existe. Ajout sans risque : aucun repository/contrôleur ne l'utilise
// encore aujourd'hui, prêt pour le jour où le bulletin sera implémenté.
//
// CREATE TABLE evaluations (
//     id SERIAL PRIMARY KEY,
//     inscription_id INT REFERENCES inscriptions(id) ON DELETE CASCADE,
//     matiere_id INT REFERENCES matieres(id) ON DELETE CASCADE,
//     periode_id INT REFERENCES periodes(id) ON DELETE CASCADE,
//     devoir1 NUMERIC(4,2),
//     devoir2 NUMERIC(4,2),
//     composition NUMERIC(4,2),
//     utilisateur_id INT NOT NULL REFERENCES utilisateurs(id),
//     matiere_classe_id INT NOT NULL REFERENCES matiereClasses(id)
// );

class Evaluation{

    private ?int $id;
    private ?Inscription $inscription;
    private ?Matiere $matiere;
    private ?Periode $periode;
    private ?float $devoir1;
    private ?float $devoir2;
    private ?float $composition;
    private ?Utilisateur $utilisateur;
    private ?MatiereClasse $matiereClasse;

    public function __construct(
        ?Utilisateur $utilisateur = null,
        ?MatiereClasse $matiereClasse = null,
        ?Inscription $inscription = null,
        ?Matiere $matiere = null,
        ?Periode $periode = null,
        ?float $devoir1 = null,
        ?float $devoir2 = null,
        ?float $composition = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->inscription = $inscription;
        $this->matiere = $matiere;
        $this->periode = $periode;
        $this->devoir1 = $devoir1;
        $this->devoir2 = $devoir2;
        $this->composition = $composition;
        $this->utilisateur = $utilisateur;
        $this->matiereClasse = $matiereClasse;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getInscription(): ?Inscription
    {
        return $this->inscription;
    }
    public function getMatiere(): ?Matiere
    {
        return $this->matiere;
    }
    public function getPeriode(): ?Periode
    {
        return $this->periode;
    }
    public function getDevoir1(): ?float
    {
        return $this->devoir1;
    }
    public function getDevoir2(): ?float
    {
        return $this->devoir2;
    }
    public function getComposition(): ?float
    {
        return $this->composition;
    }
    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }
    public function getMatiereClasse(): ?MatiereClasse
    {
        return $this->matiereClasse;
    }

    // Moyenne classique : (devoir1 + devoir2 + 2*composition) / 4.
    // Renvoie null tant que toutes les notes ne sont pas saisies.
    public function getMoyenne(): ?float
    {
        if ($this->devoir1 === null || $this->devoir2 === null || $this->composition === null) {
            return null;
        }
        return round(($this->devoir1 + $this->devoir2 + 2 * $this->composition) / 4, 2);
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            utilisateur: !empty($obj->utilisateur_id) ? Utilisateur::toEntity($obj) : null,
            matiereClasse: !empty($obj->matiere_classe_id) ? MatiereClasse::toEntity($obj) : null,
            inscription: !empty($obj->inscription_id) ? Inscription::toEntity($obj) : null,
            matiere: !empty($obj->matiere_id) ? Matiere::toEntity($obj) : null,
            periode: !empty($obj->periode_id) ? Periode::toEntity($obj) : null,
            devoir1: isset($obj->devoir1) ? (float)$obj->devoir1 : null,
            devoir2: isset($obj->devoir2) ? (float)$obj->devoir2 : null,
            composition: isset($obj->composition) ? (float)$obj->composition : null,
            id: $obj->evaluation_id ?? $obj->id ?? null
        );
    }

}
