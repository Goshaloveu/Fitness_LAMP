<?php
/**
 * Страница общения с тренером
 * Лабораторная работа 11: Чат-бот с AI тренером
 */

require_once 'includes/auth.php';

// Проверка авторизации
if (!isLoggedIn()) {
    header('Location: login.php?redirect=coach.php');
    exit;
}

require_once 'labs/lab9/db_config.php';

$userId = $_SESSION['user_id'];
$conn = getDBConnection();

// Получаем информацию о тренере пользователя
$query = "SELECT t.*, u.TRAINER_ID 
          FROM users u 
          LEFT JOIN trainers t ON u.TRAINER_ID = t.TRAINER_ID 
          WHERE u.USER_ID = $userId";
$result = executeQuery($conn, $query);
$userData = $result->fetch_assoc();

$hasTrainer = !empty($userData['TRAINER_ID']);
$trainer = $hasTrainer ? $userData : null;

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Связь с тренером - Портал фитнес-тренировок</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        /* Стили для чата */
        .coach-chat-container {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        
        .coach-info-panel {
            flex: 0 0 300px;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        
        .coach-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            font-weight: bold;
            overflow: hidden;
            position: relative;
        }
        
        .coach-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .coach-avatar-initials {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .coach-name {
            text-align: center;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        
        .coach-spec {
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .coach-details {
            border-top: 1px solid #ecf0f1;
            padding-top: 15px;
            margin-top: 15px;
        }
        
        .coach-detail-item {
            margin-bottom: 10px;
            font-size: 14px;
            color: #555;
        }
        
        .coach-detail-label {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .chat-panel {
            flex: 1;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            height: 600px;
        }
        
        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            font-weight: 600;
            font-size: 18px;
        }
        
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f8f9fa;
        }
        
        .chat-message {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .chat-message.from-trainer {
            flex-direction: row;
        }
        
        .chat-message.from-user {
            flex-direction: row-reverse;
        }
        
        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
            flex-shrink: 0;
            overflow: hidden;
            position: relative;
        }
        
        .message-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .message-avatar-initials {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .message-content {
            max-width: 70%;
        }
        
        .message-bubble {
            padding: 12px 16px;
            border-radius: 15px;
            margin-bottom: 5px;
            word-wrap: break-word;
            line-height: 1.5;
        }
        
        .message-bubble ul,
        .message-bubble ol {
            margin: 5px 0;
            padding-left: 20px;
        }
        
        .message-bubble li {
            margin: 3px 0;
        }
        
        .message-bubble strong {
            font-weight: 600;
        }
        
        .message-bubble em {
            font-style: italic;
        }
        
        .message-bubble code {
            background: rgba(0, 0, 0, 0.1);
            padding: 2px 5px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 0.95em;
        }
        
        .from-user .message-bubble code {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .message-bubble h2,
        .message-bubble h3,
        .message-bubble h4 {
            margin: 10px 0 5px 0;
            font-weight: 600;
            line-height: 1.3;
        }
        
        .message-bubble h2 { font-size: 1.3em; }
        .message-bubble h3 { font-size: 1.2em; }
        .message-bubble h4 { font-size: 1.1em; }
        
        .message-bubble p {
            margin: 0;
        }
        
        .message-bubble p + p {
            margin-top: 10px;
        }
        
        .from-trainer .message-bubble {
            background: white;
            border: 1px solid #e1e8ed;
            color: #2c3e50;
        }
        
        .from-user .message-bubble {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .message-time {
            font-size: 11px;
            color: #95a5a6;
            padding: 0 5px;
        }
        
        .from-user .message-time {
            text-align: right;
        }
        
        .chat-input-area {
            border-top: 1px solid #e1e8ed;
            padding: 15px 20px;
            background: white;
        }
        
        .chat-input-form {
            display: flex;
            gap: 10px;
        }
        
        .chat-input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #e1e8ed;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }
        
        .chat-input:focus {
            border-color: #667eea;
        }
        
        .chat-send-btn {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .chat-send-btn:hover {
            transform: scale(1.05);
        }
        
        .chat-send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .no-trainer-message {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .no-trainer-message h2 {
            color: #e74c3c;
            margin-bottom: 15px;
        }
        
        .no-trainer-message p {
            color: #7f8c8d;
            font-size: 16px;
            line-height: 1.6;
        }
        
        .typing-indicator {
            display: none;
            align-items: center;
            gap: 5px;
            padding: 10px 15px;
            background: white;
            border-radius: 15px;
            width: fit-content;
            margin-bottom: 20px;
        }
        
        .typing-indicator.active {
            display: flex;
        }
        
        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #95a5a6;
            animation: typing 1.4s infinite;
        }
        
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        
        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }
        
        .empty-chat {
            text-align: center;
            padding: 40px 20px;
            color: #95a5a6;
        }
        
        .empty-chat-icon {
            font-size: 64px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .coach-chat-container {
                flex-direction: column;
            }
            
            .coach-info-panel {
                flex: 1;
                position: static;
            }
            
            .chat-panel {
                height: 500px;
            }
            
            .message-content {
                max-width: 85%;
            }
            
            .chat-input-form {
                gap: 8px;
            }
            
            .chat-input {
                font-size: 0.9em;
            }
            
            .chat-send-btn {
                padding: 10px 20px;
                font-size: 0.9em;
            }
        }
        
        /* Адаптив для мобильных устройств */
        @media (max-width: 480px) {
            .coach-info-panel {
                padding: 15px;
            }
            
            .coach-avatar {
                width: 100px;
                height: 100px;
                font-size: 40px;
            }
            
            .coach-name {
                font-size: 18px;
            }
            
            .coach-spec {
                font-size: 13px;
            }
            
            .coach-detail-item {
                font-size: 13px;
            }
            
            .chat-panel {
                height: 450px;
            }
            
            .chat-header {
                padding: 12px 15px;
                font-size: 16px;
            }
            
            .chat-messages {
                padding: 15px;
            }
            
            .chat-message {
                gap: 10px;
                margin-bottom: 15px;
            }
            
            .message-avatar {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }
            
            .message-content {
                max-width: 90%;
                font-size: 0.85em;
            }
            
            .message-bubble {
                padding: 10px 12px;
            }
            
            .message-time {
                font-size: 10px;
            }
            
            .chat-input-area {
                padding: 10px;
            }
            
            .chat-input-form {
                flex-direction: column;
                gap: 8px;
            }
            
            .chat-input {
                width: 100%;
                padding: 10px 12px;
                font-size: 0.85em;
            }
            
            .chat-send-btn {
                width: 100%;
                padding: 12px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area" style="grid-column: 1 / -1;">            
            <?php if ($hasTrainer): ?>
                <div class="coach-chat-container">
                    <!-- Панель информации о тренере -->
                    <div class="coach-info-panel">
                        <div class="coach-avatar">
                            <?php if (!empty($trainer['PHOTO_URL'])): ?>
                                <img src="uploads/avatars/<?= htmlspecialchars($trainer['PHOTO_URL']) ?>" 
                                     alt="<?= htmlspecialchars($trainer['NAME'] . ' ' . $trainer['SURNAME']) ?>"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <span class="coach-avatar-initials" style="display: none;">
                                    <?= mb_substr($trainer['NAME'], 0, 1) . mb_substr($trainer['SURNAME'], 0, 1) ?>
                                </span>
                            <?php else: ?>
                                <span class="coach-avatar-initials">
                                    <?= mb_substr($trainer['NAME'], 0, 1) . mb_substr($trainer['SURNAME'], 0, 1) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="coach-name">
                            <?= htmlspecialchars($trainer['SURNAME'] . ' ' . $trainer['NAME']) ?>
                        </div>
                        <div class="coach-spec">
                            <?= htmlspecialchars($trainer['SPECIALIZATION'] ?? 'Фитнес-тренер') ?>
                        </div>
                        
                        <div class="coach-details">
                            <div class="coach-detail-item">
                                <span class="coach-detail-label">Опыт:</span>
                                <?= htmlspecialchars($trainer['EXPERIENCE'] ?? '0') ?> лет
                            </div>
                            <?php if (!empty($trainer['PHONE'])): ?>
                            <div class="coach-detail-item">
                                <span class="coach-detail-label">Телефон:</span>
                                <?= htmlspecialchars($trainer['PHONE']) ?>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($trainer['EMAIL'])): ?>
                            <div class="coach-detail-item">
                                <span class="coach-detail-label">Email:</span>
                                <?= htmlspecialchars($trainer['EMAIL']) ?>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($trainer['DESCRIPTION'])): ?>
                            <div class="coach-detail-item" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ecf0f1;">
                                <span class="coach-detail-label">О тренере:</span><br>
                                <span style="font-size: 13px; color: #7f8c8d;">
                                    <?= nl2br(htmlspecialchars($trainer['DESCRIPTION'])) ?>
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Панель чата -->
                    <div class="chat-panel">
                        <div class="chat-header">
                            Чат с тренером
                        </div>
                        
                        <div class="chat-messages" id="chatMessages">
                            <div class="empty-chat">
                                <div class="empty-chat-icon">💬</div>
                                <div>Загрузка сообщений...</div>
                            </div>
                        </div>
                        
                        <div class="chat-input-area">
                            <form class="chat-input-form" id="chatForm">
                                <input 
                                    type="text" 
                                    class="chat-input" 
                                    id="messageInput"
                                    placeholder="Напишите сообщение..."
                                    autocomplete="off"
                                    required
                                >
                                <button type="submit" class="chat-send-btn" id="sendBtn">
                                    Отправить
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="no-trainer-message">
                    <h2>😔 У вас пока нет назначенного тренера</h2>
                    <p>
                        Для получения доступа к персональному тренеру обратитесь к администратору сайта.<br>
                        Администратор назначит вам подходящего тренера в соответствии с вашими целями.
                    </p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <?php if ($hasTrainer): ?>
    <script>
        const trainerId = <?= $trainer['TRAINER_ID'] ?>;
        const trainerName = <?= json_encode($trainer['NAME'] . ' ' . $trainer['SURNAME']) ?>;
        const trainerInitials = <?= json_encode(mb_substr($trainer['NAME'], 0, 1) . mb_substr($trainer['SURNAME'], 0, 1)) ?>;
        const trainerPhoto = <?= json_encode($trainer['PHOTO_URL'] ?? null) ?>;
        
        const chatMessages = document.getElementById('chatMessages');
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        
        let isLoading = false;
        let lastMessageCount = 0;
        
        // Форматирование времени
        function formatTime(datetime) {
            const date = new Date(datetime);
            const now = new Date();
            const diff = now - date;
            const minutes = Math.floor(diff / 60000);
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);
            
            if (minutes < 1) return 'только что';
            if (minutes < 60) return `${minutes} мин назад`;
            if (hours < 24) return `${hours} ч назад`;
            if (days < 7) return `${days} д назад`;
            
            return date.toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric' }) + 
                   ' ' + date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
        }
        
        // Загрузка сообщений
        function loadMessages() {
            fetch(`labs/lab11/coach_chat_api.php?action=get_messages&trainer_id=${trainerId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // ИСПРАВЛЕНИЕ МИГАНИЯ: обновляем только если изменилось количество сообщений
                        if (data.messages.length === lastMessageCount && lastMessageCount > 0) {
                            return; // Ничего не изменилось, не перерисовываем
                        }
                        
                        if (data.messages.length === 0) {
                            if (lastMessageCount === 0) return; // Уже показываем пустой чат
                            chatMessages.innerHTML = `
                                <div class="empty-chat">
                                    <div class="empty-chat-icon">👋</div>
                                    <div>Начните общение с вашим тренером!</div>
                                </div>
                            `;
                        } else {
                            let html = '';
                            data.messages.forEach(msg => {
                                const initials = msg.sender_name.split(' ').map(n => n[0]).join('');
                                const messageClass = msg.is_from_trainer ? 'from-trainer' : 'from-user';
                                
                                // Для тренера применяем Markdown форматирование, для пользователя - обычное
                                const messageText = msg.is_from_trainer 
                                    ? formatMarkdown(msg.text) 
                                    : escapeHtml(msg.text).replace(/\n/g, '<br>');
                                
                                // Формируем аватарку - либо изображение, либо инициалы
                                const avatarPath = msg.sender_avatar && msg.sender_avatar !== 'default.png'
                                    ? `uploads/avatars/${msg.sender_avatar}`
                                    : null;
                                
                                const avatarHtml = avatarPath
                                    ? `<img src="${avatarPath}" alt="${msg.sender_name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                       <span class="message-avatar-initials" style="display: none;">${initials}</span>`
                                    : `<span class="message-avatar-initials">${initials}</span>`;
                                
                                html += `
                                    <div class="chat-message ${messageClass}">
                                        <div class="message-avatar">${avatarHtml}</div>
                                        <div class="message-content">
                                            <div class="message-bubble">${messageText}</div>
                                            <div class="message-time">${formatTime(msg.sent_at)}</div>
                                        </div>
                                    </div>
                                `;
                            });
                            
                            const shouldScroll = chatMessages.scrollHeight - chatMessages.scrollTop - chatMessages.clientHeight < 100;
                            chatMessages.innerHTML = html;
                            
                            if (shouldScroll || data.messages.length !== lastMessageCount) {
                                scrollToBottom();
                            }
                        }
                        lastMessageCount = data.messages.length;
                    } else {
                        console.error('Ошибка API:', data.error);
                    }
                })
                .catch(error => {
                    console.error('Ошибка загрузки сообщений:', error);
                });
        }
        
        // Прокрутка вниз
        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        // Экранирование HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Форматирование Markdown в HTML
        function formatMarkdown(text) {
            // Экранируем HTML теги
            text = escapeHtml(text);
            
            // Заголовки (## Заголовок)
            text = text.replace(/^### (.*$)/gim, '<h4 style="margin: 10px 0 5px 0; font-weight: 600;">$1</h4>');
            text = text.replace(/^## (.*$)/gim, '<h3 style="margin: 10px 0 5px 0; font-weight: 600;">$1</h3>');
            text = text.replace(/^# (.*$)/gim, '<h2 style="margin: 10px 0 5px 0; font-weight: 600;">$1</h2>');
            
            // Жирный текст (**текст** или __текст__)
            text = text.replace(/\*\*\*(.+?)\*\*\*/g, '<strong><em>$1</em></strong>');
            text = text.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            text = text.replace(/__(.+?)__/g, '<strong>$1</strong>');
            
            // Курсив (*текст* или _текст_)
            text = text.replace(/\*(.+?)\*/g, '<em>$1</em>');
            text = text.replace(/_(.+?)_/g, '<em>$1</em>');
            
            // Списки (начинаются с * или -)
            const lines = text.split('\n');
            let inList = false;
            let formattedLines = [];
            
            for (let i = 0; i < lines.length; i++) {
                let line = lines[i];
                
                // Маркированный список
                if (/^\s*[\*\-]\s+(.+)/.test(line)) {
                    if (!inList) {
                        formattedLines.push('<ul style="margin: 5px 0; padding-left: 20px;">');
                        inList = true;
                    }
                    line = line.replace(/^\s*[\*\-]\s+(.+)/, '<li style="margin: 3px 0;">$1</li>');
                    formattedLines.push(line);
                }
                // Нумерованный список
                else if (/^\s*\d+\.\s+(.+)/.test(line)) {
                    if (!inList) {
                        formattedLines.push('<ol style="margin: 5px 0; padding-left: 20px;">');
                        inList = 'ordered';
                    }
                    line = line.replace(/^\s*\d+\.\s+(.+)/, '<li style="margin: 3px 0;">$1</li>');
                    formattedLines.push(line);
                }
                else {
                    if (inList) {
                        formattedLines.push(inList === 'ordered' ? '</ol>' : '</ul>');
                        inList = false;
                    }
                    formattedLines.push(line);
                }
            }
            
            if (inList) {
                formattedLines.push(inList === 'ordered' ? '</ol>' : '</ul>');
            }
            
            text = formattedLines.join('\n');
            
            // Код inline (`код`)
            text = text.replace(/`([^`]+)`/g, '<code style="background: #f0f0f0; padding: 2px 5px; border-radius: 3px; font-family: monospace;">$1</code>');
            
            // Переносы строк (двойной перенос = параграф, одинарный = <br>)
            text = text.replace(/\n\n/g, '</p><p style="margin: 10px 0;">');
            text = text.replace(/\n/g, '<br>');
            text = '<p style="margin: 0;">' + text + '</p>';
            
            return text;
        }
        
        // Показать индикатор печати
        function showTypingIndicator() {
            const indicator = document.createElement('div');
            indicator.className = 'chat-message from-trainer';
            indicator.id = 'typingIndicator';
            
            // Формируем аватарку тренера
            const avatarHtml = trainerPhoto
                ? `<img src="${trainerPhoto}" alt="${trainerName}" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                   <span class="message-avatar-initials" style="display: none;">${trainerInitials}</span>`
                : `<span class="message-avatar-initials">${trainerInitials}</span>`;
            
            indicator.innerHTML = `
                <div class="message-avatar">${avatarHtml}</div>
                <div class="typing-indicator active">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            `;
            chatMessages.appendChild(indicator);
            scrollToBottom();
        }
        
        function hideTypingIndicator() {
            const indicator = document.getElementById('typingIndicator');
            if (indicator) {
                indicator.remove();
            }
        }
        
        // Отправка сообщения
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            if (isLoading) return;
            
            const message = messageInput.value.trim();
            if (!message) return;
            
            isLoading = true;
            sendBtn.disabled = true;
            sendBtn.textContent = 'Отправка...';
            messageInput.disabled = true;
            
            try {
                const formData = new FormData();
                formData.append('action', 'send_message');
                formData.append('trainer_id', trainerId);
                formData.append('message', message);
                
                const response = await fetch('labs/lab11/coach_chat_api.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    messageInput.value = '';
                    
                    // Показываем предупреждения если есть
                    if (data.warning) {
                        console.warn('Предупреждение API:', data.warning);
                    }
                    if (data.ai_error) {
                        console.error('Ошибка AI:', data.ai_error);
                    }
                    
                    showTypingIndicator();
                    
                    // Даем немного времени для эффекта
                    setTimeout(() => {
                        hideTypingIndicator();
                        loadMessages();
                    }, 1500);
                } else {
                    alert('Ошибка отправки: ' + (data.error || 'Неизвестная ошибка'));
                    console.error('Полный ответ API:', data);
                }
            } catch (error) {
                console.error('Ошибка:', error);
                alert('Ошибка соединения с сервером');
            } finally {
                isLoading = false;
                sendBtn.disabled = false;
                sendBtn.textContent = 'Отправить';
                messageInput.disabled = false;
                messageInput.focus();
            }
        });
        
        // Инициализация
        loadMessages();
        
        // Автообновление каждые 5 секунд
        setInterval(loadMessages, 5000);
    </script>
    <?php endif; ?>
</body>
</html>

