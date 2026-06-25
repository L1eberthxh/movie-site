<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование профиля</title>
    <style>
        body { background: #000; color: #fff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .edit-container { background: #111; padding: 30px; border-radius: 15px; border: 1px solid #333; width: 350px; }
        h2 { text-align: center; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 2px; }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #888; font-size: 14px; }
        input { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #333; background: #222; color: #fff; box-sizing: border-box; }
        input:focus { border-color: #bcbcbc; outline: none; }
        .save-btn { width: 100%; padding: 12px; border-radius: 8px; border: none; background: #eaeaea; color: #000; font-weight: bold; cursor: pointer; text-transform: uppercase; margin-top: 10px; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2>Редактирование</h2>
        <form action="../auth/update_profile.php" method="POST">
               
        
        <div class="input-group">
                <label>Имя пользователя</label>
                <input type="text" name="username" value="<?php echo $_SESSION['username']; ?>" >
            </div>
            <div class="input-group">
                <label>Пароль</label>
                <input type="password" name="password" value="<?php echo $_SESSION['password']; ?>" >
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $_SESSION['email']; ?>" >
            </div>
            <button type="submit" class="save-btn">Сохранить изменения</button>
            <a href="../user.php" class="back-link">Назад в профиль</a>
        </form>
    </div>
</body>
</html>