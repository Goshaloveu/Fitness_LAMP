-- =============================================
-- Лабораторная работа 10: Обновление базы данных
-- Добавление функционала аватарок и чата
-- =============================================

USE new_base;

-- =============================================
-- Добавление поля для аватарок пользователей
-- =============================================
ALTER TABLE USERS 
ADD COLUMN AVATAR_FILENAME VARCHAR(255) NULL AFTER PHONE
COMMENT 'Имя файла аватарки пользователя';

-- =============================================
-- Таблица для общего чата (Задание 3)
-- =============================================
CREATE TABLE IF NOT EXISTS CHAT_MESSAGES (
    MESSAGE_ID INT PRIMARY KEY AUTO_INCREMENT,
    USER_ID INT NOT NULL,
    MESSAGE_TEXT TEXT NOT NULL,
    SENT_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (USER_ID) REFERENCES USERS(USER_ID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Создаем индекс для быстрого поиска по сообщениям
CREATE INDEX idx_sent_at ON CHAT_MESSAGES(SENT_AT DESC);
CREATE FULLTEXT INDEX idx_message_search ON CHAT_MESSAGES(MESSAGE_TEXT);

-- =============================================
-- Конец обновлений
-- =============================================

