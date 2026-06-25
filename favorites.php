<?php
session_start();
require_once 'auth/config.php'; // Проверь путь к файлу БД

// Если пользователь не вошел — отправляем на логин
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Получаем список избранных фильмов именно этого пользователя
$stmt = $pdo->prepare("
    SELECT movies.* FROM movies 
    JOIN favorites ON movies.id = favorites.movie_id 
    WHERE favorites.user_id = ?
");
$stmt->execute([$user_id]);
$favorites = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Моё Избранное | MOVIELAND</title>
    <link rel="stylesheet" href="style.css"> <!-- Твой основной CSS -->
    <style>
        /* Стили специально для этой страницы */
        body { background: #000; color: #fff; margin: 0; font-family: sans-serif; }
        
        .favorites-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
            min-height: 80vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            border-bottom: 1px solid #222;
            padding-bottom: 20px;
        }

        .page-title {
            font-size: 32px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
        }

        .movies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 30px;
        }

        .movie-card {
            background: #111;
            border: 1px solid #333;
            border-radius: 15px;
            padding: 15px;
            transition: all 0.3s ease;
            position: relative;
            text-align: center;
        }

        .movie-card:hover {
            transform: translateY(-10px);
            border-color: #e63946;
            box-shadow: 0 10px 20px rgba(230, 57, 70, 0.2);
        }

        .movie-card img {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 15px;
            aspect-ratio: 2/3;
            object-fit: cover;
        }

        .movie-card h3 {
            font-size: 18px;
            margin: 10px 0;
            color: #fff;
            text-decoration: none;
        }

        .movie-link { text-decoration: none; }

        /* Кнопка удаления */
        .remove-btn {
            background: rgba(255, 77, 77, 0.1);
            color: #ff4d4d;
            border: 1px solid #ff4d4d;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
        }

        .remove-btn:hover {
            background: #ff4d4d;
            color: white;
        }

        .empty-msg {
            text-align: center;
            font-size: 18px;
            color: #666;
            margin-top: 100px;
        }

        .back-link {
            color: #e63946;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Вставь здесь свой Header (логотип и меню) -->

    <div class="favorites-container">
        <div class="page-header">
            <h1 class="page-title">Мой список</h1>
            <a href="index.php" class="back-btn">← В каталог</a>
        </div>
        
        <?php if (empty($favorites)): ?>
            <div class="empty-msg">
                <p>Ваш список пока пуст.</p>
                <a href="index.php" class="back-link">Найти что-нибудь интересное</a>
            </div>
        <?php else: ?>
            <div class="movies-grid">
                <?php foreach ($favorites as $movie): ?>
            <div class="movie-card">
                <a href="movie.php?id=<?php echo $movie['id']; ?>" class="movie-link">
                    <img src="<?php echo htmlspecialchars($movie['image_path']); ?>" alt="Постер">
                    <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
                </a>
                
                <button type="button" class="remove-btn" onclick="openDeleteModal(<?= $movie['id']; ?>)">
                    Удалить из списка
                </button>
            </div> <!-- Это закрывает movie-card -->
        <?php endforeach; ?>

    </div> <!-- Это закрывает movies-grid (ПОСЛЕ цикла) -->
<?php endif; ?>
    </div>

   <div id="deleteFavoriteModal" class="modal-overlay">
    <div class="modal-content">
        <h3 class="modal-title">УДАЛЕНИЕ ИЗ СПИСКА</h3>
        <p class="modal-text">Вы точно хотите удалить этот фильм из своего списка?</p>
        
        <form id="deleteFavoriteForm" action="remove_favorite.php" method="POST">
            <input type="hidden" name="movie_id" id="modalMovieId" value="">
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="closeDeleteModal()">ОТМЕНА</button>
                <button type="submit" class="btn-confirm">УДАЛИТЬ</button>
            </div>
        </form>
    </div>
</div>

<div id="successModal" class="modal-overlay">
    <div class="modal-content" style="border: 1px solid #333; ">
        <h3 class="modal-title" style="color: white;">ГОТОВО!</h3>
        <p class="modal-text">Фильм успешно удален из вашего списка.</p>
        <div class="modal-buttons">
            <button class="btn-confirm" onclick="closeSuccessModal()">ОК</button>
        </div>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>