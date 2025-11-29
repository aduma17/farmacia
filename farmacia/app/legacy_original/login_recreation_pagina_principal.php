<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$nombre = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MediBot | Principal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { padding-top: 70px; background-color: #f0f2f5; }
    .hero { background: linear-gradient(135deg, #2a9d8f, #264653); color: white; padding: 80px 0; }
    .hero h1 { font-size: 3rem; }
    .card-hover:hover { transform: translateY(-5px); transition: .3s; box-shadow: 0px 10px 20px rgba(0,0,0,0.2); }
    footer { background-color: #264653; color: #ccc; padding: 30px 0; }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">MediBot</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item me-2">
            <a href="pagina_principal.php" class="btn btn-outline-light">Inicio</a>
          </li>
          <li class="nav-item me-2">
            <a href="chatbot.php" class="btn btn-outline-light">Chatbot</a>
          </li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-outline-light">Cerrar Sesión</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero / Presentación -->
  <section class="hero text-center">
    <div class="container">
      <h1 class="fw-bold">Bienvenido, <?php echo htmlspecialchars($nombre); ?>!</h1>
      <p class="lead mt-3">MediBot — tu asistente médico-farmacéutico, listo para ayudarte con consejos precisos y personalizados.</p>
      <a href="chatbot.php" class="btn btn-light btn-lg mt-4">Ir al Chatbot</a>
    </div>
  </section>

  <!-- Sección de Servicios / Beneficios -->
  <div class="container my-5">
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="card card-hover p-4 h-100 shadow-sm">
          <i class="bi bi-person-lines-fill display-4 text-success"></i>
          <h5 class="mt-3 fw-bold">Asesoramiento Personalizado</h5>
          <p>Interacciones inteligentes para resolver tus dudas sobre medicamentos, dosis y cuidados de salud.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card card-hover p-4 h-100 shadow-sm">
          <i class="bi bi-clock-history display-4 text-success"></i>
          <h5 class="mt-3 fw-bold">Acceso Flexible</h5>
          <p>Disponible 24/7 para consultas rápidas y confiables, sin necesidad de esperar una cita médica.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card card-hover p-4 h-100 shadow-sm">
          <i class="bi bi-shield-check display-4 text-success"></i>
          <h5 class="mt-3 fw-bold">Seguridad y Confianza</h5>
          <p>Tus datos y tus consultas son confidenciales. MediBot trabaja con información segura y responsable.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Sección “Por qué MediBot / Inspiración” -->
  <div class="container my-5">
    <div class="row align-items-center gy-4">
      <div class="col-md-6">
        <h2 class="fw-bold">¿Por qué elegir MediBot?</h2>
        <p>MediBot está inspirado en el enfoque de entrenamiento personalizado y comunitario que tiene Movement LAB, donde no solo se busca el rendimiento físico, sino también un bienestar integral. Aquí te ofrecemos un espacio digital para cuidar tu salud desde tu hogar o donde quiera que estés.</p>
        <ul class="list-unstyled">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Respuestas rápidas basadas en conocimiento médico.</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Entrenamiento y consejos adaptados a tu estado de salud.</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Comunidad y apoyo constante.</li>
        </ul>
      </div>
      <div class="col-md-6">
        <!-- Imagen representativa -->
        <img src="https://via.placeholder.com/500x350.png?text=Movimiento+Saludable" alt="salud y movimiento" class="img-fluid rounded shadow">
      </div>
    </div>
  </div>

  <!-- Ubicación / Contacto -->
  <div class="container my-5">
    <h3 class="text-center fw-bold mb-4">Nuestra Ubicación</h3>
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Movement LAB (Oficina Inspiradora)</h5>
            <p class="card-text">Vytenio gatvė 51, Vilnius, Lituania</p>
            <p><strong>Contacto:</strong> +370 644 444 32 | info@movementlab.lt</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 shadow rounded">
          <iframe src="https://maps.google.com/maps?q=Vytenio%20gatv%C4%97%2051,%20Vilnius&t=&z=15&ie=UTF8&iwloc=&output=embed" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </div>
  </div>

  <!-- Testimonios / Comunidad -->
  <div class="container my-5">
    <h3 class="text-center fw-bold mb-4">Nuestra Comunidad</h3>
    <div class="row g-4">
      <div class="col-md-4">
        <blockquote class="blockquote p-4 bg-white shadow-sm rounded">
          <p class="mb-2">"Entrenar aquí me ha cambiado la vida. La atención personalizada y el ambiente son increíbles."</p>
          <footer class="blockquote-footer">Ivona, cliente</footer>
        </blockquote>
      </div>
      <div class="col-md-4">
        <blockquote class="blockquote p-4 bg-white shadow-sm rounded">
          <p class="mb-2">"Profesionalismo, comunidad y un coach que realmente entiende mis objetivos."</p>
          <footer class="blockquote-footer">Nerijus, miembro</footer>
        </blockquote>
      </div>
      <div class="col-md-4">
        <blockquote class="blockquote p-4 bg-white shadow-sm rounded">
          <p class="mb-2">"El espacio es fantástico, limpio, con buena energía. Me siento apoyado siempre."</p>
          <footer class="blockquote-footer">Rasma, usuaria</footer>
        </blockquote>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-center">
    <div class="container">
      <p>&copy; 2025 MediBot inspirado en Movement LAB</p>
      <small>Atención médica digital + bienestar | Vytenio gatvė 51, Vilnius | +370 644 444 32</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
