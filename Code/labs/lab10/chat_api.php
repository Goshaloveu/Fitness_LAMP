<?php
/**
 * API для чата
 * Обрабатывает получение и отправку сообщений
 */

header('Content-Type: application/json');

require_once '../../includes/auth.php';
require_once '../../labs/lab9/db_config.php';

// Проверка авторизации
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Требуется авторизация']);
    exit;
}

$current_user = getCurrentUser();
$conn = getDBConnection();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ============ ПОЛУЧЕНИЕ СООБЩЕНИЙ ============
if ($action === 'get_messages') {
    $last_id = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;
    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
    
    $query = "SELECT cm.*, u.SURNAME, u.NAME, u.AVATAR_FILENAME
              FROM chat_messages cm
              JOIN users u ON cm.USER_ID = u.USER_ID";
    
    // Добавляем условие поиска
    if ($search !== '') {
        $query .= " WHERE cm.MESSAGE_TEXT LIKE '%$search%'";
        if ($last_id > 0) {
            $query .= " AND cm.MESSAGE_ID > $last_id";
        }
    } else if ($last_id > 0) {
        $query .= " WHERE cm.MESSAGE_ID > $last_id";
    }
    
    $query .= " ORDER BY cm.SENT_AT ASC, cm.MESSAGE_ID ASC";
    
    // Если это не поиск и last_id = 0, ограничиваем последними 50 сообщениями
    if ($search === '' && $last_id === 0) {
        $query .= " LIMIT 50";
    }
    
    $result = $conn->query($query);
    
    $messages = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $messages[] = [
                'message_id' => (int)$row['MESSAGE_ID'],
                'user_id' => (int)$row['USER_ID'],
                'surname' => $row['SURNAME'],
                'name' => $row['NAME'],
                'avatar_filename' => $row['AVATAR_FILENAME'],
                'message_text' => $row['MESSAGE_TEXT'],
                'sent_at' => $row['SENT_AT']
            ];
        }
    }
    
    closeDBConnection($conn);
    
    echo json_encode([
        'success' => true,
        'messages' => $messages,
        'count' => count($messages)
    ]);
    exit;
}

// ============ ОТПРАВКА СООБЩЕНИЯ ============
if ($action === 'send_message' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    if ($message === '') {
        echo json_encode(['success' => false, 'error' => 'Сообщение не может быть пустым']);
        exit;
    }
    
    if (mb_strlen($message) > 500) {
        echo json_encode(['success' => false, 'error' => 'Сообщение слишком длинное (максимум 500 символов)']);
        exit;
    }
    
    $user_id = $current_user['id'];
    $message_escaped = $conn->real_escape_string($message);
    
    $query = "INSERT INTO chat_messages (USER_ID, MESSAGE_TEXT) VALUES ($user_id, '$message_escaped')";
    
    if ($conn->query($query)) {
        $message_id = $conn->insert_id;
        closeDBConnection($conn);
        
        echo json_encode([
            'success' => true,
            'message_id' => $message_id,
            'message' => 'Сообщение отправлено'
        ]);
    } else {
        closeDBConnection($conn);
        echo json_encode(['success' => false, 'error' => 'Ошибка при сохранении сообщения: ' . $conn->error]);
    }
    exit;
}

// Неизвестное действие
closeDBConnection($conn);
echo json_encode(['success' => false, 'error' => 'Неизвестное действие']);
?>

