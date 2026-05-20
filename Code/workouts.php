<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тренировки - Портал фитнес-тренировок</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .workout-card {
            position: relative;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            padding-top: 55px !important;
        }
        .workout-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .workout-intensity {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.95);
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            z-index: 10;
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
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s;
        }
        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 700px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideIn 0.3s;
        }
        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #666;
            cursor: pointer;
            transition: color 0.2s;
        }
        .modal-close:hover {
            color: #000;
        }
        .modal-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #29B6F6;
        }
        .modal-header h2 {
            color: #0277BD;
            margin: 0 0 10px 0;
        }
        .modal-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        .info-item {
            padding: 12px;
            background: #F5F5F5;
            border-radius: 8px;
        }
        .info-item strong {
            color: #0277BD;
            display: block;
            margin-bottom: 5px;
            font-size: 0.9em;
        }
        .modal-description {
            margin-top: 20px;
            line-height: 1.8;
            color: #333;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* Адаптив для планшетов */
        @media (max-width: 768px) {
            .search-controls {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-controls form {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-input, .sort-select {
                width: 100%;
                min-width: auto;
            }
            
            .btn-start {
                width: 100%;
            }
        }
        
        /* Адаптив для мобильных устройств */
        @media (max-width: 480px) {
            .page-title {
                font-size: 1.8rem;
                margin-bottom: 15px;
            }
            
            .search-controls {
                margin-bottom: 15px;
            }
            
            .search-controls form {
                gap: 8px;
            }
            
            .search-input {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
            
            .sort-select {
                padding: 10px 15px;
                font-size: 0.9rem;
                min-width: auto;
            }
            
            .btn-start {
                padding: 10px 15px;
                font-size: 0.9rem;
                white-space: normal;
                text-align: center;
            }
            
            .workout-card {
                padding: 15px;
                padding-top: 50px !important;
            }
            
            .workout-card h3 {
                font-size: 1.1rem;
            }
            
            .workout-card p {
                font-size: 0.85rem;
            }
            
            .workout-intensity {
                top: 10px;
                right: 10px;
                padding: 5px 10px;
                font-size: 0.75em;
            }
            
            .modal-content {
                width: 95%;
                padding: 20px;
                margin: 10% auto;
            }
            
            .modal-info {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .info-item {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <?php 
    include 'includes/header.php';
    include 'includes/nav.php';
    require_once 'labs/lab9/db_config.php';
    
    // Подключение к БД и получение тренировок
    $conn = getDBConnection();
    
    // Обработка сортировки
    $sort = $_GET['sort'] ?? 'newest';
    $order = ($sort === 'oldest') ? 'ASC' : 'DESC';
    
    // Обработка поиска
    $search = $_GET['search'] ?? '';
    $where = '';
    if ($search) {
        $search_safe = $conn->real_escape_string($search);
        $where = "WHERE (w.WORKOUT_NAME LIKE '%$search_safe%'
                  OR w.WORKOUT_TYPE LIKE '%$search_safe%'
                  OR w.TARGET_MUSCLES LIKE '%$search_safe%'
                  OR c.CATEGORY_NAME LIKE '%$search_safe%')";
    }
    
    $query = "SELECT w.*, c.CATEGORY_NAME, t.SURNAME, t.NAME as TRAINER_NAME 
              FROM workouts w 
              LEFT JOIN workout_categories c ON w.CATEGORY_ID = c.CATEGORY_ID
              LEFT JOIN trainers t ON w.TRAINER_ID = t.TRAINER_ID
              $where
              ORDER BY w.CREATED_DATE $order";
    $result = executeQuery($conn, $query);
    $workouts = fetchAllRows($result);
    closeDBConnection($conn);
    ?>

    <main class="main-content container">
        <section class="content-area-full">
            <h1 class="page-title">Каталог тренировок</h1>
            
            <div class="search-controls">
                <form method="GET" style="display: flex; gap: 15px; align-items: center; width: 100%;">
                    <input type="text" name="search" class="search-input" placeholder="Поиск тренировок..." 
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                           style="flex: 1;">
                    <select class="sort-select" name="sort" style="min-width: 200px;">
                        <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort'] === 'newest') ? 'selected' : '' ?>>Сначала новые</option>
                        <option value="oldest" <?= (isset($_GET['sort']) && $_GET['sort'] === 'oldest') ? 'selected' : '' ?>>Сначала старые</option>
                    </select>
                    <button type="submit" class="btn-start" style="white-space: nowrap; padding: 12px 20px;">🔍 Искать</button>
                    <?php if ($search): ?>
                        <a href="workouts.php" class="btn-start" style="background: #E0E0E0; color: #333; text-decoration: none; padding: 12px 20px; white-space: nowrap;">✕ Сбросить</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if ($search): ?>
                <div style="background: #E3F2FD; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #0277BD;">
                    <strong>Результаты поиска:</strong> найдено <strong><?= count($workouts) ?></strong> тренировок по запросу "<?= htmlspecialchars($search) ?>"
                </div>
            <?php endif; ?>

            <div class="workout-grid-full">
                <?php if (empty($workouts)): ?>
                    <p style="text-align: center; padding: 40px; color: #666;">
                        <?php if ($search): ?>
                            По вашему запросу ничего не найдено. <a href="workouts.php" style="color: #0277BD;">Показать все тренировки</a>
                        <?php else: ?>
                            Тренировки пока не добавлены. <a href="labs/lab9/task4.php" style="color: #0277BD;">Добавить тренировку</a>
                        <?php endif; ?>
                    </p>
                <?php else: ?>
                    <?php foreach ($workouts as $workout): ?>
                        <article class="workout-card" style="border-left: 4px solid <?= htmlspecialchars($workout['COLOR_TAG']) ?>;" 
                                 onclick="openWorkoutModal(<?= htmlspecialchars(json_encode($workout)) ?>)">
                            <div class="workout-intensity" style="color: <?= htmlspecialchars($workout['COLOR_TAG']) ?>;">
                                Интенсивность: <?= htmlspecialchars($workout['INTENSITY']) ?>/10
                            </div>
                            <h3><?= htmlspecialchars($workout['WORKOUT_NAME']) ?></h3>
                            <p><strong><?= htmlspecialchars($workout['DURATION']) ?> минут</strong> / <?= htmlspecialchars($workout['WORKOUT_TYPE']) ?></p>
                            <p class="workout-date">Уровень: <strong><?= htmlspecialchars($workout['DIFFICULTY_LEVEL']) ?></strong></p>
                            <button class="btn-start" onclick="event.stopPropagation();">Начать</button>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Модальное окно -->
            <div id="workoutModal" class="modal">
                <div class="modal-content">
                    <span class="modal-close" onclick="closeWorkoutModal()">&times;</span>
                    <div class="modal-header">
                        <h2 id="modalTitle"></h2>
                        <p id="modalCategory" style="color: #666;"></p>
                    </div>
                    <div class="modal-info" id="modalInfo"></div>
                    <div class="modal-description">
                        <strong style="color: #0277BD; display: block; margin-bottom: 10px;">Описание:</strong>
                        <p id="modalDescription"></p>
                    </div>
                </div>
            </div>
            </div>

        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script>
        function openWorkoutModal(workout) {
            const modal = document.getElementById('workoutModal');
            document.getElementById('modalTitle').textContent = workout.WORKOUT_NAME;
            document.getElementById('modalCategory').textContent = workout.CATEGORY_NAME || 'Без категории';
            
            // Заполнение информации
            const infoHtml = `
                <div class="info-item">
                    <strong>Длительность:</strong>
                    ${workout.DURATION} минут
                </div>
                <div class="info-item">
                    <strong>Тип тренировки:</strong>
                    ${workout.WORKOUT_TYPE}
                </div>
                <div class="info-item">
                    <strong>Уровень сложности:</strong>
                    ${workout.DIFFICULTY_LEVEL}
                </div>
                <div class="info-item">
                    <strong>Интенсивность:</strong>
                    ${workout.INTENSITY}/10
                </div>
                <div class="info-item">
                    <strong>Целевые мышцы:</strong>
                    ${workout.TARGET_MUSCLES || '-'}
                </div>
                <div class="info-item">
                    <strong>Тренер:</strong>
                    ${workout.SURNAME} ${workout.TRAINER_NAME}
                </div>
            `;
            document.getElementById('modalInfo').innerHTML = infoHtml;
            document.getElementById('modalDescription').textContent = workout.DESCRIPTION || 'Описание отсутствует';
            
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeWorkoutModal() {
            const modal = document.getElementById('workoutModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        // Закрытие по клику вне модального окна
        window.onclick = function(event) {
            const modal = document.getElementById('workoutModal');
            if (event.target === modal) {
                closeWorkoutModal();
            }
        }
        
        // Закрытие по ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeWorkoutModal();
            }
        });
    </script>
</body>
</html>

