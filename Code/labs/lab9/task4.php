<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 4 - CRUD фитнес-таблицы</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <?php include 'workout_form_styles.php'; ?>
    <style>
        /* Глобальные стили для предотвращения выезда контента */
        * {
            box-sizing: border-box;
        }
        .content-area {
            max-width: 100%;
            overflow-x: hidden;
        }
        .sidebar {
            max-width: 100%;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .ad-block {
            max-width: 100%;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .ad-block h3,
        .ad-block p {
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .crud-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin: 20px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .crud-section h2 {
            color: #0277BD;
            margin-bottom: 20px;
            border-bottom: 3px solid #29B6F6;
            padding-bottom: 10px;
        }
        .table-selector {
            background: #F5F5F5;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        .table-btn {
            background: white;
            border: 2px solid #0277BD;
            color: #0277BD;
            padding: 12px 20px;
            margin: 5px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            display: inline-block;
            text-decoration: none;
        }
        .table-btn:hover, .table-btn.active {
            background: #0277BD;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(2, 119, 189, 0.3);
        }
        .form-container {
            background: #E3F2FD;
            padding: 25px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .form-row {
            margin: 15px 0;
        }
        .form-row label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #0277BD;
        }
        .form-row input,
        .form-row select,
        .form-row textarea {
            width: 100%;
            max-width: 600px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }
        .form-row textarea {
            min-height: 100px;
            resize: vertical;
        }
        .form-row input:focus,
        .form-row select:focus,
        .form-row textarea:focus {
            outline: none;
            border-color: #29B6F6;
            box-shadow: 0 0 0 3px rgba(41, 182, 246, 0.1);
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0277BD 0%, #01579B 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(2, 119, 189, 0.4);
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
            table-layout: auto;
        }
        .data-table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .data-table thead {
            background: linear-gradient(135deg, #0277BD 0%, #01579B 100%);
            color: white;
        }
        .data-table th {
            padding: 12px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 0.85em;
        }
        .data-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.85em;
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 200px;
        }
        .data-table tbody tr:hover {
            background: #E3F2FD;
        }
        .action-btn {
            padding: 5px 10px;
            margin: 0 2px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8em;
            transition: all 0.2s;
        }
        .btn-edit {
            background: #FFC107;
            color: #333;
        }
        .btn-edit:hover {
            background: #FFB300;
        }
        .btn-delete {
            background: #F44336;
            color: white;
        }
        .btn-delete:hover {
            background: #D32F2F;
        }
        
        /* Модальное окно */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .close-modal {
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #666;
        }
        .close-modal:hover {
            color: #000;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            font-weight: 500;
        }
        .message-success {
            background: #C8E6C9;
            border-left: 4px solid #4CAF50;
            color: #2E7D32;
        }
        .message-error {
            background: #FFCDD2;
            border-left: 4px solid #F44336;
            color: #C62828;
        }
        .info-text {
            font-size: 0.85em;
            color: #666;
            margin-top: 5px;
        }
        .preview-text {
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        /* Адаптив для планшетов */
        @media (max-width: 768px) {
            .crud-section {
                padding: 20px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .form-row input,
            .form-row select,
            .form-row textarea {
                max-width: 100%;
            }
            
            .data-table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .data-table {
                min-width: 800px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn-primary {
                width: 100%;
            }
        }
        
        /* Адаптив для мобильных устройств */
        @media (max-width: 480px) {
            .page-title {
                font-size: 1.8rem;
            }
            
            .crud-section {
                padding: 15px;
            }
            
            .crud-section h2 {
                font-size: 1.5rem;
            }
            
            .table-selector {
                padding: 15px;
            }
            
            .table-selector h3 {
                font-size: 1rem;
                margin-bottom: 10px;
            }
            
            .table-btn {
                padding: 10px 15px;
                margin: 3px;
                font-size: 0.85rem;
                display: inline-block;
            }
            
            .form-container {
                padding: 15px;
            }
            
            .form-container h3 {
                font-size: 1.1rem;
            }
            
            .form-row {
                margin: 12px 0;
            }
            
            .form-row label {
                font-size: 0.9rem;
            }
            
            .form-row input,
            .form-row select,
            .form-row textarea {
                padding: 10px;
                font-size: 0.9rem;
            }
            
            .data-table {
                min-width: 700px;
                font-size: 0.75em;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 5px;
            }
            
            .action-btn {
                padding: 4px 8px;
                font-size: 0.75em;
                margin: 2px 1px;
            }
            
            .btn-primary {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
            
            .message {
                padding: 12px;
                font-size: 0.9rem;
            }
            
            .modal-content {
                width: 95%;
                padding: 20px;
                margin: 5% auto;
            }
            
            .modal-header h2 {
                font-size: 1.3rem;
            }
            
            .preview-text {
                max-width: 150px;
            }
        }
    </style>
</head>
<body>
    <?php 
    include '../../includes/header.php';
    include '../../includes/nav.php';
    require_once 'db_config.php';
    
    // Обработка действий
    $message = '';
    $message_type = '';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $conn = getDBConnection();
        $table = $_POST['table'] ?? '';
        $action = $_POST['action'] ?? '';
        
        try {
            // Добавление тренировки
            if ($table === 'workouts' && $action === 'add') {
                $workout_name = $conn->real_escape_string($_POST['workout_name']);
                $duration = (int)$_POST['duration'];
                $workout_type = $conn->real_escape_string($_POST['workout_type']);
                $difficulty_level = $conn->real_escape_string($_POST['difficulty_level']);
                $target_muscles = $conn->real_escape_string($_POST['target_muscles']);
                $intensity = (int)$_POST['intensity'];
                $description = $conn->real_escape_string($_POST['description']);
                $category_id = (int)$_POST['category_id'];
                $trainer_id = (int)$_POST['trainer_id'];
                $color_tag = $conn->real_escape_string($_POST['color_tag']);
                
                $query = "INSERT INTO WORKOUTS 
                         (WORKOUT_NAME, DURATION, WORKOUT_TYPE, DIFFICULTY_LEVEL, TARGET_MUSCLES, 
                          INTENSITY, DESCRIPTION, CATEGORY_ID, TRAINER_ID, COLOR_TAG) 
                         VALUES ('$workout_name', $duration, '$workout_type', '$difficulty_level', 
                                '$target_muscles', $intensity, '$description', $category_id, 
                                $trainer_id, '$color_tag')";
                
                if ($conn->query($query)) {
                    $message = "✅ Тренировка успешно добавлена!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление поста в блог
            if ($table === 'blog' && $action === 'add') {
                $title = $conn->real_escape_string($_POST['title']);
                $content = $conn->real_escape_string($_POST['content']);
                $author_id = (int)$_POST['author_id'];
                $category = $conn->real_escape_string($_POST['category']);
                $preview_text = $conn->real_escape_string($_POST['preview_text']);
                
                $query = "INSERT INTO BLOG_POSTS 
                         (TITLE, CONTENT, AUTHOR_ID, CATEGORY, PREVIEW_TEXT) 
                         VALUES ('$title', '$content', $author_id, '$category', '$preview_text')";
                
                if ($conn->query($query)) {
                    $message = "✅ Пост успешно добавлен в блог!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление тренера
            if ($table === 'trainers' && $action === 'add') {
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $patronymic = $conn->real_escape_string($_POST['patronymic']);
                $specialization = $conn->real_escape_string($_POST['specialization']);
                $experience = (int)$_POST['experience'];
                $phone = $conn->real_escape_string($_POST['phone']);
                $email = $conn->real_escape_string($_POST['email']);
                $description = $conn->real_escape_string($_POST['description']);
                
                $query = "INSERT INTO TRAINERS 
                         (SURNAME, NAME, PATRONYMIC, SPECIALIZATION, EXPERIENCE, PHONE, EMAIL, DESCRIPTION) 
                         VALUES ('$surname', '$name', '$patronymic', '$specialization', $experience, 
                                '$phone', '$email', '$description')";
                
                if ($conn->query($query)) {
                    $message = "✅ Тренер успешно добавлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление пользователя
            if ($table === 'users' && $action === 'add') {
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $patronymic = $conn->real_escape_string($_POST['patronymic']);
                $email = $conn->real_escape_string($_POST['email']);
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $phone = $conn->real_escape_string($_POST['phone']);
                $is_admin = isset($_POST['is_admin']) ? 1 : 0;
                $trainer_id = !empty($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : 'NULL';
                
                $query = "INSERT INTO USERS 
                         (SURNAME, NAME, PATRONYMIC, EMAIL, PASSWORD_HASH, PHONE, IS_ADMIN, TRAINER_ID) 
                         VALUES ('$surname', '$name', '$patronymic', '$email', '$password', '$phone', $is_admin, $trainer_id)";
                
                if ($conn->query($query)) {
                    $message = "✅ Пользователь успешно добавлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление категории тренировок
            if ($table === 'categories' && $action === 'add') {
                $category_name = $conn->real_escape_string($_POST['category_name']);
                $description = $conn->real_escape_string($_POST['description']);
                $color_code = $conn->real_escape_string($_POST['color_code']);
                
                $query = "INSERT INTO WORKOUT_CATEGORIES (CATEGORY_NAME, DESCRIPTION, COLOR_CODE) 
                         VALUES ('$category_name', '$description', '$color_code')";
                
                if ($conn->query($query)) {
                    $message = "✅ Категория успешно добавлена!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление комментария
            if ($table === 'comments' && $action === 'add') {
                $post_id = (int)$_POST['post_id'];
                $user_id = (int)$_POST['user_id'];
                $comment_text = $conn->real_escape_string($_POST['comment_text']);
                
                $query = "INSERT INTO BLOG_COMMENTS (POST_ID, USER_ID, COMMENT_TEXT) 
                         VALUES ($post_id, $user_id, '$comment_text')";
                
                if ($conn->query($query)) {
                    $message = "✅ Комментарий успешно добавлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление сообщения
            if ($table === 'messages' && $action === 'add') {
                $user_id = (int)$_POST['user_id'];
                $trainer_id = (int)$_POST['trainer_id'];
                $message_text = $conn->real_escape_string($_POST['message_text']);
                $is_from_trainer = isset($_POST['is_from_trainer']) ? 1 : 0;
                
                $query = "INSERT INTO MESSAGES (USER_ID, TRAINER_ID, MESSAGE_TEXT, IS_FROM_TRAINER) 
                         VALUES ($user_id, $trainer_id, '$message_text', $is_from_trainer)";
                
                if ($conn->query($query)) {
                    $message = "✅ Сообщение успешно добавлено!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // ============ ОБНОВЛЕНИЕ ЗАПИСЕЙ ============
            
            // Обновление тренировки
            if ($table === 'workouts' && $action === 'update') {
                $id = (int)$_POST['id'];
                $workout_name = $conn->real_escape_string($_POST['workout_name']);
                $duration = (int)$_POST['duration'];
                $workout_type = $conn->real_escape_string($_POST['workout_type']);
                $difficulty_level = $conn->real_escape_string($_POST['difficulty_level']);
                $target_muscles = $conn->real_escape_string($_POST['target_muscles']);
                $intensity = (int)$_POST['intensity'];
                $description = $conn->real_escape_string($_POST['description']);
                $category_id = (int)$_POST['category_id'];
                $trainer_id = (int)$_POST['trainer_id'];
                $color_tag = $conn->real_escape_string($_POST['color_tag']);
                
                $query = "UPDATE WORKOUTS SET 
                         WORKOUT_NAME='$workout_name', DURATION=$duration, WORKOUT_TYPE='$workout_type',
                         DIFFICULTY_LEVEL='$difficulty_level', TARGET_MUSCLES='$target_muscles', INTENSITY=$intensity,
                         DESCRIPTION='$description', CATEGORY_ID=$category_id, TRAINER_ID=$trainer_id, COLOR_TAG='$color_tag'
                         WHERE WORKOUT_ID=$id";
                
                if ($conn->query($query)) {
                    $message = "✅ Тренировка успешно обновлена!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Обновление поста в блоге
            if ($table === 'blog' && $action === 'update') {
                $id = (int)$_POST['id'];
                $title = $conn->real_escape_string($_POST['title']);
                $content = $conn->real_escape_string($_POST['content']);
                $author_id = (int)$_POST['author_id'];
                $category = $conn->real_escape_string($_POST['category']);
                $preview_text = $conn->real_escape_string($_POST['preview_text']);
                
                $query = "UPDATE BLOG_POSTS SET 
                         TITLE='$title', CONTENT='$content', AUTHOR_ID=$author_id,
                         CATEGORY='$category', PREVIEW_TEXT='$preview_text'
                         WHERE POST_ID=$id";
                
                if ($conn->query($query)) {
                    $message = "✅ Пост успешно обновлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Обновление тренера
            if ($table === 'trainers' && $action === 'update') {
                $id = (int)$_POST['id'];
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $patronymic = $conn->real_escape_string($_POST['patronymic']);
                $specialization = $conn->real_escape_string($_POST['specialization']);
                $experience = (int)$_POST['experience'];
                $phone = $conn->real_escape_string($_POST['phone']);
                $email = $conn->real_escape_string($_POST['email']);
                $description = $conn->real_escape_string($_POST['description']);
                
                $query = "UPDATE TRAINERS SET 
                         SURNAME='$surname', NAME='$name', PATRONYMIC='$patronymic',
                         SPECIALIZATION='$specialization', EXPERIENCE=$experience, PHONE='$phone',
                         EMAIL='$email', DESCRIPTION='$description'
                         WHERE TRAINER_ID=$id";
                
                if ($conn->query($query)) {
                    $message = "✅ Тренер успешно обновлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Обновление пользователя
            if ($table === 'users' && $action === 'update') {
                $id = (int)$_POST['id'];
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $patronymic = $conn->real_escape_string($_POST['patronymic']);
                $email = $conn->real_escape_string($_POST['email']);
                $phone = $conn->real_escape_string($_POST['phone']);
                $is_admin = isset($_POST['is_admin']) ? 1 : 0;
                $trainer_id = !empty($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : 'NULL';
                
                // Обновляем пароль только если он указан
                if (!empty($_POST['password'])) {
                    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $query = "UPDATE USERS SET 
                             SURNAME='$surname', NAME='$name', PATRONYMIC='$patronymic',
                             EMAIL='$email', PASSWORD_HASH='$password_hash', PHONE='$phone',
                             IS_ADMIN=$is_admin, TRAINER_ID=$trainer_id
                             WHERE USER_ID=$id";
                } else {
                    $query = "UPDATE USERS SET 
                             SURNAME='$surname', NAME='$name', PATRONYMIC='$patronymic',
                             EMAIL='$email', PHONE='$phone', IS_ADMIN=$is_admin, TRAINER_ID=$trainer_id
                             WHERE USER_ID=$id";
                }
                
                if ($conn->query($query)) {
                    $message = "✅ Пользователь успешно обновлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Обновление категории
            if ($table === 'categories' && $action === 'update') {
                $id = (int)$_POST['id'];
                $category_name = $conn->real_escape_string($_POST['category_name']);
                $description = $conn->real_escape_string($_POST['description']);
                $color_code = $conn->real_escape_string($_POST['color_code']);
                
                $query = "UPDATE WORKOUT_CATEGORIES SET 
                         CATEGORY_NAME='$category_name', DESCRIPTION='$description', COLOR_CODE='$color_code'
                         WHERE CATEGORY_ID=$id";
                
                if ($conn->query($query)) {
                    $message = "✅ Категория успешно обновлена!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Обновление комментария
            if ($table === 'comments' && $action === 'update') {
                $id = (int)$_POST['id'];
                $post_id = (int)$_POST['post_id'];
                $user_id = (int)$_POST['user_id'];
                $comment_text = $conn->real_escape_string($_POST['comment_text']);
                
                $query = "UPDATE BLOG_COMMENTS SET 
                         POST_ID=$post_id, USER_ID=$user_id, COMMENT_TEXT='$comment_text'
                         WHERE COMMENT_ID=$id";
                
                if ($conn->query($query)) {
                    $message = "✅ Комментарий успешно обновлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Обновление сообщения
            if ($table === 'messages' && $action === 'update') {
                $id = (int)$_POST['id'];
                $user_id = (int)$_POST['user_id'];
                $trainer_id = (int)$_POST['trainer_id'];
                $message_text = $conn->real_escape_string($_POST['message_text']);
                $is_from_trainer = isset($_POST['is_from_trainer']) ? 1 : 0;
                
                $query = "UPDATE MESSAGES SET 
                         USER_ID=$user_id, TRAINER_ID=$trainer_id, MESSAGE_TEXT='$message_text',
                         IS_FROM_TRAINER=$is_from_trainer
                         WHERE MESSAGE_ID=$id";
                
                if ($conn->query($query)) {
                    $message = "✅ Сообщение успешно обновлено!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Удаление записей
            if ($action === 'delete') {
                $id = (int)$_POST['id'];
                $tables = [
                    'workouts' => ['table' => 'WORKOUTS', 'id_field' => 'WORKOUT_ID'],
                    'blog' => ['table' => 'BLOG_POSTS', 'id_field' => 'POST_ID'],
                    'trainers' => ['table' => 'TRAINERS', 'id_field' => 'TRAINER_ID'],
                    'users' => ['table' => 'USERS', 'id_field' => 'USER_ID'],
                    'categories' => ['table' => 'WORKOUT_CATEGORIES', 'id_field' => 'CATEGORY_ID'],
                    'comments' => ['table' => 'BLOG_COMMENTS', 'id_field' => 'COMMENT_ID'],
                    'messages' => ['table' => 'MESSAGES', 'id_field' => 'MESSAGE_ID']
                ];
                
                if (isset($tables[$table])) {
                    $table_name = $tables[$table]['table'];
                    $id_field = $tables[$table]['id_field'];
                    $query = "DELETE FROM $table_name WHERE $id_field = $id";
                    
                    if ($conn->query($query)) {
                        $message = "✅ Запись успешно удалена!";
                        $message_type = 'success';
                    } else {
                        throw new Exception($conn->error);
                    }
                }
            }
            
        } catch (Exception $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        
        closeDBConnection($conn);
    }
    
    $selected_table = $_GET['table'] ?? 'workouts';
    ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Задание 4: CRUD операции с фитнес-таблицами</h1>
            
            
            <?php if ($message): ?>
                <div class="message message-<?= $message_type ?>"><?= $message ?></div>
            <?php endif; ?>

            <!-- Выбор таблицы -->
            <div class="table-selector">
                <h3 style="margin-bottom: 15px; color: #0277BD;">Выберите раздел:</h3>
                <a href="?table=workouts" class="table-btn <?= $selected_table === 'workouts' ? 'active' : '' ?>">💪 Тренировки</a>
                <a href="?table=blog" class="table-btn <?= $selected_table === 'blog' ? 'active' : '' ?>">📝 Блог</a>
                <a href="?table=trainers" class="table-btn <?= $selected_table === 'trainers' ? 'active' : '' ?>">👨‍🏫 Тренеры</a>
                <a href="?table=users" class="table-btn <?= $selected_table === 'users' ? 'active' : '' ?>">👥 Пользователи</a>
                <a href="?table=categories" class="table-btn <?= $selected_table === 'categories' ? 'active' : '' ?>">📁 Категории</a>
                <a href="?table=comments" class="table-btn <?= $selected_table === 'comments' ? 'active' : '' ?>">💬 Комментарии</a>
                <a href="?table=messages" class="table-btn <?= $selected_table === 'messages' ? 'active' : '' ?>">✉️ Сообщения</a>
            </div>

            <?php
            $conn = getDBConnection();
            
            // ============ ТРЕНИРОВКИ ============
            if ($selected_table === 'workouts'): ?>
                <div class="crud-section">
                    <h2>💪 Управление тренировками</h2>
                    
                    <div class="form-container">
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="workouts">
                            <input type="hidden" name="action" value="add">
                            
                            <!-- Секция: Основная информация -->
                            <div class="form-section">
                                <h3>Основная информация</h3>
                                
                                <div class="form-row">
                                    <label for="workout_name">Название тренировки <span class="required">*</span></label>
                                    <input type="text" id="workout_name" name="workout_name" 
                                           placeholder="Например: Утренняя силовая тренировка" required>
                                    <div class="info-text">Введите краткое и понятное название</div>
                                </div>

                                <div class="form-row">
                                    <label for="duration">Длительность (минуты) <span class="required">*</span></label>
                                    <input type="number" id="duration" name="duration" 
                                           min="5" max="180" value="30" required>
                                    <div class="info-text">От 5 до 180 минут</div>
                                </div>

                                <div class="form-row">
                                    <label for="description">Описание <span class="required">*</span></label>
                                    <textarea id="description" name="description" required 
                                              placeholder="Подробное описание программы тренировки..."></textarea>
                                    <div class="info-text">Опишите программу тренировки</div>
                                </div>
                            </div>

                            <!-- Секция: Характеристики тренировки -->
                            <div class="form-section">
                                <h3>Характеристики тренировки</h3>
                                
                                <div class="form-row">
                                    <label>Тип тренировки <span class="required">*</span></label>
                                    <div class="radio-group">
                                        <div class="radio-item">
                                            <input type="radio" id="type_strength" name="workout_type" 
                                                   value="Силовая тренировка" required>
                                            <label for="type_strength">🏋️ Силовая тренировка</label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" id="type_cardio" name="workout_type" 
                                                   value="Кардио тренировка">
                                            <label for="type_cardio">🏃 Кардио тренировка</label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" id="type_stretch" name="workout_type" 
                                                   value="Растяжка и гибкость">
                                            <label for="type_stretch">🧘 Растяжка и гибкость</label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" id="type_hiit" name="workout_type" 
                                                   value="HIIT тренировка">
                                            <label for="type_hiit">⚡ HIIT тренировка</label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" id="type_mixed" name="workout_type" 
                                                   value="Комбинированная тренировка">
                                            <label for="type_mixed">🔥 Комбинированная</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <label for="difficulty_level">Уровень сложности <span class="required">*</span></label>
                                    <select id="difficulty_level" name="difficulty_level" required>
                                        <option value="">Выберите уровень...</option>
                                        <option value="Начальный">Начальный - для новичков</option>
                                        <option value="Средний" selected>Средний - базовый уровень</option>
                                        <option value="Продвинутый">Продвинутый - для опытных</option>
                                        <option value="Профессиональный">Профессиональный - максимальная нагрузка</option>
                                    </select>
                                </div>

                                <div class="form-row">
                                    <label for="target_muscles">Целевые группы мышц <span class="required">*</span></label>
                                    <input type="text" id="target_muscles" name="target_muscles" required 
                                           placeholder="Например: Грудь, Руки, Плечи">
                                    <div class="info-text">Укажите через запятую</div>
                                </div>

                                <div class="form-row">
                                    <label for="intensity">Интенсивность тренировки <span class="required">*</span></label>
                                    <div class="range-container">
                                        <input type="range" id="intensity" name="intensity" 
                                               min="1" max="10" value="5" required
                                               oninput="document.getElementById('intensity_value').textContent = this.value">
                                        <div class="range-value" id="intensity_value">5</div>
                                    </div>
                                    <div class="info-text">От 1 (легкая) до 10 (максимальная)</div>
                                </div>
                            </div>

                            <!-- Секция: Дополнительные параметры -->
                            <div class="form-section">
                                <h3>Дополнительные параметры</h3>
                                
                                <div class="form-row">
                                    <label for="category_id">Категория <span class="required">*</span></label>
                                    <select id="category_id" name="category_id" required>
                                        <option value="">Выберите категорию...</option>
                                        <?php
                                        $result = $conn->query("SELECT * FROM WORKOUT_CATEGORIES ORDER BY CATEGORY_NAME");
                                        while ($row = $result->fetch_assoc()):
                                        ?>
                                            <option value="<?= $row['CATEGORY_ID'] ?>">
                                                <?= htmlspecialchars($row['CATEGORY_NAME']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-row">
                                    <label for="trainer_id">Тренер <span class="required">*</span></label>
                                    <select id="trainer_id" name="trainer_id" required>
                                        <option value="">Выберите тренера...</option>
                                        <?php
                                        $result = $conn->query("SELECT * FROM TRAINERS ORDER BY SURNAME");
                                        while ($row = $result->fetch_assoc()):
                                        ?>
                                            <option value="<?= $row['TRAINER_ID'] ?>">
                                                <?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-row">
                                    <label for="color_tag">Цвет метки <span class="required">*</span></label>
                                    <div class="color-picker-container">
                                        <input type="color" id="color_tag" name="color_tag" value="#29B6F6">
                                        <div class="color-preview" id="color_preview" style="background: #29B6F6;">Предпросмотр</div>
                                    </div>
                                    <div class="info-text">Выберите цвет для карточки тренировки</div>
                                </div>
                            </div>
                            
                            <button type="submit" class="submit-btn">✅ Создать тренировку</button>
                        </form>
                        
                        <script>
                            document.getElementById('color_tag').addEventListener('input', function() {
                                document.getElementById('color_preview').style.background = this.value;
                            });
                        </script>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список тренировок</h3>
                    <?php
                    $result = $conn->query("SELECT w.*, c.CATEGORY_NAME, t.SURNAME, t.NAME as TRAINER_NAME 
                                           FROM WORKOUTS w 
                                           LEFT JOIN WORKOUT_CATEGORIES c ON w.CATEGORY_ID = c.CATEGORY_ID
                                           LEFT JOIN TRAINERS t ON w.TRAINER_ID = t.TRAINER_ID
                                           ORDER BY w.CREATED_DATE DESC");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название</th>
                                <th>Длительность</th>
                                <th>Тип</th>
                                <th>Сложность</th>
                                <th>Интенсивность</th>
                                <th>Категория</th>
                                <th>Тренер</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['WORKOUT_ID'] ?></td>
                                <td><strong><?= htmlspecialchars($row['WORKOUT_NAME']) ?></strong></td>
                                <td><?= $row['DURATION'] ?> мин</td>
                                <td><?= htmlspecialchars($row['WORKOUT_TYPE']) ?></td>
                                <td><?= htmlspecialchars($row['DIFFICULTY_LEVEL']) ?></td>
                                <td><?= $row['INTENSITY'] ?>/10</td>
                                <td><?= htmlspecialchars($row['CATEGORY_NAME']) ?></td>
                                <td><?= htmlspecialchars($row['SURNAME'] . ' ' . $row['TRAINER_NAME']) ?></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editWorkout(<?= json_encode($row) ?>)'>Редактировать</button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить тренировку?');">
                                        <input type="hidden" name="table" value="workouts">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['WORKOUT_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ БЛОГ ============
            elseif ($selected_table === 'blog'): ?>
                <div class="crud-section">
                    <h2>📝 Управление блогом</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить новый пост</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="blog">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Заголовок статьи *</label>
                                <input type="text" name="title" required placeholder="Например: Топ-5 упражнений для домашнего кардио">
                            </div>
                            
                            <div class="form-row">
                                <label>Категория *</label>
                                <select name="category" required>
                                    <option value="Тренировки">Тренировки</option>
                                    <option value="Питание">Питание</option>
                                    <option value="Здоровье">Здоровье</option>
                                    <option value="Мотивация">Мотивация</option>
                                    <option value="Советы">Советы</option>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Краткое описание (превью) *</label>
                                <textarea name="preview_text" required placeholder="Краткое описание для карточки поста (2-3 предложения)"></textarea>
                            </div>
                            
                            <div class="form-row">
                                <label>Полный текст статьи *</label>
                                <textarea name="content" required style="min-height: 200px;" placeholder="Полный текст статьи с подробным описанием"></textarea>
                            </div>
                            
                            <div class="form-row">
                                <label>Автор *</label>
                                <select name="author_id" required>
                                    <?php
                                    $result = $conn->query("SELECT * FROM USERS WHERE IS_ADMIN = 1 ORDER BY SURNAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['USER_ID'] ?>">
                                            <?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Опубликовать пост</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Все посты блога</h3>
                    <?php
                    $result = $conn->query("SELECT p.*, u.SURNAME, u.NAME as AUTHOR_NAME,
                                           (SELECT COUNT(*) FROM BLOG_COMMENTS WHERE POST_ID = p.POST_ID) as COMMENTS_COUNT
                                           FROM BLOG_POSTS p 
                                           LEFT JOIN USERS u ON p.AUTHOR_ID = u.USER_ID
                                           ORDER BY p.CREATED_AT DESC");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Заголовок</th>
                                <th>Категория</th>
                                <th>Автор</th>
                                <th>Просмотры</th>
                                <th>Комментарии</th>
                                <th>Дата</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['POST_ID'] ?></td>
                                <td class="preview-text"><strong><?= htmlspecialchars($row['TITLE']) ?></strong></td>
                                <td><?= htmlspecialchars($row['CATEGORY']) ?></td>
                                <td><?= htmlspecialchars($row['SURNAME'] . ' ' . $row['AUTHOR_NAME']) ?></td>
                                <td><?= $row['VIEWS_COUNT'] ?></td>
                                <td><?= $row['COMMENTS_COUNT'] ?></td>
                                <td><?= date('d.m.Y', strtotime($row['CREATED_AT'])) ?></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editBlogPost(<?= json_encode($row) ?>)'>Редактировать</button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить пост?');">
                                        <input type="hidden" name="table" value="blog">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['POST_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ ТРЕНЕРЫ ============
            elseif ($selected_table === 'trainers'): ?>
                <div class="crud-section">
                    <h2>👨‍🏫 Управление тренерами</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить нового тренера</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="trainers">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Фамилия *</label>
                                <input type="text" name="surname" required>
                            </div>
                            
                            <div class="form-row">
                                <label>Имя *</label>
                                <input type="text" name="name" required>
                            </div>
                            
                            <div class="form-row">
                                <label>Отчество</label>
                                <input type="text" name="patronymic">
                            </div>
                            
                            <div class="form-row">
                                <label>Специализация *</label>
                                <select name="specialization" required>
                                    <option value="Силовые тренировки">Силовые тренировки</option>
                                    <option value="Кардио тренировки">Кардио тренировки</option>
                                    <option value="Йога и растяжка">Йога и растяжка</option>
                                    <option value="Функциональный тренинг">Функциональный тренинг</option>
                                    <option value="Персональные тренировки">Персональные тренировки</option>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Опыт работы (лет) *</label>
                                <input type="number" name="experience" required min="0" value="3">
                            </div>
                            
                            <div class="form-row">
                                <label>Телефон *</label>
                                <input type="tel" name="phone" required placeholder="+7 (999) 123-45-67">
                            </div>
                            
                            <div class="form-row">
                                <label>Email *</label>
                                <input type="email" name="email" required placeholder="trainer@fitness.ru">
                            </div>
                            
                            <div class="form-row">
                                <label>Описание *</label>
                                <textarea name="description" required placeholder="Опишите опыт, достижения, подход к тренировкам"></textarea>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить тренера</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список тренеров</h3>
                    <?php
                    $result = $conn->query("SELECT t.*,
                                           (SELECT COUNT(*) FROM WORKOUTS WHERE TRAINER_ID = t.TRAINER_ID) as WORKOUTS_COUNT,
                                           (SELECT COUNT(*) FROM USERS WHERE TRAINER_ID = t.TRAINER_ID) as CLIENTS_COUNT
                                           FROM TRAINERS t 
                                           ORDER BY t.TRAINER_ID");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ФИО</th>
                                <th>Специализация</th>
                                <th>Опыт</th>
                                <th>Телефон</th>
                                <th>Email</th>
                                <th>Тренировки</th>
                                <th>Клиенты</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['TRAINER_ID'] ?></td>
                                <td><strong><?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?></strong></td>
                                <td><?= htmlspecialchars($row['SPECIALIZATION']) ?></td>
                                <td><?= $row['EXPERIENCE'] ?> лет</td>
                                <td><?= htmlspecialchars($row['PHONE']) ?></td>
                                <td><?= htmlspecialchars($row['EMAIL']) ?></td>
                                <td><?= $row['WORKOUTS_COUNT'] ?></td>
                                <td><?= $row['CLIENTS_COUNT'] ?></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editTrainer(<?= json_encode($row) ?>)'>Редактировать</button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить тренера?');">
                                        <input type="hidden" name="table" value="trainers">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['TRAINER_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ ПОЛЬЗОВАТЕЛИ ============
            elseif ($selected_table === 'users'): ?>
                <div class="crud-section">
                    <h2>👥 Управление пользователями</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить пользователя</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="users">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Фамилия *</label>
                                <input type="text" name="surname" required>
                            </div>
                            
                            <div class="form-row">
                                <label>Имя *</label>
                                <input type="text" name="name" required>
                            </div>
                            
                            <div class="form-row">
                                <label>Отчество</label>
                                <input type="text" name="patronymic">
                            </div>
                            
                            <div class="form-row">
                                <label>Email *</label>
                                <input type="email" name="email" required placeholder="user@example.com">
                                <div class="info-text">Используется для входа</div>
                            </div>
                            
                            <div class="form-row">
                                <label>Пароль *</label>
                                <input type="password" name="password" required minlength="6">
                                <div class="info-text">Минимум 6 символов</div>
                            </div>
                            
                            <div class="form-row">
                                <label>Телефон</label>
                                <input type="tel" name="phone" placeholder="+7 (999) 123-45-67">
                            </div>
                            
                            <div class="form-row">
                                <label>
                                    <input type="checkbox" name="is_admin" value="1" style="width: auto; margin-right: 8px;">
                                    Администратор
                                </label>
                            </div>
                            
                            <div class="form-row">
                                <label>Привязать к тренеру (опционально)</label>
                                <select name="trainer_id">
                                    <option value="">Не привязан</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM TRAINERS ORDER BY SURNAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['TRAINER_ID'] ?>">
                                            <?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить пользователя</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список пользователей</h3>
                    <?php
                    $result = $conn->query("SELECT u.*, t.SURNAME as T_SURNAME, t.NAME as T_NAME
                                           FROM USERS u 
                                           LEFT JOIN TRAINERS t ON u.TRAINER_ID = t.TRAINER_ID
                                           ORDER BY u.USER_ID");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ФИО</th>
                                <th>Email</th>
                                <th>Телефон</th>
                                <th>Роль</th>
                                <th>Тренер</th>
                                <th>Дата регистрации</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['USER_ID'] ?></td>
                                <td><strong><?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?></strong></td>
                                <td><?= htmlspecialchars($row['EMAIL']) ?></td>
                                <td><?= htmlspecialchars($row['PHONE'] ?? '-') ?></td>
                                <td><?= $row['IS_ADMIN'] ? '<span style="color: #F44336;">Админ</span>' : 'Пользователь' ?></td>
                                <td><?= $row['T_SURNAME'] ? htmlspecialchars($row['T_SURNAME'] . ' ' . $row['T_NAME']) : '-' ?></td>
                                <td><?= date('d.m.Y', strtotime($row['REGISTRATION_DATE'])) ?></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editUser(<?= json_encode($row) ?>)'>Редактировать</button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить пользователя?');">
                                        <input type="hidden" name="table" value="users">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['USER_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ КАТЕГОРИИ ============
            elseif ($selected_table === 'categories'): ?>
                <div class="crud-section">
                    <h2>📁 Управление категориями тренировок</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить категорию</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="categories">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Название категории *</label>
                                <input type="text" name="category_name" required placeholder="Например: HIIT">
                            </div>
                            
                            <div class="form-row">
                                <label>Описание</label>
                                <textarea name="description" placeholder="Краткое описание категории"></textarea>
                            </div>
                            
                            <div class="form-row">
                                <label>Цветовой код *</label>
                                <input type="color" name="color_code" value="#29B6F6">
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить категорию</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список категорий</h3>
                    <?php
                    $result = $conn->query("SELECT c.*,
                                           (SELECT COUNT(*) FROM WORKOUTS WHERE CATEGORY_ID = c.CATEGORY_ID) as WORKOUTS_COUNT
                                           FROM WORKOUT_CATEGORIES c 
                                           ORDER BY c.CATEGORY_NAME");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Цвет</th>
                                <th>Название</th>
                                <th>Описание</th>
                                <th>Тренировок</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['CATEGORY_ID'] ?></td>
                                <td>
                                    <div style="width: 40px; height: 25px; background: <?= htmlspecialchars($row['COLOR_CODE']) ?>; border-radius: 5px; border: 1px solid #ddd;"></div>
                                </td>
                                <td><strong><?= htmlspecialchars($row['CATEGORY_NAME']) ?></strong></td>
                                <td class="preview-text"><?= htmlspecialchars($row['DESCRIPTION']) ?></td>
                                <td><?= $row['WORKOUTS_COUNT'] ?></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editCategory(<?= json_encode($row) ?>)'>Редактировать</button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить категорию?');">
                                        <input type="hidden" name="table" value="categories">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['CATEGORY_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ КОММЕНТАРИИ ============
            elseif ($selected_table === 'comments'): ?>
                <div class="crud-section">
                    <h2>💬 Управление комментариями</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить комментарий</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="comments">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Пост *</label>
                                <select name="post_id" required>
                                    <option value="">Выберите пост</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM BLOG_POSTS ORDER BY CREATED_AT DESC");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['POST_ID'] ?>">
                                            <?= htmlspecialchars($row['TITLE']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Пользователь *</label>
                                <select name="user_id" required>
                                    <option value="">Выберите пользователя</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM USERS ORDER BY SURNAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['USER_ID'] ?>">
                                            <?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Текст комментария *</label>
                                <textarea name="comment_text" required placeholder="Введите текст комментария"></textarea>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить комментарий</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список комментариев</h3>
                    <?php
                    $result = $conn->query("SELECT c.*, p.TITLE, u.SURNAME, u.NAME
                                           FROM BLOG_COMMENTS c
                                           LEFT JOIN BLOG_POSTS p ON c.POST_ID = p.POST_ID
                                           LEFT JOIN USERS u ON c.USER_ID = u.USER_ID
                                           ORDER BY c.CREATED_AT DESC");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Пост</th>
                                <th>Автор</th>
                                <th>Комментарий</th>
                                <th>Дата</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['COMMENT_ID'] ?></td>
                                <td class="preview-text"><?= htmlspecialchars($row['TITLE']) ?></td>
                                <td><?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?></td>
                                <td class="preview-text"><?= htmlspecialchars($row['COMMENT_TEXT']) ?></td>
                                <td><?= date('d.m.Y H:i', strtotime($row['CREATED_AT'])) ?></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editComment(<?= json_encode($row) ?>)'>Редактировать</button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить комментарий?');">
                                        <input type="hidden" name="table" value="comments">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['COMMENT_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ СООБЩЕНИЯ ============
            elseif ($selected_table === 'messages'): ?>
                <div class="crud-section">
                    <h2>✉️ Управление сообщениями</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить сообщение</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="messages">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Пользователь *</label>
                                <select name="user_id" required>
                                    <option value="">Выберите пользователя</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM USERS WHERE IS_ADMIN = 0 ORDER BY SURNAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['USER_ID'] ?>">
                                            <?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Тренер *</label>
                                <select name="trainer_id" required>
                                    <option value="">Выберите тренера</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM TRAINERS ORDER BY SURNAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['TRAINER_ID'] ?>">
                                            <?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Текст сообщения *</label>
                                <textarea name="message_text" required placeholder="Введите текст сообщения"></textarea>
                            </div>
                            
                            <div class="form-row">
                                <label>
                                    <input type="checkbox" name="is_from_trainer" value="1" style="width: auto; margin-right: 8px;">
                                    Сообщение от тренера
                                </label>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Отправить сообщение</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список сообщений</h3>
                    <?php
                    $result = $conn->query("SELECT m.*, u.SURNAME as U_SURNAME, u.NAME as U_NAME,
                                           t.SURNAME as T_SURNAME, t.NAME as T_NAME
                                           FROM MESSAGES m
                                           LEFT JOIN USERS u ON m.USER_ID = u.USER_ID
                                           LEFT JOIN TRAINERS t ON m.TRAINER_ID = t.TRAINER_ID
                                           ORDER BY m.SENT_AT DESC");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Пользователь</th>
                                <th>Тренер</th>
                                <th>Сообщение</th>
                                <th>От кого</th>
                                <th>Прочитано</th>
                                <th>Дата</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['MESSAGE_ID'] ?></td>
                                <td><?= htmlspecialchars($row['U_SURNAME'] . ' ' . $row['U_NAME']) ?></td>
                                <td><?= htmlspecialchars($row['T_SURNAME'] . ' ' . $row['T_NAME']) ?></td>
                                <td class="preview-text"><?= htmlspecialchars($row['MESSAGE_TEXT']) ?></td>
                                <td><?= $row['IS_FROM_TRAINER'] ? 'Тренер' : 'Пользователь' ?></td>
                                <td><?= $row['IS_READ'] ? '✅' : '⏳' ?></td>
                                <td><?= date('d.m.Y H:i', strtotime($row['SENT_AT'])) ?></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editMessage(<?= json_encode($row) ?>)'>Редактировать</button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить сообщение?');">
                                        <input type="hidden" name="table" value="messages">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['MESSAGE_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <?php closeDBConnection($conn); ?>

        </section>
    </main>

    <?php include '../../includes/footer.php'; ?>
    
    <!-- Модальное окно для редактирования -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Редактировать запись</h3>
                <span class="close-modal" onclick="closeModal()">&times;</span>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>
    
    <script>
        // Вспомогательная функция для экранирования HTML
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }
        
        // Функция закрытия модального окна
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Закрытие модального окна при клике вне его
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeModal();
            }
        }
        
        // Редактирование тренировки
        function editWorkout(data) {
            document.getElementById('modalTitle').textContent = 'Редактировать тренировку';
            document.getElementById('modalBody').innerHTML = `
                <form method="POST">
                    <input type="hidden" name="table" value="workouts">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="${data.WORKOUT_ID}">
                    
                    <div class="form-row">
                        <label>Название тренировки *</label>
                        <input type="text" name="workout_name" value="${escapeHtml(data.WORKOUT_NAME)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Длительность (минуты) *</label>
                        <input type="number" name="duration" value="${data.DURATION}" min="5" max="180" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Тип тренировки *</label>
                        <input type="text" name="workout_type" value="${escapeHtml(data.WORKOUT_TYPE)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Уровень сложности *</label>
                        <select name="difficulty_level" required>
                            <option value="Начальный" ${data.DIFFICULTY_LEVEL === 'Начальный' ? 'selected' : ''}>Начальный</option>
                            <option value="Средний" ${data.DIFFICULTY_LEVEL === 'Средний' ? 'selected' : ''}>Средний</option>
                            <option value="Продвинутый" ${data.DIFFICULTY_LEVEL === 'Продвинутый' ? 'selected' : ''}>Продвинутый</option>
                            <option value="Профессиональный" ${data.DIFFICULTY_LEVEL === 'Профессиональный' ? 'selected' : ''}>Профессиональный</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <label>Целевые группы мышц *</label>
                        <input type="text" name="target_muscles" value="${escapeHtml(data.TARGET_MUSCLES)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Интенсивность (1-10) *</label>
                        <input type="number" name="intensity" value="${data.INTENSITY}" min="1" max="10" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Категория *</label>
                        <select name="category_id" required>
                            <option value="${data.CATEGORY_ID}" selected>ID: ${data.CATEGORY_ID}</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <label>Тренер *</label>
                        <select name="trainer_id" required>
                            <option value="${data.TRAINER_ID}" selected>ID: ${data.TRAINER_ID}</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <label>Цвет метки *</label>
                        <input type="color" name="color_tag" value="${data.COLOR_TAG}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Описание *</label>
                        <textarea name="description" required>${escapeHtml(data.DESCRIPTION)}</textarea>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Сохранить изменения</button>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Отмена</button>
                    </div>
                </form>
            `;
            document.getElementById('editModal').style.display = 'block';
        }
        
        // Редактирование поста в блоге
        function editBlogPost(data) {
            document.getElementById('modalTitle').textContent = 'Редактировать пост';
            document.getElementById('modalBody').innerHTML = `
                <form method="POST">
                    <input type="hidden" name="table" value="blog">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="${data.POST_ID}">
                    
                    <div class="form-row">
                        <label>Заголовок статьи *</label>
                        <input type="text" name="title" value="${escapeHtml(data.TITLE)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Категория *</label>
                        <input type="text" name="category" value="${escapeHtml(data.CATEGORY)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Краткое описание (превью) *</label>
                        <textarea name="preview_text" required>${escapeHtml(data.PREVIEW_TEXT)}</textarea>
                    </div>
                    
                    <div class="form-row">
                        <label>Полный текст статьи *</label>
                        <textarea name="content" style="min-height: 200px;" required>${escapeHtml(data.CONTENT)}</textarea>
                    </div>
                    
                    <div class="form-row">
                        <label>Автор *</label>
                        <select name="author_id" required>
                            <option value="${data.AUTHOR_ID}" selected>ID: ${data.AUTHOR_ID}</option>
                        </select>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Сохранить изменения</button>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Отмена</button>
                    </div>
                </form>
            `;
            document.getElementById('editModal').style.display = 'block';
        }
        
        // Редактирование тренера
        function editTrainer(data) {
            document.getElementById('modalTitle').textContent = 'Редактировать тренера';
            document.getElementById('modalBody').innerHTML = `
                <form method="POST">
                    <input type="hidden" name="table" value="trainers">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="${data.TRAINER_ID}">
                    
                    <div class="form-row">
                        <label>Фамилия *</label>
                        <input type="text" name="surname" value="${escapeHtml(data.SURNAME)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Имя *</label>
                        <input type="text" name="name" value="${escapeHtml(data.NAME)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Отчество</label>
                        <input type="text" name="patronymic" value="${escapeHtml(data.PATRONYMIC)}">
                    </div>
                    
                    <div class="form-row">
                        <label>Специализация *</label>
                        <input type="text" name="specialization" value="${escapeHtml(data.SPECIALIZATION)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Опыт работы (лет) *</label>
                        <input type="number" name="experience" value="${data.EXPERIENCE}" min="0" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Телефон *</label>
                        <input type="tel" name="phone" value="${escapeHtml(data.PHONE)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Email *</label>
                        <input type="email" name="email" value="${escapeHtml(data.EMAIL)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Описание *</label>
                        <textarea name="description" required>${escapeHtml(data.DESCRIPTION)}</textarea>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Сохранить изменения</button>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Отмена</button>
                    </div>
                </form>
            `;
            document.getElementById('editModal').style.display = 'block';
        }
        
        // Редактирование пользователя
        function editUser(data) {
            document.getElementById('modalTitle').textContent = 'Редактировать пользователя';
            document.getElementById('modalBody').innerHTML = `
                <form method="POST">
                    <input type="hidden" name="table" value="users">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="${data.USER_ID}">
                    
                    <div class="form-row">
                        <label>Фамилия *</label>
                        <input type="text" name="surname" value="${escapeHtml(data.SURNAME)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Имя *</label>
                        <input type="text" name="name" value="${escapeHtml(data.NAME)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Отчество</label>
                        <input type="text" name="patronymic" value="${escapeHtml(data.PATRONYMIC)}">
                    </div>
                    
                    <div class="form-row">
                        <label>Email *</label>
                        <input type="email" name="email" value="${escapeHtml(data.EMAIL)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Пароль (оставьте пустым, чтобы не менять)</label>
                        <input type="password" name="password" minlength="6" placeholder="Новый пароль (опционально)">
                    </div>
                    
                    <div class="form-row">
                        <label>Телефон</label>
                        <input type="tel" name="phone" value="${escapeHtml(data.PHONE)}">
                    </div>
                    
                    <div class="form-row">
                        <label>
                            <input type="checkbox" name="is_admin" value="1" ${data.IS_ADMIN ? 'checked' : ''} style="width: auto; margin-right: 8px;">
                            Администратор
                        </label>
                    </div>
                    
                    <div class="form-row">
                        <label>Привязать к тренеру (ID)</label>
                        <input type="number" name="trainer_id" value="${data.TRAINER_ID || ''}">
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Сохранить изменения</button>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Отмена</button>
                    </div>
                </form>
            `;
            document.getElementById('editModal').style.display = 'block';
        }
        
        // Редактирование категории
        function editCategory(data) {
            document.getElementById('modalTitle').textContent = 'Редактировать категорию';
            document.getElementById('modalBody').innerHTML = `
                <form method="POST">
                    <input type="hidden" name="table" value="categories">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="${data.CATEGORY_ID}">
                    
                    <div class="form-row">
                        <label>Название категории *</label>
                        <input type="text" name="category_name" value="${escapeHtml(data.CATEGORY_NAME)}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Описание</label>
                        <textarea name="description">${escapeHtml(data.DESCRIPTION)}</textarea>
                    </div>
                    
                    <div class="form-row">
                        <label>Цветовой код *</label>
                        <input type="color" name="color_code" value="${data.COLOR_CODE}" required>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Сохранить изменения</button>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Отмена</button>
                    </div>
                </form>
            `;
            document.getElementById('editModal').style.display = 'block';
        }
        
        // Редактирование комментария
        function editComment(data) {
            document.getElementById('modalTitle').textContent = 'Редактировать комментарий';
            document.getElementById('modalBody').innerHTML = `
                <form method="POST">
                    <input type="hidden" name="table" value="comments">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="${data.COMMENT_ID}">
                    
                    <div class="form-row">
                        <label>ID Поста *</label>
                        <input type="number" name="post_id" value="${data.POST_ID}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>ID Пользователя *</label>
                        <input type="number" name="user_id" value="${data.USER_ID}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Текст комментария *</label>
                        <textarea name="comment_text" required>${escapeHtml(data.COMMENT_TEXT)}</textarea>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Сохранить изменения</button>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Отмена</button>
                    </div>
                </form>
            `;
            document.getElementById('editModal').style.display = 'block';
        }
        
        // Редактирование сообщения
        function editMessage(data) {
            document.getElementById('modalTitle').textContent = 'Редактировать сообщение';
            document.getElementById('modalBody').innerHTML = `
                <form method="POST">
                    <input type="hidden" name="table" value="messages">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="${data.MESSAGE_ID}">
                    
                    <div class="form-row">
                        <label>ID Пользователя *</label>
                        <input type="number" name="user_id" value="${data.USER_ID}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>ID Тренера *</label>
                        <input type="number" name="trainer_id" value="${data.TRAINER_ID}" required>
                    </div>
                    
                    <div class="form-row">
                        <label>Текст сообщения *</label>
                        <textarea name="message_text" required>${escapeHtml(data.MESSAGE_TEXT)}</textarea>
                    </div>
                    
                    <div class="form-row">
                        <label>
                            <input type="checkbox" name="is_from_trainer" value="1" ${data.IS_FROM_TRAINER ? 'checked' : ''} style="width: auto; margin-right: 8px;">
                            Сообщение от тренера
                        </label>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Сохранить изменения</button>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Отмена</button>
                    </div>
                </form>
            `;
            document.getElementById('editModal').style.display = 'block';
        }
    </script>
</body>
</html>

