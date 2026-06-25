<?php require_once __DIR__ . '/functions/movies_db.php'; 

session_start();

// Проверяем, ввел ли пользователь что-то в поиск
$search = $_GET['search'] ?? ''; 
$foundMovies = [];

// Достаем конкретный фильм по его ID из базы (например, ID = 12)
$stmtHero = $pdo->prepare("SELECT * FROM movies WHERE id = :id");
$stmtHero->execute(['id' => 12]);
$heroMovie = $stmtHero->fetch();

if (!empty($search)) {
    // Ищем фильмы, где название совпадает с запросом (частично)
    $sql = "SELECT * FROM movies WHERE title LIKE :query";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['query' => "%$search%"]);
    $foundMovies = $stmt->fetchAll();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>MovieLand</title>
</head>
<header>
    <div class="container">
        <div class="header">
            <logo class="logo"><a href="index.php" class="logo" >MOVIE<span>LAND</span></a></logo>
            <ul class="list">
                <a href="#">Главная</a>
                <a href="#new">Новинки</a>
                <a href="javascript:void(0)" onclick="showAboutModal(event)">О нас</a>
                <a href="javascript:void(0)" onclick="showContactModal(event)">Наши контакты</a>
            </ul>

   

            <form action="index.php" method="GET" class="search-box">
        <input type="text" name="search" placeholder="Поиск фильмов..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit"><i class="fa fa-search"></i></button> 
            </form>
            <a href="auth/reg_form.php">
            <div class="auth-wrapper" style="display: flex; align-items: center; gap: 15px;">
    <?php if (isset($_SESSION['user_id'])): ?>
        <!-- Если пользователь ВОШЕЛ: показываем только аватар -->
        <a href="user.php" class="profile-link">
            <img src="<?= $_SESSION['avatar'] ?? 'img/profile.jpg'; ?>" alt="profile" class="profile-icon" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
        </a>
    <?php else: ?>
        <!-- Если пользователь НЕ вошел: показываем кнопку Войти -->
        <a href="auth/reg_form.php" style="text-decoration: none;">
            <button class="btn">Войти</button>
        </a>
    <?php endif; ?>
</div>
        </div>
    </div>
</header>


<?php if (empty($search)): ?>
<section class="main">
    <div class="container">
        <div class="main-block">
    <?php if ($heroMovie): ?>
        <div class="main-text">
            <h1><?= htmlspecialchars($heroMovie['title']) ?></h1>
            <p><?= htmlspecialchars($heroMovie['genre']) ?></p>
            <p><?= htmlspecialchars($heroMovie['description']) ?></p>

            <div class="hero-buttons">
                <a href="movie.php?id=<?= $heroMovie['id'] ?>">
                    <button class="watch-now"><span>Смотреть сейчас</span></button>
                </a>

                <form action="add_to_fav.php" method="POST" style="display: inline;">
                    <input type="hidden" name="movie_id" value="<?= $heroMovie['id'] ?>">
                    <button type="submit" class="add-to-list">Добавить в список</button>
                </form>
            </div>
        </div>
        <img src="<?= htmlspecialchars($heroMovie['image_path']) ?>" alt="">
    <?php else: ?>
        <p>Добавьте фильмы в категорию top, чтобы они появились здесь.</p>
    <?php endif; ?>
</div>
    </div>
</section>
<?php endif; ?>

<div class="container">
    <div class="top-text">

    <?php if (!empty($search)): ?>
            <!-- БЛОК РЕЗУЛЬТАТОВ ПОИСКА -->
            <div class="top-text">
                <h1>Результаты поиска: <span>"<?= htmlspecialchars($search) ?>"</span></h1>
            </div>
            
            <div class="row-cont">
                <?php if ($foundMovies): ?>
                    <?php foreach ($foundMovies as $movie): ?>
                        <div class="main-img">
                            <a href="movie.php?id=<?= $movie['id'] ?>">
                                <img src="<?= htmlspecialchars($movie['image_path']) ?>" alt="">
                                <h1><?= htmlspecialchars($movie['title']) ?></h1>
                                <p><?= htmlspecialchars($movie['genre']) ?></p>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #ccc; padding: 20px;">К сожалению, ничего не найдено. Попробуйте другой запрос.</p>
                <?php endif; ?>
            </div>
            <a href="index.php" class="back-btn">
    <span class="arrow">←</span> Вернуться ко всем фильмам
