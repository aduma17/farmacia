<?php
class ChatbotController {
    public function index() {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        require __DIR__ . '/../../app/views/chatbot/chatbot.php';
    }
}
