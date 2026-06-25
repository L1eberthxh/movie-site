<?php
require_once 'auth/config.php';
session_start();

if (!isset($_SESSION['user_id'])) header("Location: index.php");

$uid = $_SESSION['user_id'];

// Логика удаления (такая же, как была)
if (isset($_GET['delete'])) {
    $mid = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND movie_id = ?");
    $stmt->execute([$uid, $mid]);
    header("Location: edit_favorites.php");
    exit;
}

// Получаем список избранного
$sql = "SELECT movies.* FROM movies 
        JOIN favorites ON movies.id = favorites.movie_id 
        WHERE favorites.user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$uid]);
$myFavs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование списка</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-list-container { max-width: 800px; margin: 50px auto; background: #1a1a1a; padding: 20px; border-radius: 10px; }
        .fav-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 15px; 
            border-bottom: 1px solid #333; 
        }
        .fav-item:last-child { border: none; }
        .btn-del-red { 
            color: #ff4d4d; 
            border: 1px solid #ff4d4d; 
            padding: 5px 15px; 
            text-decoration: none; 
            border-radius: 5px;
            transition: 0.3s;
        }
        .btn-del-red:hover { background: #ff4d4d; color: #fff; }
    </style>
</head>
<body style="background: #000; color: #fff;">
    <div class="edit-list-container">
        <a href="user.php" style="color: #aaa; text-decoration: none;">← Назад в профиль</a>
        <h2 style="margin-top: 20px;">Управление моим списком</h2>
        
        <?php if ($myFavs): ?>
            <?php foreach ($myFavs as $m): ?>
                <div class="fav-item">
                    <span><?= htmlspecialchars($m['title']) ?> <small style="color: #666;">(<?= htmlspecialchars($m['genre']) ?>)</small></span>
                    <a href="edit_favorites.php?delete=<?= $m['id'] ?>" class="btn-del-red" onclick="return confirm('Удалить из списка?')">Удалить</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>В вашем списке пока ничего нет.</p>
        <?php endif; ?>
    </div>
</body>
</html>