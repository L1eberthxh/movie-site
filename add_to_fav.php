<?php
session_start();
require_once 'auth/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $movie_id = $_POST['movie_id'];

    $check = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND movie_id = ?");
    $check->execute([$user_id, $movie_id]);
    
    if (!$check->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO favorites (user_id, movie_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $movie_id]);
        $status = "added"; // Новый фильм
    } else {
        $status = "exists"; // Уже был в списке
    }
}

header("Location: movie.php?id=" . $movie_id . "&status=" . $status);
exit;