<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Recuperar Contraseña | MediBot</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.card {
    max-width: 500px;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
    background-color: #fff;
    text-align: center;
}
.password-temp {
    font-size: 1.5rem;
    font-weight: bold;
    color: #0d6efd;
}
</style>
</head>
<body>

<div class="card">
<?php
// Verificar que se haya enviado el correo
if(isset($_POST['gmail']) && !empty($_POST['gmail'])){
    $gmail = $_POST['gmail'];

    // Verificar si el correo existe en la base de datos
    $verificar = $conexion->query("SELECT * FROM cliente WHERE gmail='$gmail'");
    
    if($verificar->num_rows > 0){
        // Generar contraseña temporal aleatoria de 6 dígitos
        $contrasena_temporal = rand(100000, 999999);

        // Encriptar la contraseña temporal
        $contrasena_hash = password_hash($contrasena_temporal, PASSWORD_DEFAULT);

        // Actualizar contraseña en la base de datos
        $sql = "UPDATE cliente SET contrasena='$contrasena_hash' WHERE gmail='$gmail'";
        if($conexion->query($sql)){
            echo "<h3>Contraseña Actualizada Correctamente</h3>";
            echo "<p>Tu nueva contraseña temporal es:</p>";
            echo "<p class='password-temp'>$contrasena_temporal</p>";
            echo "<p class='text-muted'>Por seguridad, cambia tu contraseña después de iniciar sesión.</p>";
            echo "<a href='login.php' class='btn btn-primary mt-3'>Ir al Login</a>";
        } else {
            echo "<div class='alert alert-danger'>Error al actualizar la contraseña: " . $conexion->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>El correo ingresado no está registrado.</div>";
        echo "<a href='recuperar.php' class='btn btn-secondary mt-3'>Volver</a>";
    }
} else {
    echo "<div class='alert alert-warning'>Por favor ingresa tu correo.</div>";
    echo "<a href='recuperar.php' class='btn btn-secondary mt-3'>Volver</a>";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
