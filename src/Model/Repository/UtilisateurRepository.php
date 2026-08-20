<?php
require_once(dirname(__DIR__,2)."/Core/Database.php");
require_once(dirname(__DIR__)."/Entity/Utilisateur.php");

// FIX CRITIQUE: ce fichier déclarait "class Utilisateur" (copier-coller
// de l'entité) au lieu de "class UtilisateurRepository". Rien ne le
// require actuellement donc ça ne plantait pas encore, mais le jour où
// ce repository est chargé en même temps que Entity/Utilisateur.php
// (ex: login), PHP fatal immédiatement :
// "Cannot declare class Utilisateur, because the name is already in use".

class UtilisateurRepository{
    public static function getUser(){

    }
}
