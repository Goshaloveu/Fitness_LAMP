<?php
// Загружаем auth.php в самом начале, чтобы session_start() был вызван до любого вывода
require_once '../../includes/auth.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 3 - Структура БД фитнес-портала</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        /* Глобальные стили для предотвращения выезда контента */
        * {
            box-sizing: border-box;
        }
        .content-area {
            max-width: 100%;
            overflow-x: hidden;
        }
        .sidebar {
            max-width: 100%;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .ad-block {
            max-width: 100%;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .ad-block h3,
        .ad-block p {
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .schema-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin: 20px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .schema-section h2 {
            color: #0277BD;
            margin-bottom: 20px;
            border-bottom: 3px solid #29B6F6;
            padding-bottom: 10px;
        }
        .table-card {
            background: linear-gradient(135deg, #E3F2FD 0%, #F5F5F5 100%);
            padding: 25px;
            border-radius: 12px;
            margin: 20px 0;
            border-left: 5px solid #0277BD;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        .table-card h3 {
            color: #0277BD;
            margin-bottom: 15px;
            font-size: 1.4em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table-card .description {
            color: #555;
            margin-bottom: 20px;
            font-size: 1.05em;
            line-height: 1.6;
        }
        .fields-list {
            list-style: none;
            padding: 0;
        }
        .fields-list li {
            padding: 10px 15px;
            margin: 8px 0;
            background: white;
            border-radius: 8px;
            border-left: 3px solid #29B6F6;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            transition: all 0.2s;
        }
        .fields-list li:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .field-name {
            font-weight: 600;
            color: #0277BD;
            min-width: 150px;
            font-family: 'Courier New', monospace;
        }
        .field-type {
            color: #666;
            font-size: 0.9em;
            font-style: italic;
        }
        .field-description {
            color: #333;
            flex: 1;
        }
        .key-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.75em;
            font-weight: 600;
            margin-left: 8px;
        }
        .badge-pk {
            background: #4CAF50;
            color: white;
        }
        .badge-fk {
            background: #FF9800;
            color: white;
        }
        .relationships {
            background: #FFF9C4;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #FFC107;
        }
        .relationships h4 {
            color: #F57F17;
            margin-bottom: 15px;
        }
        .relationships ul {
            list-style: none;
            padding-left: 20px;
        }
        .relationships li {
            padding: 8px 0;
            color: #555;
        }
        .relationships li:before {
            content: "→ ";
            color: #FF9800;
            font-weight: bold;
            margin-right: 8px;
        }
        .justification {
            background: #C8E6C9;
            padding: 25px;
            border-radius: 10px;
            margin: 25px 0;
            border-left: 4px solid #4CAF50;
        }
        .justification h3 {
            color: #2E7D32;
            margin-bottom: 15px;
        }
        .justification p {
            color: #1B5E20;
            line-height: 1.8;
            margin: 10px 0;
        }
        .diagram {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
            border: 2px dashed #0277BD;
        }
        .icon {
            font-size: 2em;
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Задание 3: Структура базы данных фитнес-портала</h1>
            
            <article class="news-card">
                <div class="news-content">
                    <h2>Обоснование структуры</h2>
                    <p>В рамках задания разработана структура базы данных для фитнес-портала, включающая 7 связанных таблиц для полноценного функционирования сайта с системой пользователей, тренировок, блогом и коммуникацией с тренерами.</p>
                </div>
            </article>

            <!-- Обоснование выбора структуры -->
            <div class="justification">
                <h3>💡 Обоснование выбора структуры базы данных</h3>
                <p><strong>Выбранная структура обеспечивает:</strong></p>
                <p>✅ <strong>Многоуровневую систему пользователей</strong> - разделение на обычных пользователей и администраторов, привязка клиентов к конкретным тренерам для персонализации.</p>
                <p>✅ <strong>Гибкую систему тренировок</strong> - категоризация тренировок, детальные характеристики (тип, сложность, интенсивность), связь с тренерами-авторами.</p>
                <p>✅ <strong>Интерактивный блог</strong> - система постов с комментариями, отслеживание просмотров, возможность категоризации контента.</p>
                <p>✅ <strong>Коммуникацию тренер-клиент</strong> - встроенная система обмена сообщениями для консультаций и поддержки.</p>
                <p>✅ <strong>Масштабируемость</strong> - структура позволяет легко добавлять новые функции (расписание, оплата, достижения и т.д.).</p>
            </div>

            <!-- Таблица 1: TRAINERS -->
            <div class="schema-section">
                <h2>📊 Структура таблиц</h2>
                
                <div class="table-card">
                    <h3><span class="icon">👨‍🏫</span> 1. TRAINERS (Тренеры)</h3>
                    <p class="description">Основная таблица с информацией о тренерах. Содержит персональные данные и профессиональные характеристики.</p>
                    
                    <ul class="fields-list">
                        <li>
                            <span class="field-name">TRAINER_ID <span class="key-badge badge-pk">PK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Уникальный идентификатор тренера</span>
                        </li>
                        <li>
                            <span class="field-name">SURNAME</span>
                            <span class="field-type">VARCHAR(50)</span>
                            <span class="field-description">Фамилия тренера</span>
                        </li>
                        <li>
                            <span class="field-name">NAME</span>
                            <span class="field-type">VARCHAR(50)</span>
                            <span class="field-description">Имя тренера</span>
                        </li>
                        <li>
                            <span class="field-name">PATRONYMIC</span>
                            <span class="field-type">VARCHAR(50)</span>
                            <span class="field-description">Отчество</span>
                        </li>
                        <li>
                            <span class="field-name">SPECIALIZATION</span>
                            <span class="field-type">VARCHAR(100)</span>
                            <span class="field-description">Специализация (силовые, кардио, йога и т.д.)</span>
                        </li>
                        <li>
                            <span class="field-name">EXPERIENCE</span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Опыт работы в годах</span>
                        </li>
                        <li>
                            <span class="field-name">PHONE</span>
                            <span class="field-type">VARCHAR(20)</span>
                            <span class="field-description">Контактный телефон</span>
                        </li>
                        <li>
                            <span class="field-name">EMAIL</span>
                            <span class="field-type">VARCHAR(100)</span>
                            <span class="field-description">Электронная почта</span>
                        </li>
                        <li>
                            <span class="field-name">DESCRIPTION</span>
                            <span class="field-type">TEXT</span>
                            <span class="field-description">Описание тренера, достижения</span>
                        </li>
                    </ul>
                </div>

                <!-- Таблица 2: USERS -->
                <div class="table-card">
                    <h3><span class="icon">👥</span> 2. USERS (Пользователи)</h3>
                    <p class="description">Таблица пользователей системы с разграничением прав доступа и привязкой к тренерам.</p>
                    
                    <ul class="fields-list">
                        <li>
                            <span class="field-name">USER_ID <span class="key-badge badge-pk">PK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Уникальный идентификатор пользователя</span>
                        </li>
                        <li>
                            <span class="field-name">SURNAME</span>
                            <span class="field-type">VARCHAR(50)</span>
                            <span class="field-description">Фамилия пользователя</span>
                        </li>
                        <li>
                            <span class="field-name">NAME</span>
                            <span class="field-type">VARCHAR(50)</span>
                            <span class="field-description">Имя пользователя</span>
                        </li>
                        <li>
                            <span class="field-name">EMAIL</span>
                            <span class="field-type">VARCHAR(100)</span>
                            <span class="field-description">Email (используется для входа, уникальный)</span>
                        </li>
                        <li>
                            <span class="field-name">PASSWORD_HASH</span>
                            <span class="field-type">VARCHAR(255)</span>
                            <span class="field-description">Хэш пароля для безопасности</span>
                        </li>
                        <li>
                            <span class="field-name">IS_ADMIN</span>
                            <span class="field-type">BOOLEAN</span>
                            <span class="field-description">Флаг администратора (TRUE - админ, FALSE - обычный пользователь)</span>
                        </li>
                        <li>
                            <span class="field-name">TRAINER_ID <span class="key-badge badge-fk">FK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">ID тренера, к которому привязан пользователь</span>
                        </li>
                    </ul>
                    
                    <div class="relationships">
                        <h4>🔗 Связи:</h4>
                        <ul>
                            <li>TRAINER_ID → TRAINERS.TRAINER_ID (Каждый пользователь может быть привязан к тренеру)</li>
                        </ul>
                    </div>
                </div>

                <!-- Таблица 3: WORKOUT_CATEGORIES -->
                <div class="table-card">
                    <h3><span class="icon">📁</span> 3. WORKOUT_CATEGORIES (Категории тренировок)</h3>
                    <p class="description">Справочник категорий для классификации тренировок.</p>
                    
                    <ul class="fields-list">
                        <li>
                            <span class="field-name">CATEGORY_ID <span class="key-badge badge-pk">PK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Идентификатор категории</span>
                        </li>
                        <li>
                            <span class="field-name">CATEGORY_NAME</span>
                            <span class="field-type">VARCHAR(100)</span>
                            <span class="field-description">Название категории (Силовые, Кардио, HIIT и т.д.)</span>
                        </li>
                        <li>
                            <span class="field-name">DESCRIPTION</span>
                            <span class="field-type">TEXT</span>
                            <span class="field-description">Описание категории</span>
                        </li>
                        <li>
                            <span class="field-name">COLOR_CODE</span>
                            <span class="field-type">VARCHAR(7)</span>
                            <span class="field-description">Цветовой код для UI (#RRGGBB)</span>
                        </li>
                    </ul>
                </div>

                <!-- Таблица 4: WORKOUTS -->
                <div class="table-card">
                    <h3><span class="icon">💪</span> 4. WORKOUTS (Тренировки)</h3>
                    <p class="description">Центральная таблица с описанием всех тренировок портала.</p>
                    
                    <ul class="fields-list">
                        <li>
                            <span class="field-name">WORKOUT_ID <span class="key-badge badge-pk">PK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Идентификатор тренировки</span>
                        </li>
                        <li>
                            <span class="field-name">WORKOUT_NAME</span>
                            <span class="field-type">VARCHAR(150)</span>
                            <span class="field-description">Название тренировки</span>
                        </li>
                        <li>
                            <span class="field-name">DURATION</span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Длительность в минутах</span>
                        </li>
                        <li>
                            <span class="field-name">WORKOUT_TYPE</span>
                            <span class="field-type">VARCHAR(100)</span>
                            <span class="field-description">Тип тренировки</span>
                        </li>
                        <li>
                            <span class="field-name">DIFFICULTY_LEVEL</span>
                            <span class="field-type">VARCHAR(50)</span>
                            <span class="field-description">Уровень сложности (Начальный, Средний, Продвинутый)</span>
                        </li>
                        <li>
                            <span class="field-name">TARGET_MUSCLES</span>
                            <span class="field-type">TEXT</span>
                            <span class="field-description">Целевые группы мышц</span>
                        </li>
                        <li>
                            <span class="field-name">INTENSITY</span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Интенсивность от 1 до 10</span>
                        </li>
                        <li>
                            <span class="field-name">DESCRIPTION</span>
                            <span class="field-type">TEXT</span>
                            <span class="field-description">Подробное описание программы</span>
                        </li>
                        <li>
                            <span class="field-name">CATEGORY_ID <span class="key-badge badge-fk">FK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Категория тренировки</span>
                        </li>
                        <li>
                            <span class="field-name">TRAINER_ID <span class="key-badge badge-fk">FK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Тренер-автор тренировки</span>
                        </li>
                    </ul>
                    
                    <div class="relationships">
                        <h4>🔗 Связи:</h4>
                        <ul>
                            <li>CATEGORY_ID → WORKOUT_CATEGORIES.CATEGORY_ID (Категоризация)</li>
                            <li>TRAINER_ID → TRAINERS.TRAINER_ID (Авторство тренировки)</li>
                        </ul>
                    </div>
                </div>

                <!-- Таблица 5: BLOG_POSTS -->
                <div class="table-card">
                    <h3><span class="icon">📝</span> 5. BLOG_POSTS (Посты в блоге)</h3>
                    <p class="description">Статьи и публикации для блога фитнес-портала.</p>
                    
                    <ul class="fields-list">
                        <li>
                            <span class="field-name">POST_ID <span class="key-badge badge-pk">PK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Идентификатор поста</span>
                        </li>
                        <li>
                            <span class="field-name">TITLE</span>
                            <span class="field-type">VARCHAR(200)</span>
                            <span class="field-description">Заголовок статьи</span>
                        </li>
                        <li>
                            <span class="field-name">CONTENT</span>
                            <span class="field-type">TEXT</span>
                            <span class="field-description">Полный текст статьи</span>
                        </li>
                        <li>
                            <span class="field-name">AUTHOR_ID <span class="key-badge badge-fk">FK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Автор статьи (пользователь/админ)</span>
                        </li>
                        <li>
                            <span class="field-name">CATEGORY</span>
                            <span class="field-type">VARCHAR(50)</span>
                            <span class="field-description">Категория статьи</span>
                        </li>
                        <li>
                            <span class="field-name">PREVIEW_TEXT</span>
                            <span class="field-type">TEXT</span>
                            <span class="field-description">Краткое описание для превью</span>
                        </li>
                        <li>
                            <span class="field-name">VIEWS_COUNT</span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Счетчик просмотров</span>
                        </li>
                    </ul>
                    
                    <div class="relationships">
                        <h4>🔗 Связи:</h4>
                        <ul>
                            <li>AUTHOR_ID → USERS.USER_ID (Автор поста)</li>
                        </ul>
                    </div>
                </div>

                <!-- Таблица 6: BLOG_COMMENTS -->
                <div class="table-card">
                    <h3><span class="icon">💬</span> 6. BLOG_COMMENTS (Комментарии к постам)</h3>
                    <p class="description">Система комментариев для интерактивности блога.</p>
                    
                    <ul class="fields-list">
                        <li>
                            <span class="field-name">COMMENT_ID <span class="key-badge badge-pk">PK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Идентификатор комментария</span>
                        </li>
                        <li>
                            <span class="field-name">POST_ID <span class="key-badge badge-fk">FK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">ID поста, к которому оставлен комментарий</span>
                        </li>
                        <li>
                            <span class="field-name">USER_ID <span class="key-badge badge-fk">FK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Автор комментария</span>
                        </li>
                        <li>
                            <span class="field-name">COMMENT_TEXT</span>
                            <span class="field-type">TEXT</span>
                            <span class="field-description">Текст комментария</span>
                        </li>
                        <li>
                            <span class="field-name">CREATED_AT</span>
                            <span class="field-type">TIMESTAMP</span>
                            <span class="field-description">Дата и время создания</span>
                        </li>
                    </ul>
                    
                    <div class="relationships">
                        <h4>🔗 Связи:</h4>
                        <ul>
                            <li>POST_ID → BLOG_POSTS.POST_ID (Комментарий к посту, CASCADE DELETE)</li>
                            <li>USER_ID → USERS.USER_ID (Автор комментария)</li>
                        </ul>
                    </div>
                </div>

                <!-- Таблица 7: MESSAGES -->
                <div class="table-card">
                    <h3><span class="icon">✉️</span> 7. MESSAGES (Сообщения с тренером)</h3>
                    <p class="description">Система личных сообщений между пользователями и тренерами.</p>
                    
                    <ul class="fields-list">
                        <li>
                            <span class="field-name">MESSAGE_ID <span class="key-badge badge-pk">PK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">Идентификатор сообщения</span>
                        </li>
                        <li>
                            <span class="field-name">USER_ID <span class="key-badge badge-fk">FK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">ID пользователя</span>
                        </li>
                        <li>
                            <span class="field-name">TRAINER_ID <span class="key-badge badge-fk">FK</span></span>
                            <span class="field-type">INT</span>
                            <span class="field-description">ID тренера</span>
                        </li>
                        <li>
                            <span class="field-name">MESSAGE_TEXT</span>
                            <span class="field-type">TEXT</span>
                            <span class="field-description">Текст сообщения</span>
                        </li>
                        <li>
                            <span class="field-name">IS_FROM_TRAINER</span>
                            <span class="field-type">BOOLEAN</span>
                            <span class="field-description">TRUE - сообщение от тренера, FALSE - от пользователя</span>
                        </li>
                        <li>
                            <span class="field-name">IS_READ</span>
                            <span class="field-type">BOOLEAN</span>
                            <span class="field-description">Прочитано ли сообщение</span>
                        </li>
                        <li>
                            <span class="field-name">SENT_AT</span>
                            <span class="field-type">TIMESTAMP</span>
                            <span class="field-description">Дата и время отправки</span>
                        </li>
                    </ul>
                    
                    <div class="relationships">
                        <h4>🔗 Связи:</h4>
                        <ul>
                            <li>USER_ID → USERS.USER_ID (Участник переписки)</li>
                            <li>TRAINER_ID → TRAINERS.TRAINER_ID (Тренер в переписке)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Общая схема связей -->
            <div class="schema-section">
                <h2>🔗 Общая схема связей между таблицами</h2>
                <div class="diagram">
                    <h3 style="color: #0277BD; margin-bottom: 20px;">Диаграмма взаимосвязей</h3>
                    <pre style="text-align: left; color: #555; line-height: 2; font-size: 0.95em;">
┌──────────────┐
│   TRAINERS   │◄─────┐
└──────────────┘      │
       ▲              │
       │              │
       │              │
┌──────────────┐      │
│    USERS     │      │
└──────────────┘      │
       ▲              │
       │              │
       ├──────────────┼──────────────┐
       │              │              │
┌──────────────┐ ┌──────────────┐  │
│ BLOG_POSTS   │ │   MESSAGES   │  │
└──────────────┘ └──────────────┘  │
       ▲                            │
       │                            │
┌──────────────┐              ┌──────────────┐
│BLOG_COMMENTS │              │   WORKOUTS   │
└──────────────┘              └──────────────┘
                                     ▲
                                     │
                              ┌──────────────┐
                              │WORKOUT_CATEG │
                              └──────────────┘
                    </pre>
                </div>
            </div>

        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Навигация по заданиям</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 10px 0;"><a href="task1.php" style="color: #29B6F6; font-weight: bold;">→ Задание 1</a></li>
                    <li style="margin: 10px 0;"><a href="task2.php" style="color: #29B6F6; font-weight: bold;">→ Задание 2</a></li>
                    <li style="margin: 10px 0;"><a href="task3.php" style="color: #0277BD; font-weight: bold;">→ Задание 3</a></li>
                    <li style="margin: 10px 0;"><a href="task4.php" style="color: #29B6F6; font-weight: bold;">→ Задание 4</a></li>
                </ul>
            </div>
            
            <div class="ad-block">
                <h3>Ключевые особенности</h3>
                <ul style="font-size: 0.9em; line-height: 1.8;">
                    <li>7 связанных таблиц</li>
                    <li>Система ролей</li>
                    <li>Персонализация</li>
                    <li>Безопасность</li>
                    <li>Масштабируемость</li>
                </ul>
            </div>
        </aside>
    </main>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>

