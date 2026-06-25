<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];
    $new_password = $_POST['password'];

    $avatar_path = $_SESSION['avatar']; 

    

    if (!empty($new_password)) {
        // Если пароль ввели — обновляем всё, включая пароль
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
        $params = [$new_username, $new_email, $new_password,  $user_id];
    } else {
        // Если пароль пустой — обновляем только имя и почту
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
        $params = [$new_username, $new_email, $user_id];
    }
    
    if ($stmt->execute($params)) {
        // Обновляем данные в сессии
        $_SESSION['username'] = $new_username;
        $_SESSION['email'] = $new_email;
        
        // Пароль в сессии лучше не хранить, как мы обсуждали раньше
        
        header("Location: ../user.php?success=updated");
    } else {
        echo "Ошибка при обновлении.";
    }
}