<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Recuperar contraseña</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<h3 class="text-center mb-4">Recuperar contraseña</h3>

<form action="procesar_recuperar.php" method="POST">
<label>Correo Gmail</label>
<input type="email" name="gmail" class="form-control mb-3" required>

<button class="btn btn-warning w-100">Enviar nueva contraseña</button>
</form>

</div>
</div>
</div>

</body>
</html>
