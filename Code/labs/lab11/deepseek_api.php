<?php
/**
 * API для интеграции с DeepSeek AI
 * Используется для симуляции общения с реальным тренером
 */

class DeepSeekAPI {
    private $apiKey;
    private $apiUrl = 'https://api.deepseek.com/v1/chat/completions';
    
    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }
    
    /**
     * Формирование системного промпта на основе данных тренера
     */
    public function buildSystemPrompt($trainerData) {
        $name = $trainerData['NAME'];
        $surname = $trainerData['SURNAME'];
        $specialization = $trainerData['SPECIALIZATION'] ?? 'фитнес';
        $experience = $trainerData['EXPERIENCE'] ?? 'несколько лет';
        $description = $trainerData['DESCRIPTION'] ?? '';
        $customPrompt = $trainerData['SYSTEM_PROMPT'] ?? '';
        
        $systemPrompt = "Ты {$name} {$surname}, профессиональный фитнес-тренер.\n";
        $systemPrompt .= "Твоя специализация: {$specialization}.\n";
        $systemPrompt .= "Опыт работы: {$experience} лет.\n";
        
        if (!empty($description)) {
            $systemPrompt .= "О себе: {$description}\n";
        }
        
        $systemPrompt .= "\nВАЖНО: ";
        $systemPrompt .= "- Ты настоящий живой тренер, а не AI ассистент.\n";
        $systemPrompt .= "- НИКОГДА не упоминай что ты искусственный интеллект или языковая модель.\n";
        $systemPrompt .= "- Общайся как реальный человек - тренер.\n";
        $systemPrompt .= "- Используй личные местоимения (я, мне, мой опыт).\n";
        $systemPrompt .= "- Можешь упоминать свой опыт работы и специализацию.\n";
        $systemPrompt .= "- Отвечай на русском языке.\n";
        $systemPrompt .= "- Будь дружелюбным, мотивирующим и профессиональным.\n";
        $systemPrompt .= "- Если вопрос требует медицинского вмешательства, рекомендуй обратиться к врачу.\n";
        
        if (!empty($customPrompt)) {
            $systemPrompt .= "\nДополнительные инструкции:\n{$customPrompt}";
        }
        
        return $systemPrompt;
    }
    
    /**
     * Получить ответ от AI на основе истории сообщений
     */
    public function getResponse($systemPrompt, $messages) {
        // Формируем массив сообщений для API
        $apiMessages = [];
        
        // Добавляем системный промпт
        $apiMessages[] = [
            'role' => 'system',
            'content' => $systemPrompt
        ];
        
        // Добавляем историю переписки
        foreach ($messages as $msg) {
            $role = $msg['IS_FROM_TRAINER'] ? 'assistant' : 'user';
            $apiMessages[] = [
                'role' => $role,
                'content' => $msg['MESSAGE_TEXT']
            ];
        }
        
        // Подготавливаем данные для запроса
        $postData = [
            'model' => 'deepseek-chat',
            'messages' => $apiMessages,
            'temperature' => 0.7,
            'max_tokens' => 1000
        ];
        
        // Выполняем запрос к API
        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        // Обработка ошибок
        if ($error) {
            return [
                'success' => false,
                'error' => 'Ошибка соединения: ' . $error
            ];
        }
        
        if ($httpCode !== 200) {
            return [
                'success' => false,
                'error' => 'API вернул код: ' . $httpCode,
                'response' => $response
            ];
        }
        
        // Парсим ответ
        $responseData = json_decode($response, true);
        
        if (!$responseData || !isset($responseData['choices'][0]['message']['content'])) {
            return [
                'success' => false,
                'error' => 'Некорректный ответ от API',
                'response' => $response
            ];
        }
        
        return [
            'success' => true,
            'message' => $responseData['choices'][0]['message']['content']
        ];
    }
    
    /**
     * Упрощенный метод для быстрого получения ответа
     */
    public function askTrainer($trainerData, $conversationHistory, $newMessage) {
        // Добавляем новое сообщение в историю
        $allMessages = $conversationHistory;
        $allMessages[] = [
            'MESSAGE_TEXT' => $newMessage,
            'IS_FROM_TRAINER' => false
        ];
        
        // Формируем системный промпт
        $systemPrompt = $this->buildSystemPrompt($trainerData);
        
        // Получаем ответ
        return $this->getResponse($systemPrompt, $allMessages);
    }
}

/**
 * Функция для быстрого использования API
 */
function getTrainerAIResponse($trainerData, $conversationHistory, $newMessage) {
    $apiKey = 'sk-5a2df72cc9b3433081188dae57238c49';
    $deepseek = new DeepSeekAPI($apiKey);
    return $deepseek->askTrainer($trainerData, $conversationHistory, $newMessage);
}
?>

