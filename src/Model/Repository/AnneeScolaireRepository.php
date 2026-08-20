<?php
require_once(dirname(__DIR__,2)."/Core/Database.php");
require_once(dirname(__DIR__,2)."/Core/Debug.php");
require_once(dirname(__DIR__,2)."/Model/Entity/AnneeScolaire.php");

class AnneeScolaireRepository{
    public static function getAnneeActif():AnneeScolaire{
        $sql = "SELECT a.annee_interval 
                FROM anneScolaires a 
                WHERE a.actif = 1";
        $query = Database::query($sql);

        // Debug::dd(AnneeScolaire::toEntity($query));
        return AnneeScolaire::toEntity($query);
    }
}

// AnneeScolaireRepository::getAnneeActif();