<?php

include("conexion.php");

$id = $_GET["id"];

$sql = "DELETE FROM usuarios WHERE id = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    header("Location: usuarios.php");
    exit();

} else {

    echo "Error al eliminar: " . $conexion->error;

}

?>