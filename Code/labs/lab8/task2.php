<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 2 - Форма создания тренировки</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .form-container {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .form-row {
            margin-bottom: 25px;
        }
        .form-row label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #0277BD;
            font-size: 1em;
        }
        .form-row input[type="text"],
        .form-row input[type="number"],
        .form-row input[type="tel"],
        .form-row input[type="date"],
        .form-row input[type="color"],
        .form-row select,
        .form-row textarea {
            width: 100%;
            padding: 12px;
            font-size: 1em;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            transition: all 0.3s;
            font-family: 'Roboto', sans-serif;
        }
        .form-row input:focus,
        .form-row select:focus,
        .form-row textarea:focus {
            outline: none;
            border-color: #29B6F6;
            box-shadow: 0 0 0 3px rgba(41, 182, 246, 0.1);
        }
        .form-row textarea {
            min-height: 100px;
            resize: vertical;
        }
        .radio-group,
        .checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .radio-item,
        .checkbox-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .radio-item:hover,
        .checkbox-item:hover {
            border-color: #29B6F6;
            background: #E3F2FD;
        }
        .radio-item input[type="radio"],
        .checkbox-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            cursor: pointer;
        }
        .radio-item label,
        .checkbox-item label {
            cursor: pointer;
            margin: 0;
            font-weight: 400;
            color: #333;
        }
        .range-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .range-container input[type="range"] {
            flex: 1;
            height: 8px;
            border-radius: 5px;
            background: #e0e0e0;
            outline: none;
        }
        .range-container input[type="range"]::-webkit-slider-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #0277BD;
            cursor: pointer;
        }
        .range-value {
            font-size: 1.2em;
            font-weight: 600;
            color: #0277BD;
            min-width: 60px;
            text-align: center;
            padding: 8px;
            background: #E3F2FD;
            border-radius: 8px;
        }
        .color-preview {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .color-preview input[type="color"] {
            width: 80px;
            height: 50px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .color-preview span {
            font-size: 1em;
            color: #666;
            font-family: 'Courier New', monospace;
        }
        .submit-btn {
            background: linear-gradient(135deg, #0277BD 0%, #01579B 100%);
            color: white;
            padding: 15px 50px;
            font-size: 1.1em;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            display: block;
            width: 100%;
            margin-top: 20px;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(2, 119, 189, 0.4);
        }
        .info-text {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }
        .required {
            color: #F44336;
            font-weight: bold;
        }
        .form-section {
            background: #F5F5F5;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #29B6F6;
        }
        .form-section h3 {
            color: #0277BD;
            margin-bottom: 15px;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Задание 2: Форма создания тренировки</h1>
            
            <article class="news-card">
                <div class="news-content">
                    <h2>Создайте персональную тренировку</h2>
                    <p>Заполните форму ниже, чтобы создать тренировку. Все поля обязательны для заполнения.</p>
                </div>
            </article>

            <div class="form-container">
                <form method="POST" action="handler.php">
                    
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
                                   min="15" max="180" value="60" required>
                            <div class="info-text">От 15 до 180 минут</div>
                        </div>

                        <div class="form-row">
                            <label for="date">Дата тренировки <span class="required">*</span></label>
                            <input type="date" id="date" name="date" required>
                            <div class="info-text">Выберите дату из календаря</div>
                        </div>
                    </div>

                    <!-- Секция: Контактная информация -->
                    <div class="form-section">
                        <h3>Контактная информация тренера</h3>
                        
                        <div class="form-row">
                            <label for="phone">Телефон для связи <span class="required">*</span></label>
                            <input type="tel" id="phone" name="phone" 
                                   pattern="\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}"
                                   placeholder="+7 (999) 123-45-67" required>
                            <div class="info-text">Формат: +7 (XXX) XXX-XX-XX</div>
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
                                    <input type="radio" id="type_mixed" name="workout_type" 
                                           value="Комбинированная тренировка">
                                    <label for="type_mixed">🔥 Комбинированная тренировка</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <label for="level">Уровень сложности <span class="required">*</span></label>
                            <select id="level" name="level" required>
                                <option value="">Выберите уровень...</option>
                                <option value="Начальный">Начальный - для новичков</option>
                                <option value="Средний">Средний - базовый уровень</option>
                                <option value="Продвинутый">Продвинутый - для опытных</option>
                                <option value="Профессиональный">Профессиональный - максимальная нагрузка</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <label>Целевые группы мышц <span class="required">*</span></label>
                            <div class="checkbox-group">
                                <div class="checkbox-item">
                                    <input type="checkbox" id="muscle_chest" name="muscles[]" 
                                           value="Грудь">
                                    <label for="muscle_chest">💪 Грудь</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="muscle_back" name="muscles[]" 
                                           value="Спина">
                                    <label for="muscle_back">💪 Спина</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="muscle_legs" name="muscles[]" 
                                           value="Ноги">
                                    <label for="muscle_legs">🦵 Ноги</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="muscle_arms" name="muscles[]" 
                                           value="Руки">
                                    <label for="muscle_arms">💪 Руки</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="muscle_abs" name="muscles[]" 
                                           value="Пресс">
                                    <label for="muscle_abs">💪 Пресс</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="muscle_shoulders" name="muscles[]" 
                                           value="Плечи">
                                    <label for="muscle_shoulders">💪 Плечи</label>
                                </div>
                            </div>
                            <div class="info-text">Выберите одну или несколько групп</div>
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

                    <!-- Секция: Дополнительно -->
                    <div class="form-section">
                        <h3>Дополнительные настройки</h3>
                        
                        <div class="form-row">
                            <label for="color">Цвет метки тренировки <span class="required">*</span></label>
                            <div class="color-preview">
                                <input type="color" id="color" name="color" value="#29B6F6" required
                                       oninput="document.getElementById('color_code').textContent = this.value">
                                <span id="color_code">#29B6F6</span>
                            </div>
                            <div class="info-text">Выберите цвет для визуализации в календаре</div>
                        </div>

                        <div class="form-row">
                            <label for="description">Описание тренировки <span class="required">*</span></label>
                            <textarea id="description" name="description" 
                                      placeholder="Опишите детально программу тренировки, упражнения, количество подходов и повторений..." 
                                      required></textarea>
                            <div class="info-text">Подробное описание программы (минимум 50 символов)</div>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">Создать тренировку</button>
                </form>
            </div>

        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Навигация по заданиям</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 10px 0;"><a href="task1.php" style="color: #29B6F6; font-weight: bold;">→ Задание 1 (Теория)</a></li>
                    <li style="margin: 10px 0;"><a href="task2.php" style="color: #0277BD; font-weight: bold;">→ Задание 2 (Форма)</a></li>
                </ul>
            </div>
            
            <div class="ad-block">
                <h3>Элементы формы</h3>
                <ul style="font-size: 0.9em; line-height: 1.8;">
                    <li>input type="text"</li>
                    <li>input type="number"</li>
                    <li>input type="date"</li>
                    <li>input type="tel"</li>
                    <li>input type="color"</li>
                    <li>input type="range"</li>
                    <li>input type="radio"</li>
                    <li>input type="checkbox"</li>
                    <li>select</li>
                    <li>textarea</li>
                </ul>
            </div>
        </aside>
    </main>

    <?php include '../../includes/footer.php'; ?>

    <script>
        // Маска для телефона
        const phoneInput = document.getElementById('phone');
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value[0] === '7' || value[0] === '8') {
                    value = '7' + value.substring(1);
                } else {
                    value = '7' + value;
                }
            }
            
            let formattedValue = '+7';
            if (value.length > 1) {
                formattedValue += ' (' + value.substring(1, 4);
            }
            if (value.length >= 5) {
                formattedValue += ') ' + value.substring(4, 7);
            }
            if (value.length >= 8) {
                formattedValue += '-' + value.substring(7, 9);
            }
            if (value.length >= 10) {
                formattedValue += '-' + value.substring(9, 11);
            }
            
            e.target.value = formattedValue;
        });

        // Установка минимальной даты (сегодня)
        const dateInput = document.getElementById('date');
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    </script>
</body>
</html>

