<?php

require_once(dirname(__DIR__)."/src/Core/SessionManager.php");
require_once(dirname(__DIR__)."/src/Core/Router.php");
require_once(dirname(__DIR__)."/src/Controller/InscriptionController.php");
require_once(dirname(__DIR__)."/src/Controller/AuthController.php");
require_once(dirname(__DIR__)."/src/Controller/SaveInscriptionController.php");

define('WEB_ROUTE','http://localhost:8000');

SessionManager::init_session();
$CPInscription = new InscriptionController();
$Register = new AuthController();
$saveInscrit = new SaveInscription();

$routes = [
    '/'           => ['controller' => $CPInscription, 'action' => 'list'],
    '/register'           => ['controller' => $Register, 'action' => 'register'],
    '/saveInscription'           => ['controller' => $saveInscrit, 'action' => 'saveInscription']
];

$router = new Router($routes);
$router->route();
