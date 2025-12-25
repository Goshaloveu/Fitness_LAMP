<?php
// ============================================
// PHP ЛОГИКА ДОЛЖНА БЫТЬ ДО ЛЮБОГО HTML!
// ============================================

require_once __DIR__ . '/../../includes/auth.php';

// Проверка прав администратора (только админы могут использовать Whirlpool)
if (!isAdmin()) {
    include '../../includes/header.php';
    include '../../includes/nav.php';
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Задание 4 - Генератор хешей Whirlpool</title>
        <link rel="stylesheet" href="../../style.css">
    </head>
    <body>
        <main class="main-content container">
            <section class="content-area">
                <div style="text-align: center; padding: 40px; background: #FFCDD2; border: 2px solid #F44336; border-radius: 10px; margin: 20px;">
                    <h2 style="color: #C62828; margin-bottom: 15px;">🔒 Доступ запрещен</h2>
                    <p>Генератор хешей Whirlpool доступен только администраторам.</p>
                    <a href="../../index.php" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #0277BD; color: white; text-decoration: none; border-radius: 8px;">
                        На главную
                    </a>
                </div>
            </section>
        </main>
        <?php include '../../includes/footer.php'; ?>
    </body>
    </html>
    <?php
    exit;
}

// Обработка формы генерации хеша
$whirlpool_hash = '';
$password_input = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    $password_input = $_POST['password'];
    $whirlpool_hash = hash('whirlpool', $password_input);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 4 - Генератор хешей Whirlpool</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        .content-area { max-width: 100%; overflow-x: hidden; }
        
        .hash-generator {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin: 20px 0;
        }
        
        .hash-header {
            background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .hash-header h1 {
            margin: 0 0 10px 0;
            font-size: 2em;
        }
        
        .hash-form {
            background: #F3E5F5;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
        }
        
        .form-group {
            margin: 20px 0;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            color: #7B1FA2;
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #CE93D8;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #9C27B0;
            box-shadow: 0 0 0 3px rgba(156, 39, 176, 0.1);
        }
        
        .btn-generate {
            background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-generate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(156, 39, 176, 0.4);
        }
        
        .hash-result {
            background: #E1F5FE;
            border-left: 5px solid #2196F3;
            padding: 25px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .hash-result h3 {
            color: #1976D2;
            margin: 0 0 15px 0;
        }
        
        .hash-output {
            background: white;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            word-break: break-all;
            color: #333;
            border: 2px dashed #2196F3;
            position: relative;
        }
        
        .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #2196F3;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85em;
        }
        
        .copy-btn:hover {
            background: #1976D2;
        }
        
        .info-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
            border: 2px solid #E0E0E0;
        }
        
        .info-section h2 {
            color: #7B1FA2;
            border-bottom: 3px solid #CE93D8;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .info-section h3 {
            color: #9C27B0;
            margin-top: 25px;
        }
        
        .info-section ul {
            line-height: 1.8;
            color: #555;
        }
        
        .info-section p {
            line-height: 1.8;
            color: #555;
            text-align: justify;
        }
        
        .highlight-box {
            background: #FFF9C4;
            border-left: 4px solid #FBC02D;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .comparison-table th {
            background: #7B1FA2;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        .comparison-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        
        .comparison-table tr:nth-child(even) {
            background: #F3E5F5;
        }
        
        .pros-cons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        
        .pros, .cons {
            padding: 20px;
            border-radius: 10px;
        }
        
        .pros {
            background: #C8E6C9;
            border-left: 5px solid #4CAF50;
        }
        
        .cons {
            background: #FFCDD2;
            border-left: 5px solid #F44336;
        }
        
        .pros h4, .cons h4 {
            margin-top: 0;
        }
        
        @media (max-width: 768px) {
            .pros-cons {
                grid-template-columns: 1fr;
            }
            
            .hash-generator {
                padding: 30px;
            }
            
            .hash-header {
                padding: 20px;
            }
            
            .hash-header h1 {
                font-size: 1.5em;
            }
            
            .hash-form {
                padding: 20px;
            }
            
            .comparison-table {
                font-size: 0.85em;
            }
            
            .comparison-table th,
            .comparison-table td {
                padding: 8px;
            }
        }
        
        /* Адаптив для мобильных устройств */
        @media (max-width: 480px) {
            .hash-generator {
                padding: 20px;
            }
            
            .hash-header {
                padding: 15px;
            }
            
            .hash-header h1 {
                font-size: 1.3em;
            }
            
            .hash-header p {
                font-size: 0.85em;
            }
            
            .hash-form {
                padding: 15px;
            }
            
            .form-group label {
                font-size: 1em;
            }
            
            .form-group input {
                padding: 12px;
                font-size: 0.9em;
            }
            
            .btn-generate {
                padding: 12px 30px;
                font-size: 1em;
            }
            
            .hash-result {
                padding: 15px;
            }
            
            .hash-result h3 {
                font-size: 1em;
            }
            
            .hash-output {
                padding: 10px;
                font-size: 0.75em;
                word-break: break-all;
            }
            
            .copy-btn {
                position: static;
                display: block;
                width: 100%;
                margin-top: 10px;
                padding: 8px;
            }
            
            .info-section {
                padding: 20px;
            }
            
            .info-section h2 {
                font-size: 1.3em;
            }
            
            .info-section h3 {
                font-size: 1.1em;
            }
            
            .info-section p,
            .info-section ul {
                font-size: 0.9em;
            }
            
            .comparison-table {
                font-size: 0.75em;
            }
            
            .comparison-table th,
            .comparison-table td {
                padding: 6px 4px;
            }
            
            .pros, .cons {
                padding: 15px;
            }
            
            .pros h4, .cons h4 {
                font-size: 1em;
            }
            
            .pros ul, .cons ul {
                font-size: 0.85em;
            }
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <div class="hash-header">
                <h1>🔐 Генератор хешей Whirlpool</h1>
                <p>Задание 4. Хеширование паролей методом Whirlpool</p>
            </div>

            <div class="hash-generator">
                <div class="hash-form">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="password">Введите пароль для хеширования:</label>
                            <input 
                                type="text" 
                                id="password" 
                                name="password" 
                                placeholder="Введите любой текст или пароль"
                                value="<?= htmlspecialchars($password_input) ?>"
                                required
                            >
                        </div>
                        <button type="submit" class="btn-generate">🔒 Сгенерировать хеш</button>
                    </form>
                </div>

                <?php if ($whirlpool_hash): ?>
                    <div class="hash-result">
                        <h3>✅ Результат хеширования:</h3>
                        <div class="hash-output" id="hash-output">
                            <?= $whirlpool_hash ?>
                            <button class="copy-btn" onclick="copyHash()">📋 Копировать</button>
                        </div>
                        <p style="margin-top: 15px; color: #666; font-size: 0.9em;">
                            Длина хеша: <strong><?= strlen($whirlpool_hash) ?> символов</strong> (512 бит в шестнадцатеричном представлении)
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Теоретическая информация -->
            <div class="info-section">
                <h2>📚 Описание метода Whirlpool</h2>
                
                <p>
                    <strong>Whirlpool</strong> — это криптографическая хеш-функция, разработанная Винсентом Рейменом и Паулу Барретом в 2000 году. 
                    Алгоритм был принят Международной организацией по стандартизации (ISO) и Международной электротехнической комиссией (IEC) в стандарте ISO/IEC 10118-3:2004.
                </p>

                <div class="highlight-box">
                    <strong>💡 Основные характеристики:</strong>
                    <ul style="margin: 10px 0 0 20px;">
                        <li>Длина хеша: <strong>512 бит</strong> (64 байта, 128 шестнадцатеричных символов)</li>
                        <li>Основан на шифре AES (Advanced Encryption Standard)</li>
                        <li>Использует структуру Merkle-Damgård с 10 раундами преобразований</li>
                        <li>Поддерживает сообщения длиной до 2<sup>256</sup> бит</li>
                    </ul>
                </div>

                <h3>🔧 Принцип работы</h3>
                <p>
                    Whirlpool работает по принципу <strong>Miyaguchi-Preneel</strong> конструкции. Алгоритм разбивает входное сообщение на блоки по 512 бит, 
                    затем обрабатывает каждый блок через блочный шифр W, который выполняет 10 раундов преобразований. Каждый раунд включает:
                </p>
                <ul>
                    <li><strong>SubBytes</strong> — замена байтов через S-box (таблицу подстановки)</li>
                    <li><strong>ShiftColumns</strong> — циклический сдвиг столбцов</li>
                    <li><strong>MixRows</strong> — смешивание строк с использованием матричного умножения</li>
                    <li><strong>AddRoundKey</strong> — добавление раундового ключа операцией XOR</li>
                </ul>

                <h3>🌍 Где используется Whirlpool</h3>
                <p>
                    Whirlpool применяется в различных областях информационной безопасности:
                </p>
                <ul>
                    <li><strong>Проверка целостности данных</strong> — создание контрольных сумм файлов</li>
                    <li><strong>Цифровые подписи</strong> — в составе криптографических протоколов</li>
                    <li><strong>Хранение паролей</strong> — в системах, требующих высокий уровень безопасности</li>
                    <li><strong>Криптовалюты</strong> — используется в некоторых альткоинах (например, в ранних версиях NIST5)</li>
                    <li><strong>Forensics</strong> — в криминалистических исследованиях для идентификации файлов</li>
                </ul>

                <h3>⚖️ Достоинства и недостатки</h3>
                <div class="pros-cons">
                    <div class="pros">
                        <h4>✅ Достоинства:</h4>
                        <ul>
                            <li><strong>Высокая криптостойкость</strong> — нет известных практических атак</li>
                            <li><strong>Большая длина хеша</strong> — 512 бит обеспечивают отличную стойкость к коллизиям</li>
                            <li><strong>Стандартизирован ISO/IEC</strong> — признан международными организациями</li>
                            <li><strong>Открытый алгоритм</strong> — прошел множество проверок криптосообществом</li>
                            <li><strong>Детерминированность</strong> — одинаковый вход всегда дает одинаковый результат</li>
                            <li><strong>Лавинный эффект</strong> — малейшее изменение входа кардинально меняет хеш</li>
                        </ul>
                    </div>
                    
                    <div class="cons">
                        <h4>❌ Недостатки:</h4>
                        <ul>
                            <li><strong>Медленная скорость</strong> — значительно медленнее SHA-2 и SHA-3</li>
                            <li><strong>Редкое использование</strong> — менее распространен чем SHA-256</li>
                            <li><strong>Отсутствие аппаратной поддержки</strong> — нет специальных процессорных инструкций</li>
                            <li><strong>Большой размер выхода</strong> — 512 бит могут быть избыточны для некоторых задач</li>
                            <li><strong>Сложность реализации</strong> — требует больше ресурсов для вычислений</li>
                            <li><strong>Не подходит для хеширования паролей</strong> — слишком быстрый для этой цели (нужны bcrypt, Argon2)</li>
                        </ul>
                    </div>
                </div>

                <h3>📊 Сравнение с другими алгоритмами</h3>
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th>Алгоритм</th>
                            <th>Длина хеша</th>
                            <th>Скорость</th>
                            <th>Безопасность</th>
                            <th>Применение</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Whirlpool</strong></td>
                            <td>512 бит</td>
                            <td>Медленная</td>
                            <td>Очень высокая</td>
                            <td>Целостность данных, подписи</td>
                        </tr>
                        <tr>
                            <td><strong>SHA-256</strong></td>
                            <td>256 бит</td>
                            <td>Быстрая</td>
                            <td>Высокая</td>
                            <td>Блокчейн, SSL/TLS</td>
                        </tr>
                        <tr>
                            <td><strong>SHA-512</strong></td>
                            <td>512 бит</td>
                            <td>Средняя</td>
                            <td>Очень высокая</td>
                            <td>Высоконадежные системы</td>
                        </tr>
                        <tr>
                            <td><strong>MD5</strong></td>
                            <td>128 бит</td>
                            <td>Очень быстрая</td>
                            <td>Низкая (уязвим)</td>
                            <td>Устаревший, не рекомендуется</td>
                        </tr>
                        <tr>
                            <td><strong>bcrypt</strong></td>
                            <td>184 бита</td>
                            <td>Очень медленная</td>
                            <td>Отличная</td>
                            <td>Хеширование паролей</td>
                        </tr>
                    </tbody>
                </table>

                <h3>🛡️ Безопасность Whirlpool</h3>
                <p>
                    На сегодняшний день <strong>не существует практических атак</strong> на полную версию Whirlpool. Алгоритм считается 
                    криптографически стойким. Теоретические атаки на сокращенные версии (меньше 10 раундов) существуют, 
                    но они требуют невыполнимого количества вычислений и не применимы к полной версии.
                </p>

                <div class="highlight-box">
                    <strong>⚠️ Важно для хранения паролей:</strong><br>
                    Несмотря на высокую криптостойкость, Whirlpool НЕ рекомендуется для хеширования паролей в базах данных. 
                    Для этой цели следует использовать специализированные функции с адаптивной стоимостью вычислений, такие как 
                    <strong>bcrypt</strong>, <strong>scrypt</strong> или <strong>Argon2</strong>, которые защищают от атак перебором (brute-force).
                </p>

                <h3>💻 Пример использования в PHP</h3>
                <div style="background: #2d2d2d; color: #f8f8f2; padding: 20px; border-radius: 8px; overflow-x: auto;">
                    <code style="font-family: 'Courier New', monospace;">
                        <span style="color: #66d9ef;">// Простое хеширование</span><br>
                        <span style="color: #f92672;">$hash</span> = <span style="color: #a6e22e;">hash</span>(<span style="color: #e6db74;">'whirlpool'</span>, <span style="color: #e6db74;">'my_password'</span>);<br>
                        <br>
                        <span style="color: #66d9ef;">// Хеширование файла</span><br>
                        <span style="color: #f92672;">$file_hash</span> = <span style="color: #a6e22e;">hash_file</span>(<span style="color: #e6db74;">'whirlpool'</span>, <span style="color: #e6db74;">'path/to/file.zip'</span>);<br>
                        <br>
                        <span style="color: #66d9ef;">// HMAC с Whirlpool</span><br>
                        <span style="color: #f92672;">$hmac</span> = <span style="color: #a6e22e;">hash_hmac</span>(<span style="color: #e6db74;">'whirlpool'</span>, <span style="color: #e6db74;">'data'</span>, <span style="color: #e6db74;">'secret_key'</span>);
                    </code>
                </div>
            </div>

        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>📖 Полезные ссылки</h3>
                <p style="line-height: 2;">
                    <a href="https://en.wikipedia.org/wiki/Whirlpool_(hash_function)" target="_blank" style="color: #7B1FA2; text-decoration: none;">📚 Wikipedia</a><br>
                    <a href="https://www.iso.org/standard/39876.html" target="_blank" style="color: #7B1FA2; text-decoration: none;">📋 ISO Стандарт</a><br>
                    <a href="https://www.php.net/manual/en/function.hash.php" target="_blank" style="color: #7B1FA2; text-decoration: none;">🐘 PHP Documentation</a>
                </p>
            </div>
            
            <div class="ad-block">
                <h3>ℹ️ Информация</h3>
                <p>Whirlpool создан в 2000 году и остается одним из самых надежных алгоритмов хеширования.</p>
            </div>
        </aside>
    </main>

    <?php include '../../includes/footer.php'; ?>
    
    <script>
        function copyHash() {
            const hashText = document.getElementById('hash-output').textContent.trim();
            const textArea = document.createElement('textarea');
            textArea.value = hashText;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            
            const btn = document.querySelector('.copy-btn');
            const originalText = btn.textContent;
            btn.textContent = '✅ Скопировано!';
            setTimeout(() => {
                btn.textContent = originalText;
            }, 2000);
        }
    </script>
</body>
</html>

