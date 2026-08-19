<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-icon">
            🔐
        </div>

        <h1>Bienvenido</h1>

        <p class="subtitle">
            Inicia sesión para continuar
        </p>


        <form action="validar.php" method="POST">

            <div class="input-group">

                <label for="correo">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    id="correo"
                    name="correo"
                    placeholder="Ingresa tu correo"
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
                Iniciar sesión
            </button>

        </form>


        <p class="login-footer">
            Sistema de acceso seguro
        </p>

    </div>

</body>

</html>