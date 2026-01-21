<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Majab Global - Maquinaria Textil</title>
    <link rel="stylesheet" href="https://unpkg.com/bulma@0.9.1/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <style>
    body {
      background-color: #f8f4e3; 
    }
    header {
      background-color: #f8b133 ; 
    }
    header {
  background-color: #f8b133; /* Fondo del encabezado en tono dorado */
  color: #fff;
  display: flex;
  padding: 5px 10%;
  align-items: center;
  justify-content: space-between;
}

nav {
  background-color: #fff; /* Fondo de la barra de navegación en blanco */
  color: #000;
  text-align: center;
  padding: 1%;
  margin-bottom: 10px;
  border-radius: 10px; /* Esquinas redondeadas */}

nav ul {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
}

nav ul li a {
  text-decoration: none;
  color: #000;
  padding: 5px 10px;
  border-radius: 5px;
  transition: background-color 0.3s ease;
}

nav ul li a:hover {
  background-color: #f8b133;
}

    footer {
      background-color: #f8b133; /* Fondo del pie de página en tono dorado */
      color: #fff;
      text-align: center;
      padding: 20px;
      width: 100%;
    }
    .social {
      margin-top: 20px;
    }
    .social a {
      display: inline-block;
      margin: 0 10px;
      color: #fff; /* Color de los enlaces en tono dorado */
      text-decoration: none;
      font-size: 20px;
    }
  </style>
</head>

<body>
<header>
  </header>
    <nav class="navbar is-warning" role="navigation" aria-label="main navigation">
    <nav>
    <ul>
    <li><a href="index.php">Inicio</a></li>
        <li><a href="sobre.php">Sobre Nosotros</a></li>
        <li><a href="tienda.php">Producto</a></li>
        <li><a href="Contacto.php">Contacto</a></li>
    </ul>
  </nav>
        <div class="navbar-brand">
            <button class="navbar-burger is-warning button" aria-label="menu" aria-expanded="false" data-target="navbarBasicExample">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>
        </div>
        <div class="navbar-menu">
            <div class="navbar-end">
                <div class="navbar-item">
                    <div class="buttons">
                        <a href="ver_carrito.php" class="button is-success">
                            <strong>Ver carrito <?php
                                                include_once "funciones.php";
                                                $conteo = count(obtenerIdsDeProductosEnCarrito());
                                                if ($conteo > 0) {
                                                    printf("(%d)", $conteo);
                                                }
                                                ?>&nbsp;<i class="fa fa-shopping-cart"></i></strong>
                        </a>
                    </div>
                </div>
                <div class="navbar-item">
                    <div class="buttons">
                        <a target="_blank" rel="noreferrer" href="index.php" class="button is-primary">
                            <strong>Cerrar Sesion</strong>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", () => {
            const boton = document.querySelector(".navbar-burger");
            const menu = document.querySelector(".navbar-menu");
            boton.onclick = () => {
                menu.classList.toggle("is-active");
                boton.classList.toggle("is-active");
            };
        });
    </script>
    <section class="section">