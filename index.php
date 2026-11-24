<?php

/**
 * FONDO MUNICIPAL DE MICRO INVERSIÓN BARRIAL 2026-2027
 * Municipalidad de Puente Alto - Front Controller (MVC)
 * Enrutador principal de la aplicación siguiendo la misma estructura de puentedigital
 */

require_once(dirname(__FILE__) . "/lib/Conf.class.php");
require_once(dirname(__FILE__) . "/controllers/HomeController.class.php");

$controllerName = isset($_GET['c']) ? trim($_GET['c']) : 'home';
$actionName = isset($_GET['a']) ? trim($_GET['a']) : 'index';

switch (strtolower($controllerName)) {
    case 'home':
    default:
        $controller = new HomeController();
        $controller->index();
        break;
}
