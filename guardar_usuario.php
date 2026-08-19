<?php

include("conexion.php");

$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$password = $_POST["password"];

$sql = "INSERT INTO usuarios (nombre, correo, password)
        VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "sss",
    $nombre,
    $correo,
    $password
);

if ($stmt->execute()) {

    header("Location: usuarios.php");
    exit();

} else {

    echo "Error al registrar el usuario: " . $conexion->error;

}

?>