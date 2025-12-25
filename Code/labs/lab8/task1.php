<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 1 - Примеры работы с формами</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .example-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .example-section h3 {
            color: #0277BD;
            margin-bottom: 15px;
            font-size: 1.3em;
        }
        .form-group {
            margin: 15px 0;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            max-width: 400px;
            padding: 12px;
            font-size: 1em;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #29B6F6;
            box-shadow: 0 0 0 3px rgba(41, 182, 246, 0.1);
        }
        .submit-btn {
            background: #0277BD;
            color: white;
            padding: 12px 30px;
            font-size: 1em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
            margin-top: 10px;
        }
        .submit-btn:hover {
            background: #01579B;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(2, 119, 189, 0.3);
        }
        .result-box {
            background: #E3F2FD;
            border-left: 4px solid #0277BD;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .result-box h4 {
            color: #0277BD;
            margin-bottom: 10px;
        }
        .code-block {
            background: #263238;
            color: #B2FF59;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            overflow-x: auto;
            margin: 10px 0;
        }
        .method-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .method-get {
            background: #FFF9C4;
            color: #F57F17;
        }
        .method-post {
            background: #C8E6C9;
            color: #2E7D32;
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Задание 1: Изучение работы с формами</h1>
            
            <article class="news-card">
                <div class="news-content">
                    <h2>Теория: Методы передачи данных GET и POST</h2>
                    <p>Формы в HTML позволяют пользователю отправлять данные на сервер. Существует два основных метода передачи данных: <strong>GET</strong> и <strong>POST</strong>.</p>
                </div>
            </article>

            <!-- Пример 1: Метод GET -->
            <div class="example-section">
                <span class="method-badge method-get">МЕТОД GET</span>
                <h3>Пример 1: Форма с методом GET</h3>
                <p><strong>Особенность:</strong> Данные передаются в URL-адресе (видны в адресной строке)</p>
                
                <form method="GET" action="">
                    <div class="form-group">
                        <label for="login_get">Логин:</label>
                        <input type="text" id="login_get" name="login_get" placeholder="Введите логин">
                    </div>
                    <div class="form-group">
                        <label for="password_get">Пароль:</label>
                        <input type="password" id="password_get" name="password_get" placeholder="Введите пароль">
                    </div>
                    <button type="submit" name="submit_get" class="submit-btn">Отправить (GET)</button>
                </form>

                <?php
                if (isset($_GET['submit_get'])) {
                    $login = htmlspecialchars($_GET['login_get'] ?? '');
                    $password = htmlspecialchars($_GET['password_get'] ?? '');
                    
                    echo '<div class="result-box">';
                    echo '<h4>Результат (GET):</h4>';
                    echo '<p><strong>Логин:</strong> ' . $login . '</p>';
                    echo '<p><strong>Пароль:</strong> ' . $password . '</p>';
                    echo '<p style="color: #F57F17; margin-top: 10px;">⚠️ Обратите внимание на адресную строку - там видны все параметры!</p>';
                    echo '</div>';
                }
                ?>

                <div class="code-block">
                    // Получение данных в PHP:<br>
                    $login = $_GET["login_get"];<br>
                    $password = $_GET["password_get"];
                </div>
            </div>

            <!-- Пример 2: Метод POST -->
            <div class="example-section">
                <span class="method-badge method-post">МЕТОД POST</span>
                <h3>Пример 2: Форма с методом POST</h3>
                <p><strong>Особенность:</strong> Данные передаются скрытно (не видны в адресной строке)</p>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="login_post">Логин:</label>
                        <input type="text" id="login_post" name="login_post" placeholder="Введите логин">
                    </div>
                    <div class="form-group">
                        <label for="password_post">Пароль:</label>
                        <input type="password" id="password_post" name="password_post" placeholder="Введите пароль">
                    </div>
                    <button type="submit" name="submit_post" class="submit-btn">Отправить (POST)</button>
                </form>

                <?php
                if (isset($_POST['submit_post'])) {
                    $login = htmlspecialchars($_POST['login_post'] ?? '');
                    $password = htmlspecialchars($_POST['password_post'] ?? '');
                    
                    echo '<div class="result-box">';
                    echo '<h4>Результат (POST):</h4>';
                    echo '<p><strong>Логин:</strong> ' . $login . '</p>';
                    echo '<p><strong>Пароль:</strong> ' . $password . '</p>';
                    echo '<p style="color: #2E7D32; margin-top: 10px;">✅ Данные переданы скрытно - в адресной строке их нет!</p>';
                    echo '</div>';
                }
                ?>

                <div class="code-block">
                    // Получение данных в PHP:<br>
                    $login = $_POST["login_post"];<br>
                    $password = $_POST["password_post"];
                </div>
            </div>

            <!-- Пример 3: Проверка данных -->
            <div class="example-section">
                <span class="method-badge method-post">МЕТОД POST</span>
                <h3>Пример 3: Проверка логина и пароля</h3>
                <p>Пример из методички: Логин - <code>Vasiliy</code>, Пароль - <code>BillisTheBest</code></p>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="login_check">Логин:</label>
                        <input type="text" id="login_check" name="login_check" placeholder="Vasiliy" value="<?= isset($_POST['login_check']) ? htmlspecialchars($_POST['login_check']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label for="password_check">Пароль:</label>
                        <input type="password" id="password_check" name="password_check" placeholder="BillisTheBest">
                    </div>
                    <button type="submit" name="submit_check" class="submit-btn">Проверить</button>
                </form>

                <?php
                if (isset($_POST['submit_check'])) {
                    $userLogin = $_POST['login_check'] ?? '';
                    $userPassword = $_POST['password_check'] ?? '';
                    
                    echo '<div class="result-box">';
                    if ($userLogin == "Vasiliy" && $userPassword == "BillisTheBest") {
                        echo '<h4 style="color: #2E7D32;">✅ Успешно!</h4>';
                        echo '<p>Здравствуйте, Василий! Логин и Пароль верны.</p>';
                    } else {
                        echo '<h4 style="color: #C62828;">❌ Ошибка!</h4>';
                        echo '<p>Ошибка в вводе Логина или Пароля. Василий вы забыли пароль?</p>';
                    }
                    echo '</div>';
                }
                ?>

                <div class="code-block">
                    // PHP код:<br>
                    $userLogin = $_POST["login_check"];<br>
                    $userPassword = $_POST["password_check"];<br>
                    if ($userLogin=="Vasiliy" && $userPassword=="BillisTheBest")<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;echo "Здравствуйте, Василий! Логин и Пароль верны.";<br>
                    else<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;echo "Ошибка в вводе Логина или Пароля.";
                </div>
            </div>

            <!-- Задания 5-7: Комплексная форма из методички -->
            <div class="example-section" style="border: 3px solid #0277BD; background: #E3F2FD;">
                <span class="method-badge method-post">ЗАДАНИЯ 5-7</span>
                <h3>Комплексная форма из методички</h3>
                <p><strong>Постановка задачи:</strong> Форма для получения данных: ФИО, пол, семейное положение, образование, хобби, наличие компьютера.</p>
                
                <form method="POST" action="" id="complexForm">
                    <table style="width: 100%; border-collapse: collapse;">
                        <!-- ФИО -->
                        <tr>
                            <td align="right"><label for="lastname">Фамилия:</label></td>
                            <td><input type="text" name="lastname" size="20" value="<?= $_POST['lastname'] ?? '' ?>"></td>
                        </tr>
                        <tr>
                            <td align="right"><label for="firstname">Имя:</label></td>
                            <td><input type="text" name="firstname" size="20" value="<?= $_POST['firstname'] ?? '' ?>"></td>
                        </tr>
                        <tr>
                            <td align="right"><label for="patronymic">Отчество:</label></td>
                            <td><input type="text" name="patronymic" size="20" value="<?= $_POST['patronymic'] ?? '' ?>"></td>
                        </tr>
                        
                        <tr><td colspan="2"><br></td></tr>
                        
                        <!-- Пол -->
                        <tr>
                            <td colspan="2"><strong>Ваш пол:</strong></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <input type="radio" name="pol" value="Мужской" <?= (isset($_POST['pol']) && $_POST['pol'] == 'Мужской') ? 'checked' : '' ?>> Мужской<br>
                                <input type="radio" name="pol" value="Женский" <?= (isset($_POST['pol']) && $_POST['pol'] == 'Женский') ? 'checked' : '' ?>> Женский
                            </td>
                        </tr>
                        
                        <tr><td colspan="2"><br></td></tr>
                        
                        <!-- Семейное положение -->
                        <tr>
                            <td colspan="2"><strong>Семейное положение:</strong></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <input type="radio" name="family" value="1" <?= (isset($_POST['family']) && $_POST['family'] == '1') ? 'checked' : '' ?>> Холост (не замужем)<br>
                                <input type="radio" name="family" value="2" <?= (isset($_POST['family']) && $_POST['family'] == '2') ? 'checked' : '' ?>> Женат (Замужем)<br>
                                <input type="radio" name="family" value="3" <?= (isset($_POST['family']) && $_POST['family'] == '3') ? 'checked' : '' ?>> Вдовец (вдова)<br>
                                <input type="radio" name="family" value="4" <?= (isset($_POST['family']) && $_POST['family'] == '4') ? 'checked' : '' ?>> Разведён(а)
                            </td>
                        </tr>
                        
                        <tr><td colspan="2"><br></td></tr>
                        
                        <!-- Образование -->
                        <tr>
                            <td align="right"><label for="edu">Образование:</label></td>
                            <td>
                                <select name="edu" size="1">
                                    <option value="Высшее" <?= (isset($_POST['edu']) && $_POST['edu'] == 'Высшее') ? 'selected' : '' ?>>Высшее</option>
                                    <option value="Незаконченное высшее" <?= (isset($_POST['edu']) && $_POST['edu'] == 'Незаконченное высшее') ? 'selected' : '' ?>>Незаконченное высшее</option>
                                    <option value="Среднее полное" <?= (isset($_POST['edu']) && $_POST['edu'] == 'Среднее полное') ? 'selected' : '' ?>>Среднее полное</option>
                                    <option value="Среднее неполное" <?= (isset($_POST['edu']) && $_POST['edu'] == 'Среднее неполное') ? 'selected' : '' ?>>Среднее неполное</option>
                                    <option value="Нет образования" <?= (isset($_POST['edu']) && $_POST['edu'] == 'Нет образования') ? 'selected' : '' ?>>Нет</option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr><td colspan="2"><br></td></tr>
                        
                        <!-- Хобби -->
                        <tr>
                            <td align="right" valign="top"><label for="hobby">Хобби:</label></td>
                            <td>
                                <select name="hobby[]" size="7" multiple>
                                    <option value="Охота" <?= (isset($_POST['hobby']) && in_array('Охота', $_POST['hobby'])) ? 'selected' : '' ?>>Охота</option>
                                    <option value="Рыбалка" <?= (isset($_POST['hobby']) && in_array('Рыбалка', $_POST['hobby'])) ? 'selected' : '' ?>>Рыбалка</option>
                                    <option value="Спорт" <?= (isset($_POST['hobby']) && in_array('Спорт', $_POST['hobby'])) ? 'selected' : '' ?>>Спорт</option>
                                    <option value="Компьютеры" <?= (isset($_POST['hobby']) && in_array('Компьютеры', $_POST['hobby'])) ? 'selected' : '' ?>>Компьютеры</option>
                                    <option value="TV и Video" <?= (isset($_POST['hobby']) && in_array('TV и Video', $_POST['hobby'])) ? 'selected' : '' ?>>TV и Video</option>
                                    <option value="Книги" <?= (isset($_POST['hobby']) && in_array('Книги', $_POST['hobby'])) ? 'selected' : '' ?>>Книги</option>
                                    <option value="Нет" <?= (isset($_POST['hobby']) && in_array('Нет', $_POST['hobby'])) ? 'selected' : '' ?>>Нет</option>
                                </select>
                                <br><small style="color: #666;">Удерживайте Ctrl для множественного выбора</small>
                            </td>
                        </tr>
                        
                        <tr><td colspan="2"><br></td></tr>
                        
                        <!-- Компьютер -->
                        <tr>
                            <td colspan="2">
                                <input type="checkbox" name="computer" value="ON" <?= isset($_POST['computer']) ? 'checked' : '' ?>> 
                                <label for="computer">Наличие компьютера</label>
                            </td>
                        </tr>
                    </table>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <button type="submit" name="submit_forma" class="submit-btn">Отправить</button>
                        <button type="button" class="submit-btn" style="background: #666; margin-left: 10px;" onclick="resetForm()">Сброс</button>
                    </div>
                </form>

                <script>
                    function resetForm() {
                        // Проверяем, была ли форма уже отправлена (есть ли результат)
                        const hasResult = document.querySelector('.result-box[style*="background: #C8E6C9"]');
                        
                        if (hasResult) {
                            // Если форма была отправлена, делаем полную перезагрузку страницы
                            // Это очистит и форму, и результат обработки
                            window.location.href = window.location.pathname;
                        } else {
                            // Если форма еще не отправлялась, просто очищаем поля
                            // Ищем форму по ID (это гарантирует, что найдём именно нужную форму)
                            const form = document.getElementById('complexForm');
                            
                            // Проверяем, что форма найдена
                            if (!form) {
                                console.error('Форма не найдена!');
                                return;
                            }
                            
                            // Очищаем все текстовые поля
                            form.querySelectorAll('input[type="text"]').forEach(input => {
                                input.value = '';
                            });
                            
                            // Снимаем выделение со всех radio кнопок
                            form.querySelectorAll('input[type="radio"]').forEach(radio => {
                                radio.checked = false;
                            });
                            
                            // Сбрасываем select к первому варианту
                            form.querySelectorAll('select').forEach(select => {
                                select.selectedIndex = 0;
                            });
                            
                            // Снимаем все checkbox
                            form.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                                checkbox.checked = false;
                            });
                            
                            // Прокручиваем к началу формы
                            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }
                </script>

                <?php
                if (isset($_POST['submit_forma'])) {
                    $lastname = htmlspecialchars($_POST['lastname'] ?? '');
                    $firstname = htmlspecialchars($_POST['firstname'] ?? '');
                    $patronymic = htmlspecialchars($_POST['patronymic'] ?? '');
                    $pol = htmlspecialchars($_POST['pol'] ?? '');
                    $family = htmlspecialchars($_POST['family'] ?? '');
                    $edu = htmlspecialchars($_POST['edu'] ?? '');
                    $hobby = $_POST['hobby'] ?? [];
                    $computer = isset($_POST['computer']) ? 'есть' : 'нет';
                    
                    // Обработка семейного положения
                    $family_text = '';
                    if ($family == 1) $family_text = ($pol == "Мужской") ? "Холост" : "Не замужем";
                    if ($family == 2) $family_text = ($pol == "Мужской") ? "Женат" : "Замужем";
                    if ($family == 3) $family_text = ($pol == "Мужской") ? "Вдовец" : "Вдова";
                    if ($family == 4) $family_text = ($pol == "Мужской") ? "Разведён" : "Разведена";
                    
                    // Обработка хобби
                    $hobby_text = '';
                    if (in_array("Нет", $hobby)) {
                        $hobby_text = "Хобби отсутствует";
                    } else {
                        $hobby_text = implode(", ", array_map('htmlspecialchars', $hobby));
                    }
                    
                    echo '<div class="result-box" style="margin-top: 20px; background: #C8E6C9; border-left: 4px solid #4CAF50;">';
                    echo '<h4 style="color: #2E7D32;">Результат обработки (Задание 7):</h4>';
                    echo '<table style="width: 100%; line-height: 2;">';
                    echo '<tr><td><strong>Ф.И.О.:</strong></td><td>' . $lastname . ' ' . $firstname . ' ' . $patronymic . '</td></tr>';
                    echo '<tr><td><strong>Пол:</strong></td><td>' . $pol . '</td></tr>';
                    echo '<tr><td><strong>Семейное положение:</strong></td><td>' . $family_text . '</td></tr>';
                    echo '<tr><td><strong>Образование:</strong></td><td>' . $edu . '</td></tr>';
                    echo '<tr><td><strong>Хобби:</strong></td><td>' . $hobby_text . '</td></tr>';
                    echo '<tr><td><strong>Наличие ПК дома:</strong></td><td>' . $computer . '</td></tr>';
                    echo '</table>';
                    echo '</div>';
                }
                ?>

                <div class="code-block" style="margin-top: 20px;">
                    <strong>Ключевые моменты кода обработчика:</strong><br><br>
                    
                    // Обработка семейного положения с тернарным оператором:<br>
                    if ($family==1) print ($pol=="Мужской")?("Холост"):("Не замужем");<br><br>
                    
                    // Проверка хобби с функцией in_array():<br>
                    if (in_array("Нет", $hobby)) print "Хобби отсутствует";<br>
                    else for ($i=0; $i&lt;count($hobby); $i++) echo $hobby[$i];<br><br>
                    
                    // Проверка checkbox с функцией isset():<br>
                    echo isset($_POST["computer"])?("есть"):("нет");
                </div>
            </div>

        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Навигация по заданиям</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 10px 0;"><a href="task1.php" style="color: #0277BD; font-weight: bold;">→ Задание 1 (Теория)</a></li>
                    <li style="margin: 10px 0;"><a href="task2.php" style="color: #29B6F6; font-weight: bold;">→ Задание 2 (Форма)</a></li>
                </ul>
            </div>
            
            <div class="ad-block">
                <h3>Сравнение методов</h3>
                <p><strong>GET:</strong></p>
                <ul style="font-size: 0.9em; line-height: 1.8;">
                    <li>Данные в URL</li>
                    <li>Ограничение длины</li>
                    <li>Видны всем</li>
                </ul>
                <p style="margin-top: 15px;"><strong>POST:</strong></p>
                <ul style="font-size: 0.9em; line-height: 1.8;">
                    <li>Данные скрыты</li>
                    <li>Без ограничений</li>
                    <li>Безопаснее</li>
                </ul>
            </div>
        </aside>
    </main>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>

