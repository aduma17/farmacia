<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {
    case '/':
    case '/login':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case '/register':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController())->register();
        break;

    case '/logout':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    case '/home':
        require __DIR__ . '/../app/controllers/HomeController.php';
        (new HomeController())->index();
        break;

    case '/chatbot':
        require __DIR__ . '/../app/controllers/ChatbotController.php';
        (new ChatbotController())->index();
        break;

    default:
        http_response_code(404);
        echo 'Página no encontrada';
}
