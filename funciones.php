<?php

function obtenerDescripcionCarrito() {
    $productos = obtenerProductosEnCarrito();
    $nombresProductos = array_column($productos, 'nombre'); // Obtener solo los nombres de los productos
    $descripcionCarrito = implode(', ', $nombresProductos); // Concatenar los nombres separados por comas
    return $descripcionCarrito;
}

function obtenerProductosEnCarrito()
{
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $sentencia = $bd->prepare("SELECT productos.id, productos.nombre, productos.descripcion, productos.precio
     FROM productos
     INNER JOIN carrito_usuarios
     ON productos.id = carrito_usuarios.id_producto
     WHERE carrito_usuarios.id_sesion = ?");
    $idSesion = session_id();
    $sentencia->execute([$idSesion]);
    return $sentencia->fetchAll();
}

function quitarProductoDelCarrito($idProducto)
{
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $idSesion = session_id();
    $sentencia = $bd->prepare("DELETE FROM carrito_usuarios WHERE id_sesion = ? AND id_producto = ?");
    return $sentencia->execute([$idSesion, $idProducto]);
}

function obtenerProductos()
{
    $bd = obtenerConexion();
    $sentencia = $bd->query("SELECT id, nombre, descripcion, precio FROM productos");
    return $sentencia->fetchAll();
}
function productoYaEstaEnCarrito($idProducto)
{
    $ids = obtenerIdsDeProductosEnCarrito();
    foreach ($ids as $id) {
        if ($id == $idProducto) return true;
    }
    return false;
}

function obtenerIdsDeProductosEnCarrito()
{
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $sentencia = $bd->prepare("SELECT id_producto FROM carrito_usuarios WHERE id_sesion = ?");
    $idSesion = session_id();
    $sentencia->execute([$idSesion]);
    return $sentencia->fetchAll(PDO::FETCH_COLUMN);
}

function agregarProductoAlCarrito($idProducto)
{
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $idSesion = session_id();
    
    // Calcular el total actual del carrito
    $totalActual = calcularTotalCarrito();
    
    // Obtener el precio del producto que se está agregando
    $precioProducto = obtenerPrecioProducto($idProducto);
    $descripcionVenta=obtenerDescripcionCarrito();
    // Actualizar el total sumando el precio del nuevo producto
    $nuevoTotal = $totalActual + $precioProducto;
    
    // Insertar el nuevo producto en el carrito junto con el total actualizado
    $sentencia = $bd->prepare("INSERT INTO carrito_usuarios(id_sesion, id_producto, total) VALUES (?, ?, ?)");
    return $sentencia->execute([$idSesion, $idProducto, $nuevoTotal]);
}

function calcularTotalCarrito()
{
    $productos = obtenerProductosEnCarrito();
    $total = 0;
    foreach ($productos as $producto) {
        $total += $producto->precio;
    }
    return $total;
}

function obtenerPrecioProducto($idProducto)
{
    $bd = obtenerConexion();
    $sentencia = $bd->prepare("SELECT precio FROM productos WHERE id = ?");
    $sentencia->execute([$idProducto]);
    $resultado = $sentencia->fetch();
    return $resultado->precio;
}


function iniciarSesionSiNoEstaIniciada()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function eliminarProducto($id)
{
    $bd = obtenerConexion();
    $sentencia = $bd->prepare("DELETE FROM productos WHERE id = ?");
    return $sentencia->execute([$id]);
}

function guardarProducto($nombre, $precio, $descripcion)
{
    $bd = obtenerConexion();
    $sentencia = $bd->prepare("INSERT INTO productos(nombre, precio, descripcion) VALUES(?, ?, ?)");
    return $sentencia->execute([$nombre, $precio, $descripcion]);
}

function obtenerVariableDelEntorno($key)
{
    if (defined("_ENV_CACHE")) {
        $vars = _ENV_CACHE;
    } else {
        $file = "env.php";
        if (!file_exists($file)) {
            throw new Exception("El archivo de las variables de entorno ($file) no existe. Favor de crearlo");
        }
        $vars = parse_ini_file($file);
        define("_ENV_CACHE", $vars);
    }
    if (isset($vars[$key])) {
        return $vars[$key];
    } else {
        throw new Exception("La clave especificada (" . $key . ") no existe en el archivo de las variables de entorno");
    }
}
function obtenerConexion()
{
    $password = obtenerVariableDelEntorno("MYSQL_PASSWORD");
    $user = obtenerVariableDelEntorno("MYSQL_USER");
    $dbName = obtenerVariableDelEntorno("MYSQL_DATABASE_NAME");
    $database = new PDO('mysql:host=localhost;dbname=' . $dbName, $user, $password);
    $database->query("set names utf8;");
    $database->setAttribute(PDO::ATTR_EMULATE_PREPARES, FALSE);
    $database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $database->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    return $database;
}

function generarMensajeWhatsApp() {
    $productos = obtenerProductosEnCarrito();
    $descripcionProductos = [];
    $total = 0;

    foreach ($productos as $producto) {
        $descripcionProductos[] = "{$producto->nombre} ({$producto->precio} $)";
        $total += $producto->precio;
    }

    $descripcionCarrito = implode(", ", $descripcionProductos);
    $mensaje = "Hola, estoy interesado en los siguientes productos: $descripcionCarrito. Total a pagar: $total $.";

    return $mensaje;
}

function obtenerProductos1($busqueda = "") {
    $bd = obtenerConexion();
    if ($busqueda) {
        $sentencia = $bd->prepare("SELECT id, nombre, descripcion, precio FROM productos WHERE nombre LIKE ? OR descripcion LIKE ?");
        $busqueda = "%$busqueda%";
        $sentencia->execute([$busqueda, $busqueda]);
    } else {
        $sentencia = $bd->query("SELECT id, nombre, descripcion, precio FROM productos");
    }
    return $sentencia->fetchAll();
}

