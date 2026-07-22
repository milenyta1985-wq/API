<?php

// incluir la conexion
include 'DB/Conexion.php';
// instanciar la conexion
$con = new Conexion();
$conexion = $con->conectar();

// Indica que la respuesta del servidor será en formato JSON.
header("Content-Type: application/json");

// Lee el cuerpo de la petición (JSON) y lo convierte en un arreglo asociativo.
$datos = json_decode(file_get_contents("php://input"), true);

//creacion de variables para evitar errores en caso de que no se envien los datos
$correo = $datos["correo"] ?? "";
$clave = $datos["clave"] ?? "";

//crear la consulta para buscar el usuario en la base de datos
$sql = $conexion->prepare("SELECT * FROM usuarios WHERE correo=?");
$sql->execute([$correo]);

//obtener el usuario de la base de datos
$usuarioDB = $sql->fetch(PDO::FETCH_ASSOC);

//verificar si el usuario existe y si la contraseña es correcta

if ($usuarioDB) {

    if (password_verify($clave, $usuarioDB["clave"])) {

        echo json_encode([
            "mensaje" => "Autenticacion Satisfactoria",
            "Acceso" => $usuarioDB["nombre"]
        ]);

    } else {

        echo json_encode([
            // "estado" => false,
            "mensaje" => "error de Autenticacion"
        ]);

    }

} else {

    echo json_encode([
        // "estado" => false,
        "mensaje" => "Usuario no existe"
    ]);

}


?>