<?php include_once "encabezado.php"; ?>
<?php
include_once "funciones.php";

// Obtener la consulta de búsqueda si existe
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : "";

// Obtener productos, posiblemente filtrados por búsqueda
$productos1 = obtenerProductos1($busqueda);
$productos = obtenerProductosEnCarrito();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Majab Global</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bulma/0.9.3/css/bulma.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
  
  
  
  .search-container {
      display: flex;
      justify-content: center;
      margin-top: 0px;
    }

    .search-input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
      width: 400px; 
    }

    .search-button {
      padding: 10px 20px;
      background-color: #f8b133;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .search-button:hover {
      background-color: #ffc96a;
    }

    .product-card {
      margin: 20px;
    }

    .product-card .card-content {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .product-card .button {
      margin-top: 10px;
    }

    .product-price {
      color: #f8b133;
    }
  </style>
</head>

<body>
  <section class="section">
    <div class="container">
      <div class="columns is-centered">
        <div class="column is-8">
          <div class="search-container">
            <form action="" method="get" class="search-form">
              <input id="searchInput" class="input search-input" type="text" name="busqueda" placeholder="Buscar productos" value="<?php echo htmlspecialchars($busqueda); ?>">
              <button type="submit" class="button search-button">
                <i class="fas fa-search"></i>&nbsp;Buscar
              </button>
            </form>
          </div>
        </div>
      </div>
      <div class="columns is-multiline">
        <?php foreach ($productos1 as $producto) { ?>
          <div class="column is-one-third">
            <div class="card product-card">
              <header class="card-header">
                <p class="card-header-title is-size-4">
                  <?php echo $producto->nombre ?>
                </p>
              </header>
              <div class="card-content">
                <div class="content">
                  <?php echo $producto->descripcion ?>
                </div>
                <h1 class="is-size-3 product-price">$<?php echo number_format($producto->precio, 2) ?></h1>
                <?php if (productoYaEstaEnCarrito($producto->id)) { ?>
                  <form action="eliminar_del_carrito.php" method="post">
                    <input type="hidden" name="id_producto" value="<?php echo $producto->id ?>">
                    <span class="button is-success">
                      <i class="fas fa-check"></i>&nbsp;En el carrito
                    </span>
                    <button class="button is-danger">
                      <i class="fas fa-trash-alt"></i>&nbsp;Quitar
                    </button>
                  </form>
                <?php } else { ?>
                  <form action="agregar_al_carrito.php" method="post">
                    <input type="hidden" name="id_producto" value="<?php echo $producto->id ?>">
                    <button class="button is-primary">
                      <i class="fas fa-cart-plus"></i>&nbsp;Agregar al carrito
                    </button>
                  </form>
                <?php } ?>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>
  <?php include_once "pie.php"; ?>
</body>

</html>
