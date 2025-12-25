<?php
/**
 * Тестовый файл для диагностики API
 */

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$tests = [];

// Тест 1: Проверка CURL
$tests['curl'] = function_exists('curl_init');

// Тест 2: Проверка сессии
session_start();
$_SESSION['test'] = 'ok';
$tests['session'] = $_SESSION['test'] === 'ok';

// Тест 3: Проверка путей
$tests['paths'] = [
    'db_config' => file_exists(__DIR__ . '/../lab9/db_config.php'),
    'auth' => file_exists(__DIR__ . '/../../includes/auth.php'),
    'deepseek' => file_exists(__DIR__ . '/deepseek_api.php')
];

// Тест 4: Проверка подключения к БД
try {
    require_once __DIR__ . '/../lab9/db_config.php';
    $conn = getDBConnection();
    $tests['database'] = $conn ? true : false;
    if ($conn) {
        closeDBConnection($conn);
    }
} catch (Exception $e) {
    $tests['database'] = false;
    $tests['database_error'] = $e->getMessage();
}

// Тест 5: Проверка авторизации
try {
    require_once __DIR__ . '/../../includes/auth.php';
    $tests['auth_loaded'] = function_exists('isLoggedIn');
} catch (Exception $e) {
    $tests['auth_loaded'] = false;
    $tests['auth_error'] = $e->getMessage();
}

// Тест 6: Проверка DeepSeek API
try {
    require_once __DIR__ . '/deepseek_api.php';
    $tests['deepseek_loaded'] = class_exists('DeepSeekAPI');
} catch (Exception $e) {
    $tests['deepseek_loaded'] = false;
    $tests['deepseek_error'] = $e->getMessage();
}

// Вывод результатов
echo json_encode([
    'success' => true,
    'tests' => $tests,
    'php_version' => PHP_VERSION,
    'current_dir' => __DIR__
], JSON_PRETTY_PRINT);
?>

