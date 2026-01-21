<?php
include("./config.php");
session_start(); 

if(isset($_POST['login'])) {
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];

    // Verificar si el correo y la contraseña existen en la base de datos
    $sql = "SELECT * FROM cliente WHERE correo = ? AND contraseña = ?";
    $query = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($query, "ss", $correo, $contraseña);
    mysqli_stmt_execute($query);
    $result = mysqli_stmt_get_result($query);

    if($result) {
        if ($datos = mysqli_fetch_object($result)) { 
            $_SESSION["nombre"] = $datos->nombre; 
            $_SESSION["apellido"] = $datos->apellido; 
            header('Location: ./index.php?status=success');
        }
        else {
            header('Location: ./Login.php?status=error');
        }
    } else {
        header('Location: ./Login.php?status=error');
    }
}
?>

