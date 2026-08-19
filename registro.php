<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crear cuenta</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-icon">
            👤
        </div>

        <h1>Crear cuenta</h1>

        <p class="subtitle">
            Registra un nuevo usuario
        </p>

        <form action="guardar_usuario.php" method="POST">

            <div class="input-group">

                <label for="nombre">
                    Nombre completo
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    placeholder="Ingresa tu nombre"
                    required
                >

            </div>

            <div class="input-group">

                <label for="correo">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    id="correo"
                    name="correo"
                    placeholder="correo@ejemplo.com"
                    required
                >

            </div>

            <div class="input-group">

                <label for="password">
                    Contraseña
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Ingresa tu contraseña"
                    required
                >

            </div>

            <button
                type="submit"
                class="login-button"
            >
                Crear cuenta
            </button>

        </form>

        <p class="login-footer">

            ¿Ya tienes una cuenta?

            <a href="login.php">
                Iniciar sesión
            </a>

        </p>

    </div>

</body>

</html>