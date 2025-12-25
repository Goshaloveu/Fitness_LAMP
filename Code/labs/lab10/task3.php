<?php
// ============================================
// PHP ЛОГИКА ДОЛЖНА БЫТЬ ДО ЛЮБОГО HTML!
// ============================================

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../labs/lab9/db_config.php';

// Проверка авторизации
if (!isLoggedIn()) {
    // Если не авторизован, показываем предупреждение
    include '../../includes/header.php';
    include '../../includes/nav.php';
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Задание 3 - Общий чат</title>
        <link rel="stylesheet" href="../../style.css">
    </head>
    <body>
        <main class="main-content container">
            <section class="content-area">
                <div style="text-align: center; padding: 40px; background: #FFF3CD; border: 2px solid #FFC107; border-radius: 10px; margin: 20px;">
                    <h2 style="color: #F57C00; margin-bottom: 15px;">🔒 Доступ ограничен</h2>
                    <p>Чат доступен только авторизованным пользователям.</p>
                    <a href="../../login.php" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #0277BD; color: white; text-decoration: none; border-radius: 8px;">
                        Войти в систему
                    </a>
                </div>
            </section>
        </main>
        <?php include '../../includes/footer.php'; ?>
    </body>
    </html>
    <?php
    exit;
}

$current_user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 3 - Общий чат</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        .content-area { max-width: 100%; overflow-x: hidden; }
        
        .chat-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 900px;
            margin: 20px auto;
            display: flex;
            flex-direction: column;
            height: calc(100vh - 300px);
            min-height: 600px;
        }
        
        .chat-header {
            background: linear-gradient(135deg, #0277BD 0%, #01579B 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .chat-header h1 {
            margin: 0;
            font-size: 1.5em;
        }
        
        .online-users {
            font-size: 0.9em;
            opacity: 0.9;
            margin-top: 5px;
        }
        
        .search-bar {
            padding: 15px;
            background: #E3F2FD;
            border-bottom: 2px solid #29B6F6;
        }
        
        .search-input {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #29B6F6;
            border-radius: 25px;
            font-size: 1em;
            transition: all 0.3s;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #0277BD;
            box-shadow: 0 0 0 3px rgba(2, 119, 189, 0.1);
        }
        
        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #F5F5F5;
        }
        
        .message {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            animation: fadeIn 0.3s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .message-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0277BD, #29B6F6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.9em;
            flex-shrink: 0;
            overflow: hidden;
        }
        
        .message-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .message-content {
            flex: 1;
            background: white;
            padding: 12px 16px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        
        .message-author {
            font-weight: 600;
            color: #0277BD;
        }
        
        .message-time {
            font-size: 0.85em;
            color: #999;
        }
        
        .message-text {
            color: #333;
            line-height: 1.5;
            word-wrap: break-word;
        }
        
        .message-form {
            padding: 20px;
            background: white;
            border-top: 2px solid #E0E0E0;
        }
        
        .message-input-group {
            display: flex;
            gap: 10px;
        }
        
        .message-input {
            flex: 1;
            padding: 12px 18px;
            border: 2px solid #E0E0E0;
            border-radius: 25px;
            font-size: 1em;
            transition: all 0.3s;
            font-family: inherit;
        }
        
        .message-input:focus {
            outline: none;
            border-color: #0277BD;
            box-shadow: 0 0 0 3px rgba(2, 119, 189, 0.1);
        }
        
        .send-btn {
            padding: 12px 30px;
            background: linear-gradient(135deg, #0277BD 0%, #01579B 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .send-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(2, 119, 189, 0.4);
        }
        
        .send-btn:active {
            transform: translateY(0);
        }
        
        .no-messages {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 1.1em;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #0277BD;
        }
        
        .highlight {
            background-color: #FFEB3B;
            padding: 2px 4px;
            border-radius: 3px;
        }
        
        .auth-warning {
            text-align: center;
            padding: 40px;
            background: #FFF3CD;
            border: 2px solid #FFC107;
            border-radius: 10px;
            margin: 20px;
        }
        
        .auth-warning h2 {
            color: #F57C00;
            margin-bottom: 15px;
        }
        
        /* Адаптив для планшетов */
        @media (max-width: 768px) {
            .chat-container {
                height: calc(100vh - 250px);
                min-height: 500px;
            }
            
            .search-bar {
                padding: 10px;
            }
            
            .search-input {
                font-size: 0.9em;
            }
            
            .messages-area {
                padding: 15px;
            }
            
            .message {
                gap: 10px;
            }
            
            .message-avatar {
                width: 35px;
                height: 35px;
                font-size: 0.8em;
            }
            
            .message-content {
                font-size: 0.9em;
            }
            
            .message-form {
                padding: 15px;
            }
            
            .message-input-group {
                gap: 8px;
            }
            
            .message-input {
                padding: 10px 15px;
                font-size: 0.9em;
            }
            
            .send-btn {
                padding: 10px 20px;
                font-size: 0.9em;
            }
        }
        
        /* Адаптив для мобильных устройств */
        @media (max-width: 480px) {
            .chat-container {
                height: calc(100vh - 200px);
                min-height: 450px;
                border-radius: 10px;
            }
            
            .chat-header h1 {
                font-size: 1.2em;
            }
            
            .online-users {
                font-size: 0.8em;
            }
            
            .search-bar {
                padding: 8px;
            }
            
            .search-input {
                padding: 8px 12px;
                font-size: 0.85em;
            }
            
            .messages-area {
                padding: 10px;
            }
            
            .message {
                gap: 8px;
                margin-bottom: 15px;
            }
            
            .message-avatar {
                width: 32px;
                height: 32px;
                font-size: 0.75em;
            }
            
            .message-content {
                font-size: 0.85em;
            }
            
            .message-bubble {
                padding: 10px 12px;
            }
            
            .message-time {
                font-size: 0.7em;
            }
            
            .message-form {
                padding: 10px;
            }
            
            .message-input-group {
                flex-direction: column;
                gap: 8px;
            }
            
            .message-input {
                width: 100%;
                padding: 10px 12px;
                font-size: 0.85em;
            }
            
            .send-btn {
                width: 100%;
                padding: 12px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <div class="chat-container">
                <div class="chat-header">
                    <h1>💬 Общий чат</h1>
                    <div class="online-users">
                        Добро пожаловать, <strong><?= htmlspecialchars($current_user['surname'] . ' ' . $current_user['name']) ?></strong>
                    </div>
                </div>

                <div class="search-bar">
                    <input 
                        type="text" 
                        class="search-input" 
                        id="searchInput" 
                        placeholder="🔍 Поиск по сообщениям..."
                        onkeyup="searchMessages()"
                    >
                </div>

                <div class="messages-area" id="messagesArea">
                    <div class="loading">Загрузка сообщений...</div>
                </div>

                <form class="message-form" id="messageForm" onsubmit="sendMessage(event)">
                    <div class="message-input-group">
                        <input 
                            type="text" 
                            class="message-input" 
                            id="messageInput" 
                            placeholder="Введите сообщение..."
                            required
                            maxlength="500"
                        >
                        <button type="submit" class="send-btn">📤 Отправить</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <?php include '../../includes/footer.php'; ?>
    
    <script>
        let lastMessageId = 0;
        let searchQuery = '';
        let updateInterval;

        // Загрузка сообщений
        function loadMessages() {
            fetch('chat_api.php?action=get_messages&last_id=' + lastMessageId + '&search=' + encodeURIComponent(searchQuery))
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.messages.length > 0) {
                            // Если это первая загрузка, очищаем область сообщений
                            if (lastMessageId === 0) {
                                document.getElementById('messagesArea').innerHTML = '';
                            }
                            
                            const messagesArea = document.getElementById('messagesArea');
                            const isAtBottom = messagesArea.scrollHeight - messagesArea.scrollTop <= messagesArea.clientHeight + 100;
                            
                            data.messages.forEach(msg => {
                                if (msg.message_id > lastMessageId) {
                                    lastMessageId = msg.message_id;
                                }
                                appendMessage(msg);
                            });
                            
                            // Автоскролл только если пользователь был внизу
                            if (isAtBottom) {
                                messagesArea.scrollTop = messagesArea.scrollHeight;
                            }
                        } else if (lastMessageId === 0) {
                            document.getElementById('messagesArea').innerHTML = 
                                '<div class="no-messages">📭 Пока нет сообщений. Будьте первым!</div>';
                        }
                    }
                })
                .catch(error => console.error('Ошибка загрузки сообщений:', error));
        }

        // Добавление сообщения в DOM
        function appendMessage(msg) {
            const messagesArea = document.getElementById('messagesArea');
            
            // Проверяем, не добавлено ли уже это сообщение
            if (document.getElementById('msg-' + msg.message_id)) {
                return;
            }
            
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message';
            messageDiv.id = 'msg-' + msg.message_id;
            
            // Создаем аватар
            let avatarContent;
            if (msg.avatar_filename) {
                avatarContent = `<img src="../../uploads/avatars/${escapeHtml(msg.avatar_filename)}" alt="Аватар">`;
            } else {
                const initials = msg.surname.charAt(0) + msg.name.charAt(0);
                avatarContent = initials;
            }
            
            // Подсветка поискового запроса
            let messageText = escapeHtml(msg.message_text);
            if (searchQuery && searchQuery.length > 0) {
                const regex = new RegExp('(' + escapeRegex(searchQuery) + ')', 'gi');
                messageText = messageText.replace(regex, '<span class="highlight">$1</span>');
            }
            
            messageDiv.innerHTML = `
                <div class="message-avatar">${avatarContent}</div>
                <div class="message-content">
                    <div class="message-header">
                        <span class="message-author">${escapeHtml(msg.surname + ' ' + msg.name)}</span>
                        <span class="message-time">${formatTime(msg.sent_at)}</span>
                    </div>
                    <div class="message-text">${messageText}</div>
                </div>
            `;
            
            messagesArea.appendChild(messageDiv);
        }

        // Отправка сообщения
        function sendMessage(event) {
            event.preventDefault();
            
            const input = document.getElementById('messageInput');
            const text = input.value.trim();
            
            if (text === '') return;
            
            const formData = new FormData();
            formData.append('action', 'send_message');
            formData.append('message', text);
            
            fetch('chat_api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    input.value = '';
                    loadMessages(); // Обновляем список сообщений
                } else {
                    alert('Ошибка при отправке сообщения: ' + (data.error || 'Неизвестная ошибка'));
                }
            })
            .catch(error => {
                console.error('Ошибка отправки сообщения:', error);
                alert('Ошибка при отправке сообщения');
            });
        }

        // Поиск по сообщениям
        function searchMessages() {
            searchQuery = document.getElementById('searchInput').value.trim();
            lastMessageId = 0; // Сбрасываем для полной перезагрузки
            document.getElementById('messagesArea').innerHTML = '<div class="loading">Поиск...</div>';
            loadMessages();
        }

        // Форматирование времени
        function formatTime(datetime) {
            const date = new Date(datetime);
            const now = new Date();
            const diff = now - date;
            
            // Если сегодня
            if (diff < 86400000 && date.getDate() === now.getDate()) {
                return date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
            }
            
            // Если вчера
            if (diff < 172800000 && date.getDate() === now.getDate() - 1) {
                return 'Вчера ' + date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
            }
            
            // Иначе полная дата
            return date.toLocaleDateString('ru-RU') + ' ' + date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
        }

        // Экранирование HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Экранирование для регулярных выражений
        function escapeRegex(text) {
            return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        // Начальная загрузка
        loadMessages();

        // Обновление каждую секунду (имитация real-time)
        updateInterval = setInterval(loadMessages, 1000);

        // Остановка обновлений при закрытии страницы
        window.addEventListener('beforeunload', () => {
            clearInterval(updateInterval);
        });
    </script>
</body>
</html>

