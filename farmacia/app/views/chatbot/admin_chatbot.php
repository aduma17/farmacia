<?php
session_start();
include 'db.php';
$result = $conexion->query("SELECT * FROM chatbot_log ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Historial del Chatbot</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-4 text-center">Pedidos del Chatbot Médico</h2>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Pedidos</th>
                        <th>Respuesta del Chatbot</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['usuario']) ?></td>
                        <td><?= htmlspecialchars($row['mensaje_usuario']) ?></td>
                        <td><?= htmlspecialchars($row['respuesta_chatbot']) ?></td>
                        <td><?= $row['fecha'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="pagina_principal.php" class="btn btn-secondary mt-3">Volver</a>
</div>

</body>
</html>
