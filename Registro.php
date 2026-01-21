<?php include("./config.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Majab Global - Maquinaria Textil</title>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <style>
        body {
            background-image: url('images/Fondo.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 5%;
            margin: 0;
        }
        .btn {
            display: inline-block;
            background-color: #b19e5a; /* Color del botón en tono dorado */
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #8b773f; /* Color del botón en tono dorado más oscuro al pasar el mouse */
        }
    </style>
</head>

<body class="container mt-5">

<div class="container mt-5">
    <!-- formulario de persona -->
    <div class="card mb-5">

        <!-- datos -->
        <div class="card-body">
            <!-- mostrar mensajes para guardar -->
            <?php if (isset($_GET['status'])) : ?>
                <?php
                if ($_GET['status'] == 'success')
                    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                        <strong>Guardado!</strong> Se registro corectamente!
                        <button type='button' class='btn-close' onclick='clicking()' data-bs-dismiss='alert' aria-label='Close'></button>
                      </div>";
                else
                    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                        <strong>Problemas!</strong> Error al registarse!
                        <button type='button' class='btn-close' onclick='clicking()' data-bs-dismiss='alert' aria-label='Close'></button>
                      </div>";
                ?>
            <?php endif; ?>

            <form class="row g-3" action="save.php" method="POST" onsubmit="return validarFormulario()">
                <div class="col-12">
                    <label for="nombre" class="form-label">Nombres: </label>
                    <input type="text" name="nombre" class="form-control" placeholder="Pedro" required>
                </div>
                <div class="col-12">
                    <label for="apellido" class="form-label">Apellidos: </label>
                    <input type="text" name="apellido" class="form-control" placeholder="Perez" required>
                </div>
                <div class="col-md-6">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" name="correo" class="form-control" placeholder="correo@example.com" required>
                    <div class="invalid-feedback">Ingrese un correo electrónico válido.</div>
                </div>
                <div class="col-md-6">
                    <label for="contraseña" class="form-label">Contraseña</label>
                    <input type="password" id="password" name="contraseña" class="form-control" placeholder="Contraseña" required>
                </div>
                <div class="col-md-6">
                    <label for="ci" class="form-label">CI</label>
                    <input type="text" name="ci" class="form-control" placeholder="64190021" required>
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" placeholder="64190021" required>
                </div>
                <div class="col-12">
                    <label for="correo" class="form-label">direccion</label>
                    <input type="text" name="direccion" class="form-control" placeholder="64190021" required>
                </div>

                <div class="col-md-6">
                    <a class="btn btn-primary" href="Login.php">Iniciar sesion</a>
                </div>
                
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary" value="daftar" name="enviar"><i class="fa fa-plus"></i><span class="ms-2">Registarse</span></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Jquery -->
    <script src="./js/jquery.min.js"></script>

    <!-- Javascript bundle with popper bootstrap -->
    <script src="./js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>

    <!-- Función para redireccionar -->
    <script>
        function clicking() {
            window.location.href = './Login.php';
        }
    </script>
    
    <!-- Función para validar contraseña -->
    <script>
        function validarFormulario() {
            var password = document.getElementById("password").value;
            var uppercaseRegex = /[A-Z]/;
            var specialCharRegex = /[\W_]/;

            if (!uppercaseRegex.test(password) || !specialCharRegex.test(password)) {
                alert("La contraseña debe contener al menos una letra mayúscula y un carácter especial.");
                return false;
            }

            return true;
        }
    </script>
</body>
</html>
