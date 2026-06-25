<?php
session_start();
require_once 'auth/config.php';

// Проверяем, что ID фильма пришел и пользователь залогинен
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['movie_id']) && isset($_SESSION['user_id'])) {
    
    $user_id = $_SESSION['user_id'];
    $movie_id = $_POST['movie_id'];

    // Запрос на удаление именно этой связки пользователь-фильм
    $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND movie_id = ?");
    
    if ($stmt->execute([$user_id, $movie_id])) {
        // Если удаление прошло успешно, перекидываем с параметром успеха
        header("Location: favorites.php?deleted=1");
        exit;
    } else {
        echo "Ошибка БД при удалении";
    }
} else {
    // Если зашли в файл просто так или данные не пришли
    header("Location: favorites.php");
    exit;
}