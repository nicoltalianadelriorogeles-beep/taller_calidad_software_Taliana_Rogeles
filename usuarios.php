<?php

include("conexion.php");

$sql = "SELECT * FROM usuarios ORDER BY id DESC";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Usuarios</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="users-container">

        <h1>👥 Usuarios registrados</h1>

        <p class="subtitle">
            Administración de usuarios
        </p>

        <a
            href="registro.php"
            class="login-button"
            style="
                display: inline-block;
                width: auto;
                text-decoration: none;
                margin-bottom: 25px;
            "
        >
            + Nuevo usuario
        </a>

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Contraseña</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php while ($usuario = $resultado->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo $usuario["id"]; ?>
                        </td>

                        <td>
                            <?php echo $usuario["nombre"]; ?>
                        </td>

                        <td>
                            <?php echo $usuario["correo"]; ?>
                        </td>

                        <td>
                            <?php echo $usuario["password"]; ?>
                        </td>

                        <td>

                            <a
                                href="editar_usuario.php?id=<?php echo $usuario["id"]; ?>"
                                class="edit-button"
                            >
                                Editar
                            </a>

                            <a
                                href="eliminar_usuario.php?id=<?php echo $usuario["id"]; ?>"
                                class="delete-button"
                                onclick="return confirm('¿Seguro que deseas eliminar este usuario?');"
                            >
                                Eliminar
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

        <br>

        <a href="login.php">
            ← Volver al login
        </a>

    </div>

</body>

</html>