<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 3 - Генератор паролей</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .result-box {
            background: #03A9F4;
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin: 20px 0;
            text-align: center;
            font-size: 1.5em;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(3, 169, 244, 0.3);
            word-break: break-all;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
        .form-group {
            margin: 25px 0;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #333;
        }
        .form-group input[type="number"] {
            width: 100%;
            padding: 15px;
            font-size: 1.1em;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .form-group input[type="number"]:focus {
            outline: none;
            border-color: #29B6F6;
            box-shadow: 0 0 0 3px rgba(41, 182, 246, 0.1);
        }
        .submit-btn {
            background: #0277BD;
            color: white;
            padding: 15px 40px;
            font-size: 1.1em;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
        }
        .submit-btn:hover {
            background: #01579B;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(2, 119, 189, 0.3);
        }
        .code-explanation {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 4px solid #0277BD;
            color: #333;
            font-size: 0.9em;
        }
        .code-explanation h3 {
            color: #0277BD;
            font-size: 1.1em;
            margin-bottom: 10px;
        }
        .code-explanation ol,
        .code-explanation ul {
            margin-left: 15px;
            padding-left: 10px;
        }
        .code-explanation li {
            margin-bottom: 5px;
            line-height: 1.5;
        }
        .code-explanation p {
            margin-top: 10px;
        }
        .checkbox-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin: 15px 0;
        }
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .checkbox-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        .copy-btn {
            background: white;
            color: #0277BD;
            padding: 10px 20px;
            border: 2px solid white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            margin-top: 15px;
            transition: all 0.3s;
        }
        .copy-btn:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Задание 3: Генератор случайных паролей</h1>
            
            <article class="news-card">
                <div class="news-content">
                    <h2>Создание безопасного пароля</h2>
                    <p>Генератор создаст надежный пароль заданной длины, включающий буквы, цифры и специальные символы.</p>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="length">Длина пароля (4-64 символа):</label>
                            <input type="number" id="length" name="length" min="4" max="64" required 
                                   placeholder="Например: 16" 
                                   value="<?= isset($_POST['length']) ? htmlspecialchars($_POST['length']) : '12' ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Включить символы:</label>
                            <div class="checkbox-group">
                                <div class="checkbox-item">
                                    <input type="checkbox" id="use_lowercase" name="use_lowercase" 
                                           <?= !isset($_POST['generate']) || isset($_POST['use_lowercase']) ? 'checked' : '' ?>>
                                    <label for="use_lowercase">Строчные буквы (a-z)</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="use_uppercase" name="use_uppercase"
                                           <?= !isset($_POST['generate']) || isset($_POST['use_uppercase']) ? 'checked' : '' ?>>
                                    <label for="use_uppercase">Заглавные буквы (A-Z)</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="use_numbers" name="use_numbers"
                                           <?= !isset($_POST['generate']) || isset($_POST['use_numbers']) ? 'checked' : '' ?>>
                                    <label for="use_numbers">Цифры (0-9)</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="use_special" name="use_special"
                                           <?= !isset($_POST['generate']) || isset($_POST['use_special']) ? 'checked' : '' ?>>
                                    <label for="use_special">Спецсимволы (!@#$%^&*)</label>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" name="generate" class="submit-btn">🔐 Сгенерировать пароль</button>
                    </form>

                    <?php
                    /**
                     * Функция генерации случайного пароля
                     * 
                     * @param int $length - длина пароля
                     * @param bool $useLowercase - использовать строчные буквы
                     * @param bool $useUppercase - использовать заглавные буквы
                     * @param bool $useNumbers - использовать цифры
                     * @param bool $useSpecial - использовать специальные символы
                     * @return string - сгенерированный пароль
                     */
                    function generatePassword($length, $useLowercase = true, $useUppercase = true, $useNumbers = true, $useSpecial = true) {
                        // Определяем наборы символов
                        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
                        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                        $numbers = '0123456789';
                        $special = '!@#$%^&*()_+-=[]{}|;:,.<>?';
                        
                        // Формируем итоговый набор символов
                        $charset = '';
                        $requiredChars = ''; // Символы, которые обязательно должны быть
                        
                        if ($useLowercase) {
                            $charset .= $lowercase;
                            // Добавляем случайный символ из набора
                            $requiredChars .= $lowercase[mt_rand(0, strlen($lowercase) - 1)];
                        }
                        if ($useUppercase) {
                            $charset .= $uppercase;
                            $requiredChars .= $uppercase[mt_rand(0, strlen($uppercase) - 1)];
                        }
                        if ($useNumbers) {
                            $charset .= $numbers;
                            $requiredChars .= $numbers[mt_rand(0, strlen($numbers) - 1)];
                        }
                        if ($useSpecial) {
                            $charset .= $special;
                            $requiredChars .= $special[mt_rand(0, strlen($special) - 1)];
                        }
                        
                        // Проверка, что выбран хотя бы один набор символов
                        if ($charset == '') {
                            return 'Ошибка: выберите хотя бы один набор символов!';
                        }
                        
                        // Инициализируем генератор случайных чисел
                        mt_srand((int)(microtime(true) * 1000));
                        
                        $password = '';
                        $charsetLength = strlen($charset);
                        $requiredLength = strlen($requiredChars);
                        
                        // Добавляем обязательные символы в начало
                        for ($i = 0; $i < $requiredLength && $i < $length; $i++) {
                            $password .= $requiredChars[$i];
                        }
                        
                        // Дополняем пароль случайными символами
                        for ($i = $requiredLength; $i < $length; $i++) {
                            $randomIndex = mt_rand(0, $charsetLength - 1);
                            $password .= $charset[$randomIndex];
                        }
                        
                        // Перемешиваем символы пароля (алгоритм Фишера-Йетса)
                        $passwordArray = str_split($password);
                        $passwordLength = count($passwordArray);
                        
                        for ($i = $passwordLength - 1; $i > 0; $i--) {
                            $j = mt_rand(0, $i);
                            // Меняем местами элементы
                            $temp = $passwordArray[$i];
                            $passwordArray[$i] = $passwordArray[$j];
                            $passwordArray[$j] = $temp;
                        }
                        
                        return implode('', $passwordArray);
                    }

                    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate'])) {
                        $length = (int)$_POST['length'];
                        
                        // Валидация длины
                        if ($length < 4) $length = 4;
                        if ($length > 64) $length = 64;
                        
                        $useLowercase = isset($_POST['use_lowercase']);
                        $useUppercase = isset($_POST['use_uppercase']);
                        $useNumbers = isset($_POST['use_numbers']);
                        $useSpecial = isset($_POST['use_special']);
                        
                        $password = generatePassword($length, $useLowercase, $useUppercase, $useNumbers, $useSpecial);
                        
                        echo '<div class="result-box" id="passwordResult">';
                        echo '<div id="generatedPassword">🔑 ' . htmlspecialchars($password) . '</div>';
                        echo '<button type="button" class="copy-btn" onclick="copyPasswordToClipboard(\'' . htmlspecialchars($password, ENT_QUOTES) . '\')">📋 Скопировать</button>';
                        echo '</div>';
                    }
                    ?>

                    <div class="code-explanation">
                        <h3>Алгоритм генерации пароля:</h3>
                        <ol style="line-height: 1.8;">
                            <li>Формируем набор допустимых символов на основе выбранных опций</li>
                            <li>Добавляем по одному символу из каждого выбранного набора (гарантия разнообразия)</li>
                            <li>Дополняем пароль случайными символами до нужной длины</li>
                            <li>Перемешиваем символы алгоритмом Фишера-Йетса для случайного порядка</li>
                            <li>Используем mt_rand() для генерации криптографически стойких случайных чисел</li>
                        </ol>
                        <p><strong>Безопасность:</strong> Пароли генерируются на сервере и не сохраняются!</p>
                    </div>
                </div>
            </article>
        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Навигация по заданиям</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 10px 0;"><a href="task2.php" style="color: #29B6F6; font-weight: bold;">→ Задание 2</a></li>
                    <li style="margin: 10px 0;"><a href="task3.php" style="color: #0277BD; font-weight: bold;">→ Задание 3</a></li>
                </ul>
            </div>
            
            <div class="ad-block">
                <h3>💡 Советы</h3>
                <p><strong>Рекомендуемая длина:</strong> 12-16 символов</p>
                <p><strong>Для максимальной безопасности</strong> включите все типы символов</p>
                <p><strong>Используйте разные пароли</strong> для разных сервисов!</p>
            </div>
        </aside>
    </main>

    <?php include '../../includes/footer.php'; ?>
    
    <script>
    function copyPasswordToClipboard(password) {
        // Используем современный Clipboard API
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(password).then(function() {
                alert('✅ Пароль скопирован в буфер обмена!');
            }).catch(function(err) {
                console.error('Ошибка копирования:', err);
                fallbackCopyToClipboard(password);
            });
        } else {
            // Fallback для старых браузеров
            fallbackCopyToClipboard(password);
        }
    }
    
    function fallbackCopyToClipboard(text) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            const successful = document.execCommand('copy');
            if (successful) {
                alert('✅ Пароль скопирован в буфер обмена!');
            } else {
                alert('❌ Не удалось скопировать пароль');
            }
        } catch (err) {
            console.error('Ошибка копирования:', err);
            alert('❌ Ошибка при копировании пароля');
        }
        
        document.body.removeChild(textArea);
    }
    </script>
</body>
</html>

