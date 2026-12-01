<?php
require_once('libs/Router.php');
require_once('app/controller/PlantaApiController.php');

$router = new Router();

$router->addRoute('plantas', 'GET', 'PlantaApiController', 'getPlantas');
$router->addRoute('plantas/:ID', 'GET', 'PlantaApiController', 'getPlanta');
$router->addRoute('plantas', 'POST', 'PlantaApiController', 'addPlanta');
$router->addRoute('plantas/:ID', 'PUT', 'PlantaApiController', 'updatePlanta');

$router->setDefaultRoute('PlantaApiController', 'rutaNoEncontrada');

$router->route($_GET['resource'], $_SERVER['REQUEST_METHOD']);
