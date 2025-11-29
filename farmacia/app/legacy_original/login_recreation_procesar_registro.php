<?php
include 'db.php';

$n = $_POST['nombre'];
$ci = $_POST['ci'];
$s = $_POST['sexo'];
$t = $_POST['telefono'];
$f = $_POST['fecha_nacimiento'];
$g = $_POST['gmail'];
$p = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);

$sql = "INSERT INTO cliente(nombre,ci,sexo,telefono,fecha_de_nacimiento,gmail,contrasena)
VALUES('$n','$ci','$s','$t','$f','$g','$p')";

if ($conexion->query($sql)) {
    header("Location: login.php");
} else {
    echo "Error: " . $conexion->error;
}
?>
