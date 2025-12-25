<?php
/**
 * Вкладки админ-панели - ТОЛЬКО ФИТНЕС ТАБЛИЦЫ
 * Без учебных таблиц (UNIVERSITY, STUDENT, LECTURER, SUBJECT, EXAM_MARKS)
 */

// Получаем данные из родительского файла
$conn = getDBConnection();
?>

<!-- ТРЕНЕРЫ -->
<div class="tab-content active" id="trainers">
    <div class="form-section">
        <h3> Добавить тренера</h3>
        <form method="POST">
            <input type="hidden" name="table" value="trainers">
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group">
                    <label>Фамилия:</label>
                    <input type="text" name="surname" required>
                </div>
                <div class="form-group">
                    <label>Имя:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Отчество:</label>
                    <input type="text" name="patronymic">
                </div>
                <div class="form-group">
                    <label>Специализация:</label>
                    <input type="text" name="specialization">
                </div>
                <div class="form-group">
                    <label>Опыт (лет):</label>
                    <input type="number" name="experience" min="0" value="0">
                </div>
                <div class="form-group">
                    <label>Телефон:</label>
                    <input type="text" name="phone">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Описание:</label>
                    <textarea name="description"></textarea>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>🤖 Системный промпт для AI (дополнительные инструкции):</label>
                    <textarea name="system_prompt" rows="4" placeholder="Дополнительный контекст для AI тренера: стиль общения, особенности подхода..."></textarea>
                    <small style="color: #7f8c8d;">Необязательное поле. Будет использовано для настройки поведения AI-тренера.</small>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="ai_enabled" value="1" checked style="width: auto;">
                        <span>Включить AI режим (автоматические ответы от AI)</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
            <p style="margin-top: 10px; color: #7f8c8d; font-size: 14px;">
                После создания тренера вы сможете загрузить его фото через кнопку "Изменить"
            </p>
        </form>
    </div>
    
    <div class="table-section">
        <h3> Список тренеров</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>ФИО</th>
                    <th>Специализация</th>
                    <th>Опыт</th>
                    <th>Телефон</th>
                    <th>Email</th>
                    <th>AI</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trainers as $trainer): ?>
                <tr>
                    <td><?= $trainer['TRAINER_ID'] ?></td>
                    <td>
                        <?php if (!empty($trainer['PHOTO_URL'])): ?>
                            <img src="uploads/avatars/<?= htmlspecialchars($trainer['PHOTO_URL']) ?>" 
                                 alt="Фото" 
                                 style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;"
                                 onerror="this.src='uploads/avatars/default.png'">
                        <?php else: ?>
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px;">
                                <?= mb_substr($trainer['NAME'], 0, 1) . mb_substr($trainer['SURNAME'], 0, 1) ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($trainer['SURNAME'] . ' ' . $trainer['NAME']) ?></td>
                    <td><?= htmlspecialchars($trainer['SPECIALIZATION'] ?? '') ?></td>
                    <td><?= $trainer['EXPERIENCE'] ?> лет</td>
                    <td><?= htmlspecialchars($trainer['PHONE'] ?? '') ?></td>
                    <td><?= htmlspecialchars($trainer['EMAIL'] ?? '') ?></td>
                    <td>
                        <?php if ($trainer['AI_ENABLED']): ?>
                            <span style="color: #4CAF50; font-weight: 600;">✓ Вкл</span>
                        <?php else: ?>
                            <span style="color: #999;">✗ Выкл</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-edit" onclick='editTrainer(<?= json_encode($trainer) ?>)'>Изменить</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить тренера?')">
                                <input type="hidden" name="table" value="trainers">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $trainer['TRAINER_ID'] ?>">
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- КАТЕГОРИИ ТРЕНИРОВОК -->
<div class="tab-content" id="categories">
    <div class="form-section">
        <h3> Добавить категорию</h3>
        <form method="POST">
            <input type="hidden" name="table" value="workout_categories">
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group">
                    <label>Название категории:</label>
                    <input type="text" name="category_name" required>
                </div>
                <div class="form-group">
                    <label>Цвет:</label>
                    <input type="color" name="color_code" value="#29B6F6">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Описание:</label>
                    <textarea name="description"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
    </div>
    
    <div class="table-section">
        <h3> Список категорий</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Цвет</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= $cat['CATEGORY_ID'] ?></td>
                    <td><div style="width: 30px; height: 20px; background: <?= $cat['COLOR_CODE'] ?>; border-radius: 3px;"></div></td>
                    <td><?= htmlspecialchars($cat['CATEGORY_NAME']) ?></td>
                    <td><?= htmlspecialchars($cat['DESCRIPTION'] ?? '') ?></td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-edit" onclick='editCategory(<?= json_encode($cat) ?>)'>Изменить</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить категорию?')">
                                <input type="hidden" name="table" value="workout_categories">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $cat['CATEGORY_ID'] ?>">
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ТРЕНИРОВКИ -->
<div class="tab-content" id="workouts">
    <div class="form-section">
        <h3> Добавить тренировку</h3>
        <form method="POST">
            <input type="hidden" name="table" value="workouts">
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group">
                    <label>Название:</label>
                    <input type="text" name="workout_name" required>
                </div>
                <div class="form-group">
                    <label>Длительность (мин):</label>
                    <input type="number" name="duration" min="1" value="30" required>
                </div>
                <div class="form-group">
                    <label>Тип:</label>
                    <input type="text" name="workout_type">
                </div>
                <div class="form-group">
                    <label>Уровень сложности:</label>
                    <select name="difficulty_level">
                        <option value="Начальный">Начальный</option>
                        <option value="Средний" selected>Средний</option>
                        <option value="Продвинутый">Продвинутый</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Целевые мышцы:</label>
                    <input type="text" name="target_muscles">
                </div>
                <div class="form-group">
                    <label>Интенсивность (1-10):</label>
                    <input type="number" name="intensity" min="1" max="10" value="5">
                </div>
                <div class="form-group">
                    <label>Категория:</label>
                    <select name="category_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['CATEGORY_ID'] ?>"><?= htmlspecialchars($cat['CATEGORY_NAME']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Тренер:</label>
                    <select name="trainer_id" required>
                        <?php foreach ($trainers as $trainer): ?>
                            <option value="<?= $trainer['TRAINER_ID'] ?>"><?= htmlspecialchars($trainer['SURNAME'] . ' ' . $trainer['NAME']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Цвет метки:</label>
                    <input type="color" name="color_tag" value="#29B6F6">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Описание:</label>
                    <textarea name="description"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
    </div>
    
    <div class="table-section">
        <h3> Список тренировок</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Длительность</th>
                    <th>Тип</th>
                    <th>Сложность</th>
                    <th>Интенсивность</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($workouts as $workout): ?>
                <tr>
                    <td><?= $workout['WORKOUT_ID'] ?></td>
                    <td><?= htmlspecialchars($workout['WORKOUT_NAME']) ?></td>
                    <td><?= $workout['DURATION'] ?> мин</td>
                    <td><?= htmlspecialchars($workout['WORKOUT_TYPE'] ?? '') ?></td>
                    <td><?= htmlspecialchars($workout['DIFFICULTY_LEVEL'] ?? '') ?></td>
                    <td><?= $workout['INTENSITY'] ?>/10</td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-edit" onclick='editWorkout(<?= json_encode($workout) ?>)'>Изменить</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить тренировку?')">
                                <input type="hidden" name="table" value="workouts">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $workout['WORKOUT_ID'] ?>">
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ПОСТЫ В БЛОГЕ -->
<div class="tab-content" id="blog_posts">
    <div class="form-section">
        <h3> Добавить пост</h3>
        <form method="POST">
            <input type="hidden" name="table" value="blog_posts">
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Заголовок:</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Автор:</label>
                    <select name="author_id" required>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['USER_ID'] ?>"><?= htmlspecialchars($user['SURNAME'] . ' ' . $user['NAME']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Категория:</label>
                    <input type="text" name="category">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Превью:</label>
                    <textarea name="preview_text" rows="2"></textarea>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Контент:</label>
                    <textarea name="content" rows="5" required></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
    </div>
    
    <div class="table-section">
        <h3> Список постов</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Категория</th>
                    <th>Просмотры</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($blog_posts as $post): ?>
                <tr>
                    <td><?= $post['POST_ID'] ?></td>
                    <td><?= htmlspecialchars($post['TITLE']) ?></td>
                    <td><?= htmlspecialchars($post['CATEGORY'] ?? '') ?></td>
                    <td><?= $post['VIEWS_COUNT'] ?? 0 ?></td>
                    <td><?= date('d.m.Y', strtotime($post['CREATED_AT'])) ?></td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-edit" onclick='editBlogPost(<?= json_encode($post) ?>)'>Изменить</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить пост?')">
                                <input type="hidden" name="table" value="blog_posts">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $post['POST_ID'] ?>">
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- КОММЕНТАРИИ -->
<div class="tab-content" id="blog_comments">
    <div class="form-section">
        <h3> Добавить комментарий</h3>
        <form method="POST">
            <input type="hidden" name="table" value="blog_comments">
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group">
                    <label>Пост:</label>
                    <select name="post_id" required>
                        <option value="">Выберите пост</option>
                        <?php foreach ($blog_posts as $post): ?>
                            <option value="<?= $post['POST_ID'] ?>">
                                <?= htmlspecialchars($post['TITLE']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Пользователь:</label>
                    <select name="user_id" required>
                        <option value="">Выберите пользователя</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['USER_ID'] ?>">
                                <?= htmlspecialchars($user['SURNAME'] . ' ' . $user['NAME']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Текст комментария:</label>
                    <textarea name="comment_text" required style="min-height: 100px;" placeholder="Введите текст комментария..."></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Добавить комментарий</button>
        </form>
    </div>
    
    <div class="table-section">
        <h3> Список комментариев</h3>
        <?php
        $conn = getDBConnection();
        $comments_result = $conn->query("SELECT bc.*, bp.TITLE as POST_TITLE, u.SURNAME, u.NAME 
                                         FROM BLOG_COMMENTS bc 
                                         LEFT JOIN BLOG_POSTS bp ON bc.POST_ID = bp.POST_ID
                                         LEFT JOIN USERS u ON bc.USER_ID = u.USER_ID 
                                         ORDER BY bc.CREATED_AT DESC");
        ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пост</th>
                    <th>Пользователь</th>
                    <th>Комментарий</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($comment = $comments_result->fetch_assoc()): ?>
                <tr>
                    <td><?= $comment['COMMENT_ID'] ?></td>
                    <td><?= htmlspecialchars($comment['POST_TITLE']) ?></td>
                    <td><?= htmlspecialchars($comment['SURNAME'] . ' ' . $comment['NAME']) ?></td>
                    <td style="max-width: 300px; word-wrap: break-word;"><?= htmlspecialchars($comment['COMMENT_TEXT']) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($comment['CREATED_AT'])) ?></td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-edit" onclick='editBlogComment(<?= json_encode($comment) ?>)'>Изменить</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить комментарий?')">
                                <input type="hidden" name="table" value="blog_comments">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $comment['COMMENT_ID'] ?>">
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- СООБЩЕНИЯ -->
<div class="tab-content" id="messages">
    <div class="table-section">
        <h3> Список сообщений</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Тренер</th>
                    <th>Сообщение</th>
                    <th>Прочитано</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages_list as $msg): ?>
                <tr>
                    <td><?= $msg['MESSAGE_ID'] ?></td>
                    <td><?= $msg['USER_ID'] ?></td>
                    <td><?= $msg['TRAINER_ID'] ?></td>
                    <td><?= htmlspecialchars(substr($msg['MESSAGE_TEXT'], 0, 30)) ?>...</td>
                    <td><?= $msg['IS_READ'] ? '✅' : '⏳' ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($msg['SENT_AT'])) ?></td>
                    <td>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить сообщение?')">
                            <input type="hidden" name="table" value="messages">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $msg['MESSAGE_ID'] ?>">
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ПОЛЬЗОВАТЕЛИ -->
<div class="tab-content" id="users">
    <div class="form-section">
        <h3> Добавить пользователя</h3>
        <form method="POST">
            <input type="hidden" name="table" value="users">
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group">
                    <label>Фамилия:</label>
                    <input type="text" name="surname" required>
                </div>
                <div class="form-group">
                    <label>Имя:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Отчество:</label>
                    <input type="text" name="patronymic">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Пароль:</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Телефон:</label>
                    <input type="text" name="phone">
                </div>
                <div class="form-group">
                    <label>Тренер:</label>
                    <select name="trainer_id">
                        <option value="">Без тренера</option>
                        <?php foreach ($trainers as $trainer): ?>
                        <option value="<?= $trainer['TRAINER_ID'] ?>">
                            <?= htmlspecialchars($trainer['SURNAME'] . ' ' . $trainer['NAME']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_admin" value="1">
                        Администратор
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
    </div>
    
    <div class="table-section">
        <h3> Список пользователей</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Тренер</th>
                    <th>Роль</th>
                    <th>Дата регистрации</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['USER_ID'] ?></td>
                    <td><?= htmlspecialchars($user['SURNAME'] . ' ' . $user['NAME']) ?></td>
                    <td><?= htmlspecialchars($user['EMAIL']) ?></td>
                    <td><?= htmlspecialchars($user['PHONE'] ?? '-') ?></td>
                    <td><?= $user['TRAINER_NAME'] ? htmlspecialchars($user['TRAINER_NAME']) : '<span style="color: #999;">Не назначен</span>' ?></td>
                    <td><?= $user['IS_ADMIN'] ? '<strong style="color: #F44336;">Админ</strong>' : 'Пользователь' ?></td>
                    <td><?= date('d.m.Y', strtotime($user['REGISTRATION_DATE'])) ?></td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-edit" onclick='editUser(<?= json_encode($user) ?>)'>Изменить</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить пользователя?')">
                                <input type="hidden" name="table" value="users">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $user['USER_ID'] ?>">
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ==================== CHAT_MESSAGES ==================== -->
<div class="tab-content" id="chat_messages">
    <div class="form-section">
        <h3> Добавить сообщение в чат</h3>
        <form method="POST">
            <input type="hidden" name="table" value="chat_messages">
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group">
                    <label>Пользователь:</label>
                    <select name="user_id" required>
                        <option value="">Выберите пользователя</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['USER_ID'] ?>">
                                <?= htmlspecialchars($user['SURNAME'] . ' ' . $user['NAME']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Текст сообщения:</label>
                    <textarea name="message_text" required style="min-height: 100px;" placeholder="Введите текст сообщения..."></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Добавить сообщение</button>
        </form>
    </div>
    
    <div class="table-section">
        <h3> Список сообщений в чате</h3>
        <?php
        $conn = getDBConnection();
        $chat_result = $conn->query("SELECT cm.*, u.SURNAME, u.NAME, u.AVATAR_FILENAME 
                                      FROM CHAT_MESSAGES cm 
                                      LEFT JOIN USERS u ON cm.USER_ID = u.USER_ID 
                                      ORDER BY cm.SENT_AT DESC");
        ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Аватар</th>
                    <th>Сообщение</th>
                    <th>Дата и время</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($msg = $chat_result->fetch_assoc()): ?>
                <tr>
                    <td><?= $msg['MESSAGE_ID'] ?></td>
                    <td><?= htmlspecialchars($msg['SURNAME'] . ' ' . $msg['NAME']) ?></td>
                    <td>
                        <?php if ($msg['AVATAR_FILENAME']): ?>
                            <img src="../uploads/avatars/<?= htmlspecialchars($msg['AVATAR_FILENAME']) ?>" 
                                 alt="Avatar" 
                                 style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #0277BD; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                <?= strtoupper(substr($msg['NAME'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td style="max-width: 300px; word-wrap: break-word;"><?= htmlspecialchars($msg['MESSAGE_TEXT']) ?></td>
                    <td><?= date('d.m.Y H:i:s', strtotime($msg['SENT_AT'])) ?></td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-edit" onclick='editChatMessage(<?= json_encode($msg) ?>)'>Изменить</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить сообщение?')">
                                <input type="hidden" name="table" value="chat_messages">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $msg['MESSAGE_ID'] ?>">
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php closeDBConnection($conn); ?>

<script>
// JavaScript функции для редактирования

function editTrainer(data) {
    document.getElementById('modalTitle').textContent = 'Редактировать тренера';
    document.getElementById('modalBody').innerHTML = `
        <form method="POST">
            <input type="hidden" name="table" value="trainers">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="${data.TRAINER_ID}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Фамилия:</label>
                    <input type="text" name="surname" value="${escapeHtml(data.SURNAME)}" required>
                </div>
                <div class="form-group">
                    <label>Имя:</label>
                    <input type="text" name="name" value="${escapeHtml(data.NAME)}" required>
                </div>
                <div class="form-group">
                    <label>Отчество:</label>
                    <input type="text" name="patronymic" value="${escapeHtml(data.PATRONYMIC)}">
                </div>
                <div class="form-group">
                    <label>Специализация:</label>
                    <input type="text" name="specialization" value="${escapeHtml(data.SPECIALIZATION)}">
                </div>
                <div class="form-group">
                    <label>Опыт (лет):</label>
                    <input type="number" name="experience" value="${data.EXPERIENCE}" min="0">
                </div>
                <div class="form-group">
                    <label>Телефон:</label>
                    <input type="text" name="phone" value="${escapeHtml(data.PHONE)}">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="${escapeHtml(data.EMAIL)}">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Описание:</label>
                    <textarea name="description">${escapeHtml(data.DESCRIPTION)}</textarea>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>🤖 Системный промпт для AI:</label>
                    <textarea name="system_prompt" rows="4">${escapeHtml(data.SYSTEM_PROMPT)}</textarea>
                    <small style="color: #7f8c8d;">Дополнительные инструкции для AI-тренера.</small>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="ai_enabled" value="1" ${data.AI_ENABLED ? 'checked' : ''} style="width: auto;">
                        <span>✨ Включить AI режим</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Сохранить изменения профиля</button>
        </form>
        
        <hr style="margin: 30px 0; border: 1px solid #e0e0e0;">
        
        <div style="margin-top: 20px;">
            <h4>🖼️ Управление фото тренера</h4>
            ${data.PHOTO_URL ? `
                <div style="margin: 10px 0;">
                    <img src="../uploads/avatars/${data.PHOTO_URL}" alt="Фото тренера" style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px;" onerror="this.src='../uploads/avatars/default.png'">
                    <form method="POST" style="display: inline-block; margin-left: 10px; vertical-align: top;">
                        <input type="hidden" name="table" value="trainers">
                        <input type="hidden" name="action" value="delete_photo">
                        <input type="hidden" name="id" value="${data.TRAINER_ID}">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить фото?')">Удалить фото</button>
                    </form>
                </div>
            ` : '<p style="color: #7f8c8d;">Фото не загружено</p>'}
            <form method="POST" enctype="multipart/form-data" style="margin-top: 10px;">
                <input type="hidden" name="table" value="trainers">
                <input type="hidden" name="action" value="upload_photo">
                <input type="hidden" name="id" value="${data.TRAINER_ID}">
                <div class="form-group">
                    <label>Загрузить новое фото:</label>
                    <input type="file" name="photo" accept="image/*" required>
                    <small style="display: block; color: #7f8c8d; margin-top: 5px;">Форматы: JPG, PNG, GIF, WEBP. Максимум 5 МБ.</small>
                </div>
                <button type="submit" class="btn btn-primary">Загрузить фото</button>
            </form>
        </div>
    `;
    document.getElementById('editModal').style.display = 'block';
}

function editCategory(data) {
    document.getElementById('modalTitle').textContent = 'Редактировать категорию';
    document.getElementById('modalBody').innerHTML = `
        <form method="POST">
            <input type="hidden" name="table" value="workout_categories">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="${data.CATEGORY_ID}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Название категории:</label>
                    <input type="text" name="category_name" value="${escapeHtml(data.CATEGORY_NAME)}" required>
                </div>
                <div class="form-group">
                    <label>Цвет:</label>
                    <input type="color" name="color_code" value="${data.COLOR_CODE}">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Описание:</label>
                    <textarea name="description">${escapeHtml(data.DESCRIPTION)}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    `;
    document.getElementById('editModal').style.display = 'block';
}

function editWorkout(data) {
    let categoryOptions = '';
    categories.forEach(cat => {
        categoryOptions += `<option value="${cat.CATEGORY_ID}" ${cat.CATEGORY_ID == data.CATEGORY_ID ? 'selected' : ''}>${escapeHtml(cat.CATEGORY_NAME)}</option>`;
    });
    
    let trainerOptions = '';
    trainers.forEach(trainer => {
        trainerOptions += `<option value="${trainer.TRAINER_ID}" ${trainer.TRAINER_ID == data.TRAINER_ID ? 'selected' : ''}>${escapeHtml(trainer.SURNAME)} ${escapeHtml(trainer.NAME)}</option>`;
    });
    
    document.getElementById('modalTitle').textContent = 'Редактировать тренировку';
    document.getElementById('modalBody').innerHTML = `
        <form method="POST">
            <input type="hidden" name="table" value="workouts">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="${data.WORKOUT_ID}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Название:</label>
                    <input type="text" name="workout_name" value="${escapeHtml(data.WORKOUT_NAME)}" required>
                </div>
                <div class="form-group">
                    <label>Длительность (мин):</label>
                    <input type="number" name="duration" value="${data.DURATION}" required>
                </div>
                <div class="form-group">
                    <label>Тип:</label>
                    <input type="text" name="workout_type" value="${escapeHtml(data.WORKOUT_TYPE)}">
                </div>
                <div class="form-group">
                    <label>Уровень сложности:</label>
                    <select name="difficulty_level">
                        <option value="Начальный" ${data.DIFFICULTY_LEVEL == 'Начальный' ? 'selected' : ''}>Начальный</option>
                        <option value="Средний" ${data.DIFFICULTY_LEVEL == 'Средний' ? 'selected' : ''}>Средний</option>
                        <option value="Продвинутый" ${data.DIFFICULTY_LEVEL == 'Продвинутый' ? 'selected' : ''}>Продвинутый</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Целевые мышцы:</label>
                    <input type="text" name="target_muscles" value="${escapeHtml(data.TARGET_MUSCLES)}">
                </div>
                <div class="form-group">
                    <label>Интенсивность (1-10):</label>
                    <input type="number" name="intensity" value="${data.INTENSITY}" min="1" max="10">
                </div>
                <div class="form-group">
                    <label>Категория:</label>
                    <select name="category_id" required>
                        ${categoryOptions}
                    </select>
                </div>
                <div class="form-group">
                    <label>Тренер:</label>
                    <select name="trainer_id" required>
                        ${trainerOptions}
                    </select>
                </div>
                <div class="form-group">
                    <label>Цвет метки:</label>
                    <input type="color" name="color_tag" value="${data.COLOR_TAG}">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Описание:</label>
                    <textarea name="description">${escapeHtml(data.DESCRIPTION)}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    `;
    document.getElementById('editModal').style.display = 'block';
}

function editBlogPost(data) {
    let userOptions = '';
    users.forEach(user => {
        userOptions += `<option value="${user.USER_ID}" ${user.USER_ID == data.AUTHOR_ID ? 'selected' : ''}>${escapeHtml(user.SURNAME)} ${escapeHtml(user.NAME)}</option>`;
    });
    
    document.getElementById('modalTitle').textContent = 'Редактировать пост';
    document.getElementById('modalBody').innerHTML = `
        <form method="POST">
            <input type="hidden" name="table" value="blog_posts">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="${data.POST_ID}">
            <div class="form-grid">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Заголовок:</label>
                    <input type="text" name="title" value="${escapeHtml(data.TITLE)}" required>
                </div>
                <div class="form-group">
                    <label>Автор:</label>
                    <select name="author_id" required>
                        ${userOptions}
                    </select>
                </div>
                <div class="form-group">
                    <label>Категория:</label>
                    <input type="text" name="category" value="${escapeHtml(data.CATEGORY)}">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Превью:</label>
                    <textarea name="preview_text" rows="2">${escapeHtml(data.PREVIEW_TEXT)}</textarea>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Контент:</label>
                    <textarea name="content" rows="5" required>${escapeHtml(data.CONTENT)}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    `;
    document.getElementById('editModal').style.display = 'block';
}

function editUser(data) {
    document.getElementById('modalTitle').textContent = 'Редактировать пользователя';
    document.getElementById('modalBody').innerHTML = `
        <form method="POST">
            <input type="hidden" name="table" value="users">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="${data.USER_ID}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Фамилия:</label>
                    <input type="text" name="surname" value="${escapeHtml(data.SURNAME)}" required>
                </div>
                <div class="form-group">
                    <label>Имя:</label>
                    <input type="text" name="name" value="${escapeHtml(data.NAME)}" required>
                </div>
                <div class="form-group">
                    <label>Отчество:</label>
                    <input type="text" name="patronymic" value="${escapeHtml(data.PATRONYMIC)}">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="${escapeHtml(data.EMAIL)}" required>
                </div>
                <div class="form-group">
                    <label>Пароль (оставьте пустым, чтобы не менять):</label>
                    <input type="password" name="password" placeholder="Новый пароль">
                </div>
                <div class="form-group">
                    <label>Телефон:</label>
                    <input type="text" name="phone" value="${escapeHtml(data.PHONE)}">
                </div>
                <div class="form-group">
                    <label>Тренер:</label>
                    <select name="trainer_id">
                        <option value="">Без тренера</option>
                        ${trainers.map(t => `
                            <option value="${t.TRAINER_ID}" ${t.TRAINER_ID == data.TRAINER_ID ? 'selected' : ''}>
                                ${escapeHtml(t.SURNAME)} ${escapeHtml(t.NAME)}
                            </option>
                        `).join('')}
                    </select>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_admin" value="1" ${Number(data.IS_ADMIN) === 1 ? 'checked' : ''}>
                        Администратор
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Сохранить изменения профиля</button>
        </form>
        
        <hr style="margin: 30px 0; border: 1px solid #e0e0e0;">
        
        <div style="margin-top: 20px;">
            <h4>Управление аватаром</h4>
            ${data.AVATAR_FILENAME ? `
                <div style="margin: 10px 0;">
                    <img src="../uploads/avatars/${data.AVATAR_FILENAME}" alt="Аватар" style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                    <form method="POST" style="display: inline-block; margin-left: 10px;">
                        <input type="hidden" name="table" value="users">
                        <input type="hidden" name="action" value="delete_avatar">
                        <input type="hidden" name="id" value="${data.USER_ID}">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить аватар?')">Удалить аватар</button>
                    </form>
                </div>
            ` : '<p>Аватар не загружен</p>'}
            <form method="POST" enctype="multipart/form-data" style="margin-top: 10px;">
                <input type="hidden" name="table" value="users">
                <input type="hidden" name="action" value="upload_avatar">
                <input type="hidden" name="id" value="${data.USER_ID}">
                <div class="form-group">
                    <label>Загрузить новый аватар:</label>
                    <input type="file" name="avatar" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary">Загрузить</button>
            </form>
        </div>
    `;
    document.getElementById('editModal').style.display = 'block';
}

// ==================== CHAT_MESSAGES ====================
function editBlogComment(data) {
    document.getElementById('modalTitle').textContent = 'Редактировать комментарий';
    document.getElementById('modalBody').innerHTML = `
        <form method="POST">
            <input type="hidden" name="table" value="blog_comments">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="${data.COMMENT_ID}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Пост:</label>
                    <select name="post_id" required>
                        ${blog_posts.map(post => `
                            <option value="${post.POST_ID}" ${post.POST_ID == data.POST_ID ? 'selected' : ''}>
                                ${escapeHtml(post.TITLE)}
                            </option>
                        `).join('')}
                    </select>
                </div>
                <div class="form-group">
                    <label>Пользователь:</label>
                    <select name="user_id" required>
                        ${users.map(u => `
                            <option value="${u.USER_ID}" ${u.USER_ID == data.USER_ID ? 'selected' : ''}>
                                ${escapeHtml(u.SURNAME)} ${escapeHtml(u.NAME)}
                            </option>
                        `).join('')}
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Текст комментария:</label>
                    <textarea name="comment_text" required style="min-height: 100px;">${escapeHtml(data.COMMENT_TEXT)}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    `;
    document.getElementById('editModal').style.display = 'block';
}

function editMessage(data) {
    document.getElementById('modalTitle').textContent = 'Редактировать сообщение';
    document.getElementById('modalBody').innerHTML = `
        <form method="POST">
            <input type="hidden" name="table" value="messages">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="${data.MESSAGE_ID}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Пользователь:</label>
                    <select name="user_id" required>
                        ${users.map(u => `
                            <option value="${u.USER_ID}" ${u.USER_ID == data.USER_ID ? 'selected' : ''}>
                                ${escapeHtml(u.SURNAME)} ${escapeHtml(u.NAME)}
                            </option>
                        `).join('')}
                    </select>
                </div>
                <div class="form-group">
                    <label>Тренер:</label>
                    <select name="trainer_id" required>
                        ${trainers.map(t => `
                            <option value="${t.TRAINER_ID}" ${t.TRAINER_ID == data.TRAINER_ID ? 'selected' : ''}>
                                ${escapeHtml(t.SURNAME)} ${escapeHtml(t.NAME)}
                            </option>
                        `).join('')}
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Текст сообщения:</label>
                    <textarea name="message_text" required style="min-height: 100px;">${escapeHtml(data.MESSAGE_TEXT)}</textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_from_trainer" value="1" ${Number(data.IS_FROM_TRAINER) === 1 ? 'checked' : ''}>
                        Сообщение от тренера
                    </label>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_read" value="1" ${Number(data.IS_READ) === 1 ? 'checked' : ''}>
                        Прочитано
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    `;
    document.getElementById('editModal').style.display = 'block';
}

function editChatMessage(data) {
    document.getElementById('modalTitle').textContent = 'Редактировать сообщение в чате';
    document.getElementById('modalBody').innerHTML = `
        <form method="POST">
            <input type="hidden" name="table" value="chat_messages">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="${data.MESSAGE_ID}">
            <div class="form-grid">
                <div class="form-group">
                    <label>Пользователь:</label>
                    <select name="user_id" required>
                        ${users.map(u => `
                            <option value="${u.USER_ID}" ${u.USER_ID == data.USER_ID ? 'selected' : ''}>
                                ${escapeHtml(u.SURNAME)} ${escapeHtml(u.NAME)}
                            </option>
                        `).join('')}
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Текст сообщения:</label>
                    <textarea name="message_text" required style="min-height: 100px;">${escapeHtml(data.MESSAGE_TEXT)}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    `;
    document.getElementById('editModal').style.display = 'block';
}
</script>

