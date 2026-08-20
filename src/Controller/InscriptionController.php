<?php
require_once(dirname(__DIR__)."/Model/Repository/InscriptionRepository.php");
require_once(dirname(__DIR__)."/Model/Repository/ClasseRepository.php");
require_once(dirname(__DIR__)."/Model/Repository/StatutRepository.php");
require_once(dirname(__DIR__)."/Model/Repository/AnneeScolaireRepository.php");
require_once(dirname(__DIR__)."/Model/DTO/FilterSearch.php");
require_once(dirname(__DIR__)."/Model/DTO/Pagable.php");
require_once(dirname(__DIR__)."/Core/Controller.php");
require_once(dirname(__DIR__)."/Controller/SaveInscriptionController.php");

class InscriptionController {
    public static function list() {
        $classes = ClasseRepository::getAll();
        $statut  = StatutRepository::getAllStatut();
        $user = SaveInscription::userConnect();

        $filters = new FilterSearch(
            (int) ($_GET['classe_id'] ?? 0),
            (int) ($_GET['statut_id'] ?? 0),
            trim((string) ($_GET['search'] ?? '')),
        );

        $page  = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
        $limit = 2;

        $pagination = new Pagable(
            isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1,
            2
        );

    //   Debug::dd($pagination);

        $inscriptions = InscriptionRepository::getInfoEleve($filters, 3,$pagination);

        $totalLigne   = InscriptionRepository::countInfoEleve($filters, 3);
        
        $totalPages   = ceil($totalLigne / $pagination->limit);
        $nbr          = count($inscriptions);
        $anne = AnneeScolaireRepository::getAnneeActif();
        // Debug::dd($anne);

        Controller::renderView('listInscription',[
            'inscriptions'=>$inscriptions,
            'classes'=>$classes,
            'statut'=>$statut,
            'filters'=>$filters,
            'page'=>$page,
            'totalPages'=>$totalPages,
            'nbr'=>$nbr,
            'anne'=>$anne,
            'user'=>$user
        ]);
    }
}