<?php
/**
 * Конфигурация подключения к базе данных
 * Лабораторная работа 9
 */

// Параметры подключения к БД (можно переопределить через переменные окружения)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'new_base');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Функция для получения подключения к БД
 * @return mysqli|false
 */
function getDBConnection() {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($mysqli->connect_error) {
        die('Ошибка подключения к БД (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
    }
    
    $mysqli->set_charset(DB_CHARSET);
    
    return $mysqli;
}

/**
 * Функция для безопасного выполнения запроса
 * @param mysqli $conn Подключение к БД
 * @param string $query SQL запрос
 * @return mysqli_result|bool
 */
function executeQuery($conn, $query) {
    $result = $conn->query($query);
    
    if (!$result) {
        error_log("SQL Error: " . $conn->error);
        return false;
    }
    
    return $result;
}

/**
 * Функция для получения всех строк результата
 * @param mysqli_result $result
 * @return array
 */
function fetchAllRows($result) {
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

/**
 * Закрытие соединения с БД
 * @param mysqli $conn
 */
function closeDBConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}
?>

