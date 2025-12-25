<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат - Тренировка создана</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .result-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .success-header {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
            color: white;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .success-header h2 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        .success-icon {
            font-size: 4em;
            margin-bottom: 15px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .data-table tr {
            border-bottom: 1px solid #e0e0e0;
        }
        .data-table tr:last-child {
            border-bottom: none;
        }
        .data-table td {
            padding: 15px 10px;
            vertical-align: top;
        }
        .data-table td:first-child {
            width: 35%;
            font-weight: 600;
            color: #0277BD;
            font-size: 1em;
        }
        .data-table td:last-child {
            width: 65%;
            color: #333;
            font-size: 1em;
        }
        .section-title {
            background: #E3F2FD;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 30px 0 20px 0;
            border-left: 4px solid #0277BD;
        }
        .section-title h3 {
            color: #0277BD;
            margin: 0;
            font-size: 1.3em;
        }
        .color-badge {
            display: inline-block;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            vertical-align: middle;
            margin-right: 10px;
            border: 2px solid #ddd;
        }
        .intensity-bar {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .intensity-bar-fill {
            flex: 1;
            height: 25px;
            background: #e0e0e0;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
        }
        .intensity-bar-progress {
            height: 100%;
            background: linear-gradient(90deg, #4CAF50 0%, #FFC107 50%, #F44336 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.9em;
        }
        .tag {
            display: inline-block;
            background: #29B6F6;
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            margin: 5px 5px 5px 0;
            font-size: 0.9em;
            font-weight: 500;
        }
        .description-box {
            background: #F5F5F5;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #29B6F6;
            line-height: 1.8;
            font-size: 1em;
            color: #333;
            white-space: pre-wrap;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 15px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            font-size: 1em;
            transition: all 0.3s;
            display: inline-block;
            text-align: center;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0277BD 0%, #01579B 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(2, 119, 189, 0.4);
        }
        .btn-secondary {
            background: white;
            color: #0277BD;
            border: 2px solid #0277BD;
        }
        .btn-secondary:hover {
            background: #E3F2FD;
            transform: translateY(-2px);
        }
        .info-badge {
            display: inline-block;
            padding: 8px 16px;
            background: #E3F2FD;
            color: #0277BD;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1em;
        }
        .no-data {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Результат обработки формы</h1>

            <?php
            // Проверяем, что форма была отправлена методом POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo '<article class="news-card" style="background: #FFEBEE;">';
                echo '<div class="news-content">';
                echo '<h2 style="color: #C62828;">❌ Ошибка доступа</h2>';
                echo '<p>Данная страница доступна только после отправки формы.</p>';
                echo '<a href="task2.php" class="btn btn-primary" style="margin-top: 15px;">Вернуться к форме</a>';
                echo '</div>';
                echo '</article>';
            } else {
                // Получаем все данные из формы
                $workout_name = htmlspecialchars($_POST['workout_name'] ?? '');
                $duration = htmlspecialchars($_POST['duration'] ?? '');
                $date = htmlspecialchars($_POST['date'] ?? '');
                $phone = htmlspecialchars($_POST['phone'] ?? '');
                $workout_type = htmlspecialchars($_POST['workout_type'] ?? '');
                $level = htmlspecialchars($_POST['level'] ?? '');
                $muscles = $_POST['muscles'] ?? [];
                $intensity = htmlspecialchars($_POST['intensity'] ?? '');
                $color = htmlspecialchars($_POST['color'] ?? '#29B6F6');
                $description = htmlspecialchars($_POST['description'] ?? '');
                
                // Форматируем дату
                $date_formatted = '';
                if ($date) {
                    $date_obj = DateTime::createFromFormat('Y-m-d', $date);
                    if ($date_obj) {
                        $date_formatted = $date_obj->format('d.m.Y');
                        // Получаем день недели на русском
                        $days = ['Воскресенье', 'Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота'];
                        $day_of_week = $days[$date_obj->format('w')];
                        $date_formatted .= ' (' . $day_of_week . ')';
                    }
                }
                
                // Обработка множественного выбора мышц
                $muscles_text = '';
                if (!empty($muscles)) {
                    foreach ($muscles as $muscle) {
                        $muscles_text .= '<span class="tag">' . htmlspecialchars($muscle) . '</span>';
                    }
                } else {
                    $muscles_text = '<span class="no-data">Не выбрано</span>';
                }
            ?>

            <div class="result-container">
                <!-- Заголовок успеха -->
                <div class="success-header">
                    <div class="success-icon">✅</div>
                    <h2>Тренировка успешно создана!</h2>
                    <p style="font-size: 1.1em; margin-top: 10px;">Все данные были успешно получены и обработаны</p>
                </div>

                <!-- Основная информация -->
                <div class="section-title">
                    <h3>Основная информация</h3>
                </div>
                <table class="data-table">
                    <tr>
                        <td>Название тренировки:</td>
                        <td><strong style="font-size: 1.2em;"><?= $workout_name ?></strong></td>
                    </tr>
                    <tr>
                        <td>Длительность:</td>
                        <td><span class="info-badge"><?= $duration ?> минут</span></td>
                    </tr>
                    <tr>
                        <td>Дата проведения:</td>
                        <td><span class="info-badge"><?= $date_formatted ?></span></td>
                    </tr>
                </table>

                <!-- Контактная информация -->
                <div class="section-title">
                    <h3>Контактная информация</h3>
                </div>
                <table class="data-table">
                    <tr>
                        <td>Телефон тренера:</td>
                        <td><a href="tel:<?= $phone ?>" style="color: #0277BD; font-weight: 600; text-decoration: none;"><?= $phone ?></a></td>
                    </tr>
                </table>

                <!-- Характеристики тренировки -->
                <div class="section-title">
                    <h3>Характеристики тренировки</h3>
                </div>
                <table class="data-table">
                    <tr>
                        <td>Тип тренировки:</td>
                        <td><strong style="color: #0277BD; font-size: 1.1em;"><?= $workout_type ?></strong></td>
                    </tr>
                    <tr>
                        <td>Уровень сложности:</td>
                        <td><strong><?= $level ?></strong></td>
                    </tr>
                    <tr>
                        <td>Целевые группы мышц:</td>
                        <td><?= $muscles_text ?></td>
                    </tr>
                    <tr>
                        <td>Интенсивность:</td>
                        <td>
                            <div class="intensity-bar">
                                <div class="intensity-bar-fill">
                                    <div class="intensity-bar-progress" style="width: <?= $intensity * 10 ?>%">
                                        <?= $intensity ?> / 10
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- Дополнительные настройки -->
                <div class="section-title">
                    <h3>Дополнительные настройки</h3>
                </div>
                <table class="data-table">
                    <tr>
                        <td>Цвет метки:</td>
                        <td>
                            <span class="color-badge" style="background-color: <?= $color ?>;"></span>
                            <code style="font-size: 1.1em;"><?= $color ?></code>
                        </td>
                    </tr>
                    <tr>
                        <td>Описание тренировки:</td>
                        <td>
                            <div class="description-box"><?= $description ?></div>
                        </td>
                    </tr>
                </table>

                <!-- Кнопки действий -->
                <div class="action-buttons">
                    <a href="task2.php" class="btn btn-primary">Создать новую тренировку</a>
                    <a href="../../index.php" class="btn btn-secondary">На главную</a>
                    <a href="task1.php" class="btn btn-secondary">К теории</a>
                </div>
            </div>

            <?php
            // Техническая информация для отладки (можно убрать в продакшене)
            ?>
            <article class="news-card" style="margin-top: 30px; background: #F5F5F5;">
                <div class="news-content">
                    <h3 style="color: #666;">Техническая информация</h3>
                    <p style="font-size: 0.9em; color: #666;">
                        <strong>Метод передачи:</strong> POST<br>
                        <strong>Время обработки:</strong> <?= date('d.m.Y H:i:s') ?><br>
                        <strong>Всего полей получено:</strong> <?= count($_POST) ?><br>
                        <strong>Браузер:</strong> <?= htmlspecialchars($_SERVER['HTTP_USER_AGENT'] ?? 'Неизвестно') ?>
                    </p>
                </div>
            </article>

            <?php
            }
            ?>

        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Что дальше?</h3>
                <p style="line-height: 1.8;">Тренировка создана! Теперь вы можете:</p>
                <ul style="line-height: 2;">
                    <li>Создать еще одну</li>
                    <li>Вернуться на главную</li>
                    <li>Изучить теорию</li>
                </ul>
            </div>
            
            <div class="ad-block">
                <h3>Использованные элементы</h3>
                <p style="font-size: 0.85em; line-height: 1.8;">
                    В форме использованы все обязательные элементы согласно заданию:
                </p>
                <ul style="font-size: 0.85em; line-height: 1.6;">
                    <li>text (название)</li>
                    <li>number (длительность)</li>
                    <li>date (календарь)</li>
                    <li>tel (телефон с маской)</li>
                    <li>radio (тип тренировки)</li>
                    <li>select (уровень)</li>
                    <li>checkbox (мышцы)</li>
                    <li>range (интенсивность)</li>
                    <li>color (цвет метки)</li>
                    <li>textarea (описание)</li>
                </ul>
            </div>
        </aside>
    </main>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>

