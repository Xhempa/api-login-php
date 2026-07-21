<?php

/*
|--------------------------------------------------------------------------
| Modelo Usuario
|--------------------------------------------------------------------------
|
| Este modelo contiene todas las operaciones relacionadas con la tabla
| usuarios de la base de datos.
|
*/

require_once __DIR__ . "/../config/conexion.php";

class Usuario
{

    private $conexion;

    public function __construct()
    {
        $database = new Conexion();
        $this->conexion = $database->conectar();
    }

    /*
    |--------------------------------------------------------------------------
    | Registrar usuario
    |--------------------------------------------------------------------------
    */

    public function registrar($usuario, $password)
    {

        // Verificar si el usuario ya existe

        $consulta = $this->conexion->prepare(

            "SELECT id FROM usuarios WHERE usuario = ?"

        );

        $consulta->execute([$usuario]);

        if($consulta->rowCount() > 0){

            return [

                "success" => false,

                "message" => "El usuario ya existe."

            ];

        }

        // Encriptar contraseña

        $passwordEncriptada = password_hash(

            $password,

            PASSWORD_DEFAULT

        );

        // Registrar usuario

        $sql = $this->conexion->prepare(

            "INSERT INTO usuarios(usuario,password)

            VALUES(?,?)"

        );

        if($sql->execute([$usuario,$passwordEncriptada])){

            return [

                "success"=>true,

                "message"=>"Usuario registrado correctamente."

            ];

        }

        return [

            "success"=>false,

            "message"=>"No fue posible registrar el usuario."

        ];

    }

    /*
    |--------------------------------------------------------------------------
    | Iniciar sesión
    |--------------------------------------------------------------------------
    */

    public function login($usuario,$password)
    {

        $sql = $this->conexion->prepare(

            "SELECT * FROM usuarios

            WHERE usuario=?"

        );

        $sql->execute([$usuario]);

        if($sql->rowCount()==0){

            return [

                "success"=>false,

                "message"=>"Usuario no encontrado."

            ];

        }

        $datos = $sql->fetch(PDO::FETCH_ASSOC);

        if(password_verify(

            $password,

            $datos["password"]

        )){

            return [

                "success"=>true,

                "message"=>"Autenticación satisfactoria."

            ];

        }

        return [

            "success"=>false,

            "message"=>"Error en la autenticación."

        ];

    }

}

?>