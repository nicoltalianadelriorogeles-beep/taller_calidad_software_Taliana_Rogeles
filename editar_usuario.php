<?php

include("conexion.php");

$id = $_GET["id"];

$sql = "SELECT * FROM usuarios WHERE id = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$resultado = $stmt->get_result();

$usuario = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar usuario</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-icon">
            ✏️
        </div>

        <h1>Editar usuario</h1>

        <p class="subtitle">
            Modifica los datos
        </p>

        <form action="actualizar_usuario.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?php echo $usuario["id"]; ?>"
            >

            <div class="input-group">

                <label>
                    Nombre
                </label>

                <input
                    type="text"
                    name="nombre"
                    value="<?php echo $usuario["nombre"]; ?>"
                    required
                >

            </div>

            <div class="input-group">

                <label>
                    Correo
                </label>

                <input
                    type="email"
                    name="correo"
                    value="<?php echo $usuario["correo"]; ?>"
                    required
                >

            </div>

            <div class="input-group">

                <label>
                    Contraseña
                </label>

                <input
                    type="text"
                    name="password"
                    value="<?php echo $usuario["password"]; ?>"
                    required
                >

            </div>

            <button
                type="submit"
                class="login-button"
            >
                Guardar cambios
            </button>

        </form>

        <p class="login-footer">

            <a href="usuarios.php">
                ← Volver a usuarios
            </a>

        </p>

    </div>

</body>

</html>