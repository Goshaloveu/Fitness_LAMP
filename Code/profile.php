<?php 
require_once 'includes/auth.php';

// Проверка авторизации
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

require_once 'labs/lab9/db_config.php';

$user = getCurrentUser();
$message = '';
$message_type = '';

// Получаем полную информацию о пользователе
$conn = getDBConnection();
$user_id = $user['id'];
$query = "SELECT u.*, t.SURNAME as T_SURNAME, t.NAME as T_NAME, t.PHONE as T_PHONE, t.EMAIL as T_EMAIL
          FROM users u
          LEFT JOIN trainers t ON u.TRAINER_ID = t.TRAINER_ID
          WHERE u.USER_ID = $user_id";
$result = executeQuery($conn, $query);
$user_full = $result->fetch_assoc();

// Обработка обновления профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_profile') {
        $surname = $conn->real_escape_string($_POST['surname']);
        $name = $conn->real_escape_string($_POST['name']);
        $patronymic = $conn->real_escape_string($_POST['patronymic']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        
        $update_query = "UPDATE users SET 
                        SURNAME = '$surname',
                        NAME = '$name',
                        PATRONYMIC = '$patronymic',
                        PHONE = '$phone',
                        EMAIL = '$email'
                        WHERE USER_ID = $user_id";
        
        if ($conn->query($update_query)) {
            // Обновляем сессию
            $_SESSION['user_name'] = $name;
            $_SESSION['user_surname'] = $surname;
            $_SESSION['user_email'] = $email;
            
            $message = "✅ Профиль успешно обновлен!";
            $message_type = 'success';
            
            // Перезагружаем данные
            $result = executeQuery($conn, $query);
            $user_full = $result->fetch_assoc();
            $user = getCurrentUser();
        } else {
            $message = "❌ Ошибка при обновлении профиля: " . $conn->error;
            $message_type = 'error';
        }
    }
    
    // Обработка загрузки аватарки
    if ($_POST['action'] === 'upload_avatar' && isset($_FILES['avatar'])) {
        $upload_dir = 'uploads/avatars/';
        
        // Создаем папку если не существует
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file = $_FILES['avatar'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            if (in_array($file['type'], $allowed_types) && $file['size'] <= $max_size) {
                // Получаем расширение файла
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $new_filename = 'avatar_' . $user_id . '_' . time() . '.' . $ext;
                $upload_path = $upload_dir . $new_filename;
                
                // Удаляем старую аватарку если есть
                if ($user_full['AVATAR_FILENAME'] && $user_full['AVATAR_FILENAME'] !== 'default.png') {
                    $old_file = $upload_dir . $user_full['AVATAR_FILENAME'];
                    if (file_exists($old_file)) {
                        unlink($old_file);
                    }
                }
                
                // Загружаем новый файл
                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $update_query = "UPDATE users SET AVATAR_FILENAME = '$new_filename' WHERE USER_ID = $user_id";
                    if ($conn->query($update_query)) {
                        $_SESSION['user_avatar'] = $new_filename;
                        $message = "✅ Аватарка успешно обновлена!";
                        $message_type = 'success';
                        
                        // Перезагружаем данные
                        $result = executeQuery($conn, $query);
                        $user_full = $result->fetch_assoc();
                        $user = getCurrentUser();
                    }
                } else {
                    $message = "❌ Ошибка при загрузке файла";
                    $message_type = 'error';
                }
            } else {
                $message = "❌ Недопустимый тип файла или размер превышает 5MB";
                $message_type = 'error';
            }
        } else {
            $message = "❌ Ошибка при загрузке файла";
            $message_type = 'error';
        }
    }
    
    // Обработка удаления аватарки
    if ($_POST['action'] === 'delete_avatar') {
        if ($user_full['AVATAR_FILENAME'] && $user_full['AVATAR_FILENAME'] !== 'default.png') {
            $old_file = 'uploads/avatars/' . $user_full['AVATAR_FILENAME'];
            if (file_exists($old_file)) {
                unlink($old_file);
            }
        }
        
        $update_query = "UPDATE users SET AVATAR_FILENAME = NULL WHERE USER_ID = $user_id";
        if ($conn->query($update_query)) {
            $_SESSION['user_avatar'] = 'default.png';
            $message = "✅ Аватарка удалена!";
            $message_type = 'success';
            
            // Перезагружаем данные
            $result = executeQuery($conn, $query);
            $user_full = $result->fetch_assoc();
            $user = getCurrentUser();
        }
    }
}

