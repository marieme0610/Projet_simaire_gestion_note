<?php

require_once(dirname(__DIR__)."/Entity/Eleve.php");
require_once(dirname(__DIR__)."/Entity/Classe.php");
require_once(dirname(__DIR__)."/Entity/Niveau.php");
require_once(dirname(__DIR__)."/Entity/AnneeScolaire.php");
require_once(dirname(__DIR__)."/Entity/Statut.php");
require_once(dirname(__DIR__)."/Entity/Etablissement.php");
require_once(dirname(__DIR__)."/Entity/Bourse.php");

class Inscription{

    private ?int $id;
    private string $date_inscription;
    private Eleve $eleve;
    // FIX: classe_id est désormais nullable côté base (classe facultative
    // dans le formulaire) -> Classe doit pouvoir être null. Le paramètre
    // reste positionnel au même endroit qu'avant, donc rien d'existant
    // n'est cassé : InscriptionRepository fournit toujours une classe
    // aujourd'hui (INNER JOIN classes), donc le comportement actuel est
    // strictement identique.
    private ?Classe $classe;
    private AnneeScolaire $annee_scolaire;
    private Statut $statut;
    private Etablissement $etablissement;
    // FIX: niveau et bourse ajoutés en fin de constructeur (paramètres
    // optionnels, défaut null) -> aucun appel existant à
    // "new Inscription(...)" n'est affecté (aucun n'existe ailleurs que
    // toEntity() ci-dessous, vérifié dans tout le projet).
    private ?Niveau $niveau;
    private ?Bourse $bourse;
    private array $transferes;
    private array $statuts;

    public function __construct(
        Eleve $eleve,
        ?Classe $classe,
        AnneeScolaire $annee_scolaire,
        Statut $statut,
        Etablissement $etablissement,
        ?int $id = null,
        ?string $date_inscription = null,
        ?Niveau $niveau = null,
        ?Bourse $bourse = null
    ) {
        $this->id = $id;
        $this->date_inscription = $date_inscription ?? date('Y-m-d');
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->annee_scolaire = $annee_scolaire;
        $this->statut = $statut;
        $this->etablissement = $etablissement;
        $this->niveau = $niveau;
        $this->bourse = $bourse;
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
    public function getClasse(): ?Classe
    {
        return $this->classe;
    }
    public function getNiveau(): ?Niveau
    {
        return $this->niveau;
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
    public function getBourse(): ?Bourse
    {
        return $this->bourse;
    }
    public function getTransferes(): array
    {
        return $this->transferes;
    }
    public function addTransfere(Transfere $transfere): void
    {
        $this->transferes[] = $transfere;
    }
    // NOTE: ce couple getStatuts()/addStatut() ne correspond à aucune
    // table (une inscription n'a qu'un seul statut_id à la fois, pas
    // d'historique). Laissé tel quel volontairement (rien ne l'utilise
    // dans le projet actuel) pour ne rien casser ; à supprimer ou à
    // transformer en historique de statuts / documents plus tard si tu
    // en as besoin.
    public function getStatuts(): array
    {
        return $this->statuts;
    }
    public function addStatut(Statut $statut): void
    {
        $this->statuts[] = $statut;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            eleve: Eleve::toEntity($obj),
            // FIX: classe seulement instanciée si nom_classe est présent,
            // pour être prête le jour où le repository passera en LEFT
            // JOIN (inscription sans classe). Aujourd'hui l'INNER JOIN
            // garantit toujours nom_classe -> comportement inchangé.
            classe: !empty($obj->nom_classe) ? Classe::toEntity($obj) : null,
            annee_scolaire: AnneeScolaire::toEntity($obj),
            statut: Statut::toEntity($obj),
            etablissement: Etablissement::toEntity($obj),
            id: $obj->ins_id ?? null,
            date_inscription: $obj->date_inscription ?? null,
            // FIX: niveau et bourse hydratés seulement si les colonnes
            // correspondantes existent dans la ligne. Tant que
            // InscriptionRepository ne les sélectionne pas, ces deux
            // valeurs restent null -> comportement identique à avant.
            niveau: isset($obj->nom_niveau) ? Niveau::toEntity($obj) : null,
            bourse: !empty($obj->bourse_id) ? Bourse::toEntity($obj) : null
        );
    }
}
