<?php

require_once(dirname(__DIR__,2)."/Core/Database.php");
require_once(dirname(__DIR__)."/Entity/Classe.php");

class ClasseRepository{

    public static function getAll(): array
    {
        $sql = "SELECT id, nom_niveau, nom_classe FROM classes ORDER BY nom_niveau, nom_classe";
        $query = Database::executeQuery($sql, [], false);
//  var_dump($query);die;
        $classes = [];
         $classes = array_map(fn($classe)=> Classe::toEntity($classe),$query);
        // var_dump($classes);die;

        return $classes;
    }
}

// ClasseRepository::getAll();
