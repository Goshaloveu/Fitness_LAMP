<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 2 - Классификация числа</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .result-box {
            background: #29B6F6;
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin: 20px 0;
            text-align: center;
            font-size: 1.3em;
            font-weight: 500;
            box-shadow: 0 8px 20px rgba(41, 182, 246, 0.3);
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
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Задание 2: Классификация числа по разрядам</h1>
            
            <article class="news-card">
                <div class="news-content">
                    <h2>Определение типа числа</h2>
                    <p>Введите целое число, и программа определит, является ли оно однозначным, двузначным или многозначным.</p>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="number">Введите число:</label>
                            <input type="number" id="number" name="number" required 
                                   placeholder="Например: 42" 
                                   value="<?= isset($_POST['number']) ? htmlspecialchars($_POST['number']) : '' ?>">
                        </div>
                        <button type="submit" class="submit-btn">Классифицировать</button>
                    </form>

                    <?php
                    /**
                     * Функция классификации числа по количеству разрядов
                     * Запрещено использовать готовые функции PHP (strlen, преобразование в строку и т.д.)
                     * 
                     * @param int $num - число для классификации
                     * @return string - тип числа (однозначное, двузначное, многозначное)
                     */
                    function classifyNumber($num) {
                        // Берем абсолютное значение для работы с отрицательными числами
                        $absNum = $num;
                        if ($absNum < 0) {
                            $absNum = -$absNum;
                        }
                        
                        // Считаем количество разрядов без использования строковых функций
                        $digitCount = 0;
                        $temp = $absNum;
                        
                        // Если число 0, то это однозначное число
                        if ($temp == 0) {
                            $digitCount = 1;
                        } else {
                            // Делим число на 10 пока оно не станет 0
                            while ($temp > 0) {
                                $temp = (int)($temp / 10); // Целочисленное деление
                                $digitCount++;
                            }
                        }
                        
                        // Классифицируем число
                        if ($digitCount == 1) {
                            return "однозначное";
                        } elseif ($digitCount == 2) {
                            return "двузначное";
                        } else {
                            return "многозначное ($digitCount разрядов)";
                        }
                    }

                    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['number'])) {
                        $number = (int)$_POST['number'];
                        $classification = classifyNumber($number);
                        
                        echo '<div class="result-box">';
                        echo '📊 Число <strong>' . htmlspecialchars($number) . '</strong> является <strong>' . $classification . '</strong>';
                        echo '</div>';
                    }
                    ?>

                    <div class="code-explanation">
                        <h3>Алгоритм работы функции:</h3>
                        <ol style="line-height: 1.8;">
                            <li>Берем абсолютное значение числа (для работы с отрицательными числами)</li>
                            <li>Используем цикл while для подсчета количества разрядов</li>
                            <li>Делим число на 10 и считаем количество итераций</li>
                            <li>По количеству разрядов классифицируем число</li>
                        </ol>
                        <p><strong>Важно:</strong> В решении не используются строковые функции PHP, только математические операции!</p>
                    </div>
                </div>
            </article>
        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Навигация по заданиям</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 10px 0;"><a href="task2.php" style="color: #0277BD; font-weight: bold;">→ Задание 2</a></li>
                    <li style="margin: 10px 0;"><a href="task3.php" style="color: #29B6F6; font-weight: bold;">→ Задание 3</a></li>
                </ul>
            </div>
            
            <div class="ad-block">
                <h3>Примеры</h3>
                <p><strong>7</strong> → однозначное</p>
                <p><strong>42</strong> → двузначное</p>
                <p><strong>123</strong> → многозначное</p>
                <p><strong>-99</strong> → двузначное</p>
            </div>
        </aside>
    </main>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>

