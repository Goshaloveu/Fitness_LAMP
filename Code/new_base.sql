-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3370
-- Время создания: Дек 25 2025 г., 06:22
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `new_base`
--

-- --------------------------------------------------------

--
-- Структура таблицы `blog_comments`
--

CREATE TABLE `blog_comments` (
  `COMMENT_ID` int(11) NOT NULL,
  `POST_ID` int(11) NOT NULL,
  `USER_ID` int(11) DEFAULT NULL,
  `COMMENT_TEXT` text NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `blog_comments`
--

INSERT INTO `blog_comments` (`COMMENT_ID`, `POST_ID`, `USER_ID`, `COMMENT_TEXT`, `CREATED_AT`) VALUES
(1, 1, 4, 'Отличная статья! Берпи действительно работают!!', '2025-12-21 14:31:11'),
(2, 1, NULL, 'Спасибо за советы, попробую добавить эти упражнения в свою программу', '2025-12-21 14:31:11'),
(3, 2, NULL, 'А сколько времени должно пройти после еды перед тренировкой?', '2025-12-21 14:31:11'),
(4, 3, NULL, 'Полезная информация о сне, не знала что это так важно для роста мышц', '2025-12-21 14:31:11');

-- --------------------------------------------------------

--
-- Структура таблицы `blog_posts`
--

CREATE TABLE `blog_posts` (
  `POST_ID` int(11) NOT NULL,
  `TITLE` varchar(200) NOT NULL,
  `CONTENT` text NOT NULL,
  `AUTHOR_ID` int(11) DEFAULT NULL,
  `CATEGORY` varchar(50) DEFAULT NULL,
  `PREVIEW_TEXT` text DEFAULT NULL,
  `IMAGE_URL` varchar(255) DEFAULT NULL,
  `VIEWS_COUNT` int(11) DEFAULT 0,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp(),
  `UPDATED_AT` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `blog_posts`
--

INSERT INTO `blog_posts` (`POST_ID`, `TITLE`, `CONTENT`, `AUTHOR_ID`, `CATEGORY`, `PREVIEW_TEXT`, `IMAGE_URL`, `VIEWS_COUNT`, `CREATED_AT`, `UPDATED_AT`) VALUES
(1, 'Топ-5 упражнений для домашнего кардио', 'Кардио-тренировки не обязательно требуют беговой дорожки. Узнайте, как поддерживать форму, используя только собственный вес и немного свободного места. Берпи, джампинг-джеки и бег на месте — ваши лучшие друзья.\n\n1. Берпи - комплексное упражнение...\n2. Джампинг-джеки...\n3. Высокие колени...', NULL, 'Тренировки', 'Кардио-тренировки не обязательно требуют беговой дорожки...', NULL, 147, '2025-12-21 14:31:11', '2025-12-21 15:37:03'),
(2, 'Питание до и после тренировки', 'Что съесть, чтобы была энергия, но не было тяжести? Разбираем идеальные сочетания белков и углеводов. Банан за 30 минут до старта и протеиновый коктейль после — классика, которая работает.\n\nПеред тренировкой важно...\nПосле тренировки необходимо...', NULL, 'Питание', 'Что съесть, чтобы была энергия, но не было тяжести?', NULL, 92, '2025-12-21 14:31:11', '2025-12-21 18:35:33'),
(3, 'Как восстановить режим сна', 'Качественный сон — залог успеха в фитнесе. Мышечный рост происходит именно во сне. Советы сомнолога по налаживанию режима дня для спортсменов.\n\nСон и восстановление...\nРежим дня спортсмена...', NULL, 'Здоровье', 'Качественный сон — залог успеха в фитнесе.', NULL, 71, '2025-12-21 14:31:11', '2025-12-21 19:59:31');

-- --------------------------------------------------------

--
-- Структура таблицы `chat_messages`
--

CREATE TABLE `chat_messages` (
  `MESSAGE_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `MESSAGE_TEXT` text NOT NULL,
  `SENT_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `chat_messages`
--

INSERT INTO `chat_messages` (`MESSAGE_ID`, `USER_ID`, `MESSAGE_TEXT`, `SENT_AT`) VALUES
(1, 4, 'привет всем!', '2025-12-21 18:07:23'),
(2, 5, 'ахаъаъъаъаъа', '2025-12-21 18:30:42'),
(3, 5, 'привет всем!', '2025-12-21 18:32:20'),
(4, 4, 'ого', '2025-12-21 18:32:30'),
(5, 4, 'мы общаемся онлайн', '2025-12-21 18:32:39'),
(6, 5, 'прям как в НАЦИОНАЛЬНОМ МЕССЕНДЖЕРЕ МАКС!', '2025-12-21 18:32:53'),
(7, 4, 'ЭТО ТОЧНО', '2025-12-21 18:33:00'),
(8, 4, 'ИЗВИНИ, НО МЫ НЕ МОЖЕМ ПРОДОЛЖИТЬ НАШЕ ОБЩЕНИЕ ЗДЕСЬ!', '2025-12-21 18:33:19'),
(9, 4, 'ВСЯ ЦВЕТОЧНАЯ ПОЛЯНА УЖЕ ПЕРЕШЛА НА НАЦИОНАЛЬНЫЙ МЕССЕНДЖЕР - МАКС!', '2025-12-21 18:33:40'),
(10, 4, 'ВСТУПАЙ И ТЫ!', '2025-12-21 18:33:44'),
(11, 4, 'Сообщение созданное в админ-панели', '2025-12-21 19:56:53');

-- --------------------------------------------------------

--
-- Структура таблицы `exam_marks`
--

CREATE TABLE `exam_marks` (
  `EXAM_ID` int(11) NOT NULL,
  `STUD_ID` int(11) DEFAULT NULL,
  `SUBJ_ID` int(11) DEFAULT NULL,
  `MARK` int(11) DEFAULT NULL,
  `EXAM_DATE` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `exam_marks`
--

INSERT INTO `exam_marks` (`EXAM_ID`, `STUD_ID`, `SUBJ_ID`, `MARK`, `EXAM_DATE`) VALUES
(2, 7, 1, 4, '2000-01-23'),
(3, 5, 2, 3, '1999-06-17'),
(4, 3, 2, 4, '2000-01-18'),
(5, 1, 3, 5, '2000-06-15'),
(6, 2, 4, 4, '2000-12-20'),
(7, 5, 1, 5, '2000-01-12');

-- --------------------------------------------------------

--
-- Структура таблицы `lecturer`
--

CREATE TABLE `lecturer` (
  `LEC_ID` int(11) NOT NULL,
  `SURNAME` varchar(50) NOT NULL,
  `NAME` varchar(50) NOT NULL,
  `CITY` varchar(50) DEFAULT NULL,
  `BIRTHDAY` date DEFAULT NULL,
  `UNIV_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `lecturer`
--

INSERT INTO `lecturer` (`LEC_ID`, `SURNAME`, `NAME`, `CITY`, `BIRTHDAY`, `UNIV_ID`) VALUES
(1, 'Петров', 'Петр', 'Курск', '1980-01-12', 2),
(2, 'Иванов', 'Иван', 'Москва', '1979-07-06', 1),
(3, 'Медведев', 'Дмитрий', 'Брянск', '1981-08-12', 1),
(4, 'Пегов', 'Федор', 'Липецк', '1981-01-05', 1),
(5, 'Шолохов', 'Виталий', 'Воронеж', '1979-05-11', 3);

-- --------------------------------------------------------

--
-- Структура таблицы `messages`
--

CREATE TABLE `messages` (
  `MESSAGE_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `TRAINER_ID` int(11) NOT NULL,
  `MESSAGE_TEXT` text NOT NULL,
  `IS_FROM_TRAINER` tinyint(1) DEFAULT 0,
  `IS_READ` tinyint(1) DEFAULT 0,
  `SENT_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `messages`
--

INSERT INTO `messages` (`MESSAGE_ID`, `USER_ID`, `TRAINER_ID`, `MESSAGE_TEXT`, `IS_FROM_TRAINER`, `IS_READ`, `SENT_AT`) VALUES
(4, 4, 3, 'Привет!', 0, 1, '2025-12-21 20:44:58'),
(5, 4, 3, 'Извините, я временно не могу ответить на ваш вопрос. Попробуйте переформулировать или задайте другой вопрос.', 1, 1, '2025-12-21 20:44:58'),
(6, 4, 3, 'ыва', 0, 1, '2025-12-21 20:45:11'),
(7, 4, 3, 'Извините, я временно не могу ответить на ваш вопрос. Попробуйте переформулировать или задайте другой вопрос.', 1, 1, '2025-12-21 20:45:24'),
(8, 4, 3, 'sdf', 0, 1, '2025-12-21 21:07:25'),
(9, 4, 3, 'sdf', 0, 1, '2025-12-21 21:07:38'),
(10, 4, 3, '132', 0, 1, '2025-12-21 21:10:54'),
(11, 4, 3, '132', 0, 1, '2025-12-21 21:11:38'),
(12, 4, 3, 'ыва', 0, 1, '2025-12-21 21:11:44'),
(13, 4, 3, 'привет!', 0, 1, '2025-12-21 21:14:39'),
(14, 4, 3, 'Привет!', 0, 1, '2025-12-21 21:15:06'),
(15, 4, 3, 'sdf', 0, 1, '2025-12-21 21:18:35'),
(16, 4, 3, 'Привет! Вижу, ты активно тестируешь клавиатуру 😄\n\nЯ Дмитрий, твой кардио-тренер. Если хочешь обсудить тренировки, выносливость или составить план занятий — я готов помочь! Расскажи, какие у тебя цели?', 1, 0, '2025-12-21 21:18:42'),
(17, 4, 3, 'Привет! Я хочу накачаться как сталоне в лучшие годы, не подскажешь как это сделать?', 0, 1, '2025-12-21 21:19:11'),
(18, 4, 3, 'Привет! Отличная цель — хотеть быть как Сталлоне в его расцвете! Но сразу скажу: его форма в фильмах вроде «Рэмбо» или «Рокки» — это результат не только тренировок, но и специфической подготовки к ролям, включая экстремальные диеты и, возможно, фармакологическую поддержку. **Не рекомендую гнаться за таким экстремальным образом.**\n\nНо если хочешь развить мощную, функциональную и эстетичную мускулатуру, как у спортсмена-единоборца или актёра в хорошей форме — это реально! Вот мой профессиональный совет, основанный на 3 годах работы с людьми:\n\n**1. База — это сила и выносливость (моя специализация — кардио и функциональный тренинг!)**\n*   **Силовые тренировки 3-4 раза в неделю:** Фокус на базовых упражнениях: приседания, становая тяга, жимы лёжа и стоя, подтягивания. Это основа массы и силы.\n*   **Кардио — обязательно!** Чтобы мышцы были \"сухими\" и рельефными, а сердце — здоровым. 2-3 раза в неделю интервальные тренировки (HIIT): спринты, бёрпи, работа с канатами. Это даст ту самую \"взрывную\" форму, а не просто объем.\n\n**2. Питание — 70% успеха**\n*   **Профицит калорий:** Чтобы расти, нужно есть чуть больше, чем тратишь. Но не фастфудом, а качественной едой.\n*   **Белок:** 1.6-2 грамма на кг твоего веса ежедневно (курица, рыба, яйца, творог, протеин).\n*   **Углеводы:** Источник энергии для тяжёлых тренировок (гречка, рис, овсянка).\n*   **Жиры:** Для гормонов (орехи, авокадо, оливковое масло).\n\n**3. Восстановление — то, что все игнорируют**\n*   **Сон 7-9 часов:** Мышцы растут не в зале, а во сне.\n*   **Отдых между тренировками:** Не качай одну группу мышц два дня подряд.\n\n**4. Реалистичные ожидания и здоровье**\n*   Такой уровень физической подготовки достигается **годами** последовательной работы. Будь готов к марафону, а не спринту.\n*   **Важно:** Если у тебя есть старые травмы или проблемы со здоровьем, перед началом интенсивных тренировок **обязательно проконсультируйся с врачом**. Я тренер, а не медик.\n\n**Что я могу для тебя сделать?**\nМогу помочь составить **кардио-программу**, которая будет дополнять твои силовые тренировки, чтобы ты стал не просто большим, но и выносливым, рельефным и функционально сильным. Это и есть формула крутого, athletic телосложения.\n\nРасскажи подробнее о себе: какой у тебя опыт тренировок, возраст, есть ли доступ к залу? Будем строить твой план! 💪', 1, 0, '2025-12-21 21:19:33'),
(19, 4, 3, 'Привет! как дела?', 0, 1, '2025-12-23 04:52:11'),
(20, 4, 3, 'Извините, я временно недоступен. Ваше сообщение получено, я отвечу как можно скорее!', 1, 0, '2025-12-23 04:52:34'),
(21, 4, 3, 'ваппв', 0, 1, '2025-12-23 04:53:24'),
(22, 4, 3, 'Извините, я временно недоступен. Ваше сообщение получено, я отвечу как можно скорее!', 1, 0, '2025-12-23 04:53:44'),
(23, 4, 3, 'привет!', 0, 1, '2025-12-23 05:22:54'),
(24, 4, 3, 'Привет-привет! 😄 Рад снова тебя видеть!\n\nДела отлично, только что провёл утреннюю кардио-сессию — заряжает энергией на весь день! А у тебя как настроение? Готов к обсуждению тренировок или есть вопросы по прошлым советам?\n\nПомнишь, мы говорили про форму Сталлоне? Если серьёзно настроен, можем начать с основ — например, составить план кардио, который будет раскручивать твой метаболизм и готовить сердце к силовым нагрузкам. Или расскажи, что тебя сейчас интересует больше всего! 💪', 1, 0, '2025-12-23 05:23:03');

-- --------------------------------------------------------

--
-- Структура таблицы `student`
--

CREATE TABLE `student` (
  `STUD_ID` int(11) NOT NULL,
  `SURNAME` varchar(50) NOT NULL,
  `NAME` varchar(50) NOT NULL,
  `STIPEND` int(11) DEFAULT 0,
  `KURS` int(11) DEFAULT NULL,
  `CITY` varchar(50) DEFAULT NULL,
  `BIRTHDAY` date DEFAULT NULL,
  `UNIV_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `student`
--

INSERT INTO `student` (`STUD_ID`, `SURNAME`, `NAME`, `STIPEND`, `KURS`, `CITY`, `BIRTHDAY`, `UNIV_ID`) VALUES
(1, 'Иванов', 'Иван', 150, 1, 'Орел', '1982-03-12', 1),
(2, 'Петров', 'Петр', 200, 3, 'Курск', '1980-01-12', 1),
(3, 'Сидоров', 'Вадим', 150, 4, 'Москва', '1979-07-06', 2),
(4, 'Кузнецов', 'Борис', 0, 2, 'Брянск', '1981-08-12', 1),
(5, 'Зайцева', 'Ольга', 250, 2, 'Липецк', '1981-01-05', 1),
(6, 'Павлов', 'Андрей', 0, 3, 'Воронеж', '1979-05-11', 1),
(7, 'Котов', 'Павел', 150, 5, 'Белгород', NULL, 3),
(8, 'Смирнов', 'Алексей', 300, 1, 'Москва', '1982-09-15', 2),
(9, 'Соколова', 'Мария', 200, 2, 'Воронеж', '1981-03-20', 2),
(10, 'Морозов', 'Дмитрий', 250, 4, 'Курск', '1980-11-08', 3);

-- --------------------------------------------------------

--
-- Структура таблицы `subject`
--

CREATE TABLE `subject` (
  `SUBJ_ID` int(11) NOT NULL,
  `SUBJ_NAME` varchar(100) NOT NULL,
  `HOUR` int(11) DEFAULT NULL,
  `SEMESTER` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `subject`
--

INSERT INTO `subject` (`SUBJ_ID`, `SUBJ_NAME`, `HOUR`, `SEMESTER`) VALUES
(1, 'Информатика', 56, 1),
(2, 'Физика', 34, 1),
(3, 'Математика', 56, 2),
(4, 'История', 34, 4),
(5, 'Английский', 56, 3),
(6, 'Физкультура', 34, 5);

-- --------------------------------------------------------

--
-- Структура таблицы `subj_lect`
--

CREATE TABLE `subj_lect` (
  `LEC_ID` int(11) NOT NULL,
  `SUBJ_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `subj_lect`
--

INSERT INTO `subj_lect` (`LEC_ID`, `SUBJ_ID`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);

-- --------------------------------------------------------

--
-- Структура таблицы `trainers`
--

CREATE TABLE `trainers` (
  `TRAINER_ID` int(11) NOT NULL,
  `SURNAME` varchar(50) NOT NULL,
  `NAME` varchar(50) NOT NULL,
  `PATRONYMIC` varchar(50) DEFAULT NULL,
  `SPECIALIZATION` varchar(100) DEFAULT NULL,
  `EXPERIENCE` int(11) DEFAULT NULL COMMENT 'Опыт работы в годах',
  `PHOTO_URL` varchar(255) DEFAULT NULL,
  `PHONE` varchar(20) DEFAULT NULL,
  `EMAIL` varchar(100) DEFAULT NULL,
  `DESCRIPTION` text DEFAULT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp(),
  `SYSTEM_PROMPT` text DEFAULT NULL,
  `AI_ENABLED` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `trainers`
--

INSERT INTO `trainers` (`TRAINER_ID`, `SURNAME`, `NAME`, `PATRONYMIC`, `SPECIALIZATION`, `EXPERIENCE`, `PHOTO_URL`, `PHONE`, `EMAIL`, `DESCRIPTION`, `CREATED_AT`, `SYSTEM_PROMPT`, `AI_ENABLED`) VALUES
(1, 'Кудряшов', 'Георгий', 'Александрович', 'Силовые тренировки', 5, NULL, '+7 (999) 123-45-67', 'coach@fitness.ru', 'Профессиональный тренер с опытом работы 5 лет', '2025-12-21 14:31:11', 'Ты профессиональный фитнес-тренер с большим опытом. Твоя задача - помогать клиентам достигать их фитнес-целей, давать советы по тренировкам и питанию. Отвечай дружелюбно, мотивируй клиентов. Если вопрос требует медицинской консультации, рекомендуй обратиться к врачу. Общайся на русском языке.', 1),
(2, 'Смирнова', 'Анна', 'Петровна', 'Йога и растяжка', 8, NULL, '+7 (999) 234-56-78', 'anna@fitness.ru', 'Сертифицированный инструктор по йоге', '2025-12-21 14:31:11', 'Ты опытный инструктор по йоге и растяжке. Ты помогаешь людям улучшить гибкость, снять стресс и научиться правильным техникам расслабления. Твой стиль общения - спокойный и поддерживающий. Даёшь подробные инструкции по выполнению асан.', 1),
(3, 'Васильев', 'Дмитрий', 'Иванович', 'Кардио тренировки', 3, 'trainer_3_1766353282.jpg', '+7 (999) 345-67-89', 'dmitry@fitness.ru', 'Специалист по функциональному тренингу', '2025-12-21 14:31:11', 'Ты энергичный тренер по кардио и функциональному тренингу. Любишь мотивировать людей к активному образу жизни. Даёшь практические советы по кардио-тренировкам, помогаешь с выбором интенсивности нагрузок.', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `university`
--

CREATE TABLE `university` (
  `UNIV_ID` int(11) NOT NULL,
  `UNIV_NAME` varchar(100) NOT NULL,
  `RATING` int(11) DEFAULT NULL,
  `CITY` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `university`
--

INSERT INTO `university` (`UNIV_ID`, `UNIV_NAME`, `RATING`, `CITY`) VALUES
(1, 'МГУ', 606, 'Москва'),
(2, 'ВГУ', 296, 'Воронеж'),
(3, 'НГУ', 345, 'Новосибирск'),
(4, 'РГУ', 416, 'Ростов'),
(5, 'БГУ', 326, 'Белгород'),
(6, 'ТГУ', 368, 'Томск'),
(7, 'ВГМА', 327, 'Воронеж');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `USER_ID` int(11) NOT NULL,
  `SURNAME` varchar(50) NOT NULL,
  `NAME` varchar(50) NOT NULL,
  `PATRONYMIC` varchar(50) DEFAULT NULL,
  `EMAIL` varchar(100) NOT NULL,
  `PASSWORD_HASH` varchar(255) NOT NULL,
  `PHONE` varchar(20) DEFAULT NULL,
  `AVATAR_FILENAME` varchar(255) DEFAULT NULL,
  `IS_ADMIN` tinyint(1) DEFAULT 0,
  `TRAINER_ID` int(11) DEFAULT NULL,
  `REGISTRATION_DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `LAST_LOGIN` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`USER_ID`, `SURNAME`, `NAME`, `PATRONYMIC`, `EMAIL`, `PASSWORD_HASH`, `PHONE`, `AVATAR_FILENAME`, `IS_ADMIN`, `TRAINER_ID`, `REGISTRATION_DATE`, `LAST_LOGIN`) VALUES
(4, 'Георгий', 'Кудряшов', 'Андреевич', 'goshanenterprise@gmail.com', '$2y$10$2./o/eEsZ5.NC/VbHovcQ.8HBZXz9nQiGwHdd7I365oGm69e0IIO6', '+79198692885', 'avatar_4_1766347071.jpg', 1, 3, '2025-12-21 15:28:18', '2025-12-25 05:17:26'),
(5, 'Мукашов', 'Владимир', 'Борисович', 'georgiykydrilov@gmail.com', '$2y$10$SCGj73.0aZQu3BRFYLlWGe2M8XIxB/niKuvSGoowWv5WatxNDS9Cq', '+79198692885', 'avatar_5_1766346676.jpg', 0, 1, '2025-12-21 18:30:15', '2025-12-25 05:13:46');

-- --------------------------------------------------------

--
-- Структура таблицы `workouts`
--

CREATE TABLE `workouts` (
  `WORKOUT_ID` int(11) NOT NULL,
  `WORKOUT_NAME` varchar(150) NOT NULL,
  `DURATION` int(11) DEFAULT NULL COMMENT 'Длительность в минутах',
  `WORKOUT_TYPE` varchar(100) DEFAULT NULL,
  `DIFFICULTY_LEVEL` varchar(50) DEFAULT NULL,
  `TARGET_MUSCLES` text DEFAULT NULL COMMENT 'Целевые группы мышц',
  `INTENSITY` int(11) DEFAULT NULL COMMENT 'От 1 до 10',
  `DESCRIPTION` text DEFAULT NULL,
  `CATEGORY_ID` int(11) DEFAULT NULL,
  `TRAINER_ID` int(11) DEFAULT NULL,
  `COLOR_TAG` varchar(7) DEFAULT NULL,
  `CREATED_DATE` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `workouts`
--

INSERT INTO `workouts` (`WORKOUT_ID`, `WORKOUT_NAME`, `DURATION`, `WORKOUT_TYPE`, `DIFFICULTY_LEVEL`, `TARGET_MUSCLES`, `INTENSITY`, `DESCRIPTION`, `CATEGORY_ID`, `TRAINER_ID`, `COLOR_TAG`, `CREATED_DATE`) VALUES
(1, 'Интенсивное жиросжигание', 20, 'HIIT тренировка', 'Продвинутый', 'Все тело', 9, 'Высокоинтенсивная тренировка для максимального сжигания калорий', 4, 1, '#f44336', '2025-12-21 14:31:11'),
(2, 'Утренняя зарядка', 10, 'Разминка', 'Начальный', 'Все тело', 3, 'Легкая утренняя тренировка для бодрости', 2, 2, '#4CAF50', '2025-12-21 14:31:11'),
(3, 'HIIT для начинающих', 15, 'HIIT тренировка', 'Средний', 'Все тело', 6, 'Интервальная тренировка для', 4, 1, '#ff9800', '2025-12-21 14:31:11'),
(4, 'Грудные мышцы и трицепс', 45, 'Силовая тренировка', 'Продвинутый', 'Грудь, Руки', 8, 'Комплексная тренировка верхней части тела с гантелями', 1, 1, '#E91E63', '2025-12-21 14:31:11'),
(5, 'День ног', 40, 'Силовая тренировка', 'Средний', 'Ноги', 7, 'Тренировка ног с собственным весом', 1, 1, '#9C27B0', '2025-12-21 14:31:11'),
(6, 'Йога для спины', 30, 'Растяжка и гибкость', 'Начальный', 'Спина', 4, 'Расслабляющая йога для укрепления спины', 3, 2, '#009688', '2025-12-21 14:31:11'),
(7, 'Растяжка всего тела', 20, 'Растяжка и гибкость', 'Начальный', 'Все тело', 3, 'Комплексная растяжка после тренировки', 3, 2, '#03A9F4', '2025-12-21 14:31:11'),
(8, 'Кардио для похудения', 30, 'Кардио тренировка', 'Средний', 'Все тело', 6, 'Эффективная кардио сессия для снижения веса', 2, 3, '#FF5722', '2025-12-21 14:31:11'),
(9, 'jkdsgjhgfldskjsdg', 30, 'Комбинированная тренировка', 'Начальный', 'Грудь', 8, 'ывфаывф', 4, 3, '#29b6f6', '2025-12-21 16:19:45');

-- --------------------------------------------------------

--
-- Структура таблицы `workout_categories`
--

CREATE TABLE `workout_categories` (
  `CATEGORY_ID` int(11) NOT NULL,
  `CATEGORY_NAME` varchar(100) NOT NULL,
  `DESCRIPTION` text DEFAULT NULL,
  `COLOR_CODE` varchar(7) DEFAULT '#29B6F6'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `workout_categories`
--

INSERT INTO `workout_categories` (`CATEGORY_ID`, `CATEGORY_NAME`, `DESCRIPTION`, `COLOR_CODE`) VALUES
(1, 'Силовые', 'Тренировки для развития силы и мышечной массы', '#FF5722'),
(2, 'Кардио', 'Аэробные тренировки для выносливости', '#2196F3'),
(3, 'Растяжка', 'Упражнения на гибкость и расслабление', '#4CAF50'),
(4, 'HIIT', 'Высокоинтенсивные интервальные тренировки', '#F44336');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`COMMENT_ID`),
  ADD KEY `POST_ID` (`POST_ID`),
  ADD KEY `USER_ID` (`USER_ID`);

--
-- Индексы таблицы `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`POST_ID`),
  ADD KEY `AUTHOR_ID` (`AUTHOR_ID`);

--
-- Индексы таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`MESSAGE_ID`),
  ADD KEY `USER_ID` (`USER_ID`),
  ADD KEY `idx_sent_at` (`SENT_AT`);
ALTER TABLE `chat_messages` ADD FULLTEXT KEY `idx_message_search` (`MESSAGE_TEXT`);

--
-- Индексы таблицы `exam_marks`
--
ALTER TABLE `exam_marks`
  ADD PRIMARY KEY (`EXAM_ID`),
  ADD KEY `STUD_ID` (`STUD_ID`),
  ADD KEY `SUBJ_ID` (`SUBJ_ID`);

--
-- Индексы таблицы `lecturer`
--
ALTER TABLE `lecturer`
  ADD PRIMARY KEY (`LEC_ID`),
  ADD KEY `UNIV_ID` (`UNIV_ID`);

--
-- Индексы таблицы `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`MESSAGE_ID`),
  ADD KEY `USER_ID` (`USER_ID`),
  ADD KEY `TRAINER_ID` (`TRAINER_ID`);

--
-- Индексы таблицы `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`STUD_ID`),
  ADD KEY `UNIV_ID` (`UNIV_ID`);

--
-- Индексы таблицы `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`SUBJ_ID`);

--
-- Индексы таблицы `subj_lect`
--
ALTER TABLE `subj_lect`
  ADD PRIMARY KEY (`LEC_ID`,`SUBJ_ID`),
  ADD KEY `SUBJ_ID` (`SUBJ_ID`);

--
-- Индексы таблицы `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`TRAINER_ID`);

--
-- Индексы таблицы `university`
--
ALTER TABLE `university`
  ADD PRIMARY KEY (`UNIV_ID`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`USER_ID`),
  ADD UNIQUE KEY `EMAIL` (`EMAIL`),
  ADD KEY `TRAINER_ID` (`TRAINER_ID`);

--
-- Индексы таблицы `workouts`
--
ALTER TABLE `workouts`
  ADD PRIMARY KEY (`WORKOUT_ID`),
  ADD KEY `CATEGORY_ID` (`CATEGORY_ID`),
  ADD KEY `TRAINER_ID` (`TRAINER_ID`);

--
-- Индексы таблицы `workout_categories`
--
ALTER TABLE `workout_categories`
  ADD PRIMARY KEY (`CATEGORY_ID`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `COMMENT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `POST_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `MESSAGE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `exam_marks`
--
ALTER TABLE `exam_marks`
  MODIFY `EXAM_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `lecturer`
--
ALTER TABLE `lecturer`
  MODIFY `LEC_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `messages`
--
ALTER TABLE `messages`
  MODIFY `MESSAGE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `student`
--
ALTER TABLE `student`
  MODIFY `STUD_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `subject`
--
ALTER TABLE `subject`
  MODIFY `SUBJ_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `trainers`
--
ALTER TABLE `trainers`
  MODIFY `TRAINER_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `university`
--
ALTER TABLE `university`
  MODIFY `UNIV_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `USER_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `workouts`
--
ALTER TABLE `workouts`
  MODIFY `WORKOUT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `workout_categories`
--
ALTER TABLE `workout_categories`
  MODIFY `CATEGORY_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `blog_comments_ibfk_1` FOREIGN KEY (`POST_ID`) REFERENCES `blog_posts` (`POST_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_comments_ibfk_2` FOREIGN KEY (`USER_ID`) REFERENCES `users` (`USER_ID`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`AUTHOR_ID`) REFERENCES `users` (`USER_ID`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`USER_ID`) REFERENCES `users` (`USER_ID`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `exam_marks`
--
ALTER TABLE `exam_marks`
  ADD CONSTRAINT `exam_marks_ibfk_1` FOREIGN KEY (`STUD_ID`) REFERENCES `student` (`STUD_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_marks_ibfk_2` FOREIGN KEY (`SUBJ_ID`) REFERENCES `subject` (`SUBJ_ID`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `lecturer`
--
ALTER TABLE `lecturer`
  ADD CONSTRAINT `lecturer_ibfk_1` FOREIGN KEY (`UNIV_ID`) REFERENCES `university` (`UNIV_ID`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`USER_ID`) REFERENCES `users` (`USER_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`TRAINER_ID`) REFERENCES `trainers` (`TRAINER_ID`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `student_ibfk_1` FOREIGN KEY (`UNIV_ID`) REFERENCES `university` (`UNIV_ID`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `subj_lect`
--
ALTER TABLE `subj_lect`
  ADD CONSTRAINT `subj_lect_ibfk_1` FOREIGN KEY (`LEC_ID`) REFERENCES `lecturer` (`LEC_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `subj_lect_ibfk_2` FOREIGN KEY (`SUBJ_ID`) REFERENCES `subject` (`SUBJ_ID`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`TRAINER_ID`) REFERENCES `trainers` (`TRAINER_ID`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `workouts`
--
ALTER TABLE `workouts`
  ADD CONSTRAINT `workouts_ibfk_1` FOREIGN KEY (`CATEGORY_ID`) REFERENCES `workout_categories` (`CATEGORY_ID`) ON DELETE SET NULL,
  ADD CONSTRAINT `workouts_ibfk_2` FOREIGN KEY (`TRAINER_ID`) REFERENCES `trainers` (`TRAINER_ID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
