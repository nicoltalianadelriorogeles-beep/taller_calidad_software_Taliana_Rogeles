<?php

session_start();

include("conexion.php");

$correo = $_POST["correo"];
$password = $_POST["password"];

$sql = "SELECT * FROM usuarios WHERE correo = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("s", $correo);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 1) {

    $usuario = $resultado->fetch_assoc();

    if ($password === $usuario["password"]) {

        $_SESSION["usuario"] = $usuario["nombre"];
        $_SESSION["id"] = $usuario["id"];

        header("Location: inicio.php");
        exit();

    } else {

        echo "Contraseña incorrecta.";

    }

} else {

    echo "El usuario no existe.";

}

?>