// Инициалы для аватара по умолчанию
$initials = mb_substr($user['surname'], 0, 1) . mb_substr($user['name'], 0, 1);

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - Портал фитнес-тренировок</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .profile-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .profile-header {
            text-align: center;
            padding: 30px 0;
            border-bottom: 2px solid #29B6F6;
            margin-bottom: 30px;
        }
        .profile-avatar {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #0277BD, #29B6F6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: white;
            margin: 0 auto 20px;
            box-shadow: 0 4px 15px rgba(2, 119, 189, 0.3);
            overflow: hidden;
            position: relative;
        }
        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .avatar-upload-section {
            text-align: center;
            margin: 20px 0;
            padding: 20px;
            background: #E3F2FD;
            border-radius: 10px;
        }
        .profile-name {
            font-size: 1.8em;
            color: #0277BD;
            margin: 10px 0;
        }
        .profile-role {
            display: inline-block;
            padding: 6px 20px;
            background: #F44336;
            color: white;
            border-radius: 20px;
            font-size: 0.9em;
            margin-top: 10px;
        }
        .profile-role.user {
            background: #4CAF50;
        }
        .profile-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .info-card {
            background: #F5F5F5;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #29B6F6;
        }
        .info-card h3 {
            color: #0277BD;
            margin-bottom: 15px;
            font-size: 1.1em;
        }
        .info-item {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #666;
            font-weight: 500;
            display: block;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
            font-weight: 600;
        }
        .edit-form {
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
        .form-row input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }
        .form-row input:focus {
            outline: none;
            border-color: #29B6F6;
            box-shadow: 0 0 0 3px rgba(41, 182, 246, 0.1);
        }
        .btn-action {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }
        .btn-primary {
            background: #0277BD;
            color: white;
        }
        .btn-primary:hover {
            background: #01579B;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(2, 119, 189, 0.3);
        }
        .btn-secondary {
            background: #E0E0E0;
            color: #333;
        }
        .btn-secondary:hover {
            background: #BDBDBD;
        }
        .btn-danger {
            background: #F44336;
            color: white;
        }
        .btn-danger:hover {
            background: #D32F2F;
        }
        .btn-success {
            background: #4CAF50;
            color: white;
        }
        .btn-success:hover {
            background: #388E3C;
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
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 20px;
        }
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        .file-input-wrapper input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
        }
        .tab-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #29B6F6;
        }
        .tab-btn {
            padding: 12px 25px;
            background: white;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            font-size: 1em;
            font-weight: 500;
            color: #666;
            transition: all 0.3s;
        }
        .tab-btn.active {
            color: #0277BD;
            border-bottom-color: #0277BD;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <?php 
    include 'includes/header.php';
    include 'includes/nav.php';
    ?>

    <main class="main-content container">
        <section class="content-area">
            <div class="profile-container">
                <?php if ($message): ?>
                    <div class="message message-<?= $message_type ?>"><?= $message ?></div>
                <?php endif; ?>
                
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php if ($user_full['AVATAR_FILENAME']): ?>
                            <img src="uploads/avatars/<?= htmlspecialchars($user_full['AVATAR_FILENAME']) ?>" alt="Аватар">
                        <?php else: ?>
                            <?= $initials ?>
                        <?php endif; ?>
                    </div>
                    <h1 class="profile-name"><?= htmlspecialchars($user_full['SURNAME'] . ' ' . $user_full['NAME'] . ' ' . ($user_full['PATRONYMIC'] ?? '')) ?></h1>
                    <span class="profile-role <?= $user['is_admin'] ? 'admin' : 'user' ?>">
                        <?= $user['is_admin'] ? '👨‍💼 Администратор' : '👤 Пользователь' ?>
                    </span>
                </div>

                <!-- Табы -->
                <div class="tab-buttons">
                    <button class="tab-btn active" onclick="switchTab('info')">📊 Информация</button>
                    <button class="tab-btn" onclick="switchTab('edit')">✏️ Редактировать</button>
                    <button class="tab-btn" onclick="switchTab('avatar')">🖼️ Аватарка</button>
                </div>

                <!-- Вкладка: Информация -->
                <div id="tab-info" class="tab-content active">
                    <div class="profile-info">
                        <div class="info-card">
                            <h3>📧 Контактная информация</h3>
                            <div class="info-item">
                                <span class="info-label">Email:</span>
                                <span class="info-value"><?= htmlspecialchars($user_full['EMAIL']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Телефон:</span>
                                <span class="info-value"><?= htmlspecialchars($user_full['PHONE'] ?? 'Не указан') ?></span>
                            </div>
                        </div>

                        <div class="info-card">
                            <h3>📊 Статистика</h3>
                            <div class="info-item">
                                <span class="info-label">Дата регистрации:</span>
                                <span class="info-value"><?= date('d.m.Y', strtotime($user_full['REGISTRATION_DATE'])) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Последний вход:</span>
                                <span class="info-value"><?= $user_full['LAST_LOGIN'] ? date('d.m.Y H:i', strtotime($user_full['LAST_LOGIN'])) : 'Первый вход' ?></span>
                            </div>
                        </div>
                    </div>

                    <?php if ($user_full['TRAINER_ID']): ?>
                        <div class="info-card" style="margin-top: 20px;">
                            <h3>👨‍🏫 Ваш персональный тренер</h3>
                            <div class="info-item">
                                <span class="info-label">Имя:</span>
                                <span class="info-value"><?= htmlspecialchars($user_full['T_SURNAME'] . ' ' . $user_full['T_NAME']) ?></span>
                            </div>
                            <?php if ($user_full['T_PHONE']): ?>
                                <div class="info-item">
                                    <span class="info-label">Телефон:</span>
                                    <span class="info-value"><?= htmlspecialchars($user_full['T_PHONE']) ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($user_full['T_EMAIL']): ?>
                                <div class="info-item">
                                    <span class="info-label">Email:</span>
                                    <span class="info-value"><?= htmlspecialchars($user_full['T_EMAIL']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Вкладка: Редактирование -->
                <div id="tab-edit" class="tab-content">
                    <div class="edit-form">
                        <h3 style="color: #0277BD; margin-bottom: 20px;">✏️ Редактировать профиль</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="form-row">
                                <label>Фамилия *</label>
                                <input type="text" name="surname" value="<?= htmlspecialchars($user_full['SURNAME']) ?>" required>
                            </div>
                            
                            <div class="form-row">
                                <label>Имя *</label>
                                <input type="text" name="name" value="<?= htmlspecialchars($user_full['NAME']) ?>" required>
                            </div>
                            
                            <div class="form-row">
                                <label>Отчество</label>
                                <input type="text" name="patronymic" value="<?= htmlspecialchars($user_full['PATRONYMIC'] ?? '') ?>">
                            </div>
                            
                            <div class="form-row">
                                <label>Email *</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($user_full['EMAIL']) ?>" required>
                            </div>
                            
                            <div class="form-row">
                                <label>Телефон</label>
                                <input type="tel" name="phone" value="<?= htmlspecialchars($user_full['PHONE'] ?? '') ?>" placeholder="+7 (999) 123-45-67">
                            </div>
                            
                            <div class="action-buttons">
                                <button type="submit" class="btn-action btn-success">💾 Сохранить изменения</button>
                                <button type="button" class="btn-action btn-secondary" onclick="switchTab('info')">❌ Отмена</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Вкладка: Аватарка -->
                <div id="tab-avatar" class="tab-content">
                    <div class="avatar-upload-section">
                        <h3 style="color: #0277BD; margin-bottom: 20px;">🖼️ Управление аватаркой</h3>
                        
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="upload_avatar">
                            <p style="margin: 15px 0; color: #666;">Поддерживаемые форматы: JPG, PNG, GIF, WEBP. Максимальный размер: 5MB</p>
                            
                            <div class="action-buttons">
                                <div class="file-input-wrapper">
                                    <button type="button" class="btn-action btn-primary">📤 Выбрать файл</button>
                                    <input type="file" name="avatar" accept="image/*" onchange="this.form.submit()" required>
                                </div>
                            </div>
                        </form>
                        
                        <?php if ($user_full['AVATAR_FILENAME'] && $user_full['AVATAR_FILENAME'] !== 'default.png'): ?>
                            <form method="POST" action="" style="margin-top: 20px;">
                                <input type="hidden" name="action" value="delete_avatar">
                                <button type="submit" class="btn-action btn-danger" onclick="return confirm('Удалить текущую аватарку?')">🗑️ Удалить аватарку</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Кнопки действий -->
                <div style="margin-top: 40px; padding-top: 30px; border-top: 2px solid #29B6F6;">
                    <div class="action-buttons">
                        <?php if ($user['is_admin']): ?>
                            <a href="admin/index.php" class="btn-action btn-primary">👨‍💼 Админ-панель</a>
                        <?php endif; ?>
                        <a href="index.php" class="btn-action btn-secondary">🏠 На главную</a>
                        <a href="logout.php" class="btn-action btn-danger">🚪 Выйти</a>
                    </div>
                </div>
            </div>
        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Быстрые ссылки</h3>
                <p style="line-height: 2;">
                    <a href="workouts.php" style="color: #0277BD; text-decoration: none;">💪 Тренировки</a><br>
                    <a href="blog.php" style="color: #0277BD; text-decoration: none;">📝 Блог</a><br>
                    <a href="coach.php" style="color: #0277BD; text-decoration: none;">👨‍🏫 Тренеры</a>
                </p>
            </div>
            
            <div class="ad-block">
                <h3>Реклама</h3>
                <p>Здесь могла быть ваша<br><strong>РЕКЛАМА!</strong></p>
            </div>
        </aside>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script>
        function switchTab(tabName) {
            // Скрываем все вкладки
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Убираем активный класс у всех кнопок
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Показываем нужную вкладку
            document.getElementById('tab-' + tabName).classList.add('active');
            
            // Активируем нужную кнопку
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
