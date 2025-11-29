<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    public function login() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require __DIR__ . '/../../config/database.php';
            $usuario = new Usuario($pdo ?? $pdo);

            $user = $usuario->login($_POST['email'] ?? '', $_POST['password'] ?? '');

            if ($user) {
                $_SESSION['user'] = $user;
                header('Location: /home');
                exit;
            } else {
                $error = 'Credenciales incorrectas';
                require __DIR__ . '/../../app/views/auth/login.php';
            }
        } else {
            require __DIR__ . '/../../app/views/auth/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require __DIR__ . '/../../config/database.php';
            $usuario = new Usuario($pdo ?? $pdo);
            $usuario->registrar($_POST['nombre'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '');
            header('Location: /login');
            exit;
        } else {
            require __DIR__ . '/../../app/views/auth/register.php';
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: /login');
        exit;
    }
}
