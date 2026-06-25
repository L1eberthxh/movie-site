<?php
require_once 'auth/config.php';

$id = (int)$_GET['id'];
if (!$id) header("Location: admin.php");

// 1. Получаем текущие данные фильма
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if (!$movie) die("Фильм не найден");

// 2. Логика обновления данных
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE movies SET title = ?, genre = ?, description = ?, image_path = ?, category = ?, video_url = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['title'], 
        $_POST['genre'], 
        $_POST['description'], 
        $_POST['image_path'], 
        $_POST['category'], 
        $_POST['video_url'],
        $id
    ]);
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать: <?= htmlspecialchars($movie['title']) ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-form { max-width: 600px; margin: 50px auto; display: grid; gap: 15px; padding: 20px; background: #222; border-radius: 10px; }
        .edit-form input, .edit-form textarea, .edit-form select { padding: 12px; background: #333; color: #fff; border: 1px solid #444; border-radius: 5px; }
        .btn-save { background: #e81502; color: white; border: none; padding: 15px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body style="background: #111; color: #fff;">

<div class="edit-form">
    <a href="admin.php" style="color: #aaa; text-decoration: none;">← Отмена</a>
    <h2>Редактирование фильма</h2>
    
    <form method="POST" style="display: grid; gap: 15px;">
        <label>Название:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>" required>
        
        <label>Жанр:</label>
        <input type="text" name="genre" value="<?= htmlspecialchars($movie['genre']) ?>" >
        
        <label>Путь к картинке:</label>
        <input type="text" name="image_path" value="<?= htmlspecialchars($movie['image_path']) ?>" required>
        
        <label>Категория:</label>
        <select name="category">
            <option value="top" <?= $movie['category'] == 'top' ? 'selected' : '' ?>>Самые лучшие (top)</option>
            <option value="rec" <?= $movie['category'] == 'rec' ? 'selected' : '' ?>>Рекомендуем вам (rec)</option>
        </select>
        
        <label>Ссылка на видео (video_url):</label>
        <input type="text" name="video_url" value="<?= htmlspecialchars($movie['video_url']) ?>">
        
        <label>Описание:</label>
        <textarea name="description" rows="5"><?= htmlspecialchars($movie['description']) ?></textarea>
        
        <button type="submit" class="btn-save">Сохранить изменения</button>
    </form>
</div>

</body>
</html>