</a>

        <?php else: ?>

        <h1 id="new"><span>Самые</span> лучшие</h1>
    </div>
    <div class="row-cont">
        <?php foreach ($bestMovies as $movie): ?>
            <div class="main-img">
                <a href="movie.php?id=<?= $movie['id'] ?>">
                    <img src="<?= htmlspecialchars($movie['image_path']) ?>" alt="">
                    <h1><?= htmlspecialchars($movie['title']) ?></h1>
                    <p><?= htmlspecialchars($movie['genre']) ?></p>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
        
</div> <!-- ЗАКРЫВАЕМ ПЕРВЫЙ КОНТЕЙНЕР -->

<!-- БЛОК 2 -->
<div class="container">
    <div class="top-text">
        <h1><span>Рекомендуем</span> вам</h1>
    </div>
    <div class="row-cont">
        <?php foreach ($recommendedMovies as $movie): ?>
            <div class="main-img">
                <a href="movie.php?id=<?= $movie['id'] ?>">
                    <img src="<?= htmlspecialchars($movie['image_path']) ?>" alt="">
                    <h1><?= htmlspecialchars($movie['title']) ?></h1>
                    <p><?= htmlspecialchars($movie['genre']) ?></p>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?> <!-- ЗАКРЫВАЕМ ВТОРОЙ КОНТЕЙНЕР -->

        <footer class="footer"> 
            <div class="footer-content">
                <div class="footer-column">
            <h1 class="title">MOVIE<span>LAND</span></h1>
            <ul class="title-list">
                <li>О нас</li>
                <li>Карьера в MOVIELAND</li>
                <li>Установить приложение</li>
            </ul>
</div>
            <div class="footer-column">
            <h1 class="title">Помощь</h1>
            <ul class="title-list">
                <li>Список устройств</li>
                <li>Дистрибьюторам</li>
                <li>Контакты</li>
            </ul>
</div>
        <div class="footer-column">
            <h1 class="title">Другое</h1>
            <ul class="title-list">
                <li>Борьба с пиратством</li>
                <li>Документация</li>
                <li>Сотрудничество</li>
            </ul>
</div>
        </div>
        </div>
    </footer>


<script src="script.js"></script>
             <!-- Модальное окно КОНТАКТЫ -->
<div id="contactModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">НАШИ КОНТАКТЫ</h3>
        </div>
        <div class="modal-body" style="text-align: left;">
            <!-- <p>📍 <b>Адрес:</b> ул. Кирова, д. 42</p> -->
            <p>📞 <b>Горячая линия:</b> +7 (999) 000-11-22</p>
            <p>📧 <b>Email:</b> support@movieland.ru</p>
            <p>⏰ <b>Поддержка отвечает</b> 24/7</p>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeContactModal()">ЗАКРЫТЬ</button>
        </div>
    </div>
</div>
<!-- Модальное окно О НАС -->
<div id="aboutModal" class="modal-overlay">
    <div class="modal-content modal-large">
        <div class="modal-header">
            <h3 class="modal-title">О ПРОЕКТЕ <span>MOVIE</span>LAND</h3>
        </div>
        <div class="modal-body" style="text-align: justify; line-height: 1.8;">
            <p><b><span>MOVIE</span>LAND</b> — это не просто онлайн-кинотеатр, это уютное место для всех любителей качественного кино. Мы создали этот проект, чтобы вы могли легко находить любимые фильмы и сериалы, составлять свои личные списки и наслаждаться просмотром без лишней суеты.</p>
            <p>Наш сервис постоянно развивается: мы добавляем новые функции, следим за качеством контента и стараемся сделать интерфейс максимально удобным. Спасибо, что вы с нами!</p>
            <p style="text-align: center; margin-top: 20px; color: #ffffff; font-weight: bold;" >Приятного просмотра!</p>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeAboutModal()">ЗАКРЫТЬ</button>
        </div>
    </div>
</div>
</body>
</html>