<?php
session_start();
require_once 'config.php';


$data = $_POST;

if(empty($data['username']) || empty($data['email']) || empty($data['password'])) {
    header('Location: index.php?err=empty_fields');
    exit();
}
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username=? OR email=?");
$stmt->execute([$data['username'], $data['email']]);
$result = $stmt->fetchColumn();

if($result > 0) {
    header('Location: ../index.php');
    exit();
}

$current_date = date('Y-m-d H:i:s'); 

$stmt = $pdo->prepare("INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, ?)");
$stmt->execute([
    $data['username'], 
    $data['email'],  
    $data['password'],
    $current_date
]);

$user_id = $pdo->lastInsertId(); // Получаем ID только что созданного юзера

$_SESSION['user_id'] = $user_id; // Важно! Именно это проверяет user.php
$_SESSION['username'] = $data['username'];

$_SESSION['username'] = $data['username']; 
$_SESSION['email'] = $data['email']; 
$_SESSION['password'] = $data['password']; 
$_SESSION['created_at'] = $current_date; 

header('Location: ../index.php');
exit();
?>