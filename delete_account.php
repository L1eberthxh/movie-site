<?php
session_start();
require_once 'auth/config.php'; // Проверь путь к конфигу

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // 1. Удаляем пользователя из базы
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user_id]);

    // 2. Очищаем сессию (как в logout.php)
    $_SESSION = array();
    session_destroy();
}

header("Location: index.php");
exit;