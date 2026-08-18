<?php

require_once(dirname(__DIR__,2)."/Core/Database.php");
require_once(dirname(__DIR__,2)."/Core/Debug.php");
class EleveRepository{

    public static function getInfoEleve(){
        $sql = "ev.id,ev.prenom,ev.nom,ev.matricule,
                ev.date_naissance,cl.nom_classe,
                cl.nom_niveau,et.nom,tu.nom,tu.telephone,
                st.nom FROM eleves ev INNER JOIN inscriptions i
                ON ev.id = i.eleve_id INNER JOIN classes cl ON
                cl.id = i.classe_id INNER JOIN etablissements et 
                ON i.etablissement_id = et.id INNER JOIN tuteurs tu 
                ON tu.id = e.tuteurs INNER JOIN statuts ON st.id = i.statut_id";

        $query = Database::query($sql,false);
        Debug::dd($query);
    }
}