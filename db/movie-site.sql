-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Апр 24 2026 г., 18:37
-- Версия сервера: 10.1.48-MariaDB
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `movie-site`
--

-- --------------------------------------------------------

--
-- Структура таблицы `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `movie_id`) VALUES
(2, 3, 12),
(8, 2, 4),
(12, 2, 1),
(13, 2, 3),
(14, 2, 5),
(15, 2, 6),
(16, 2, 7),
(17, 2, 8),
(18, 2, 9),
(19, 2, 10);

-- --------------------------------------------------------

--
-- Структура таблицы `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `genre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `genre`, `image_path`, `category`, `video_url`) VALUES
(1, 'Социальная сеть', 'Биографическая драма Дэвида Финчера об основании Facebook. В центре сюжета — история Марка Цукерберга: от идеи создания онлайн‑платформы в Гарварде до глобального успеха соцсети, сопровождаемого судебными спорами и конфликт.', '', 'img/social-network.jpg', 'top', 'https://vkvideo.ru/video_ext.php?oid=-233305174&id=456242148&hash=fbac37d6e6b51605&hd=3\" width=\"1280\" height=\"720\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>'),
(2, 'Побег', 'Побег — американский криминальный триллер о двух братьях. Линкольн Барроуз приговорён к смертной казни за преступление, которого не совершал, а его брат Майкл Скофилд, чтобы спасти родственника, намеренно попадает в ту же тюрьму и готовит дерзкий побег. ', '', 'img/prison-break.jpg', 'top', 'https://vkvideo.ru/video_ext.php?oid=-226823918&id=456240746&hash=ac61e59cb1e67882&hd=4&t=9s\" width=\"1920\" height=\"1080\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen'),
(3, 'Дневники вампира', 'Действие разворачивается в вымышленном городке Мистик‑Фоллс. Школьница Елена Гилберт влюбляется в вампира Стефана Сальваторе, а появление его харизматичного и опасного брата Дэймона осложняет отношения и запускает череду мистических событий.', '', 'img/vampire-diaries.jpg', 'top', 'https://vkvideo.ru/video_ext.php?oid=-145832074&id=456241638&hash=707b102d961a9dd5&hd=4\" width=\"1920\" height=\"1080\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>'),
(4, 'Парни со стволами', 'История о двух друзьях из Майами — Дэвиде и Эфраиме, которые в период Иракской войны находят лазейку в системе госзакупок США и получают многомиллионные военные контракты. ', '', 'img/men.jpg', 'top', 'https://vkvideo.ru/video_ext.php?oid=-175262359&id=456239516&hash=809b7a3f8b38f527&hd=4&t=15m10s\" width=\"1920\" height=\"1080\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>'),
(5, 'Клан Сопрано', 'Пытаясь справиться с паническими атаками, Тони начинает посещать психотерапевта, что порождает напряжённый контраст между его ролью жестокого лидера преступной группировки и попытками разобраться в личных и семейных проблемах. ', '', 'img/soprano.jpg', 'top', 'https://vkvideo.ru/video_ext.php?oid=-225296770&id=456240642&hash=fb6738df3dc97926&hd=2\" width=\"853\" height=\"480\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>'),
(6, 'Кобра кай', 'Кобра Кай ‑продолжение фильма «Парень‑каратист», действие которого разворачивается спустя 30 лет после оригинала. Бывший хулиган Джонни Лоуренс возрождает школу карате «Кобра Кай», а его старый соперник Дэниел ЛаРуссо открывает свою - «Мияги До».', '', 'img/cobra.jpg', 'rec', 'https://rutube.ru/play/embed/55093f84f7c86afef6545c77f223af7a/?skinColor=000000\" style=\"border: none;\" allow=\"clipboard-write; autoplay\" allowFullScreen>'),
(7, 'Страх 1996', 'Шестнадцатилетняя Николь знакомится с  Дэвидом, но их роман оборачивается кошмаром: после разрыва он начинает жестоко мстить девушке и её семье. Фильм исследует тему токсичных отношений и преследования на фоне напряжённого сюжета с драматичной развязкой.', '', 'img/fear.jpg', 'rec', 'https://vkvideo.ru/video_ext.php?oid=-228669978&id=456240857&hash=550c4b985a65f204&hd=4\" width=\"1920\" height=\"1080\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>'),
(8, 'Парень каратист', 'Подросток Дэниел ЛаРуссо, столкнувшись с травлей со стороны хулиганов из школы карате «Кобра Кай», учится каратэ у мудрого мастера Мияги. Через тренировки и освоение философии боевого искусства он дает отпор обидчикам на турнире.', '', 'img/karate.jpg', 'rec', 'https://vkvideo.ru/video_ext.php?oid=-212104169&id=456239483&hash=a2603c975ce11446&hd=4\" width=\"1920\" height=\"1080\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>'),
(9, 'Ущелье', 'Двое снайперов — американец Ливай и литовка Драса несут вахту по разные стороны загадочного ущелья, скрывающего потустороннюю угрозу. Между героями, постепенно возникает связь — им предстоит вместе разгадать тайну ущелья и противостоять его чудовищам.\r\n\r\n', '', 'img/gorge.jpg', 'rec', 'https://vkvideo.ru/video_ext.php?oid=-229785519&id=456239026&hash=84af60a6a299ebdf&hd=4\" width=\"1920\" height=\"1080\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>'),
(10, 'Король', '«Король»  — историческая драма по мотивам шекспировских пьес о Генрихе V. Принц Хэл , избегавший политики, после смерти отца становится королём и вынужден вести войну с Францией, переживая трансформацию от беззаботного юноши до сурового монарха.', '', 'img/king.jpg', 'rec', 'https://vkvideo.ru/video_ext.php?oid=-137521665&id=456239289&hash=6b64fd227d96689c&hd=3\" width=\"1280\" height=\"720\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>'),
(12, 'День Шакала', 'Сюжет строится вокруг охоты, которую устраивает агент MI6 (Лашана Линч) за неуловимым киллером, меняющим внешность, пока тот пытается совмещать опасную работу с тайной семейной жизнью.', '', 'img/jackal.jpg', 'hidden', 'https://vkvideo.ru/video_ext.php?oid=-216992639&id=456246825&hash=5c35594a789ebd6e&hd=4\" width=\"1920\" height=\"1080\" allow=\"autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;\" frameborder=\"0\" allowfullscreen>');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(3, 'moon', '123123', 'moon@gmail.com', '2026-04-23 12:44:13');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблицы `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
