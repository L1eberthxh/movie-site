<?php
// Подключаем конфиг (путь может меняться в зависимости от расположения файла)
require_once __DIR__ . '/../auth/config.php';

/**
 * Функция для получения списка фильмов по категории
 */
function getMoviesByCategory($pdo, $categoryName) {
    // Подготавливаем запрос для безопасности (защита от SQL-инъекций)
    $sql = "SELECT * FROM movies WHERE category = :cat";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['cat' => $categoryName]);
    
    // Возвращаем все найденные строки в виде массива
    return $stmt->fetchAll();
}

// Сразу подготавливаем данные для главной страницы
$bestMovies = getMoviesByCategory($pdo, 'top');
$recommendedMovies = getMoviesByCategory($pdo, 'rec');


?>