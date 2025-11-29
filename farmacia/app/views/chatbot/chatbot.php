<?php
session_start();
include 'db.php';

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$usuario_nombre = $_SESSION['usuario'];
$mensajes = []; // Para guardar la conversación en la sesión

// Inicializar historial en sesión si no existe
if(!isset($_SESSION['historial_chat'])){
    $_SESSION['historial_chat'] = [];
}

// Manejo de envío de mensaje
if(isset($_POST['mensaje'])){
    $mensaje_usuario = trim($_POST['mensaje']);

    // Buscar coincidencia en medicamentos por enfermedad o nombre
    $sql = "SELECT * FROM medicamento
            WHERE enfermedad LIKE '%$mensaje_usuario%' 
               OR nombre_medicamento LIKE '%$mensaje_usuario%'";
    $res = $conexion->query($sql);

    if($res->num_rows > 0){
        $med = $res->fetch_assoc();
        if(isset($med['gravedad']) && $med['gravedad'] == 'grave'){
            $respuesta_chatbot = "Tus síntomas parecen ser graves. Te recomiendo acudir a un médico lo antes posible.";
        } else {
            $disp = ($med['existencia'] > 0) ? "Sí está disponible" : "Actualmente no hay stock";
            $respuesta_chatbot = "Para ".$med['enfermedad']." el medicamento recomendado es: ".$med['nombre_medicamento'].". Precio: Bs ".$med['precio'].". Disponibilidad: ".$disp.".";
        }
    } else {
        $respuesta_chatbot = "No encontré un medicamento específico para tus síntomas. Si el problema persiste, consulta a un médico.";
    }

    // Guardar en historial de sesión
    $_SESSION['historial_chat'][] = ['user' => $mensaje_usuario, 'bot' => $respuesta_chatbot];
    // Guardar en BD (historial real)
$usuario_log = $usuario_nombre;

$stmt = $conexion->prepare("INSERT INTO chatbot_log (usuario, mensaje_usuario, respuesta_chatbot) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $usuario_log, $mensaje_usuario, $respuesta_chatbot);
$stmt->execute();

}

// Traer historial
$mensajes = $_SESSION['historial_chat'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chatbot Médico | MediBot</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f0f2f5; padding-top: 70px; }
.chat-box { max-width: 700px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 5px 15px rgba(0,0,0,0.2); height: 70vh; display: flex; flex-direction: column; }
.chat-messages { flex: 1; overflow-y: auto; margin-bottom: 10px; }
.mensaje { margin-bottom: 10px; }
.mensaje.user { text-align: right; }
.mensaje.bot { text-align: left; }
.mensaje p { display: inline-block; padding: 10px 15px; border-radius: 15px; max-width: 80%; }
.mensaje.user p { background-color: #2a9d8f, #264653; color: white; }
.mensaje.bot p { background-color: #e9ecef; color: black; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="pagina_principal.php">MediBot</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item me-2"><a href="pagina_principal.php" class="btn btn-light">Inicio</a></li>
      <li class="nav-item"><a href="logout.php" class="btn btn-light">Cerrar Sesión</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-5">
  <div class="chat-box">
    <div class="chat-messages" id="chat-messages">
        <!-- Mensaje de bienvenida -->
        <?php if(empty($mensajes)): ?>
            <div class="mensaje bot"><p>¡Hola <?php echo htmlspecialchars($usuario_nombre); ?>! Soy MediBot, tu asistente médico. Describe tus síntomas o consulta un medicamento.</p></div>
        <?php endif; ?>

        <!-- Historial de mensajes -->
        <?php foreach($mensajes as $msg): ?>
            <div class="mensaje user"><p><?php echo htmlspecialchars($msg['user']); ?></p></div>
            <div class="mensaje bot"><p><?php echo htmlspecialchars($msg['bot']); ?></p></div>
        <?php endforeach; ?>
    </div>

    <form method="POST" id="chat-form">
        <div class="input-group">
            <input type="text" name="mensaje" class="form-control" placeholder="Describe tus síntomas o consulta" required autocomplete="off">
            <button class="btn btn-primary" type="submit">Enviar</button>
        </div>
    </form>
    <p class="mt-2 text-muted"><small>Esta información es solo orientativa y no reemplaza la consulta con un profesional de la salud.</small></p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Scroll automático al último mensaje
let chatMessages = document.getElementById('chat-messages');
chatMessages.scrollTop = chatMessages.scrollHeight;

// Mantener scroll al enviar
document.getElementById('chat-form').addEventListener('submit', function(){
    setTimeout(() => {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }, 100);
});
</script>

</body>
</html>
