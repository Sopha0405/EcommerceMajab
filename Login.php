<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Majab Global - Maquinaria Textil</title>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <!-- Inclusión de Font Awesome para el icono de ojo -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
body {
    background-image: url('images/Fondo.jpg');
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.container {
    background: rgba(255, 255, 255, 0.9); /* Mejorar la legibilidad con un fondo semi-transparente */
    border-radius: 10px; /* Bordes redondeados */
    box-shadow: 0 4px 15px rgba(0,0,0,0.2); /* Sombra suave */
    padding: 40px; /* Espaciado interno más generoso */
    width: auto; /* Ancho automático basado en el contenido */
    max-width: 450px; /* Máximo ancho del contenedor */
}

.card-img {
    width: 70%; /* Tamaño ajustado para el logo */
    margin-bottom: 20px;
}

.btn {
    width: 100%; /* Botones que ocupan todo el ancho */
    padding: 10px; /* Más relleno para botones más grandes */
    font-size: 16px; /* Tamaño de letra más grande para mejor lectura */
}

.btn:hover {
    background-color: #f8b133; /* Un tono más oscuro al pasar el mouse */
}

.input-group {
    display: flex;
    align-items: center;
    position: relative;
    border: 1px solid #ccc; /* Agrega un borde alrededor del grupo de entrada */
    border-radius: 5px; /* Redondea las esquinas del grupo de entrada */
    background: #fff; /* Fondo blanco para el input group */
}

.input-group .form-control {
    flex-grow: 1; /* Asegura que el input ocupe todo el espacio excepto el del ícono */
    border: none; /* Elimina el borde del input para usar el del grupo */
}

.input-group-text {
    position: absolute;
    right: 10px; /* Posiciona el ícono del ojo correctamente dentro del campo */
    border: none;
    background: transparent;
    z-index: 10; /* Asegura que el ícono esté sobre el campo de texto */
    padding: 0; /* Elimina el padding del contenedor del ícono */
}

.password-toggle {
    cursor: pointer; /* Hace el ícono clickeable */
    color: #6c757d; /* Ajusta el color para que combine o contraste adecuadamente */
    background: transparent;
    border: none;
    outline: none;
}


input[type="email"], input[type="password"] {
    height: 45px; /* Altura mayor para fácil interacción */
    font-size: 16px; /* Texto más grande dentro de los inputs */
    margin-bottom: 15px; /* Más margen para separación visual */
}
.form-control:focus {
    box-shadow: none; /* Elimina el shadow que aparece al enfocar el input */
}
    </style>
</head>

<body>
    <div class="container">
        <div class="card mb-5">
            <!-- mostrar mensajes para guardar -->
            <?php if (isset($_GET['status'])) : ?>
                <div class="alert <?php echo $_GET['status'] == 'success' ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                    <strong><?php echo $_GET['status'] == 'success' ? '¡Guardado!' : '¡Problemas!'; ?></strong>
                    <?php echo $_GET['status'] == 'success' ? 'Se inició sesión correctamente!' : 'No tienes cuenta. No pierdas tiempo y regístrate!'; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <div class="card-body">
                <form class="row g-3" action="Comprobar.php" method="POST" onsubmit="return validarFormulario()">
                    <div class="col-12 text-center">
                        <a href="index.php"><img src="images/LogoMajabGlobal.png" alt="Logo Majab Global" class="card-img"></a>
                    </div>
                    <div class="col-12 position-relative">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control" placeholder="correo@example.com" required>
                    </div>
                    <div class="col-12 position-relative">
                      <label for="password" class="form-label">Contraseña</label>
                       <div class="input-group">
                        <input type="password" id="password" name="contraseña" class="form-control" placeholder="Contraseña" required>
                        <span class="input-group-text" onclick="togglePasswordVisibility()" style="cursor: pointer;">
                      <i class="fa fa-eye password-toggle"></i>
                        </span>
                      </div>
                     </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary" value="daftar" name="login">Iniciar sesión</button>
                    </div>
                    <div class="col-md-6">
                        <a class="btn btn-secondary" href="Registro.php">Registrarse</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="./js/jquery.min.js"></script>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById('password');
            var toggleIcon = document.querySelector('.password-toggle');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>