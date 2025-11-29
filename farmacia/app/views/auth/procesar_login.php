<?php
session_start();
include 'db.php'; // Asegúrate que $conexion esté definido aquí

if(isset($_POST['gmail']) && isset($_POST['contrasena'])){

    $gmail = trim($_POST['gmail']);
    $contrasena = trim($_POST['contrasena']);

    // Consulta a la tabla correcta
    $sql = "SELECT * FROM cliente WHERE gmail='$gmail'";
    $res = $conexion->query($sql);

    if($res->num_rows > 0){
        $u = $res->fetch_assoc();

        // OPCIÓN 1: Contraseña en texto plano
        // if($contrasena === $u['contrasena']){ ... }

        // OPCIÓN 2: Contraseña encriptada con password_hash()
        if(password_verify($contrasena, $u['contrasena'])){ 
            $_SESSION['usuario'] = $u['nombre']; // o el campo que quieras mostrar
            header("Location: pagina_principal.php");
            exit();
        } else {
            $_SESSION['error'] = "Contraseña incorrecta";
            header("Location: login.php");
            exit();
        }

    } else {
        $_SESSION['error'] = "El correo no está registrado";
        header("Location: login.php");
        exit();
    }

} else {
    $_SESSION['error'] = "Por favor completa los campos";
    header("Location: login.php");
    exit();
}
?>
