<?php

class AnneeScolaire{

    private ?int $id;
    private string $annee_interval;
    private int $actif;
    private array $inscriptions;

    public function __construct(
        string $annee_interval = '',
        int $actif = 0,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->annee_interval = $annee_interval;
        $this->actif = $actif;
        $this->inscriptions = [];
    }

    public function getId(){
        return $this->id;
    }
    public function getAnneeInterval(){
        return $this->annee_interval;
    }
    public function getActif(){
        return $this->actif;
    }

    // FIX: "$this->inscription" (singulier) n'était jamais déclaré ->
    // erreur PHP à l'appel. Renommé en $inscriptions (pluriel, déjà
    // utilisé par addInscription juste en dessous) et initialisé au
    // constructeur.
    public function getInscriptions(): array{
        return $this->inscriptions;
    }

    public function addInscription(Inscription $inscription): void
    {
        $this->inscriptions[] = $inscription;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            annee_interval: $obj->annee_interval,
            actif: (int)($obj->actif ?? 0),
            id: $obj->annee_scolaire_id ?? $obj->id ?? null
        );
    }

}
