<?php 

session_start();
require_once 'auth/config.php';

$sql = "SELECT movies.* FROM movies 
        JOIN favorites ON movies.id = favorites.movie_id 
        WHERE favorites.user_id = :uid";
$stmt = $pdo->prepare($sql);
$stmt->execute(['uid' => $_SESSION['user_id']]);
$favMovies = $stmt->fetchAll();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login_form.php"); // Если нет — на вход
    exit;
}

$user_id = $_SESSION['user_id'];

$stmtUser = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$currentUser = $stmtUser->fetch();

// 3. Получаем список "Избранного" (связываем таблицы через JOIN)
$sqlFav = "SELECT movies.* FROM movies 
           JOIN favorites ON movies.id = favorites.movie_id 
           WHERE favorites.user_id = ?";
$stmtFav = $pdo->prepare($sqlFav);
$stmtFav->execute([$user_id]);
$myList = $stmtFav->fetchAll();


$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Личный кабинет </title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="profile.css">

</head>
<body>
  <header>
    <div class="container">
        <div class="header">
            <logo class="logo"><a href="index.php" class="logo" >MOVIE<span>LAND</span></a></logo>
            <ul class="list">
                <a href="index.php">Главная</a>
                <a href="#">Новинки</a>
                <a href="#">О нас</a>
                <a href="#">Наши контакты</a>
            </ul>
            <!-- <a href="auth/reg_form.php">
            <button class="btn"">Войти</button>
</a>
                    <li class="prof"><a href="http://movie-site/user.php" class="profile-link"><img src="img/profile.jpg" alt="profile" class="profile-icon"></a></li> -->

        </div>
    </div>
</header>

  <div class="dashboard-container">
    <div class="sidebar-items">
      <a href="index.php" class="sidebar-item"><span class="icon">🏠</span> Главная страница</a>
      <a href="user.php" class="sidebar-item active"><span class="icon">👤</span> Профиль пользователя</a>
      <a href="favorites.php" class="sidebar-item"><span class="icon">⭐</span> Мой список</a>
    </div>

    
    <div class="profile-container">
      <h1 class="main-title">Профиль</h1>
      <div class="profile-section">
        <div class="profile-card">
          <img src="img/profile.jpg" alt="Аватар" class="avatar">
          <div class="profile-info">
            <p><strong>Name:</strong> 
            <?php
            $username=$_SESSION['username'];
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute([$username]);
            $username = $stmt->fetch();
            echo $_SESSION['username'];
            ?></p>
          </div>
        </div>
        <div class="profile-card">
          <div class="profile-info">
            <p><strong>Email: </strong><?php  
            $email=$_SESSION['email'];
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute([$email]);
            $email = $stmt->fetch();
            echo $_SESSION['email'];
             ?></p> 
          </div>
        </div>
        <div class="profile-card">
          <div class="profile-info">
            <p><strong>Registration Date:</strong> <?php 
            $created_at=$_SESSION['created_at'];
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute([$created_at]);
            $created_at = $stmt->fetch();
            echo $_SESSION['created_at'];
             ?></p>
          </div>
        </div>
        <a href="editingform.php" class="main-button edit-btn" >Редактировать</a>
        <a href="logout.php" class="main-button edit-btn delete-btn" >Выйти из аккаунта</a>
       <a href="delete_account.php" class="main-button edit-btn delete-btn" onclick="showModal(event)">Удалить аккаунт</a>

<!-- Модальное окно -->
<div id="customModal" class="modal-overlay">
    <div class="modal-content">
        <h3 class="modal-title">УДАЛЕНИЕ АККАУНТА</h3>
        <p class="modal-text">Вы действительно хотите удалить аккаунт?</p>
        
        <div class="modal-buttons">
            <button class="btn-cancel" onclick="closeModal()">ОТМЕНА</button>
            <a href="delete_account.php" class="btn-confirm">УДАЛИТЬ</a>
        </div>
    </div>
</div>

    </div>
</div>
      </div> 
    </div>
  </div>



<script src="script.js">

  </script>
</body>
</html>