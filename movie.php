<?php
require_once 'auth/config.php';

// Проверяем, в списке ли фильм
$is_favorite = false;
if (isset($_SESSION['user_id'])) {
    $stmt_fav = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND movie_id = ?");
    $stmt_fav->execute([$_SESSION['user_id'], $movie_id]);
    if ($stmt_fav->fetch()) {
        $is_favorite = true;
    }
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if (!$movie) die("Фильм не найден");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $movie['title'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background: #111; color: #fff; padding: 50px;">
    <a href="index.php" class="back-btn">
    <span class="arrow">←</span> Назад к фильмам
</a>
    
    <div style="display: flex; gap: 30px; margin-top: 30px;">
        <img src="<?= $movie['image_path'] ?>" style="width: 300px; border-radius: 15px;">
        <div style="max-width: 600px;"> 
    <h1 style="color: white; font-size: 32px; margin-bottom: 15px;">
        <?php echo $movie['title']; ?>
    </h1>
    <p style="color: #bbb; line-height: 1.5; font-size: 16px;">
        <?php echo $movie['description']; ?>
    </p>
    <div class="movie-actions" style="margin-top: 20px;">
    <?php if (!$is_favorite): ?>
        <form action="add_to_fav.php" method="POST">
            <input type="hidden" name="movie_id" value="<?= $movie['id']; ?>">
            <button type="submit" class="add-fav-btn">
                <span style="font-size: 20px; margin-right: 8px;">+</span> Добавить в список
            </button>
        </form>
    <?php else: ?>
        <a href="favorites.php" class="add-fav-btn already-added">
            <span style="font-size: 18px; margin-right: 8px;">✓</span> В вашем списке
        </a>
    <?php endif; ?>
</div>
</div>
    </div>

    <div class="player">
    <?php if ($movie['video_url']): ?>
        <iframe 
            width="800" 
            height="450" 
            src="<?php echo $movie['video_url']; ?>" 
            frameborder="0" 
            allowfullscreen>
        </iframe>
    <?php else: ?>
        <p>Видео скоро появится...</p>
    <?php endif; ?>
</div>

<!-- Модальное окно ПОСЛЕ ДОБАВЛЕНИЯ -->
<div id="addSuccessModal" class="modal-overlay">
    <div class="modal-content" style="border: 1px solid #333; ">
        <h3 class="modal-title" style="color: #white;">ДОБАВЛЕНО!</h3>
        <p class="modal-text">Фильм теперь в вашем списке избранного.</p>
        
        <div class="modal-buttons">
            <button class="btn-cancel" onclick="closeAddModal()">ЗАКРЫТЬ</button>
            <a href="favorites.php" class="btn-confirm" style="text-decoration: none;">В МОЙ СПИСОК</a>
        </div>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>