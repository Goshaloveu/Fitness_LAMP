<?php
// ============================================
// PHP ЛОГИКА ДОЛЖНА БЫТЬ ДО ЛЮБОГО HTML!
// ============================================

require_once __DIR__ . '/../includes/auth.php';

// Проверка прав администратора
if (!isAdmin()) {
    header('Location: ../index.php');
    exit();
}

require_once __DIR__ . '/../labs/lab9/db_config.php';

// Обработка действий
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    $action = $_POST['action'] ?? '';
    $table = $_POST['table'] ?? '';
    
    try {
        // ==================== TRAINERS ====================
        if ($table === 'trainers') {
            if ($action === 'create') {
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $patronymic = $conn->real_escape_string($_POST['patronymic'] ?? '');
                $specialization = $conn->real_escape_string($_POST['specialization'] ?? '');
                $experience = (int)$_POST['experience'];
                $phone = $conn->real_escape_string($_POST['phone'] ?? '');
                $email = $conn->real_escape_string($_POST['email'] ?? '');
                $description = $conn->real_escape_string($_POST['description'] ?? '');
                $system_prompt = $conn->real_escape_string($_POST['system_prompt'] ?? '');
                $ai_enabled = isset($_POST['ai_enabled']) ? 1 : 0;
                
                $query = "INSERT INTO trainers (SURNAME, NAME, PATRONYMIC, SPECIALIZATION, EXPERIENCE, PHONE, EMAIL, DESCRIPTION, SYSTEM_PROMPT, AI_ENABLED) 
                         VALUES ('$surname', '$name', '$patronymic', '$specialization', $experience, '$phone', '$email', '$description', '$system_prompt', $ai_enabled)";
                if ($conn->query($query)) {
                    $message = " Тренер успешно добавлен!";
                    $message_type = 'success';
                }
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $patronymic = $conn->real_escape_string($_POST['patronymic'] ?? '');
                $specialization = $conn->real_escape_string($_POST['specialization'] ?? '');
                $experience = (int)$_POST['experience'];
                $phone = $conn->real_escape_string($_POST['phone'] ?? '');
                $email = $conn->real_escape_string($_POST['email'] ?? '');
                $description = $conn->real_escape_string($_POST['description'] ?? '');
                $system_prompt = $conn->real_escape_string($_POST['system_prompt'] ?? '');
                $ai_enabled = isset($_POST['ai_enabled']) ? 1 : 0;
                
                $query = "UPDATE trainers SET SURNAME='$surname', NAME='$name', PATRONYMIC='$patronymic', 
                         SPECIALIZATION='$specialization', EXPERIENCE=$experience, PHONE='$phone', EMAIL='$email', 
                         DESCRIPTION='$description', SYSTEM_PROMPT='$system_prompt', AI_ENABLED=$ai_enabled WHERE TRAINER_ID=$id";
                if ($conn->query($query)) {
                    $message = " Тренер успешно обновлен!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                
                // Удаляем фото тренера если есть
                $result = $conn->query("SELECT PHOTO_URL FROM trainers WHERE TRAINER_ID=$id");
                if ($result && $row = $result->fetch_assoc()) {
                    $photo_url = $row['PHOTO_URL'];
                    if ($photo_url && $photo_url !== 'default.png') {
                        $photo_path = __DIR__ . '/../uploads/avatars/' . $photo_url;
                        if (file_exists($photo_path)) {
                            unlink($photo_path);
                        }
                    }
                }
                
                $query = "DELETE FROM trainers WHERE TRAINER_ID=$id";
                if ($conn->query($query)) {
                    $message = " Тренер успешно удален!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete_photo') {
                $id = (int)$_POST['id'];
                
                // Получаем текущее фото
                $result = $conn->query("SELECT PHOTO_URL FROM trainers WHERE TRAINER_ID=$id");
                if ($result && $row = $result->fetch_assoc()) {
                    $photo_url = $row['PHOTO_URL'];
                    if ($photo_url && $photo_url !== 'default.png') {
                        $photo_path = __DIR__ . '/../uploads/avatars/' . $photo_url;
                        if (file_exists($photo_path)) {
                            unlink($photo_path);
                        }
                    }
                }
                
                // Обновляем в БД
                $query = "UPDATE trainers SET PHOTO_URL=NULL WHERE TRAINER_ID=$id";
                if ($conn->query($query)) {
                    $message = " Фото тренера успешно удалено!";
                    $message_type = 'success';
                }
            } elseif ($action === 'upload_photo') {
                $id = (int)$_POST['id'];
                
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                    $file_type = $_FILES['photo']['type'];
                    
                    if (!in_array($file_type, $allowed_types)) {
                        throw new Exception('Недопустимый формат файла. Разрешены: JPG, PNG, GIF, WEBP');
                    }
                    
                    $max_size = 5 * 1024 * 1024; // 5 МБ
                    if ($_FILES['photo']['size'] > $max_size) {
                        throw new Exception('Файл слишком большой. Максимальный размер: 5 МБ');
                    }
                    
                    // Генерируем уникальное имя файла
                    $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                    $filename = 'trainer_' . $id . '_' . time() . '.' . $extension;
                    $upload_path = __DIR__ . '/../uploads/avatars/' . $filename;
                    
                    // Создаем папку если не существует
                    $upload_dir = __DIR__ . '/../uploads/avatars/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    // Удаляем старое фото
                    $result = $conn->query("SELECT PHOTO_URL FROM trainers WHERE TRAINER_ID=$id");
                    if ($result && $row = $result->fetch_assoc()) {
                        $old_photo = $row['PHOTO_URL'];
                        if ($old_photo && $old_photo !== 'default.png') {
                            $old_path = __DIR__ . '/../uploads/avatars/' . $old_photo;
                            if (file_exists($old_path)) {
                                unlink($old_path);
                            }
                        }
                    }
                    
                    // Загружаем новое фото
                    if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                        // Обновляем в БД
                        $query = "UPDATE trainers SET PHOTO_URL='$filename' WHERE TRAINER_ID=$id";
                        if ($conn->query($query)) {
                            $message = " Фото тренера успешно загружено!";
                            $message_type = 'success';
                        }
                    } else {
                        throw new Exception('Ошибка загрузки файла');
                    }
                } else {
                    throw new Exception('Файл не выбран или произошла ошибка загрузки');
                }
            }
        }
        
        // ==================== WORKOUT_CATEGORIES ====================
        if ($table === 'workout_categories') {
            if ($action === 'create') {
                $category_name = $conn->real_escape_string($_POST['category_name']);
                $description = $conn->real_escape_string($_POST['description'] ?? '');
                $color_code = $conn->real_escape_string($_POST['color_code']);
                
                $query = "INSERT INTO workout_categories (CATEGORY_NAME, DESCRIPTION, COLOR_CODE) 
                         VALUES ('$category_name', '$description', '$color_code')";
                if ($conn->query($query)) {
                    $message = " Категория тренировок успешно добавлена!";
                    $message_type = 'success';
                }
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $category_name = $conn->real_escape_string($_POST['category_name']);
                $description = $conn->real_escape_string($_POST['description'] ?? '');
                $color_code = $conn->real_escape_string($_POST['color_code']);
                
                $query = "UPDATE workout_categories SET CATEGORY_NAME='$category_name', DESCRIPTION='$description', 
                         COLOR_CODE='$color_code' WHERE CATEGORY_ID=$id";
                if ($conn->query($query)) {
                    $message = " Категория тренировок успешно обновлена!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $query = "DELETE FROM workout_categories WHERE CATEGORY_ID=$id";
                if ($conn->query($query)) {
                    $message = " Категория тренировок успешно удалена!";
                    $message_type = 'success';
                }
            }
        }
        
        // ==================== WORKOUTS ====================
        if ($table === 'workouts') {
            if ($action === 'create') {
                $workout_name = $conn->real_escape_string($_POST['workout_name']);
                $duration = (int)$_POST['duration'];
                $workout_type = $conn->real_escape_string($_POST['workout_type'] ?? '');
                $difficulty_level = $conn->real_escape_string($_POST['difficulty_level'] ?? '');
                $target_muscles = $conn->real_escape_string($_POST['target_muscles'] ?? '');
                $intensity = (int)$_POST['intensity'];
                $description = $conn->real_escape_string($_POST['description'] ?? '');
                $category_id = (int)$_POST['category_id'];
                $trainer_id = (int)$_POST['trainer_id'];
                $color_tag = $conn->real_escape_string($_POST['color_tag']);
                
                $query = "INSERT INTO workouts (WORKOUT_NAME, DURATION, WORKOUT_TYPE, DIFFICULTY_LEVEL, TARGET_MUSCLES, 
                         INTENSITY, DESCRIPTION, CATEGORY_ID, TRAINER_ID, COLOR_TAG) 
                         VALUES ('$workout_name', $duration, '$workout_type', '$difficulty_level', '$target_muscles', 
                         $intensity, '$description', $category_id, $trainer_id, '$color_tag')";
                if ($conn->query($query)) {
                    $message = " Тренировка успешно добавлена!";
                    $message_type = 'success';
                }
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $workout_name = $conn->real_escape_string($_POST['workout_name']);
                $duration = (int)$_POST['duration'];
                $workout_type = $conn->real_escape_string($_POST['workout_type'] ?? '');
                $difficulty_level = $conn->real_escape_string($_POST['difficulty_level'] ?? '');
                $target_muscles = $conn->real_escape_string($_POST['target_muscles'] ?? '');
                $intensity = (int)$_POST['intensity'];
                $description = $conn->real_escape_string($_POST['description'] ?? '');
                $category_id = (int)$_POST['category_id'];
                $trainer_id = (int)$_POST['trainer_id'];
                $color_tag = $conn->real_escape_string($_POST['color_tag']);
                
                $query = "UPDATE workouts SET WORKOUT_NAME='$workout_name', DURATION=$duration, WORKOUT_TYPE='$workout_type', 
                         DIFFICULTY_LEVEL='$difficulty_level', TARGET_MUSCLES='$target_muscles', INTENSITY=$intensity, 
                         DESCRIPTION='$description', CATEGORY_ID=$category_id, TRAINER_ID=$trainer_id, COLOR_TAG='$color_tag' 
                         WHERE WORKOUT_ID=$id";
                if ($conn->query($query)) {
                    $message = " Тренировка успешно обновлена!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $query = "DELETE FROM workouts WHERE WORKOUT_ID=$id";
                if ($conn->query($query)) {
                    $message = " Тренировка успешно удалена!";
                    $message_type = 'success';
                }
            }
        }
        
        // ==================== BLOG_POSTS ====================
        if ($table === 'blog_posts') {
            if ($action === 'create') {
                $title = $conn->real_escape_string($_POST['title']);
                $content = $conn->real_escape_string($_POST['content']);
                $author_id = (int)$_POST['author_id'];
                $category = $conn->real_escape_string($_POST['category'] ?? '');
                $preview_text = $conn->real_escape_string($_POST['preview_text'] ?? '');
                
                $query = "INSERT INTO blog_posts (TITLE, CONTENT, AUTHOR_ID, CATEGORY, PREVIEW_TEXT) 
                         VALUES ('$title', '$content', $author_id, '$category', '$preview_text')";
                if ($conn->query($query)) {
                    $message = " Пост в блоге успешно добавлен!";
                    $message_type = 'success';
                }
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $title = $conn->real_escape_string($_POST['title']);
                $content = $conn->real_escape_string($_POST['content']);
                $author_id = (int)$_POST['author_id'];
                $category = $conn->real_escape_string($_POST['category'] ?? '');
                $preview_text = $conn->real_escape_string($_POST['preview_text'] ?? '');
                
                $query = "UPDATE blog_posts SET TITLE='$title', CONTENT='$content', AUTHOR_ID=$author_id, 
                         CATEGORY='$category', PREVIEW_TEXT='$preview_text' WHERE POST_ID=$id";
                if ($conn->query($query)) {
                    $message = " Пост в блоге успешно обновлен!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $query = "DELETE FROM blog_posts WHERE POST_ID=$id";
                if ($conn->query($query)) {
                    $message = " Пост в блоге успешно удален!";
                    $message_type = 'success';
                }
            }
        }
        
        // ==================== BLOG_COMMENTS ====================
        if ($table === 'blog_comments') {
            if ($action === 'create') {
                $post_id = (int)$_POST['post_id'];
                $user_id = (int)$_POST['user_id'];
                $comment_text = $conn->real_escape_string($_POST['comment_text']);
                
                $query = "INSERT INTO blog_comments (POST_ID, USER_ID, COMMENT_TEXT) 
                         VALUES ($post_id, $user_id, '$comment_text')";
                if ($conn->query($query)) {
                    $message = " Комментарий успешно добавлен!";
                    $message_type = 'success';
                }
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $post_id = (int)$_POST['post_id'];
                $user_id = (int)$_POST['user_id'];
                $comment_text = $conn->real_escape_string($_POST['comment_text']);
                
                $query = "UPDATE blog_comments SET POST_ID=$post_id, USER_ID=$user_id, COMMENT_TEXT='$comment_text' 
                         WHERE COMMENT_ID=$id";
                if ($conn->query($query)) {
                    $message = " Комментарий успешно обновлен!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $query = "DELETE FROM blog_comments WHERE COMMENT_ID=$id";
                if ($conn->query($query)) {
                    $message = " Комментарий успешно удален!";
                    $message_type = 'success';
                }
            }
        }
        
        // ==================== MESSAGES ====================
        if ($table === 'messages') {
            if ($action === 'create') {
                $user_id = (int)$_POST['user_id'];
                $trainer_id = (int)$_POST['trainer_id'];
                $message_text = $conn->real_escape_string($_POST['message_text']);
                $is_from_trainer = isset($_POST['is_from_trainer']) ? 1 : 0;
                
                $query = "INSERT INTO messages (USER_ID, TRAINER_ID, MESSAGE_TEXT, IS_FROM_TRAINER) 
                         VALUES ($user_id, $trainer_id, '$message_text', $is_from_trainer)";
                if ($conn->query($query)) {
                    $message = " Сообщение успешно добавлено!";
                    $message_type = 'success';
                }
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $user_id = (int)$_POST['user_id'];
                $trainer_id = (int)$_POST['trainer_id'];
                $message_text = $conn->real_escape_string($_POST['message_text']);
                $is_from_trainer = isset($_POST['is_from_trainer']) ? 1 : 0;
                $is_read = isset($_POST['is_read']) ? 1 : 0;
                
                $query = "UPDATE messages SET USER_ID=$user_id, TRAINER_ID=$trainer_id, MESSAGE_TEXT='$message_text', 
                         IS_FROM_TRAINER=$is_from_trainer, IS_READ=$is_read WHERE MESSAGE_ID=$id";
                if ($conn->query($query)) {
                    $message = " Сообщение успешно обновлено!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $query = "DELETE FROM messages WHERE MESSAGE_ID=$id";
                if ($conn->query($query)) {
                    $message = " Сообщение успешно удалено!";
                    $message_type = 'success';
                }
            }
        }
        
        // ==================== USERS ====================
        if ($table === 'users') {
            if ($action === 'create') {
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $patronymic = $conn->real_escape_string($_POST['patronymic'] ?? '');
                $email = $conn->real_escape_string($_POST['email']);
                $password = $_POST['password'];
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $phone = $conn->real_escape_string($_POST['phone'] ?? '');
                $is_admin = isset($_POST['is_admin']) ? 1 : 0;
                $trainer_id = !empty($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : 'NULL';
                
                $query = "INSERT INTO users (SURNAME, NAME, PATRONYMIC, EMAIL, PASSWORD_HASH, PHONE, IS_ADMIN, TRAINER_ID) 
                         VALUES ('$surname', '$name', '$patronymic', '$email', '$password_hash', '$phone', $is_admin, $trainer_id)";
                if ($conn->query($query)) {
                    $message = " Пользователь успешно добавлен!";
                    $message_type = 'success';
                }
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $patronymic = $conn->real_escape_string($_POST['patronymic'] ?? '');
                $email = $conn->real_escape_string($_POST['email']);
                $phone = $conn->real_escape_string($_POST['phone'] ?? '');
                $is_admin = isset($_POST['is_admin']) ? 1 : 0;
                $trainer_id = !empty($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : 'NULL';
                
                $query = "UPDATE users SET SURNAME='$surname', NAME='$name', PATRONYMIC='$patronymic', 
                         EMAIL='$email', PHONE='$phone', IS_ADMIN=$is_admin, TRAINER_ID=$trainer_id WHERE USER_ID=$id";
                
                // Обновляем пароль только если он указан
                if (!empty($_POST['password'])) {
                    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $query = "UPDATE users SET SURNAME='$surname', NAME='$name', PATRONYMIC='$patronymic', 
                             EMAIL='$email', PASSWORD_HASH='$password_hash', PHONE='$phone', IS_ADMIN=$is_admin, TRAINER_ID=$trainer_id WHERE USER_ID=$id";
                }
                
                if ($conn->query($query)) {
                    $message = " Пользователь успешно обновлен!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $query = "DELETE FROM users WHERE USER_ID=$id";
                if ($conn->query($query)) {
                    $message = " Пользователь успешно удален!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete_avatar') {
                $id = (int)$_POST['id'];
                // Получаем текущую аватарку
                $result = $conn->query("SELECT AVATAR_FILENAME FROM users WHERE USER_ID=$id");
                if ($result && $row = $result->fetch_assoc()) {
                    $avatar_filename = $row['AVATAR_FILENAME'];
                    if ($avatar_filename && $avatar_filename !== 'default.png') {
                        $avatar_path = __DIR__ . '/../uploads/avatars/' . $avatar_filename;
                        if (file_exists($avatar_path)) {
                            unlink($avatar_path);
                        }
                    }
                }
                // Обновляем в БД
                $query = "UPDATE users SET AVATAR_FILENAME=NULL WHERE USER_ID=$id";
                if ($conn->query($query)) {
                    $message = " Аватар успешно удален!";
                    $message_type = 'success';
                }
            } elseif ($action === 'upload_avatar') {
                $id = (int)$_POST['id'];
                
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                    $file_type = $_FILES['avatar']['type'];
                    
                    if (!in_array($file_type, $allowed_types)) {
                        throw new Exception('Недопустимый формат файла. Разрешены: JPG, PNG, GIF, WEBP');
                    }
                    
                    $max_size = 5 * 1024 * 1024; // 5 МБ
                    if ($_FILES['avatar']['size'] > $max_size) {
                        throw new Exception('Файл слишком большой. Максимальный размер: 5 МБ');
                    }
                    
                    // Удаляем старую аватарку
                    $result = $conn->query("SELECT AVATAR_FILENAME FROM users WHERE USER_ID=$id");
                    if ($result && $row = $result->fetch_assoc()) {
                        $old_avatar = $row['AVATAR_FILENAME'];
                        if ($old_avatar && $old_avatar !== 'default.png') {
                            $old_path = __DIR__ . '/../uploads/avatars/' . $old_avatar;
                            if (file_exists($old_path)) {
                                unlink($old_path);
                            }
                        }
                    }
                    
                    // Сохраняем новую
                    $extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                    $new_filename = 'avatar_' . $id . '_' . time() . '.' . $extension;
                    $upload_path = __DIR__ . '/../uploads/avatars/' . $new_filename;
                    
                    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                        $query = "UPDATE users SET AVATAR_FILENAME='$new_filename' WHERE USER_ID=$id";
                        if ($conn->query($query)) {
                            $message = " Аватар успешно загружен!";
                            $message_type = 'success';
                        }
                    } else {
                        throw new Exception('Ошибка при сохранении файла');
                    }
                } else {
                    throw new Exception('Файл не загружен или произошла ошибка');
                }
            }
        }
        
        // ==================== CHAT_MESSAGES ====================
        if ($table === 'chat_messages') {
            if ($action === 'create') {
                $user_id = (int)$_POST['user_id'];
                $message_text = $conn->real_escape_string($_POST['message_text']);
                
                $query = "INSERT INTO chat_messages (USER_ID, MESSAGE_TEXT) 
                         VALUES ($user_id, '$message_text')";
                if ($conn->query($query)) {
                    $message = " Сообщение в чате успешно добавлено!";
                    $message_type = 'success';
                }
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $user_id = (int)$_POST['user_id'];
                $message_text = $conn->real_escape_string($_POST['message_text']);
                
                $query = "UPDATE chat_messages SET USER_ID=$user_id, MESSAGE_TEXT='$message_text' 
                         WHERE MESSAGE_ID=$id";
                if ($conn->query($query)) {
                    $message = " Сообщение в чате успешно обновлено!";
                    $message_type = 'success';
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $query = "DELETE FROM chat_messages WHERE MESSAGE_ID=$id";
                if ($conn->query($query)) {
                    $message = " Сообщение в чате успешно удалено!";
                    $message_type = 'success';
                }
            }
        }
        
    } catch (Exception $e) {
        $message = " Ошибка: " . $e->getMessage();
        $message_type = 'error';
    }
    
    closeDBConnection($conn);
}

// Получение данных для таблиц
$conn = getDBConnection();

// Получаем списки для селектов - ТОЛЬКО ФИТНЕС ТАБЛИЦЫ + CHAT
$trainers = executeQuery($conn, "SELECT * FROM trainers ORDER BY SURNAME")->fetch_all(MYSQLI_ASSOC);
$categories = executeQuery($conn, "SELECT * FROM workout_categories ORDER BY CATEGORY_NAME")->fetch_all(MYSQLI_ASSOC);
$workouts = executeQuery($conn, "SELECT * FROM workouts ORDER BY WORKOUT_NAME")->fetch_all(MYSQLI_ASSOC);
$blog_posts = executeQuery($conn, "SELECT * FROM blog_posts ORDER BY CREATED_AT DESC")->fetch_all(MYSQLI_ASSOC);
$blog_comments = executeQuery($conn, "SELECT * FROM blog_comments ORDER BY CREATED_AT DESC")->fetch_all(MYSQLI_ASSOC);
$messages_list = executeQuery($conn, "SELECT * FROM messages ORDER BY SENT_AT DESC")->fetch_all(MYSQLI_ASSOC);
$users = executeQuery($conn, "SELECT u.*, CONCAT(t.SURNAME, ' ', t.NAME) as TRAINER_NAME 
                                FROM users u 
                                LEFT JOIN trainers t ON u.TRAINER_ID = t.TRAINER_ID 
                                ORDER BY u.SURNAME")->fetch_all(MYSQLI_ASSOC);
$chat_messages = executeQuery($conn, "SELECT * FROM chat_messages ORDER BY SENT_AT DESC")->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);

// ============================================
// ТЕПЕРЬ НАЧИНАЕТСЯ HTML
// ============================================
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tabs {
            display: flex;
            gap: 5px;
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .tab-btn {
            padding: 12px 20px;
            border: none;
            background: #f5f5f5;
            cursor: pointer;
            border-radius: 5px 5px 0 0;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .tab-btn:hover {
            background: #e0e0e0;
        }
        
        .tab-btn.active {
            background: #0277BD;
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-section, .table-section {
            margin-bottom: 30px;
        }
        
        .form-section h3, .table-section h3 {
            color: #0277BD;
            margin-bottom: 15px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            font-weight: 500;
            margin-bottom: 5px;
            color: #333;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #0277BD;
            color: white;
        }
        
        .btn-primary:hover {
            background: #01579B;
        }
        
        .btn-danger {
            background: #F44336;
            color: white;
        }
        
        .btn-danger:hover {
            background: #D32F2F;
        }
        
        .btn-edit {
            background: #FF9800;
            color: white;
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .btn-edit:hover {
            background: #F57C00;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
            overflow-x: auto;
        }
        
        .data-table th,
        .data-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        
        .data-table td img {
            display: block;
        }
        
        .data-table td > div {
            margin: 0 auto;
        }
        
        .data-table th {
            background: #f5f5f5;
            font-weight: 600;
            color: #333;
        }
        
        .data-table tr:hover {
            background: #f9f9f9;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .message.success {
            background: #C8E6C9;
            color: #2E7D32;
        }
        
        .message.error {
            background: #FFCDD2;
            color: #C62828;
        }
        
        .actions-cell {
            display: flex;
            gap: 5px;
        }
        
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
        
        /* Адаптив для планшетов */
        @media (max-width: 768px) {
            .admin-container {
                padding: 15px;
            }
            
            .tabs {
                gap: 3px;
            }
            
            .tab-btn {
                padding: 10px 15px;
                font-size: 13px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .data-table {
                font-size: 12px;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 5px;
            }
            
            .modal-content {
                width: 95%;
                padding: 20px;
            }
        }
        
        /* Адаптив для мобильных устройств */
        @media (max-width: 480px) {
            .admin-container {
                padding: 10px;
                margin: 10px auto;
            }
            
            .admin-container h1 {
                font-size: 1.5rem;
            }
            
            .tabs {
                gap: 2px;
            }
            
            .tab-btn {
                padding: 8px 10px;
                font-size: 11px;
                white-space: nowrap;
            }
            
            .form-section h3,
            .table-section h3 {
                font-size: 1.2rem;
            }
            
            .form-grid {
                gap: 10px;
            }
            
            .form-group label {
                font-size: 13px;
            }
            
            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 8px 10px;
                font-size: 13px;
            }
            
            .btn {
                padding: 8px 15px;
                font-size: 13px;
            }
            
            .data-table {
                font-size: 11px;
                min-width: 600px;
            }
            
            .data-table th,
            .data-table td {
                padding: 6px 4px;
            }
            
            .data-table td img {
                max-width: 40px;
                max-height: 40px;
            }
            
            .btn-edit,
            .btn-danger {
                padding: 4px 8px;
                font-size: 11px;
            }
            
            .actions-cell {
                flex-direction: column;
                gap: 3px;
            }
            
            .modal-content {
                width: 95%;
                padding: 15px;
                margin: 10% auto;
            }
            
            .modal-header h3 {
                font-size: 1.2rem;
            }
            
            .message {
                padding: 10px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/nav.php'; ?>

<div class="admin-container">
    <h1>Админ-панель</h1>
    <p style="color: #666; margin-bottom: 30px;">Управление таблицами фитнес-портала</p>
    
    <?php if ($message): ?>
        <div class="message <?= $message_type ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>
    
    <!-- Вкладки - ФИТНЕС ТАБЛИЦЫ + ЧАТ -->
    <div class="tabs">
        <button class="tab-btn active" data-tab="trainers">Тренеры</button>
        <button class="tab-btn" data-tab="categories">Категории тренировок</button>
        <button class="tab-btn" data-tab="workouts">Тренировки</button>
        <button class="tab-btn" data-tab="blog_posts">Посты в блоге</button>
        <button class="tab-btn" data-tab="blog_comments">Комментарии</button>
        <button class="tab-btn" data-tab="messages">Сообщения</button>
        <button class="tab-btn" data-tab="users">Пользователи</button>
        <button class="tab-btn" data-tab="chat_messages">Чат</button>
    </div>
    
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
    
    <!-- Подключаем все остальные вкладки - ТОЛЬКО ФИТНЕС-->
    <?php 
    // Создаем упрощенный файл tabs.php без учебных таблиц
    $tabs_file = __DIR__ . '/tabs_fitness.php';
    if (file_exists($tabs_file)) {
        include $tabs_file;
    } else {
        // Если файла нет, показываем базовую заглушку
        echo '<div class="tab-content active" id="trainers"><h3>Загрузка...</h3><p>Создайте файл admin/tabs_fitness.php для отображения содержимого вкладок</p></div>';
    }
    ?>
    
</div>

<script>
// Данные для селектов в модальных окнах
const trainers = <?= json_encode($trainers) ?>;
const categories = <?= json_encode($categories) ?>;
const blog_posts = <?= json_encode($blog_posts) ?>;
const users = <?= json_encode($users) ?>;
const chat_messages = <?= json_encode($chat_messages) ?>;

// Управление вкладками
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        btn.classList.add('active');
        const tabId = btn.dataset.tab;
        const tabContent = document.getElementById(tabId);
        if (tabContent) {
            tabContent.classList.add('active');
        }
    });
});

// Вспомогательная функция для экранирования HTML
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

// Функции редактирования для каждой таблицы будут добавлены в tabs_fitness.php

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
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
