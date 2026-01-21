<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sobre Nosotros - Majab Global</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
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
      max-width: 100%;
      margin: 10px;
      padding: 20px;
    }
    .section h3 {
      color: #b19e5a;
      font-size: 24px;
      margin-bottom: 20px;
    }
    .section-content {
      display: flex;
      align-items: center;
    }
    .section-content img {
      width: 50%;
      margin-right: 20px;
      border-radius: 5px;
    }
    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      grid-gap: 20px;
    }
    .gallery img {
      width: 100%;
      border-radius: 5px;
      box-shadow: 0 4px 8px 0 rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .gallery img:hover {
      transform: scale(1.1);
    }
    footer {
      background-color: #f8b133;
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
      color: #fff;
      text-decoration: none;
      font-size: 20px;
    }
    .video-container {
            position: relative;
            padding-bottom: 35.25%; /* Aspect ratio 16:9 */
            height: 0;
            overflow: hidden;
            max-width: 20%;
            background: #000;
            margin: 0 auto;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
        .logo img {
      height: 80px;
      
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
      <li><a href="Contacto.php">Contacto</a></li>
      <li>
            <?php
            session_start();
            if (isset($_SESSION["nombre"]) && isset($_SESSION["apellido"])) {
                echo $_SESSION["nombre"] . " " . $_SESSION["apellido"] . " | ";
                echo '<a href="logout.php">Cerrar Sesión</a>';
            } else {
                echo '<a href="Login.php">Iniciar Sesión</a>';
            }
            ?>
        </li>
    </ul>
  </nav>
  <div class="container">
    <div class="section">
      <div class="section-content">
        <img src="images/LogoMajabGlobal.png" alt="Nosotros">
        <div>
          <h3>Historia</h3>
          <p>  Confecciones Majad comenzó ofreciendo servicios de confección, impresión de prendas, entre otros. Pero en 2024, decidieron traer máquinas para incentivar la producción en Bolivia. 
  Ahora, Majab Global es una empresa líder en la importación y distribución de maquinaria textil de alta calidad.</p>
          <p>Con el tiempo, Majab Global ha crecido hasta convertirse en un referente en la industria textil, expandiendo su presencia a nivel internacional y ofreciendo una amplia gama de productos y servicios.</p>
        </div>
      </div>
    </div>
    <div class="section">
      <h3>Sede de Bolivia</h3>
      <a>Nuestra sede en Bolivia está ubicada en Av. Alemana, 7mo anillo, Snata Cruz de la Sierra. En Majab Global, nos dedicamos a atender las necesidades específicas del mercado textil peruano, ofreciendo productos y servicios adaptados a las demandas locales.</a>
      <p>Contamos con un equipo altamente capacitado y comprometido con la excelencia, listo para brindar soluciones integrales y asesoramiento especializado a nuestros clientes en Perú.</p>
    </div>
    <div class="section">
      <h3>Llegada a Peru</h3>      
      <p>En el año 2024, Majab Global decidió expandir su presencia a Peru, reconociendo el potencial del mercado textil en el país. Desde entonces, hemos trabajado en estrecha colaboración con empresas locales para ofrecer soluciones adaptadas a sus necesidades específicas.</p>
      <p>Nuestra presencia en Peru nos ha permitido establecer relaciones sólidas con fabricantes locales, contribuyendo al desarrollo y crecimiento de la industria textil en el país.</p>
    </div>
    <div class="section">
      <h3>Por qué Elegirnos</h3>
      <p>En Majab Global, nos comprometemos a proporcionar soluciones integrales para la industria textil, desde la importación y distribución de maquinaria de última generación hasta el servicio técnico y la asesoría especializada.</p>
      <p>Nuestra dedicación a la calidad, la innovación y el servicio al cliente nos ha permitido ganarnos la confianza de miles de clientes en todo el mundo. Al elegir Majab Global, usted está optando por la excelencia en maquinaria textil y un socio comprometido con su éxito.</p>
    </div>
    <div class="section">
      <h3>Novedades: Confección de Medias</h3>
      <p>Como parte de nuestra constante búsqueda de innovación, nos complace anunciar que hemos ampliado nuestro catálogo de productos para incluir la confección de medias. Esta nueva línea de productos representa un paso emocionante en nuestra trayectoria y estamos comprometidos a ofrecer medias de alta calidad y diseño a nuestros clientes.</p>
      <div class="video-container">
        <iframe src="https://www.instagram.com/reel/C3lCHyQpc7S/embed" allowfullscreen></iframe>
    </div>
      </div>
    <div class="section">
      <h3>Poque somos los mejores en lo que hacemos</h3>
      <div class="gallery">
        <img src="images/Galeria1.jpg" alt="Gallery Image 1">
        <img src="images/Galeria2.jpg" alt="Gallery Image 2">
        <img src="images/Galeria3.jpg" alt="Gallery Image 3">
        <img src="images/Galeria5.jpg" alt="Gallery Image 4">
        <img src="images/Galeria6.jpg" alt="Gallery Image 5">
        <img src="images/Galeria4.jpg" alt="Gallery Image 6">
      </div>
      
    </div>
  </div>
  <footer>
    <p>Síguenos en nuestras redes sociales:</p>
    <div class="social">
      <a href="https://www.facebook.com/people/Confecciones-Majad/100083253366461/?sk=about">Facebook</a>
      <a href="https://www.instagram.com/confeccionesmajad/">Instagram</a>
    </div>
    <p>Derechos de autor © 2024 Majab Global. Todos los derechos reservados.</p>
  </footer>
</body>
</html>
