<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 1 - Учебная БД "Студенты"</title>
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
        .task-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin: 20px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .task-section h2 {
            color: #0277BD;
            margin-bottom: 20px;
            border-bottom: 3px solid #29B6F6;
            padding-bottom: 10px;
        }
        .query-form {
            background: #F5F5F5;
            padding: 25px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #29B6F6;
        }
        .form-group {
            margin: 15px 0;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #0277BD;
        }
        .form-group select,
        .form-group input {
            width: 100%;
            max-width: 400px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }
        .form-group select:focus,
        .form-group input:focus {
            outline: none;
            border-color: #29B6F6;
            box-shadow: 0 0 0 3px rgba(41, 182, 246, 0.1);
        }
        .submit-btn {
            background: linear-gradient(135deg, #0277BD 0%, #01579B 100%);
            color: white;
            padding: 12px 35px;
            font-size: 1em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            margin-top: 15px;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(2, 119, 189, 0.4);
        }
        .result-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        .result-table thead {
            background: linear-gradient(135deg, #0277BD 0%, #01579B 100%);
            color: white;
        }
        .result-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95em;
        }
        .result-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        .result-table tbody tr:hover {
            background: #E3F2FD;
            transition: background 0.2s;
        }
        .result-table tbody tr:last-child td {
            border-bottom: none;
        }
        .sql-code {
            background: #263238;
            color: #B2FF59;
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            overflow-x: auto;
            margin: 15px 0;
        }
        .info-box {
            background: #E3F2FD;
            border-left: 4px solid #0277BD;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .info-box h3 {
            color: #0277BD;
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        .empty-result {
            text-align: center;
            padding: 30px;
            color: #999;
            font-style: italic;
        }
        .db-schema {
            background: #F9F9F9;
            padding: 20px;
            border-radius: 10px;
            margin: 15px 0;
        }
        .db-schema h4 {
            color: #0277BD;
            margin-bottom: 10px;
        }
        .db-schema ul {
            list-style: none;
            padding-left: 20px;
        }
        .db-schema li {
            padding: 5px 0;
            color: #555;
        }
        .db-schema li:before {
            content: "▸ ";
            color: #29B6F6;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Задание 1: Учебная база данных "Студенты"</h1>
            
            <article class="news-card">
                <div class="news-content">
                    <h2>Описание базы данных</h2>
                    <p>В рамках лабораторной работы создана учебная база данных <strong>new_base</strong>, включающая 6 связанных таблиц для хранения информации о студентах, преподавателях, университетах и учебном процессе.</p>
                </div>
            </article>

            <!-- Структура БД -->
            <div class="task-section">
                <h2>📊 Структура базы данных</h2>
                
                <div class="db-schema">
                    <h4>1. UNIVERSITY (Университеты)</h4>
                    <ul>
                        <li>UNIV_ID - идентификатор университета</li>
                        <li>UNIV_NAME - название университета</li>
                        <li>RATING - рейтинг университета</li>
                        <li>CITY - город расположения</li>
                    </ul>
                </div>

                <div class="db-schema">
                    <h4>2. STUDENT (Студенты)</h4>
                    <ul>
                        <li>STUD_ID - идентификатор студента</li>
                        <li>SURNAME, NAME - фамилия и имя</li>
                        <li>STIPEND - размер стипендии</li>
                        <li>KURS - курс обучения</li>
                        <li>CITY - город проживания</li>
                        <li>BIRTHDAY - дата рождения</li>
                        <li>UNIV_ID - университет (внешний ключ)</li>
                    </ul>
                </div>

                <div class="db-schema">
                    <h4>3. LECTURER (Преподаватели)</h4>
                    <ul>
                        <li>LEC_ID - идентификатор преподавателя</li>
                        <li>SURNAME, NAME - фамилия и имя</li>
                        <li>CITY - город проживания</li>
                        <li>BIRTHDAY - дата рождения</li>
                        <li>UNIV_ID - университет (внешний ключ)</li>
                    </ul>
                </div>

                <div class="db-schema">
                    <h4>4. SUBJECT (Предметы обучения)</h4>
                    <ul>
                        <li>SUBJ_ID - идентификатор предмета</li>
                        <li>SUBJ_NAME - название предмета</li>
                        <li>HOUR - количество часов</li>
                        <li>SEMESTER - семестр изучения</li>
                    </ul>
                </div>

                <div class="db-schema">
                    <h4>5. EXAM_MARKS (Экзаменационные оценки)</h4>
                    <ul>
                        <li>EXAM_ID - идентификатор экзамена</li>
                        <li>STUD_ID - студент (внешний ключ)</li>
                        <li>SUBJ_ID - предмет (внешний ключ)</li>
                        <li>MARK - оценка</li>
                        <li>EXAM_DATE - дата экзамена</li>
                    </ul>
                </div>

                <div class="db-schema">
                    <h4>6. SUBJ_LECT (Связь предметов и преподавателей)</h4>
                    <ul>
                        <li>LEC_ID - преподаватель (внешний ключ)</li>
                        <li>SUBJ_ID - предмет (внешний ключ)</li>
                    </ul>
                </div>
            </div>

            <!-- Запрос 1: Поиск студентов по месяцу рождения -->
            <div class="task-section">
                <h2>🔍 Запрос 1: Найти студентов, родившихся в определённом месяце</h2>
                
                <div class="info-box">
                    <h3>Описание задачи</h3>
                    <p>Необходимо найти всех студентов, которые родились в выбранном месяце. Запрос использует функцию MONTH() для извлечения месяца из даты рождения.</p>
                </div>

                <div class="query-form">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="birth_month">Выберите месяц рождения:</label>
                            <select name="birth_month" id="birth_month" required>
                                <option value="">-- Выберите месяц --</option>
                                <option value="1" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '1' ? 'selected' : '' ?>>Январь</option>
                                <option value="2" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '2' ? 'selected' : '' ?>>Февраль</option>
                                <option value="3" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '3' ? 'selected' : '' ?>>Март</option>
                                <option value="4" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '4' ? 'selected' : '' ?>>Апрель</option>
                                <option value="5" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '5' ? 'selected' : '' ?>>Май</option>
                                <option value="6" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '6' ? 'selected' : '' ?>>Июнь</option>
                                <option value="7" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '7' ? 'selected' : '' ?>>Июль</option>
                                <option value="8" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '8' ? 'selected' : '' ?>>Август</option>
                                <option value="9" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '9' ? 'selected' : '' ?>>Сентябрь</option>
                                <option value="10" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '10' ? 'selected' : '' ?>>Октябрь</option>
                                <option value="11" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '11' ? 'selected' : '' ?>>Ноябрь</option>
                                <option value="12" <?= isset($_POST['birth_month']) && $_POST['birth_month'] == '12' ? 'selected' : '' ?>>Декабрь</option>
                            </select>
                        </div>
                        <button type="submit" name="query1_submit" class="submit-btn">Выполнить запрос</button>
                    </form>
                </div>

                <?php
                if (isset($_POST['query1_submit'])) {
                    require_once 'db_config.php';
                    $conn = getDBConnection();
                    
                    $month = (int)$_POST['birth_month'];
                    $month_names = [
                        1 => 'январе', 2 => 'феврале', 3 => 'марте', 4 => 'апреле',
                        5 => 'мае', 6 => 'июне', 7 => 'июле', 8 => 'августе',
                        9 => 'сентябре', 10 => 'октябре', 11 => 'ноябре', 12 => 'декабре'
                    ];
                    
                    $query = "SELECT 
                                s.STUD_ID,
                                s.SURNAME,
                                s.NAME,
                                s.BIRTHDAY,
                                s.KURS,
                                s.CITY,
                                u.UNIV_NAME
                            FROM STUDENT s
                            LEFT JOIN UNIVERSITY u ON s.UNIV_ID = u.UNIV_ID
                            WHERE MONTH(s.BIRTHDAY) = $month
                            ORDER BY s.BIRTHDAY";
                    
                    echo '<div class="sql-code">SQL запрос:<br>';
                    echo htmlspecialchars($query);
                    echo '</div>';
                    
                    $result = executeQuery($conn, $query);
                    
                    if ($result && $result->num_rows > 0) {
                        echo '<h3 style="color: #0277BD; margin: 20px 0;">Найдено студентов: ' . $result->num_rows . ' (родившихся в ' . $month_names[$month] . ')</h3>';
                        echo '<table class="result-table">';
                        echo '<thead><tr>';
                        echo '<th>ID</th><th>Фамилия</th><th>Имя</th><th>Дата рождения</th><th>Курс</th><th>Город</th><th>Университет</th>';
                        echo '</tr></thead><tbody>';
                        
                        while ($row = $result->fetch_assoc()) {
                            $birthday_formatted = $row['BIRTHDAY'] ? date('d.m.Y', strtotime($row['BIRTHDAY'])) : 'Не указана';
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['STUD_ID']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['SURNAME']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['NAME']) . '</td>';
                            echo '<td>' . $birthday_formatted . '</td>';
                            echo '<td>' . htmlspecialchars($row['KURS']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['CITY']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['UNIV_NAME']) . '</td>';
                            echo '</tr>';
                        }
                        
                        echo '</tbody></table>';
                    } else {
                        echo '<div class="empty-result">Студентов, родившихся в ' . $month_names[$month] . ', не найдено.</div>';
                    }
                    
                    closeDBConnection($conn);
                }
                ?>
            </div>

            <!-- Запрос 2: Студенты с максимальной стипендией -->
            <div class="task-section">
                <h2>🏆 Запрос 2: Студенты с самой высокой стипендией в каждом университете</h2>
                
                <div class="info-box">
                    <h3>Описание задачи</h3>
                    <p>Необходимо найти студентов, которые получают максимальную стипендию в своём университете. Используется подзапрос для определения максимальной стипендии по каждому университету.</p>
                </div>

                <div class="query-form">
                    <form method="POST" action="">
                        <button type="submit" name="query2_submit" class="submit-btn">Выполнить запрос</button>
                    </form>
                </div>

                <?php
                if (isset($_POST['query2_submit'])) {
                    require_once 'db_config.php';
                    $conn = getDBConnection();
                    
                    $query = "SELECT 
                                s.STUD_ID,
                                s.SURNAME,
                                s.NAME,
                                s.STIPEND,
                                s.KURS,
                                u.UNIV_NAME,
                                u.CITY
                            FROM STUDENT s
                            INNER JOIN UNIVERSITY u ON s.UNIV_ID = u.UNIV_ID
                            INNER JOIN (
                                SELECT UNIV_ID, MAX(STIPEND) as MAX_STIPEND
                                FROM STUDENT
                                GROUP BY UNIV_ID
                            ) max_stip ON s.UNIV_ID = max_stip.UNIV_ID 
                                AND s.STIPEND = max_stip.MAX_STIPEND
                            ORDER BY s.STIPEND DESC, u.UNIV_NAME";
                    
                    echo '<div class="sql-code">SQL запрос:<br>';
                    echo htmlspecialchars($query);
                    echo '</div>';
                    
                    $result = executeQuery($conn, $query);
                    
                    if ($result && $result->num_rows > 0) {
                        echo '<h3 style="color: #0277BD; margin: 20px 0;">Найдено студентов: ' . $result->num_rows . '</h3>';
                        echo '<table class="result-table">';
                        echo '<thead><tr>';
                        echo '<th>ID</th><th>Фамилия</th><th>Имя</th><th>Стипендия</th><th>Курс</th><th>Университет</th><th>Город</th>';
                        echo '</tr></thead><tbody>';
                        
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['STUD_ID']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['SURNAME']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['NAME']) . '</td>';
                            echo '<td><strong>' . htmlspecialchars($row['STIPEND']) . ' ₽</strong></td>';
                            echo '<td>' . htmlspecialchars($row['KURS']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['UNIV_NAME']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['CITY']) . '</td>';
                            echo '</tr>';
                        }
                        
                        echo '</tbody></table>';
                    } else {
                        echo '<div class="empty-result">Данных не найдено.</div>';
                    }
                    
                    closeDBConnection($conn);
                }
                ?>
            </div>

        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Навигация по заданиям</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 10px 0;"><a href="task1.php" style="color: #0277BD; font-weight: bold;">→ Задание 1 (Запросы к БД)</a></li>
                    <li style="margin: 10px 0;"><a href="task2.php" style="color: #29B6F6; font-weight: bold;">→ Задание 2 (CRUD учебные)</a></li>
                    <li style="margin: 10px 0;"><a href="task3.php" style="color: #29B6F6; font-weight: bold;">→ Задание 3 (Структура БД)</a></li>
                    <li style="margin: 10px 0;"><a href="task4.php" style="color: #29B6F6; font-weight: bold;">→ Задание 4 (CRUD фитнес)</a></li>
                </ul>
            </div>
            
            <div class="ad-block">
                <h3>SQL Файлы</h3>
                <p style="font-size: 0.9em; line-height: 1.8;">
                    <a href="database.sql" download style="color: #0277BD;">📥 Скачать database.sql</a><br>
                    Полный скрипт создания БД и заполнения тестовыми данными
                </p>
            </div>
        </aside>
    </main>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>

