<?php

include("conexion.php");

$id = $_POST["id"];
$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$password = $_POST["password"];

$sql = "UPDATE usuarios
        SET nombre = ?, correo = ?, password = ?
        WHERE id = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "sssi",
    $nombre,
    $correo,
    $password,
    $id
);

if ($stmt->execute()) {

    header("Location: usuarios.php");
    exit();

} else {

    echo "Error al actualizar: " . $conexion->error;

}

?>