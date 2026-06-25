<?php
require_once 'auth/config.php';
require_once 'functions/movies_db.php'; // Чтобы использовать $pdo и функции

// 1. ЛОГИКА УДАЛЕНИЯ
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php"); // Перезагружаем, чтобы обновить список
    exit;
}

// 2. ЛОГИКА ДОБАВЛЕНИЯ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $sql = "INSERT INTO movies (title, description, genre, image_path, category, video_url) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['title'], 
        $_POST['description'], 
        $_POST['genre'], 
        $_POST['image_path'], 
        $_POST['category'],
        $_POST['video_url']
    ]);
    header("Location: admin.php");
    exit;
}

// Получаем все фильмы для списка
$allMovies = $pdo->query("SELECT * FROM movies ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { max-width: 800px; margin: 50px auto; padding: 20px; background: #222; border-radius: 10px; }
        .admin-form { display: grid; gap: 10px; margin-bottom: 40px; }
        .admin-form input, .admin-form textarea, .admin-form select { padding: 10px; background: #333; color: #fff; border: 1px solid #444; }
        .movie-list-item { display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #444; }
        .btn-del { color: #ff4d4d; text-decoration: none; border: 1px solid #ff4d4d; padding: 5px 10px; border-radius: 5px; }
        .btn-add { background: red; color: white; border: none; padding: 10px; cursor: pointer; }
    </style>
</head>
<body style="background: #111; color: #fff;">

<div class="admin-container">
    <a href="index.php" style="color: #aaa; text-decoration: none;">← На главную</a>
    <h1>Управление фильмами</h1>

    <!-- Форма добавления -->
    <form class="admin-form" method="POST">
        <h3>Добавить новый фильм</h3>
        <input type="text" name="title" placeholder="Название" required>
        <input type="text" name="genre" placeholder="Жанр" required>
        <input type="text" name="image_path" placeholder="Путь к картинке (img/name.jpg)" required>
        <input type="text" name="video_url" placeholder="Ссылка на видео (embed)">
        <select name="category">
            <option value="top">Самые лучшие (top)</option>
            <option value="rec">Рекомендуем вам (rec)</option>
        </select>
        <textarea name="description" placeholder="Описание"></textarea>
        <button type="submit" class="btn-add">Добавить фильм</button>
    </form>

    <!-- Список для удаления -->
    <h3>Список фильмов на сайте</h3>
    <?php foreach ($allMovies as $m): ?>
       <div class="movie-list-item">
    <span><strong><?= htmlspecialchars($m['title']) ?></strong> (<?= $m['category'] ?>)</span>
    
    <div class="actions">
        <!-- Добавляем кнопку изменения перед кнопкой удаления -->
        <a href="edit.php?id=<?= $m['id'] ?>" style="color: #4da6ff; text-decoration: none; margin-right: 15px;">Изменить</a>
        
        <a href="admin.php?delete=<?= $m['id'] ?>" class="btn-del" onclick="return confirm('Точно удалить?')">Удалить</a>
    </div>
</div>
    <?php endforeach; ?>
</div>

</body>
</html>