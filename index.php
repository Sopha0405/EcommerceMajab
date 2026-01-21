<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Majab Global - Maquinaria Textil</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f8f4e3;
    }
    header {
      background-color: #000;
      color: #fff;
      display: flex;
      padding: 5px 5%;
      align-items: center;
      justify-content: space-between;
    }
    nav {
      background-color: #f8b133;
      color: #fff;
      text-align: center;
      padding: 1%;
      margin-bottom: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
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
      background-color: #fcd99b;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .whatsapp-link {
  position: fixed;
  right: 20px;
  bottom: 20px;
  z-index: 1000; /* Asegura que el botón sea visible encima de otros contenidos */
}
    .container {
      max-width: 1200px;
      margin: auto;
      padding: 20px;
    }
    .main-content {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-around;
    }
    .card {
      background-color: #fff;
      box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
      transition: 0.3s;
      width: 30%;
      margin-bottom: 20px;
    }
    .card img {
      width: 100%;
      height: auto;
    }
    .card-content {
      padding: 15px;
    }
    .btn {
      display: inline-block;
      background-color: #f8b133;
      color: #000;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }
    .btn:hover {
      background-color: #fcd99b;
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
    .logo img {
      height: 80px;
      
    }

    .slide-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(255, 255, 255, 0.7);
    border: none;
    padding: 10px;
    cursor: pointer;
    z-index: 1000;
}

.left-arrow {
    left: 10px;
}

.right-arrow {
    right: 10px;
}

.slider-frame {
    width: 100%;
    overflow: hidden;
    position: relative;
}

#slides {
    display: flex;
    transition: transform 1s ease;
}

#slides li {
    width: 100%; /* Asegura que cada slide sea del tamaño correcto */
    flex-shrink: 0;
}

#slides img {
    width: 100%;
    height: 50vh; /* Mantiene la proporción de las imágenes */
    object-fit: cover;
}
@media screen and (max-width: 768px) {
    .slider-frame {
        height: 300px; /* Ajustar la altura para dispositivos más pequeños */
    }

    .slide-arrow {
        font-size: 24px; /* Más grande para facilidad de uso en táctiles */
        padding: 15px; 
    }
  }

    @media screen and (max-width: 768px) {
      .card {
        width: 90%;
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
      <li><a href="Contacto.php">Contacto</a></li>
      <li><a>
          <?php
          session_start();
          if (isset($_SESSION["nombre"]) && isset($_SESSION["apellido"])) {
              echo $_SESSION["nombre"] . " " . $_SESSION["apellido"];
              echo '<a href="logout.php">Cerrar Sesión</a>';
          } else {
              echo '<a href="Login.php">Iniciar Sesión</a>';
          }
          ?></a>
      </li>
    </ul>
  </nav>

  <div class="slider-frame">
  <ul id="slides">
  <li><img src="images/foto1.jpg" alt="Banner images"></li>
          <li><img src="images/Galeria2.jpg" alt="Banner images"></li>
          <li><img src="images/Galeria3.jpg" alt="Banner images"></li>
          <li><img src="images/subli.png" alt="Banner images"></li>
  </ul>
  <button class="slide-arrow left-arrow">&lt;</button>
    <button class="slide-arrow right-arrow">&gt;</button>
</div>

<div class="container">

  <div class="container">
    <div class="about-company"></div>
    <div class="main-content">
      <div class="card">
        <img src="images/MAQUINA DTF.png" alt="Impresora DTF">
        <div class="card-content">
          <h2>Impresora DTF (Direct to Film)</h2>
          <p>La impresora DTF es ideal para imprimir sobre películas termosellables y transferir diseños a una amplia variedad de sustratos, incluyendo prendas de vestir, tazas, gorras y más. Características clave: alta resolución, rápido secado de tinta, fácil operación.</p>
          <a href="tienda.php" class="btn">Ver Más</a>
        </div>
      </div>
      <div class="card">
        <img src="images/maquna chompas.png" alt="Impresora DTG">
        <div class="card-content">
          <h2>Tejedora Automatizada de Prendas de Punto</h2>
          <p>Maximiza tu producción textil con nuestra avanzada Tejedora Automatizada de Prendas de Punto. Diseñada para producir hasta 20 chompas personalizadas al día, esta máquina es perfecta para la fabricación de chompas, chalecos, bufandas y gorros. Equipada con un sistema de control táctil y capaz de trabajar con diseños 100% personalizados, es la solución ideal para elevar la calidad y eficiencia de tu producción textil.</p>
          <a href="tienda.php" class="btn">Ver Más</a>
        </div>
      </div>
      <div class="card">
        <img src="images/MAQUINA DE MEDIAS PERU.png" alt="Máquina Bordadora">
        <div class="card-content">
          <h2>Tejedora Automatizada de Medias</h2>
          <p>Descubre el poder de la innovación con nuestra Tejedora Automatizada de Medias, capaz de producir hasta 285 pares de medias diariamente, incluyendo procesos de remallado. Equipada con 168 agujas y sistema de remallado integrado, esta máquina es ideal para la producción de medias ultra taloneras, taloneras, y futsaleras. Personaliza tus productos con nombres, logos o patrones únicos, optimizando tu línea de producción con precisión y eficiencia.</p>
          <a href="tienda.php" class="btn">Ver Más</a>
        </div>
      </div>
      <div class="card">
        <img src="images/maquna CUELLOS.png" alt="Cortadora Textil">
        <div class="card-content">
          <h2>Tejedora Automatizada de Cuellos</h2>
          <p>Optimiza la producción de cuellos con nuestra Tejedora Automatizada de Cuellos, diseñada para producir hasta 576 cuellos al día. Con un ancho de tejido de 66 pulgadas y capacidades de personalización mediante nombres, logos o patrones, esta máquina es ideal para aumentar la eficiencia y calidad en la fabricación de textiles. Equipada con un sistema de control táctil y configuración ergonómica, garantiza un rendimiento superior y operación intuitiva.</p>
          <a href="tienda.php" class="btn">Ver Más</a>
        </div>
      </div>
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
  <script>
  let currentSlide = 0;
  const slides = document.querySelectorAll('#slides li');
  const totalSlides = slides.length;

  function updateSlidePosition() {
      const newTransform = `translateX(-${currentSlide * 390 / totalSlides}%)`;
      document.getElementById('slides').style.transform = newTransform;
  }

  function moveToNextSlide() {
    if (currentSlide < totalSlides - 1) {
      currentSlide++; // incrementa el índice de la imagen
    } else {
      currentSlide = 0; // vuelve al principio si está en la última imagen
    }
    updateSlidePosition();
  }

  document.querySelector('.right-arrow').addEventListener('click', moveToNextSlide);

  document.querySelector('.left-arrow').addEventListener('click', function() {
    if (currentSlide > 0) {
      currentSlide--; // decrementa el índice de la imagen
    } else {
      currentSlide = totalSlides - 1; // salta a la última imagen si está en la primera
    }
    updateSlidePosition();
  });

  // Configurar el cambio automático cada 3 segundos
  setInterval(moveToNextSlide, 5000);
</script>


<a href="https://wa.me/59174960520" class="whatsapp-link" target="_blank">
  <img src="images/whatsapp.png" alt="Contact us on WhatsApp" style="height: 60px; width: 60px;">
</a>

</body>
</html>