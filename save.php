<?php
include("./config.php");

if(isset($_POST['enviar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $ci = $_POST['ci'];
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña']; 
    $direccion = $_POST['direccion'];

    // Insertar los datos en la base de datos
    $sql = "INSERT INTO cliente (ci, nombre, apellido, telefono, correo, contraseña, direccion) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $query = mysqli_prepare($db, $sql);
    
    // Enlazar los parámetros y ejecutar la consulta
    mysqli_stmt_bind_param($query, "sssssss", $ci, $nombre, $apellido, $telefono, $correo, $contraseña, $direccion);

    if(mysqli_stmt_execute($query)) {
        header('Location: ./Registro.php?status=success');
        echo "<script>alert('Iniciar sesion')</script>";
        echo "<button onclick='window.location.href=\"index.php\"'>Registrarse</button>";
        exit;
    } else {
        header('Location: ./Registro.php?status=error');
        exit;
    }

} else {
    die("No se puede conectar");
}
?>

