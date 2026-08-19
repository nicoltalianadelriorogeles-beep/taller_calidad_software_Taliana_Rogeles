<?php

session_start();

if (!isset($_SESSION["usuario"])) {

    header("Location: login.php");

    exit();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Inicio</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-icon">
            👋
        </div>

        <h1>
            ¡Bienvenido!
        </h1>

        <p class="subtitle">

            Hola,
            <strong>
                <?php echo $_SESSION["usuario"]; ?>
            </strong>

        </p>

        <p style="
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        ">
            Has iniciado sesión correctamente.
            <br>
            Ahora puedes acceder al sistema.
        </p>

        <a
            href="cerrar.php"
            class="login-button"
            style="
                display: block;
                text-decoration: none;
                text-align: center;
            "
        >
            Cerrar sesión
        </a>

        <p class="login-footer">
            Sistema de acceso
        </p>

    </div>

</body>

</html>