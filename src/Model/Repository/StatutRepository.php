<?php

require_once(dirname(__DIR__,2)."/Core/Database.php");
require_once(dirname(__DIR__,2)."/Core/Debug.php");
require_once(dirname(__DIR__)."/Entity/Statut.php");

class StatutRepository{

    public static function getAllStatut(): array
    {
        $sql = "SELECT id, nom_statut FROM statuts_inscriptions ORDER BY id";
        $query = Database::executeQuery($sql, [], false);

        $statuts = [];
         $statuts = array_map(fn($statut)=>Statut::toEntity($statut),$query);

    //    Debug::dd($statuts);

        return $statuts;
    }
}

// StatutRepository::getAllStatut();