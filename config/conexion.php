<?php

/*
|--------------------------------------------------------------------------
| Conexión a la base de datos
|--------------------------------------------------------------------------
|
| Este archivo establece la conexión con MySQL utilizando PDO.
| Será reutilizado por todos los servicios de la API.
|
*/

class Conexion
{

    private $host = "localhost";

    private $database = "api_login";

    private $user = "root";

    private $password = "";

    public function conectar()
    {

        try
        {

            $conexion = new PDO(

                "mysql:host={$this->host};dbname={$this->database};charset=utf8",

                $this->user,

                $this->password

            );

            $conexion->setAttribute(

                PDO::ATTR_ERRMODE,

                PDO::ERRMODE_EXCEPTION

            );

            return $conexion;

        }

        catch(PDOException $e)
        {

            die(

                json_encode(

                    [

                        "success"=>false,

                        "message"=>"Error de conexión: ".$e->getMessage()

                    ]

                )

            );

        }

    }

}

?>