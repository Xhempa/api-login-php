<?php

/*
|--------------------------------------------------------------------------
| Rutas de la API
|--------------------------------------------------------------------------
|
| Este archivo recibe la acción enviada por la URL y ejecuta el
| método correspondiente del AuthController.
|
*/

require_once __DIR__ . "/../controllers/AuthController.php";

$controller = new AuthController();

$accion = $_GET["action"] ?? "";

switch($accion)
{

    case "register":

        $controller->register();

        break;

    case "login":

        $controller->login();

        break;

    default:

        header("Content-Type: application/json");

        echo json_encode([

            "success"=>false,

            "message"=>"Ruta no encontrada."

        ]);

        break;

}

?>