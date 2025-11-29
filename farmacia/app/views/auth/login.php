<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MediBot | Iniciar Sesión</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <h3 class="text-center mb-4">Iniciar sesión</h3>

            <?php
            if(isset($_SESSION['error'])){
                echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
                unset($_SESSION['error']);
            }
            ?>

            <form action="procesar_login.php" method="POST">
                <label>Correo</label>
                <input type="email" name="gmail" class="form-control mb-3" required>

                <label>Contraseña</label>
                <input type="password" name="contrasena" class="form-control mb-3" required>

                <button class="btn btn-primary w-100" type="submit">Entrar</button>

                <div class="text-center mt-3">
                    <a href="recuperar.php">¿Olvidaste tu contraseña?</a>
                </div>

                <div class="text-center mt-2">
                    <a href="register.php">Registrarse</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
