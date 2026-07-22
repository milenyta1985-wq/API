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

// Generar el hash de la contraseña para encriptar
$passwordHash = password_hash($datos["clave"], PASSWORD_DEFAULT);

// Prepara la consulta SQL para evitar inyecciones SQL.
$sql = $conexion->prepare("
INSERT INTO usuarios(nombre,apellido,telefono,correo,clave)
VALUES(?,?,?,?,?)
");

// Ejecuta la consulta enviando los valores recibidos.
$sql->execute([

    $datos["nombre"],
    $datos["apellido"],
    $datos["telefono"],
    $datos["correo"],
    $passwordHash
]);

// Devuelve una respuesta en formato JSON indicando que el registro fue exitoso.
echo json_encode([
    "mensaje" => "Registro exitoso"
]);
?>