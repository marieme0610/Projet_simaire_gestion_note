<?php

    
class Transfere{
   private StatutTransfere $type_transfere;
   private string $etablissement;
   private Inscription $inscription;  
   private ?int $id; 
   public function __construct(
    Inscription $inscription,
    string $etablissement,
    StatutTransfere $type_transfere = StatutTransfere::ENTRANT,
    ?int $id = null,

   )
    {
    $this->type_transfere = $type_transfere;
    $this->etablissement = $etablissement;
    $this->inscription = $inscription;
    $this->id = $id;

}
public function getId(): ?int
{
    return $this->id;       
}
public function getTypeTransfere(): StatutTransfere
{
    return $this->type_transfere;       
}
public function getEtablissement(): string{
    
    return $this->etablissement;       
}
public function getInscription(): Inscription{
    
    return $this->inscription;       

}
public function setTypeTransfere(StatutTransfere $type_transfere): void
{
    $this->type_transfere = $type_transfere;
}
}