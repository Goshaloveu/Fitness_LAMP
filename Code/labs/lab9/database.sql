-- =============================================
-- Лабораторная работа 9: Работа с базой данных
-- =============================================

-- Создание базы данных
CREATE DATABASE IF NOT EXISTS new_base CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE new_base;

-- =============================================
-- ЗАДАНИЕ 1: Учебные таблицы "Студенты"
-- =============================================

-- 1. Таблица UNIVERSITY (Университеты)
CREATE TABLE IF NOT EXISTS UNIVERSITY (
    UNIV_ID INT PRIMARY KEY AUTO_INCREMENT,
    UNIV_NAME VARCHAR(100) NOT NULL,
    RATING INT,
    CITY VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Таблица STUDENT (Студенты)
CREATE TABLE IF NOT EXISTS STUDENT (
    STUD_ID INT PRIMARY KEY AUTO_INCREMENT,
    SURNAME VARCHAR(50) NOT NULL,
    NAME VARCHAR(50) NOT NULL,
    STIPEND INT DEFAULT 0,
    KURS INT,
    CITY VARCHAR(50),
    BIRTHDAY DATE,
    UNIV_ID INT,
    FOREIGN KEY (UNIV_ID) REFERENCES UNIVERSITY(UNIV_ID) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Таблица LECTURER (Преподаватели)
CREATE TABLE IF NOT EXISTS LECTURER (
    LEC_ID INT PRIMARY KEY AUTO_INCREMENT,
    SURNAME VARCHAR(50) NOT NULL,
    NAME VARCHAR(50) NOT NULL,
    CITY VARCHAR(50),
    BIRTHDAY DATE,
    UNIV_ID INT,
    FOREIGN KEY (UNIV_ID) REFERENCES UNIVERSITY(UNIV_ID) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Таблица SUBJECT (Предметы)
CREATE TABLE IF NOT EXISTS SUBJECT (
    SUBJ_ID INT PRIMARY KEY AUTO_INCREMENT,
    SUBJ_NAME VARCHAR(100) NOT NULL,
    HOUR INT,
    SEMESTER INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Таблица EXAM_MARKS (Экзаменационные оценки)
CREATE TABLE IF NOT EXISTS EXAM_MARKS (
    EXAM_ID INT PRIMARY KEY AUTO_INCREMENT,
    STUD_ID INT,
    SUBJ_ID INT,
    MARK INT,
    EXAM_DATE DATE,
    FOREIGN KEY (STUD_ID) REFERENCES STUDENT(STUD_ID) ON DELETE CASCADE,
    FOREIGN KEY (SUBJ_ID) REFERENCES SUBJECT(SUBJ_ID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Таблица SUBJ_LECT (Учебные дисциплины преподавателей)
CREATE TABLE IF NOT EXISTS SUBJ_LECT (
    LEC_ID INT,
    SUBJ_ID INT,
    PRIMARY KEY (LEC_ID, SUBJ_ID),
    FOREIGN KEY (LEC_ID) REFERENCES LECTURER(LEC_ID) ON DELETE CASCADE,
    FOREIGN KEY (SUBJ_ID) REFERENCES SUBJECT(SUBJ_ID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ЗАДАНИЕ 3: Таблицы для фитнес-портала
-- =============================================

-- 1. Таблица TRAINERS (Тренеры)
CREATE TABLE IF NOT EXISTS TRAINERS (
    TRAINER_ID INT PRIMARY KEY AUTO_INCREMENT,
    SURNAME VARCHAR(50) NOT NULL,
    NAME VARCHAR(50) NOT NULL,
    PATRONYMIC VARCHAR(50),
    SPECIALIZATION VARCHAR(100),
    EXPERIENCE INT COMMENT 'Опыт работы в годах',
    PHOTO_URL VARCHAR(255),
    PHONE VARCHAR(20),
    EMAIL VARCHAR(100),
    DESCRIPTION TEXT,
    CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Таблица USERS (Пользователи)
CREATE TABLE IF NOT EXISTS USERS (
    USER_ID INT PRIMARY KEY AUTO_INCREMENT,
    SURNAME VARCHAR(50) NOT NULL,
    NAME VARCHAR(50) NOT NULL,
    PATRONYMIC VARCHAR(50),
    EMAIL VARCHAR(100) UNIQUE NOT NULL,
    PASSWORD_HASH VARCHAR(255) NOT NULL,
    PHONE VARCHAR(20),
    IS_ADMIN BOOLEAN DEFAULT FALSE,
    TRAINER_ID INT,
    REGISTRATION_DATE TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    LAST_LOGIN TIMESTAMP NULL,
    FOREIGN KEY (TRAINER_ID) REFERENCES TRAINERS(TRAINER_ID) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Таблица WORKOUT_CATEGORIES (Категории тренировок)
CREATE TABLE IF NOT EXISTS WORKOUT_CATEGORIES (
    CATEGORY_ID INT PRIMARY KEY AUTO_INCREMENT,
    CATEGORY_NAME VARCHAR(100) NOT NULL,
    DESCRIPTION TEXT,
    COLOR_CODE VARCHAR(7) DEFAULT '#29B6F6'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Таблица WORKOUTS (Тренировки)
CREATE TABLE IF NOT EXISTS WORKOUTS (
    WORKOUT_ID INT PRIMARY KEY AUTO_INCREMENT,
    WORKOUT_NAME VARCHAR(150) NOT NULL,
    DURATION INT COMMENT 'Длительность в минутах',
    WORKOUT_TYPE VARCHAR(100),
    DIFFICULTY_LEVEL VARCHAR(50),
    TARGET_MUSCLES TEXT COMMENT 'Целевые группы мышц',
    INTENSITY INT COMMENT 'От 1 до 10',
    DESCRIPTION TEXT,
    CATEGORY_ID INT,
    TRAINER_ID INT,
    COLOR_TAG VARCHAR(7),
    CREATED_DATE TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (CATEGORY_ID) REFERENCES WORKOUT_CATEGORIES(CATEGORY_ID) ON DELETE SET NULL,
    FOREIGN KEY (TRAINER_ID) REFERENCES TRAINERS(TRAINER_ID) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Таблица BLOG_POSTS (Посты в блоге)
CREATE TABLE IF NOT EXISTS BLOG_POSTS (
    POST_ID INT PRIMARY KEY AUTO_INCREMENT,
    TITLE VARCHAR(200) NOT NULL,
    CONTENT TEXT NOT NULL,
    AUTHOR_ID INT,
    CATEGORY VARCHAR(50),
    PREVIEW_TEXT TEXT,
    IMAGE_URL VARCHAR(255),
    VIEWS_COUNT INT DEFAULT 0,
    CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UPDATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (AUTHOR_ID) REFERENCES USERS(USER_ID) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Таблица BLOG_COMMENTS (Комментарии к постам)
CREATE TABLE IF NOT EXISTS BLOG_COMMENTS (
    COMMENT_ID INT PRIMARY KEY AUTO_INCREMENT,
    POST_ID INT NOT NULL,
    USER_ID INT,
    COMMENT_TEXT TEXT NOT NULL,
    CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (POST_ID) REFERENCES BLOG_POSTS(POST_ID) ON DELETE CASCADE,
    FOREIGN KEY (USER_ID) REFERENCES USERS(USER_ID) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Таблица MESSAGES (Сообщения с тренером)
CREATE TABLE IF NOT EXISTS MESSAGES (
    MESSAGE_ID INT PRIMARY KEY AUTO_INCREMENT,
    USER_ID INT NOT NULL,
    TRAINER_ID INT NOT NULL,
    MESSAGE_TEXT TEXT NOT NULL,
    IS_FROM_TRAINER BOOLEAN DEFAULT FALSE,
    IS_READ BOOLEAN DEFAULT FALSE,
    SENT_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (USER_ID) REFERENCES USERS(USER_ID) ON DELETE CASCADE,
    FOREIGN KEY (TRAINER_ID) REFERENCES TRAINERS(TRAINER_ID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ЗАПОЛНЕНИЕ ТЕСТОВЫМИ ДАННЫМИ
-- =============================================

-- Университеты
INSERT INTO UNIVERSITY (UNIV_NAME, RATING, CITY) VALUES
('МГУ', 606, 'Москва'),
('ВГУ', 296, 'Воронеж'),
('НГУ', 345, 'Новосибирск'),
('РГУ', 416, 'Ростов'),
('БГУ', 326, 'Белгород'),
('ТГУ', 368, 'Томск'),
('ВГМА', 327, 'Воронеж');

-- Студенты
INSERT INTO STUDENT (SURNAME, NAME, STIPEND, KURS, CITY, BIRTHDAY, UNIV_ID) VALUES
('Иванов', 'Иван', 150, 1, 'Орел', '1982-03-12', 1),
('Петров', 'Петр', 200, 3, 'Курск', '1980-01-12', 1),
('Сидоров', 'Вадим', 150, 4, 'Москва', '1979-07-06', 2),
('Кузнецов', 'Борис', 0, 2, 'Брянск', '1981-08-12', 1),
('Зайцева', 'Ольга', 250, 2, 'Липецк', '1981-01-05', 1),
('Павлов', 'Андрей', 0, 3, 'Воронеж', '1979-05-11', 1),
('Котов', 'Павел', 150, 5, 'Белгород', NULL, 3),
('Смирнов', 'Алексей', 300, 1, 'Москва', '1982-09-15', 2),
('Соколова', 'Мария', 200, 2, 'Воронеж', '1981-03-20', 2),
('Морозов', 'Дмитрий', 250, 4, 'Курск', '1980-11-08', 3);

-- Преподаватели
INSERT INTO LECTURER (SURNAME, NAME, CITY, BIRTHDAY, UNIV_ID) VALUES
('Петров', 'Петр', 'Курск', '1980-01-12', 2),
('Иванов', 'Иван', 'Москва', '1979-07-06', 1),
('Медведев', 'Дмитрий', 'Брянск', '1981-08-12', 1),
('Пегов', 'Федор', 'Липецк', '1981-01-05', 1),
('Шолохов', 'Виталий', 'Воронеж', '1979-05-11', 3);

-- Предметы
INSERT INTO SUBJECT (SUBJ_NAME, HOUR, SEMESTER) VALUES
('Информатика', 56, 1),
('Физика', 34, 1),
('Математика', 56, 2),
('История', 34, 4),
('Английский', 56, 3),
('Физкультура', 34, 5);

-- Экзаменационные оценки
INSERT INTO EXAM_MARKS (STUD_ID, SUBJ_ID, MARK, EXAM_DATE) VALUES
(5, 1, 5, '2000-01-12'),
(7, 1, 4, '2000-01-23'),
(5, 2, 3, '1999-06-17'),
(3, 2, 4, '2000-01-18'),
(1, 3, 5, '2000-06-15'),
(2, 4, 4, '2000-12-20');

-- Связь предметов и преподавателей
INSERT INTO SUBJ_LECT (LEC_ID, SUBJ_ID) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);

-- Тренеры
INSERT INTO TRAINERS (SURNAME, NAME, PATRONYMIC, SPECIALIZATION, EXPERIENCE, PHONE, EMAIL, DESCRIPTION) VALUES
('Кудряшов', 'Георгий', 'Александрович', 'Силовые тренировки', 5, '+7 (999) 123-45-67', 'coach@fitness.ru', 'Профессиональный тренер с опытом работы 5 лет'),
('Смирнова', 'Анна', 'Петровна', 'Йога и растяжка', 8, '+7 (999) 234-56-78', 'anna@fitness.ru', 'Сертифицированный инструктор по йоге'),
('Васильев', 'Дмитрий', 'Иванович', 'Кардио тренировки', 3, '+7 (999) 345-67-89', 'dmitry@fitness.ru', 'Специалист по функциональному тренингу');

-- Пользователи (пароль: 123456)
INSERT INTO USERS (SURNAME, NAME, PATRONYMIC, EMAIL, PASSWORD_HASH, PHONE, IS_ADMIN, TRAINER_ID) VALUES
('Админов', 'Админ', 'Админович', 'admin@fitness.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+7 (999) 111-11-11', TRUE, NULL),
('Петров', 'Иван', 'Сергеевич', 'ivan@mail.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+7 (999) 222-22-22', FALSE, 1),
('Сидорова', 'Елена', 'Викторовна', 'elena@mail.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+7 (999) 333-33-33', FALSE, 2);

-- Категории тренировок
INSERT INTO WORKOUT_CATEGORIES (CATEGORY_NAME, DESCRIPTION, COLOR_CODE) VALUES
('Силовые', 'Тренировки для развития силы и мышечной массы', '#FF5722'),
('Кардио', 'Аэробные тренировки для выносливости', '#2196F3'),
('Растяжка', 'Упражнения на гибкость и расслабление', '#4CAF50'),
('HIIT', 'Высокоинтенсивные интервальные тренировки', '#F44336');

-- Тренировки
INSERT INTO WORKOUTS (WORKOUT_NAME, DURATION, WORKOUT_TYPE, DIFFICULTY_LEVEL, TARGET_MUSCLES, INTENSITY, DESCRIPTION, CATEGORY_ID, TRAINER_ID, COLOR_TAG) VALUES
('Интенсивное жиросжигание', 20, 'HIIT тренировка', 'Продвинутый', 'Все тело', 9, 'Высокоинтенсивная тренировка для максимального сжигания калорий', 4, 1, '#F44336'),
('Утренняя зарядка', 10, 'Разминка', 'Начальный', 'Все тело', 3, 'Легкая утренняя тренировка для бодрости', 2, 2, '#4CAF50'),
('HIIT для начинающих', 15, 'HIIT тренировка', 'Средний', 'Все тело', 6, 'Интервальная тренировка для новичков', 4, 1, '#FF9800'),
('Грудные мышцы и трицепс', 45, 'Силовая тренировка', 'Продвинутый', 'Грудь, Руки', 8, 'Комплексная тренировка верхней части тела с гантелями', 1, 1, '#E91E63'),
('День ног', 40, 'Силовая тренировка', 'Средний', 'Ноги', 7, 'Тренировка ног с собственным весом', 1, 1, '#9C27B0'),
('Йога для спины', 30, 'Растяжка и гибкость', 'Начальный', 'Спина', 4, 'Расслабляющая йога для укрепления спины', 3, 2, '#009688'),
('Растяжка всего тела', 20, 'Растяжка и гибкость', 'Начальный', 'Все тело', 3, 'Комплексная растяжка после тренировки', 3, 2, '#03A9F4'),
('Кардио для похудения', 30, 'Кардио тренировка', 'Средний', 'Все тело', 6, 'Эффективная кардио сессия для снижения веса', 2, 3, '#FF5722');

-- Посты в блоге
INSERT INTO BLOG_POSTS (TITLE, CONTENT, AUTHOR_ID, CATEGORY, PREVIEW_TEXT, VIEWS_COUNT) VALUES
('Топ-5 упражнений для домашнего кардио', 'Кардио-тренировки не обязательно требуют беговой дорожки. Узнайте, как поддерживать форму, используя только собственный вес и немного свободного места. Берпи, джампинг-джеки и бег на месте — ваши лучшие друзья.\n\n1. Берпи - комплексное упражнение...\n2. Джампинг-джеки...\n3. Высокие колени...', 1, 'Тренировки', 'Кардио-тренировки не обязательно требуют беговой дорожки...', 145),
('Питание до и после тренировки', 'Что съесть, чтобы была энергия, но не было тяжести? Разбираем идеальные сочетания белков и углеводов. Банан за 30 минут до старта и протеиновый коктейль после — классика, которая работает.\n\nПеред тренировкой важно...\nПосле тренировки необходимо...', 1, 'Питание', 'Что съесть, чтобы была энергия, но не было тяжести?', 89),
('Как восстановить режим сна', 'Качественный сон — залог успеха в фитнесе. Мышечный рост происходит именно во сне. Советы сомнолога по налаживанию режима дня для спортсменов.\n\nСон и восстановление...\nРежим дня спортсмена...', 1, 'Здоровье', 'Качественный сон — залог успеха в фитнесе.', 67);

-- Комментарии к постам
INSERT INTO BLOG_COMMENTS (POST_ID, USER_ID, COMMENT_TEXT) VALUES
(1, 2, 'Отличная статья! Берпи действительно работают!'),
(1, 3, 'Спасибо за советы, попробую добавить эти упражнения в свою программу'),
(2, 2, 'А сколько времени должно пройти после еды перед тренировкой?'),
(3, 3, 'Полезная информация о сне, не знала что это так важно для роста мышц');

-- Сообщения
INSERT INTO MESSAGES (USER_ID, TRAINER_ID, MESSAGE_TEXT, IS_FROM_TRAINER, IS_READ) VALUES
(2, 1, 'Здравствуйте! Хочу записаться на персональную тренировку', FALSE, TRUE),
(2, 1, 'Здравствуйте! Конечно, давайте согласуем удобное для вас время', TRUE, TRUE),
(3, 2, 'Анна, подскажите пожалуйста упражнения для растяжки поясницы', FALSE, FALSE);

-- =============================================
-- КОНЕЦ СКРИПТА
-- =============================================

