<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacto - Majab Global</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0px;
      padding: 0px;
      background-color: #f8f4e3;
    }
    header {
      background-color: #000; /* Fondo del encabezado en tono dorado */
      color: #fff;
      display: flex;
      padding: 5px 10%;
      align-items: center;
      justify-content: space-between;

    }
    nav {
            background-color:  #f8b133;
            color: #fff;
            text-align: center;
            padding: 1%;
            margin-bottom: 10px; /* Nuevo */
        }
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
            background-color:#fcd99b;; /*al pasar el mouse*/
        }
    .container {
      max-width: 1500px;
      margin: 30px;
      padding: 20px;
      display: flex;    
    }
    .sucursal {
      width: 80%;
      background-color: #fff;
      padding: 20px;
      box-shadow: 0 0 30px rgba(0.1, 0.1, 0.1, 0.1);
      border-radius: 5px;
    }
    .sucursal h3 {
      color: #b19e5a;
      font-size: 20px;
      margin-bottom: 10px;
    }
    .mapa-container {
      position: relative;
      width: 100%;
      padding-top: 56.25%;
    }
    .mapa {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
    }
    .sucursal p {
      margin-bottom: 10px;
    }
    .btn-whatsapp, .btn-maps {
      display: inline-block;
      background-color: #25D366;
      color: #fff;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 5px;
      margin-right: 10px;
      transition: background-color 0.3s ease;
    }
    .btn-maps {
      background-color: #4285F4;
    }
    .btn-whatsapp:hover, .btn-maps:hover {
      background-color: #075E54;
    }
    .sucursal img {
      max-width: 100%;
      margin-bottom: 15px;
    }
    .sucursal + .sucursal {
      margin:5px;
    }
    .logo img {
      height: 80px;
      
    }


    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        padding: 10px;
      }
      .sucursal {
        flex: 1 1 100%;
      }
    }
  </style>
</head>
<body>
  <header>
  <div class="logo">
    <img src="images/LogoMajabGlobal.png" alt="Logo de Majab Global">
    </div>  
    <h1>Majab Global - Maquinaria Textil</h1>
    <p>Transformando la industria textil con innovación y calidad.</p>
  </header>
  <nav>
    <ul>
      <li><a href="index.php">Inicio</a></li>
      <li><a href="sobre.php">Sobre Nosotros</a></li>
      <li><a href="tienda.php">Producto</a></li>
      <li><a href="contacto.php">Contacto</a></li>
      <li>
            <?php
          session_start();
          if (isset($_SESSION["nombre"]) && isset($_SESSION["apellido"])) {
              echo $_SESSION["nombre"] . " " . $_SESSION["apellido"];
              echo '<a href="logout.php">Cerrar Sesión</a>';
          } else {
              echo '<a href="Login.php">Iniciar Sesión</a>';
          }
            ?>
        </li>
    </ul>
  </nav>
  <div class="container">
    <div class="sucursal">
      <h3>Central Bolivia</h3>
      <img src="images/Contacto1.jpg" alt="Sucursal 1" style="max-width: 100%; height: auto;">
      <div class="mapa-container">
        <iframe class="mapa" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7600.444210147334!2d-63.15103849682008!3d-17.734170962521457!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93f1e7be28e55999%3A0xb18b29a3f7661bc4!2sConfecciones%20Majad!5e0!3m2!1ses-419!2sbo!4v1716941020660!5m2!1ses-419!2sbo" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      <p>Teléfono: 74960520</p>
      <p>Correo: confeccionesmajad@hotmail.com</p>
      <a href="https://wa.me/74960520" class="btn-whatsapp">Contactar por WhatsApp</a>
      <a href="https://maps.app.goo.gl/Nn2MdYGmGZm4WEpT7" class="btn-maps">Ver en Google Maps</a>
    </div>
    <div class="sucursal">
      <h3>Central Peru</h3>
      <img src="images/sucursal.jpg" alt="Sucursal" style="max-width: 100%; height: auto;">
      <div class="mapa-container">
        <iframe class="mapa" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31986632.456625476!2d-109.85080151712735!3d-11.861975103494522!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105d770eb5c1d01%3A0x89e30af512a8b668!2sMAJAD%20GLOBAL%20E.I.R.L.%20-%20PER%C3%9A!5e0!3m2!1ses-419!2sbo!4v1716941727032!5m2!1ses-419!2sbo" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      <p>Teléfono: +519 73441853</p>
      <p>Correo: confeccionesmajad@hotmail.com</p>
      <a href="https://wa.me/73441853" class="btn-whatsapp">Contactar por WhatsApp</a>
      <a href="https://maps.app.goo.gl/eHb7Uzk7XhsPb1ag8" class="btn-maps">Ver en Google Maps</a>
    </div>
  </div>
</body>