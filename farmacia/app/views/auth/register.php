<?php
session_start();
include 'db.php';

if(isset($_POST['nombre'], $_POST['ci'], $_POST['sexo'], $_POST['telefono'], $_POST['fecha_de_nacimiento'], $_POST['gmail'], $_POST['contrasena'])){

    $nombre = trim($_POST['nombre']);
    $ci = trim($_POST['ci']);
    $sexo = trim($_POST['sexo']);
    $telefono = trim($_POST['telefono']);
    $fecha_nac = trim($_POST['fecha_de_nacimiento']);
    $gmail = trim($_POST['gmail']);
    $contrasena = trim($_POST['contrasena']);

    // Encriptar contraseña
    $pass_hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Verificar si el correo ya existe
    $check = $conexion->query("SELECT * FROM cliente WHERE gmail='$gmail'");
    if($check->num_rows > 0){
        $_SESSION['error'] = "El correo ya está registrado";
        header("Location: register.php");
        exit();
    }

    // Insertar usuario en la tabla cliente
    $sql = "INSERT INTO cliente (nombre, ci, sexo, telefono, fecha_de_nacimiento, gmail, contrasena) 
            VALUES ('$nombre', '$ci', '$sexo', '$telefono', '$fecha_nac', '$gmail', '$pass_hash')";
    
    if($conexion->query($sql)){
        $_SESSION['success'] = "Registro exitoso, ahora inicia sesión";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "Error al registrar: ".$conexion->error;
        header("Location: register.php");
        exit();
    }

} 
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registro | MediBot</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3 class="text-center mb-4">Registro de Usuario</h3>

            <?php
            if(isset($_SESSION['error'])){
                echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
                unset($_SESSION['error']);
            }
            if(isset($_SESSION['success'])){
                echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
                unset($_SESSION['success']);
            }
            ?>

            <form action="register.php" method="POST">
                <div class="mb-2">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>CI</label>
                    <input type="text" name="ci" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Sexo</label>
                    <select name="sexo" class="form-control" required>
                        <option value="">Seleccione</option>
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Fecha de nacimiento</label>
                    <input type="date" name="fecha_de_nacimiento" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Correo (Gmail)</label>
                    <input type="email" name="gmail" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Contraseña</label>
                    <input type="password" name="contrasena" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-3">Registrar</button>
                <div class="text-center mt-2">
                    <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
