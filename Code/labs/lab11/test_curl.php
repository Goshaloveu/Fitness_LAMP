<?php
// Тестовый файл для проверки CURL
header('Content-Type: application/json');

if (function_exists('curl_version')) {
    $version = curl_version();
    echo json_encode([
        'success' => true,
        'curl_enabled' => true,
        'version' => $version['version'],
        'ssl_version' => $version['ssl_version']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'curl_enabled' => false,
        'error' => 'CURL не установлен или отключен в PHP'
    ]);
}
?>

