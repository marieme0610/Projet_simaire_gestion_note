<?php

require_once(dirname(__DIR__)."/Entity/Tuteur.php");

class Eleve{

    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?DateTime $date_naissance;
    private string $matricule;
    private ?Tuteur $tuteur;
    // FIX: sexe et lieu_naissance ajoutés (colonnes ajoutées à la table
    // eleves). Optionnels par défaut pour ne rien casser tant que
    // InscriptionRepository ne les sélectionne pas encore.
    private string $sexe;
    private string $lieu_naissance;
    private array $inscriptions;

    public function __construct(
        ?int $id = null,
        string $nom = '',
        string $prenom = '',
        string $matricule = '',
        string $telephone = '',
        ?Tuteur $tuteur = null,
        ?DateTime $date_naissance = null,
        string $sexe = '',
        string $lieu_naissance = ''
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->date_naissance = $date_naissance;
        $this->telephone = $telephone;
        $this->tuteur = $tuteur;
        $this->sexe = $sexe;
        $this->lieu_naissance = $lieu_naissance;
        $this->inscriptions = [];
    }

    public function getId(){
        return $this->id;
    }
    public function getNom(){
        return $this->nom;
    }
    public function getPrenom(){
        return $this->prenom;
    }
    public function getMatricule(){
        return $this->matricule;
    }
    public function getTelephone(){
        return $this->telephone;
    }
    public function getSexe(){
        return $this->sexe;
    }
    public function getLieuNaissance(){
        return $this->lieu_naissance;
    }
    public function getDateNaiss(){
        return $this->date_naissance;
    }

    public function getTuteur(): ?Tuteur
    {
        return $this->tuteur;
    }

    public function setTuteur(Tuteur $tuteur): void
    {
        $this->tuteur = $tuteur;
    }

    // FIX: "$this->responsable_id" n'existait pas (propriété jamais
    // déclarée nulle part) -> erreur PHP à l'appel. On délègue au
    // tuteur, seule vraie source de cet id.
    public function getResponsableId(){
        return $this->tuteur?->getId();
    }

    // FIX: "$this->inscription" (singulier, jamais déclaré) ->
    // "$this->inscriptions" (déjà utilisé par addInscription).
    public function getInscriptions(): array
    {
        return $this->inscriptions;
    }

    public function addInscription(Inscription $inscription): void
    {
        $this->inscriptions[] = $inscription;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            id: $obj->eleve_id ?? null,
            // NOTE: prenom_eleve / nom_eleve viennent d'InscriptionRepository,
            // dont les alias étaient inversés (corrigé dans le repository :
            // ev.prenom AS prenom_eleve, ev.nom AS nom_eleve). Le mapping
            // ici reste inchangé, c'est la requête qui était fautive.
            prenom: $obj->prenom_eleve ?? '',
            nom: $obj->nom_eleve ?? '',
            matricule: $obj->matricule ?? '',
            telephone: $obj->telephone ?? '',
            date_naissance: isset($obj->date_naissance) && $obj->date_naissance ? new DateTime($obj->date_naissance) : null,
            tuteur: !empty($obj->tuteur_id) ? Tuteur::toEntity($obj) : null,
            sexe: $obj->sexe ?? '',
            lieu_naissance: $obj->lieu_naissance ?? ''
        );
    }

}
