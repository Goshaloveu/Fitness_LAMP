<?php
/**
 * API для чата с тренером
 * Обрабатывает запросы на получение и отправку сообщений
 */

// Обработка ошибок - возвращаем JSON вместо HTML
ini_set('display_errors', 0);
error_reporting(E_ALL);

try {
    session_start();
    require_once __DIR__ . '/../lab9/db_config.php';
    require_once __DIR__ . '/../../includes/auth.php';
    require_once __DIR__ . '/deepseek_api.php';

    header('Content-Type: application/json');

    // Проверка авторизации
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'error' => 'Необходима авторизация']);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    $conn = getDBConnection();
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Ошибка инициализации: ' . $e->getMessage()]);
    exit;
}

switch ($action) {
    case 'get_trainer':
        // Получить информацию о тренере пользователя
        $query = "SELECT t.*, u.TRAINER_ID 
                  FROM USERS u 
                  LEFT JOIN TRAINERS t ON u.TRAINER_ID = t.TRAINER_ID 
                  WHERE u.USER_ID = $userId";
        $result = executeQuery($conn, $query);
        $data = $result->fetch_assoc();
        
        if ($data && $data['TRAINER_ID']) {
            echo json_encode([
                'success' => true,
                'has_trainer' => true,
                'trainer' => [
                    'id' => $data['TRAINER_ID'],
                    'name' => $data['NAME'],
                    'surname' => $data['SURNAME'],
                    'patronymic' => $data['PATRONYMIC'],
                    'specialization' => $data['SPECIALIZATION'],
                    'experience' => $data['EXPERIENCE'],
                    'photo_url' => $data['PHOTO_URL'],
                    'description' => $data['DESCRIPTION'],
                    'ai_enabled' => (bool)$data['AI_ENABLED']
                ]
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'has_trainer' => false,
                'message' => 'У вас пока нет назначенного тренера. Обратитесь к администратору сайта.'
            ]);
        }
        break;
        
    case 'get_messages':
        // Получить историю сообщений
        $trainerId = intval($_GET['trainer_id'] ?? 0);
        
        if (!$trainerId) {
            echo json_encode(['success' => false, 'error' => 'Не указан ID тренера']);
            break;
        }
        
        // Проверяем, что тренер назначен пользователю
        $checkQuery = "SELECT TRAINER_ID FROM USERS WHERE USER_ID = $userId";
        $checkResult = executeQuery($conn, $checkQuery);
        $userData = $checkResult->fetch_assoc();
        
        if ($userData['TRAINER_ID'] != $trainerId) {
            echo json_encode(['success' => false, 'error' => 'Доступ запрещен']);
            break;
        }
        
        $query = "SELECT m.*, 
                         u.NAME as USER_NAME, 
                         u.SURNAME as USER_SURNAME,
                         u.AVATAR_FILENAME,
                         t.NAME as TRAINER_NAME,
                         t.SURNAME as TRAINER_SURNAME,
                         t.PHOTO_URL as TRAINER_PHOTO
                  FROM MESSAGES m
                  LEFT JOIN USERS u ON m.USER_ID = u.USER_ID
                  LEFT JOIN TRAINERS t ON m.TRAINER_ID = t.TRAINER_ID
                  WHERE m.USER_ID = $userId AND m.TRAINER_ID = $trainerId
                  ORDER BY m.SENT_AT ASC";
        
        $result = executeQuery($conn, $query);
        $messages = [];
        
        while ($row = $result->fetch_assoc()) {
            $messages[] = [
                'id' => $row['MESSAGE_ID'],
                'text' => $row['MESSAGE_TEXT'],
                'is_from_trainer' => (bool)$row['IS_FROM_TRAINER'],
                'sent_at' => $row['SENT_AT'],
                'sender_name' => $row['IS_FROM_TRAINER'] 
                    ? $row['TRAINER_NAME'] . ' ' . $row['TRAINER_SURNAME']
                    : $row['USER_NAME'] . ' ' . $row['USER_SURNAME'],
                'sender_avatar' => $row['IS_FROM_TRAINER']
                    ? ($row['TRAINER_PHOTO'] ?? 'default.png')
                    : ($row['AVATAR_FILENAME'] ?? 'default.png')
            ];
        }
        
        echo json_encode(['success' => true, 'messages' => $messages]);
        break;
        
    case 'send_message':
        // Отправить сообщение
        $trainerId = intval($_POST['trainer_id'] ?? 0);
        $messageText = trim($_POST['message'] ?? '');
        
        if (!$trainerId || !$messageText) {
            echo json_encode(['success' => false, 'error' => 'Не указаны обязательные параметры']);
            break;
        }
        
        // Проверяем, что тренер назначен пользователю
        $checkQuery = "SELECT TRAINER_ID FROM USERS WHERE USER_ID = $userId";
        $checkResult = executeQuery($conn, $checkQuery);
        $userData = $checkResult->fetch_assoc();
        
        if ($userData['TRAINER_ID'] != $trainerId) {
            echo json_encode(['success' => false, 'error' => 'Доступ запрещен']);
            break;
        }
        
        // Экранируем текст
        $messageText = $conn->real_escape_string($messageText);
        
        // Сохраняем сообщение пользователя
        $query = "INSERT INTO MESSAGES (USER_ID, TRAINER_ID, MESSAGE_TEXT, IS_FROM_TRAINER, IS_READ, SENT_AT) 
                  VALUES ($userId, $trainerId, '$messageText', 0, 1, NOW())";
        
        if (!$conn->query($query)) {
            echo json_encode(['success' => false, 'error' => 'Ошибка сохранения сообщения']);
            break;
        }
        
        $userMessageId = $conn->insert_id;
        
        // Получаем данные тренера для AI
        $trainerQuery = "SELECT * FROM TRAINERS WHERE TRAINER_ID = $trainerId";
        $trainerResult = executeQuery($conn, $trainerQuery);
        $trainerData = $trainerResult->fetch_assoc();
        
        // Проверяем, включен ли AI режим
        if ($trainerData && $trainerData['AI_ENABLED']) {
            try {
                // Получаем историю переписки (последние 20 сообщений для контекста)
                $historyQuery = "SELECT MESSAGE_TEXT, IS_FROM_TRAINER 
                                FROM MESSAGES 
                                WHERE USER_ID = $userId AND TRAINER_ID = $trainerId 
                                ORDER BY SENT_AT DESC 
                                LIMIT 20";
                $historyResult = executeQuery($conn, $historyQuery);
                
                $history = [];
                while ($row = $historyResult->fetch_assoc()) {
                    $history[] = $row;
                }
                $history = array_reverse($history); // Переворачиваем для правильного порядка
                
                // Получаем ответ от AI
                $aiResponse = getTrainerAIResponse($trainerData, $history, $messageText);
                
                if ($aiResponse['success']) {
                    $aiMessage = $conn->real_escape_string($aiResponse['message']);
                    
                    // Сохраняем ответ тренера
                    $aiQuery = "INSERT INTO MESSAGES (USER_ID, TRAINER_ID, MESSAGE_TEXT, IS_FROM_TRAINER, IS_READ, SENT_AT) 
                               VALUES ($userId, $trainerId, '$aiMessage', 1, 0, NOW())";
                    
                    if ($conn->query($aiQuery)) {
                        $trainerMessageId = $conn->insert_id;
                        
                        echo json_encode([
                            'success' => true,
                            'user_message_id' => $userMessageId,
                            'trainer_message_id' => $trainerMessageId,
                            'trainer_response' => $aiResponse['message']
                        ]);
                    } else {
                        echo json_encode([
                            'success' => true,
                            'user_message_id' => $userMessageId,
                            'warning' => 'Сообщение отправлено, но ответ тренера не сохранен'
                        ]);
                    }
                } else {
                    // AI не ответил - сохраняем автоматический ответ
                    $fallbackMessage = "Извините, я временно недоступен. Ваше сообщение получено, я отвечу как можно скорее!";
                    $fallbackMessage = $conn->real_escape_string($fallbackMessage);
                    
                    $fallbackQuery = "INSERT INTO MESSAGES (USER_ID, TRAINER_ID, MESSAGE_TEXT, IS_FROM_TRAINER, IS_READ, SENT_AT) 
                                     VALUES ($userId, $trainerId, '$fallbackMessage', 1, 0, NOW())";
                    $conn->query($fallbackQuery);
                    
                    echo json_encode([
                        'success' => true,
                        'user_message_id' => $userMessageId,
                        'warning' => 'Сообщение отправлено. AI временно недоступен.',
                        'ai_error' => $aiResponse['error'] ?? 'Неизвестная ошибка AI',
                        'ai_response' => $aiResponse['response'] ?? null
                    ]);
                }
            } catch (Exception $e) {
                // Ошибка при работе с AI
                $errorMessage = "Извините, возникла техническая проблема. Ваше сообщение сохранено, я отвечу позже.";
                $errorMessage = $conn->real_escape_string($errorMessage);
                
                $errorQuery = "INSERT INTO MESSAGES (USER_ID, TRAINER_ID, MESSAGE_TEXT, IS_FROM_TRAINER, IS_READ, SENT_AT) 
                              VALUES ($userId, $trainerId, '$errorMessage', 1, 0, NOW())";
                $conn->query($errorQuery);
                
                echo json_encode([
                    'success' => true,
                    'user_message_id' => $userMessageId,
                    'warning' => 'Ошибка AI: ' . $e->getMessage()
                ]);
            }
        } else {
            // AI отключен, просто возвращаем успех
            echo json_encode([
                'success' => true,
                'user_message_id' => $userMessageId,
                'message' => 'Сообщение отправлено. Тренер ответит позже.',
                'ai_disabled' => true
            ]);
        }
        break;
        
    case 'mark_read':
        // Отметить сообщения как прочитанные
        $trainerId = intval($_POST['trainer_id'] ?? 0);
        
        if (!$trainerId) {
            echo json_encode(['success' => false, 'error' => 'Не указан ID тренера']);
            break;
        }
        
        $query = "UPDATE MESSAGES 
                  SET IS_READ = 1 
                  WHERE USER_ID = $userId 
                  AND TRAINER_ID = $trainerId 
                  AND IS_FROM_TRAINER = 1 
                  AND IS_READ = 0";
        
        if ($conn->query($query)) {
            echo json_encode(['success' => true, 'marked' => $conn->affected_rows]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Ошибка обновления']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Неизвестное действие']);
        break;
}

closeDBConnection($conn);

// Глобальная обработка ошибок
set_exception_handler(function($e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false, 
        'error' => 'Критическая ошибка: ' . $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
});
?>

