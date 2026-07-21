<?php

/*
|--------------------------------------------------------------------------
| AuthController
|--------------------------------------------------------------------------
|
| Controlador encargado del registro e inicio de sesión.
| Recibe peticiones desde Postman en formato JSON,
| x-www-form-urlencoded o form-data.
|
*/

require_once __DIR__ . "/../models/Usuario.php";

class AuthController
{

    private $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    /*
    |--------------------------------------------------------------------------
    | Obtener datos enviados por la petición
    |--------------------------------------------------------------------------
    */

    private function obtenerDatos()
    {

        // Si llega información por JSON

        $json = json_decode(file_get_contents("php://input"), true);

        if (!empty($json)) {

            return $json;

        }

        // Si llega por form-data o x-www-form-urlencoded

        return $_POST;

    }

    /*
    |--------------------------------------------------------------------------
    | Registro
    |--------------------------------------------------------------------------
    */

    public function register()
    {

        header("Content-Type: application/json");

        $datos = $this->obtenerDatos();

        if (

            empty($datos["usuario"]) ||

            empty($datos["password"])

        ) {

            http_response_code(400);

            echo json_encode([

                "success" => false,

                "message" => "Todos los campos son obligatorios."

            ]);

            return;

        }

        if(strlen($datos["password"]) < 6){

            http_response_code(400);

            echo json_encode([

                "success"=>false,

                "message"=>"La contraseña debe tener mínimo 6 caracteres."

            ]);

            return;

        }

        $respuesta = $this->usuarioModel->registrar(

            trim($datos["usuario"]),

            trim($datos["password"])

        );

        if($respuesta["success"]){

            http_response_code(201);

        }else{

            http_response_code(400);

        }

        echo json_encode($respuesta);

    }

    /*
    |--------------------------------------------------------------------------
    | Inicio de sesión
    |--------------------------------------------------------------------------
    */

    public function login()
    {

        header("Content-Type: application/json");

        $datos = $this->obtenerDatos();

        if (

            empty($datos["usuario"]) ||

            empty($datos["password"])

        ) {

            http_response_code(400);

            echo json_encode([

                "success"=>false,

                "message"=>"Todos los campos son obligatorios."

            ]);

            return;

        }

        $respuesta = $this->usuarioModel->login(

            trim($datos["usuario"]),

            trim($datos["password"])

        );

        if($respuesta["success"]){

            http_response_code(200);

        }else{

            http_response_code(401);

        }

        echo json_encode($respuesta);

    }

}

?>