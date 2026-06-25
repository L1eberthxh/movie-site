<?php
session_start();
require_once 'config.php'; 
$admin_login = 'admin';
$admin_pass = '12345'; // Твой секретный пароль

$data = $_POST;
if(empty($data['username']) || empty($data['password'])) {
    header('Location: index.php?err=empty_fields');
    exit();
}
 if ($data['username'] === $admin_login && $data['password'] === $admin_pass) {
        $_SESSION['user_id'] = 'admin';
        $_SESSION['username'] = 'Администратор';
        $_SESSION['role'] = 'admin'; // Даем права админа
        
        header("Location: ../admin.php"); // Сразу в админку
        exit;
    }


$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$data['username']]);
$user = $stmt->fetch();

// Проверяем: есть ли такой юзер и совпадает ли пароль
if ($user && $data['password'] === $user['password']) {
    // Если всё ок — стартуем сессию и записываем данные
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['created_at'] = $user['created_at'];
    $_SESSION['role'] = 'user'; // Обычный юзер

    header('Location: ../index.php');
    exit();
} else {
    // Если данные неверные — отправляем назад с пометкой ошибки
    header('Location: login_form.php?error=1?'); 
    exit();
}

?>
