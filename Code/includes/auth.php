<?php
/**
 * Система авторизации
 */

// Начинаем сессию если еще не начата и headers не отправлены
if (session_status() === PHP_SESSION_NONE) {
    if (!headers_sent()) {
        session_start();
    }
}

/**
 * Проверка, авторизован ли пользователь
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Получение данных текущего пользователя
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
        'surname' => $_SESSION['user_surname'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'is_admin' => $_SESSION['is_admin'] ?? false,
        'avatar' => $_SESSION['user_avatar'] ?? 'default.png'
    ];
}

/**
 * Авторизация пользователя
 */
function loginUser($email, $password) {
    require_once __DIR__ . '/../labs/lab9/db_config.php';
    
    $conn = getDBConnection();
    $email = $conn->real_escape_string($email);
    
    $query = "SELECT * FROM users WHERE EMAIL = '$email'";
    $result = executeQuery($conn, $query);
    $user = $result->fetch_assoc();
    
    closeDBConnection($conn);
    
    if ($user && password_verify($password, $user['PASSWORD_HASH'])) {
        $_SESSION['user_id'] = $user['USER_ID'];
        $_SESSION['user_name'] = $user['NAME'];
        $_SESSION['user_surname'] = $user['SURNAME'];
        $_SESSION['user_email'] = $user['EMAIL'];
        $_SESSION['is_admin'] = (bool)$user['IS_ADMIN'];
        $_SESSION['user_avatar'] = $user['AVATAR_FILENAME'] ?? 'default.png';
        
        // Обновляем время последнего входа
        $conn = getDBConnection();
        $user_id = $user['USER_ID'];
        $conn->query("UPDATE users SET LAST_LOGIN = NOW() WHERE USER_ID = $user_id");
        closeDBConnection($conn);
        
        return true;
    }
    
    return false;
}

/**
 * Регистрация нового пользователя
 */
function registerUser($surname, $name, $patronymic, $email, $password, $phone = '') {
    require_once __DIR__ . '/../labs/lab9/db_config.php';
    
    $conn = getDBConnection();
    
    // Проверка, существует ли уже пользователь с таким email
    $email_check = $conn->real_escape_string($email);
    $check_query = "SELECT USER_ID FROM users WHERE EMAIL = '$email_check'";
    $check_result = executeQuery($conn, $check_query);
    
    if ($check_result->num_rows > 0) {
        closeDBConnection($conn);
        return ['success' => false, 'error' => 'Пользователь с таким email уже существует'];
    }
    
    // Создание пользователя
    $surname = $conn->real_escape_string($surname);
    $name = $conn->real_escape_string($name);
    $patronymic = $conn->real_escape_string($patronymic);
    $phone = $conn->real_escape_string($phone);
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $query = "INSERT INTO users (SURNAME, NAME, PATRONYMIC, EMAIL, PASSWORD_HASH, PHONE, IS_ADMIN) 
              VALUES ('$surname', '$name', '$patronymic', '$email_check', '$password_hash', '$phone', 0)";
    
    if ($conn->query($query)) {
        $user_id = $conn->insert_id;
        closeDBConnection($conn);
        
        // Автоматически авторизуем пользователя после регистрации
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_surname'] = $surname;
        $_SESSION['user_email'] = $email;
        $_SESSION['is_admin'] = false;
        $_SESSION['user_avatar'] = 'default.png';
        
        return ['success' => true];
    } else {
        $error = $conn->error;
        closeDBConnection($conn);
        return ['success' => false, 'error' => $error];
    }
}

/**
 * Выход из системы
 */
function logoutUser() {
    session_unset();
    session_destroy();
}

/**
 * Проверка, является ли пользователь администратором
 */
function isAdmin() {
    return isLoggedIn() && ($_SESSION['is_admin'] ?? false);
}
?>

