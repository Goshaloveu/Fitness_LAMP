<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Проверка требований для AI чата</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .test-card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .test-success {
            border-left: 5px solid #4CAF50;
        }
        .test-error {
            border-left: 5px solid #F44336;
        }
        .test-warning {
            border-left: 5px solid #FF9800;
        }
        .test-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .test-result {
            margin: 10px 0;
        }
        .success { color: #4CAF50; }
        .error { color: #F44336; }
        .warning { color: #FF9800; }
        .info { color: #2196F3; }
        pre {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        .btn:hover {
            background: #1976D2;
        }
    </style>
</head>
<body>
    <h1>🔍 Проверка требований для AI чата</h1>
    
    <?php
    $allGood = true;
    
    // Тест 1: CURL
    echo '<div class="test-card ' . (function_exists('curl_init') ? 'test-success' : 'test-error') . '">';
    echo '<div class="test-title">1. CURL Extension</div>';
    if (function_exists('curl_init')) {
        $version = curl_version();
        echo '<div class="test-result success">✅ CURL установлен и работает</div>';
        echo '<div class="test-result info">Версия: ' . $version['version'] . '</div>';
        echo '<div class="test-result info">SSL: ' . $version['ssl_version'] . '</div>';
    } else {
        $allGood = false;
        echo '<div class="test-result error">❌ CURL не установлен или отключен</div>';
        echo '<div class="test-result warning">Решение:</div>';
        echo '<pre>1. Откройте файл: C:\\xampp\\php\\php.ini
2. Найдите строку: ;extension=curl
3. Удалите точку с запятой: extension=curl
4. Сохраните файл
5. Перезапустите Apache в XAMPP Control Panel</pre>';
    }
    echo '</div>';
    
    // Тест 2: Файлы существуют
    echo '<div class="test-card test-success">';
    echo '<div class="test-title">2. Файлы проекта</div>';
    $files = [
        'db_config' => __DIR__ . '/../lab9/db_config.php',
        'auth.php' => __DIR__ . '/../../includes/auth.php',
        'deepseek_api.php' => __DIR__ . '/deepseek_api.php',
        'coach_chat_api.php' => __DIR__ . '/coach_chat_api.php'
    ];
    foreach ($files as $name => $path) {
        if (file_exists($path)) {
            echo '<div class="test-result success">✅ ' . $name . '</div>';
        } else {
            $allGood = false;
            echo '<div class="test-result error">❌ ' . $name . ' не найден: ' . $path . '</div>';
        }
    }
    echo '</div>';
    
    // Тест 3: База данных
    try {
        require_once __DIR__ . '/../lab9/db_config.php';
        $conn = getDBConnection();
        
        echo '<div class="test-card test-success">';
        echo '<div class="test-title">3. База данных</div>';
        echo '<div class="test-result success">✅ Подключение к БД успешно</div>';
        
        // Проверяем наличие новых полей
        $result = $conn->query("SHOW COLUMNS FROM trainers LIKE 'SYSTEM_PROMPT'");
        if ($result->num_rows > 0) {
            echo '<div class="test-result success">✅ Поле SYSTEM_PROMPT существует</div>';
        } else {
            $allGood = false;
            echo '<div class="test-result error">❌ Поле SYSTEM_PROMPT не найдено</div>';
            echo '<div class="test-result warning">Выполните SQL скрипт: labs/lab11/database_update.sql</div>';
        }
        
        $result = $conn->query("SHOW COLUMNS FROM trainers LIKE 'AI_ENABLED'");
        if ($result->num_rows > 0) {
            echo '<div class="test-result success">✅ Поле AI_ENABLED существует</div>';
        } else {
            $allGood = false;
            echo '<div class="test-result error">❌ Поле AI_ENABLED не найдено</div>';
            echo '<div class="test-result warning">Выполните SQL скрипт: labs/lab11/database_update.sql</div>';
        }
        
        closeDBConnection($conn);
        echo '</div>';
    } catch (Exception $e) {
        $allGood = false;
        echo '<div class="test-card test-error">';
        echo '<div class="test-title">3. База данных</div>';
        echo '<div class="test-result error">❌ Ошибка подключения: ' . $e->getMessage() . '</div>';
        echo '</div>';
    }
    
    // Тест 4: PHP версия
    echo '<div class="test-card ' . (version_compare(PHP_VERSION, '7.0.0', '>=') ? 'test-success' : 'test-error') . '">';
    echo '<div class="test-title">4. PHP версия</div>';
    if (version_compare(PHP_VERSION, '7.0.0', '>=')) {
        echo '<div class="test-result success">✅ PHP ' . PHP_VERSION . '</div>';
    } else {
        $allGood = false;
        echo '<div class="test-result error">❌ PHP ' . PHP_VERSION . ' (требуется 7.0+)</div>';
    }
    echo '</div>';
    
    // Тест 5: OpenSSL
    echo '<div class="test-card ' . (extension_loaded('openssl') ? 'test-success' : 'test-warning') . '">';
    echo '<div class="test-title">5. OpenSSL Extension</div>';
    if (extension_loaded('openssl')) {
        echo '<div class="test-result success">✅ OpenSSL установлен</div>';
    } else {
        echo '<div class="test-result warning">⚠️ OpenSSL не установлен (может потребоваться для HTTPS)</div>';
    }
    echo '</div>';
    
    // Итоговый результат
    if ($allGood) {
        echo '<div class="test-card test-success">';
        echo '<div class="test-title">🎉 Все проверки пройдены!</div>';
        echo '<div class="test-result success">Система готова к работе с AI чатом</div>';
        echo '<a href="../../coach.php" class="btn">Перейти к чату с тренером</a>';
        echo '</div>';
    } else {
        echo '<div class="test-card test-error">';
        echo '<div class="test-title">❌ Требуется настройка</div>';
        echo '<div class="test-result error">Исправьте ошибки выше и перезагрузите страницу</div>';
        echo '</div>';
    }
    ?>
    
    <div style="margin-top: 30px; padding: 20px; background: white; border-radius: 8px;">
        <h3>📚 Полезные ссылки:</h3>
        <ul>
            <li><a href="test_api.php">Тест API чата</a></li>
            <li><a href="test_curl.php">Тест CURL</a></li>
            <li><a href="../../admin/">Админ-панель</a></li>
        </ul>
    </div>
</body>
</html>

