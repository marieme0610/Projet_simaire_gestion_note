<?php

require_once(dirname(__DIR__)."/Core/Debug.php");
require_once(dirname(__DIR__)."/Core/Controller.php");

class SaveInscription{

   

    public static function userConnect(){
        $_SESSION['userConnet'] = 'Fatima FALL';
        $user = $_SESSION['userConnet'];
        return $user;
    }

    public static function saveInscription(){

       $step = (isset($_GET['step']) ? ($_GET['step']) : 1);

       if ($_SERVER['REQUEST_METHOD']=='POST') {
            $nom = $_POST['nom'];
            $prenom = $_POST['prenom'];
            $nextStep = $step+1;
            header("Location:".WEB_ROUTE."/saveInscription?step=".$nextStep);
            exit;
           

    //    Debug::dd($nom);

       }

    //    Debug::dd($step);


        Controller::renderView('SaveRegister', [
           'step'=>$step
        ]);
    }

   
}