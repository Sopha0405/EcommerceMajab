<?php
include("./config.php");

if(isset($_POST['editar'])) {
    // Obtener los datos del formulario
    $ci = $_POST['ci'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];

    // Actualizar los datos en la base de datos
    $query = "UPDATE persona SET nombre='$nombre', apellido='$apellido', telefono='$telefono' WHERE ci='$ci'";
    $result = mysqli_query($db, $query);

    if($result) {
        // Redireccionar con un mensaje de éxito
        header("Location: index.php?update=success");
        exit();
    } else {
        // Redireccionar con un mensaje de error
        header("Location: index.php?update=error");
        exit();
    }
} else {
    // Redireccionar si se accede directamente a este script sin enviar datos de formulario
    header("Location: index.php");
    exit();
}
?>
