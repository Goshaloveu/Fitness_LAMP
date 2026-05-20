<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 2 - CRUD для учебных таблиц</title>
    <link rel="stylesheet" href="../../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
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
            padding: 12px 25px;
            margin: 5px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            display: inline-block;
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
        .form-row select {
            width: 100%;
            max-width: 500px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }
        .form-row input:focus,
        .form-row select:focus {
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
        .btn-secondary {
            background: #666;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-secondary:hover {
            background: #555;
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
            padding: 15px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 0.9em;
        }
        .data-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.9em;
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 200px;
        }
        .data-table tbody tr:hover {
            background: #E3F2FD;
        }
        .action-btn {
            padding: 6px 12px;
            margin: 0 3px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85em;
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
        .message-info {
            background: #E3F2FD;
            border-left: 4px solid #2196F3;
            color: #1565C0;
        }
        .info-text {
            font-size: 0.85em;
            color: #666;
            margin-top: 5px;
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
            // Добавление студента
            if ($table === 'student' && $action === 'add') {
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $stipend = (int)$_POST['stipend'];
                $kurs = (int)$_POST['kurs'];
                $city = $conn->real_escape_string($_POST['city']);
                $birthday = $_POST['birthday'];
                $univ_id = (int)$_POST['univ_id'];
                
                $query = "INSERT INTO student (SURNAME, NAME, STIPEND, KURS, CITY, BIRTHDAY, UNIV_ID) 
                         VALUES ('$surname', '$name', $stipend, $kurs, '$city', '$birthday', $univ_id)";
                
                if ($conn->query($query)) {
                    $message = "✅ Студент успешно добавлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление университета
            if ($table === 'university' && $action === 'add') {
                $univ_name = $conn->real_escape_string($_POST['univ_name']);
                $rating = (int)$_POST['rating'];
                $city = $conn->real_escape_string($_POST['city']);
                
                $query = "INSERT INTO university (UNIV_NAME, RATING, CITY) 
                         VALUES ('$univ_name', $rating, '$city')";
                
                if ($conn->query($query)) {
                    $message = "✅ Университет успешно добавлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление преподавателя
            if ($table === 'lecturer' && $action === 'add') {
                $surname = $conn->real_escape_string($_POST['surname']);
                $name = $conn->real_escape_string($_POST['name']);
                $city = $conn->real_escape_string($_POST['city']);
                $birthday = $_POST['birthday'];
                $univ_id = (int)$_POST['univ_id'];
                
                $query = "INSERT INTO lecturer (SURNAME, NAME, CITY, BIRTHDAY, UNIV_ID) 
                         VALUES ('$surname', '$name', '$city', '$birthday', $univ_id)";
                
                if ($conn->query($query)) {
                    $message = "✅ Преподаватель успешно добавлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление предмета
            if ($table === 'subject' && $action === 'add') {
                $subj_name = $conn->real_escape_string($_POST['subj_name']);
                $hour = (int)$_POST['hour'];
                $semester = (int)$_POST['semester'];
                
                $query = "INSERT INTO subject (SUBJ_NAME, HOUR, SEMESTER) 
                         VALUES ('$subj_name', $hour, $semester)";
                
                if ($conn->query($query)) {
                    $message = "✅ Предмет успешно добавлен!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление оценки
            if ($table === 'exam_marks' && $action === 'add') {
                $stud_id = (int)$_POST['stud_id'];
                $subj_id = (int)$_POST['subj_id'];
                $mark = (int)$_POST['mark'];
                $exam_date = $_POST['exam_date'];
                
                $query = "INSERT INTO exam_marks (STUD_ID, SUBJ_ID, MARK, EXAM_DATE) 
                         VALUES ($stud_id, $subj_id, $mark, '$exam_date')";
                
                if ($conn->query($query)) {
                    $message = "✅ Оценка успешно добавлена!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Добавление связи преподаватель-предмет
            if ($table === 'subj_lect' && $action === 'add') {
                $lec_id = (int)$_POST['lec_id'];
                $subj_id = (int)$_POST['subj_id'];
                
                $query = "INSERT INTO subj_lect (LEC_ID, SUBJ_ID) 
                         VALUES ($lec_id, $subj_id)";
                
                if ($conn->query($query)) {
                    $message = "✅ Связь успешно добавлена!";
                    $message_type = 'success';
                } else {
                    throw new Exception($conn->error);
                }
            }
            
            // Удаление записей
            if ($action === 'delete') {
                if ($table === 'subj_lect') {
                    // Специальная обработка для таблицы с композитным ключом
                    $lec_id = (int)$_POST['lec_id'];
                    $subj_id = (int)$_POST['subj_id'];
                    $query = "DELETE FROM subj_lect WHERE LEC_ID = $lec_id AND SUBJ_ID = $subj_id";
                    
                    if ($conn->query($query)) {
                        $message = "✅ Связь успешно удалена!";
                        $message_type = 'success';
                    } else {
                        throw new Exception($conn->error);
                    }
                } else {
                    $id = (int)$_POST['id'];
                    $tables = [
                        'student' => ['table' => 'STUDENT', 'id_field' => 'STUD_ID'],
                        'university' => ['table' => 'UNIVERSITY', 'id_field' => 'UNIV_ID'],
                        'lecturer' => ['table' => 'LECTURER', 'id_field' => 'LEC_ID'],
                        'subject' => ['table' => 'SUBJECT', 'id_field' => 'SUBJ_ID'],
                        'exam_marks' => ['table' => 'EXAM_MARKS', 'id_field' => 'EXAM_ID']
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
            }
            
        } catch (Exception $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        
        closeDBConnection($conn);
    }
    
    $selected_table = $_GET['table'] ?? 'student';
    ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Задание 2: CRUD операции с учебными таблицами</h1>
            
            

            <?php if ($message): ?>
                <div class="message message-<?= $message_type ?>"><?= $message ?></div>
            <?php endif; ?>

            <!-- Выбор таблицы -->
            <div class="table-selector">
                <h3 style="margin-bottom: 15px; color: #0277BD;">Выберите таблицу:</h3>
                <a href="?table=student" class="table-btn <?= $selected_table === 'student' ? 'active' : '' ?>">📚 Студенты</a>
                <a href="?table=university" class="table-btn <?= $selected_table === 'university' ? 'active' : '' ?>">🏛️ Университеты</a>
                <a href="?table=lecturer" class="table-btn <?= $selected_table === 'lecturer' ? 'active' : '' ?>">👨‍🏫 Преподаватели</a>
                <a href="?table=subject" class="table-btn <?= $selected_table === 'subject' ? 'active' : '' ?>">📖 Предметы</a>
                <a href="?table=exam_marks" class="table-btn <?= $selected_table === 'exam_marks' ? 'active' : '' ?>">📝 Оценки</a>
                <a href="?table=subj_lect" class="table-btn <?= $selected_table === 'subj_lect' ? 'active' : '' ?>">🔗 Связи</a>
            </div>

            <?php
            $conn = getDBConnection();
            
            // ============ СТУДЕНТЫ ============
            if ($selected_table === 'student'): ?>
                <div class="crud-section">
                    <h2>👨‍🎓 Управление студентами</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить нового студента</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="student">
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
                                <label>Стипендия (руб.)</label>
                                <input type="number" name="stipend" value="0" min="0">
                            </div>
                            
                            <div class="form-row">
                                <label>Курс *</label>
                                <select name="kurs" required>
                                    <option value="1">1 курс</option>
                                    <option value="2">2 курс</option>
                                    <option value="3">3 курс</option>
                                    <option value="4">4 курс</option>
                                    <option value="5">5 курс</option>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Город</label>
                                <input type="text" name="city" value="">
                            </div>
                            
                            <div class="form-row">
                                <label>Дата рождения</label>
                                <input type="date" name="birthday">
                            </div>
                            
                            <div class="form-row">
                                <label>Университет *</label>
                                <select name="univ_id" required>
                                    <?php
                                    $result = $conn->query("SELECT UNIV_ID, UNIV_NAME, CITY FROM university ORDER BY UNIV_NAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['UNIV_ID'] ?>"><?= htmlspecialchars($row['UNIV_NAME']) ?> (<?= htmlspecialchars($row['CITY']) ?>)</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить студента</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список студентов</h3>
                    <?php
                    $result = $conn->query("SELECT s.*, u.UNIV_NAME FROM student s 
                                           LEFT JOIN university u ON s.UNIV_ID = u.UNIV_ID 
                                           ORDER BY s.STUD_ID");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Фамилия</th>
                                <th>Имя</th>
                                <th>Стипендия</th>
                                <th>Курс</th>
                                <th>Город</th>
                                <th>Дата рождения</th>
                                <th>Университет</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['STUD_ID'] ?></td>
                                <td><?= htmlspecialchars($row['SURNAME']) ?></td>
                                <td><?= htmlspecialchars($row['NAME']) ?></td>
                                <td><?= $row['STIPEND'] ?> ₽</td>
                                <td><?= $row['KURS'] ?></td>
                                <td><?= htmlspecialchars($row['CITY'] ?? '-') ?></td>
                                <td><?= $row['BIRTHDAY'] ? date('d.m.Y', strtotime($row['BIRTHDAY'])) : '-' ?></td>
                                <td><?= htmlspecialchars($row['UNIV_NAME'] ?? '-') ?></td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить студента?');">
                                        <input type="hidden" name="table" value="student">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['STUD_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ УНИВЕРСИТЕТЫ ============
            elseif ($selected_table === 'university'): ?>
                <div class="crud-section">
                    <h2>🏛️ Управление университетами</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить университет</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="university">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Название университета *</label>
                                <input type="text" name="univ_name" required placeholder="Например: МГУ">
                            </div>
                            
                            <div class="form-row">
                                <label>Рейтинг</label>
                                <input type="number" name="rating" min="0" value="100">
                                <div class="info-text">Числовой рейтинг университета</div>
                            </div>
                            
                            <div class="form-row">
                                <label>Город *</label>
                                <input type="text" name="city" required>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить университет</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список университетов</h3>
                    <?php $result = $conn->query("SELECT * FROM university ORDER BY RATING DESC"); ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название</th>
                                <th>Рейтинг</th>
                                <th>Город</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['UNIV_ID'] ?></td>
                                <td><strong><?= htmlspecialchars($row['UNIV_NAME']) ?></strong></td>
                                <td><?= $row['RATING'] ?></td>
                                <td><?= htmlspecialchars($row['CITY']) ?></td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить университет?');">
                                        <input type="hidden" name="table" value="university">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['UNIV_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ ПРЕПОДАВАТЕЛИ ============
            elseif ($selected_table === 'lecturer'): ?>
                <div class="crud-section">
                    <h2>👨‍🏫 Управление преподавателями</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить преподавателя</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="lecturer">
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
                                <label>Город</label>
                                <input type="text" name="city">
                            </div>
                            
                            <div class="form-row">
                                <label>Дата рождения</label>
                                <input type="date" name="birthday">
                            </div>
                            
                            <div class="form-row">
                                <label>Университет *</label>
                                <select name="univ_id" required>
                                    <?php
                                    $result = $conn->query("SELECT UNIV_ID, UNIV_NAME, CITY FROM university ORDER BY UNIV_NAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['UNIV_ID'] ?>"><?= htmlspecialchars($row['UNIV_NAME']) ?> (<?= htmlspecialchars($row['CITY']) ?>)</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить преподавателя</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список преподавателей</h3>
                    <?php
                    $result = $conn->query("SELECT l.*, u.UNIV_NAME FROM lecturer l 
                                           LEFT JOIN university u ON l.UNIV_ID = u.UNIV_ID 
                                           ORDER BY l.LEC_ID");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Фамилия</th>
                                <th>Имя</th>
                                <th>Город</th>
                                <th>Дата рождения</th>
                                <th>Университет</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['LEC_ID'] ?></td>
                                <td><?= htmlspecialchars($row['SURNAME']) ?></td>
                                <td><?= htmlspecialchars($row['NAME']) ?></td>
                                <td><?= htmlspecialchars($row['CITY'] ?? '-') ?></td>
                                <td><?= $row['BIRTHDAY'] ? date('d.m.Y', strtotime($row['BIRTHDAY'])) : '-' ?></td>
                                <td><?= htmlspecialchars($row['UNIV_NAME'] ?? '-') ?></td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить преподавателя?');">
                                        <input type="hidden" name="table" value="lecturer">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['LEC_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ ПРЕДМЕТЫ ============
            elseif ($selected_table === 'subject'): ?>
                <div class="crud-section">
                    <h2>📖 Управление предметами</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить предмет</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="subject">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Название предмета *</label>
                                <input type="text" name="subj_name" required placeholder="Например: Информатика">
                            </div>
                            
                            <div class="form-row">
                                <label>Количество часов *</label>
                                <input type="number" name="hour" required min="1" value="34">
                            </div>
                            
                            <div class="form-row">
                                <label>Семестр *</label>
                                <select name="semester" required>
                                    <option value="1">1 семестр</option>
                                    <option value="2">2 семестр</option>
                                    <option value="3">3 семестр</option>
                                    <option value="4">4 семестр</option>
                                    <option value="5">5 семестр</option>
                                    <option value="6">6 семестр</option>
                                    <option value="7">7 семестр</option>
                                    <option value="8">8 семестр</option>
                                </select>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить предмет</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список предметов</h3>
                    <?php $result = $conn->query("SELECT * FROM subject ORDER BY SEMESTER, SUBJ_NAME"); ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название предмета</th>
                                <th>Количество часов</th>
                                <th>Семестр</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['SUBJ_ID'] ?></td>
                                <td><strong><?= htmlspecialchars($row['SUBJ_NAME']) ?></strong></td>
                                <td><?= $row['HOUR'] ?> часов</td>
                                <td><?= $row['SEMESTER'] ?> семестр</td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить предмет?');">
                                        <input type="hidden" name="table" value="subject">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['SUBJ_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ ОЦЕНКИ ============
            elseif ($selected_table === 'exam_marks'): ?>
                <div class="crud-section">
                    <h2>📝 Управление экзаменационными оценками</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить оценку</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="exam_marks">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Студент *</label>
                                <select name="stud_id" required>
                                    <option value="">Выберите студента</option>
                                    <?php
                                    $result = $conn->query("SELECT s.STUD_ID, s.SURNAME, s.NAME, u.UNIV_NAME 
                                                           FROM student s 
                                                           LEFT JOIN university u ON s.UNIV_ID = u.UNIV_ID 
                                                           ORDER BY s.SURNAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['STUD_ID'] ?>">
                                            <?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?> 
                                            (<?= htmlspecialchars($row['UNIV_NAME']) ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Предмет *</label>
                                <select name="subj_id" required>
                                    <option value="">Выберите предмет</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM subject ORDER BY SUBJ_NAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['SUBJ_ID'] ?>">
                                            <?= htmlspecialchars($row['SUBJ_NAME']) ?> (<?= $row['HOUR'] ?> ч, <?= $row['SEMESTER'] ?> сем)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Оценка *</label>
                                <select name="mark" required>
                                    <option value="">Выберите оценку</option>
                                    <option value="5">5 (Отлично)</option>
                                    <option value="4">4 (Хорошо)</option>
                                    <option value="3">3 (Удовлетворительно)</option>
                                    <option value="2">2 (Неудовлетворительно)</option>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Дата экзамена *</label>
                                <input type="date" name="exam_date" required>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить оценку</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список оценок</h3>
                    <?php
                    $result = $conn->query("SELECT e.*, s.SURNAME, s.NAME, subj.SUBJ_NAME 
                                           FROM exam_marks e 
                                           LEFT JOIN student s ON e.STUD_ID = s.STUD_ID 
                                           LEFT JOIN subject subj ON e.SUBJ_ID = subj.SUBJ_ID 
                                           ORDER BY e.EXAM_DATE DESC");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Студент</th>
                                <th>Предмет</th>
                                <th>Оценка</th>
                                <th>Дата экзамена</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['EXAM_ID'] ?></td>
                                <td><?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?></td>
                                <td><?= htmlspecialchars($row['SUBJ_NAME']) ?></td>
                                <td><strong><?= $row['MARK'] ?></strong></td>
                                <td><?= $row['EXAM_DATE'] ? date('d.m.Y', strtotime($row['EXAM_DATE'])) : '-' ?></td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить оценку?');">
                                        <input type="hidden" name="table" value="exam_marks">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $row['EXAM_ID'] ?>">
                                        <button type="submit" class="action-btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php 
            // ============ СВЯЗИ ПРЕПОДАВАТЕЛЬ-ПРЕДМЕТ ============
            elseif ($selected_table === 'subj_lect'): ?>
                <div class="crud-section">
                    <h2>🔗 Управление связями преподаватель-предмет</h2>
                    
                    <div class="form-container">
                        <h3 style="color: #0277BD; margin-bottom: 15px;">Добавить связь</h3>
                        <form method="POST" action="">
                            <input type="hidden" name="table" value="subj_lect">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="form-row">
                                <label>Преподаватель *</label>
                                <select name="lec_id" required>
                                    <option value="">Выберите преподавателя</option>
                                    <?php
                                    $result = $conn->query("SELECT l.*, u.UNIV_NAME 
                                                           FROM lecturer l 
                                                           LEFT JOIN university u ON l.UNIV_ID = u.UNIV_ID 
                                                           ORDER BY l.SURNAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['LEC_ID'] ?>">
                                            <?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?> 
                                            (<?= htmlspecialchars($row['UNIV_NAME']) ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <label>Предмет *</label>
                                <select name="subj_id" required>
                                    <option value="">Выберите предмет</option>
                                    <?php
                                    $result = $conn->query("SELECT * FROM subject ORDER BY SUBJ_NAME");
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row['SUBJ_ID'] ?>">
                                            <?= htmlspecialchars($row['SUBJ_NAME']) ?> 
                                            (<?= $row['SEMESTER'] ?> семестр)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Добавить связь</button>
                            </div>
                        </form>
                    </div>
                    
                    <h3 style="color: #0277BD; margin: 30px 0 15px;">Список связей</h3>
                    <?php
                    $result = $conn->query("SELECT sl.*, l.SURNAME, l.NAME, s.SUBJ_NAME 
                                           FROM subj_lect sl 
                                           LEFT JOIN lecturer l ON sl.LEC_ID = l.LEC_ID 
                                           LEFT JOIN subject s ON sl.SUBJ_ID = s.SUBJ_ID 
                                           ORDER BY l.SURNAME");
                    ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Преподаватель</th>
                                <th>Предмет</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['SURNAME'] . ' ' . $row['NAME']) ?></td>
                                <td><strong><?= htmlspecialchars($row['SUBJ_NAME']) ?></strong></td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить связь?');">
                                        <input type="hidden" name="table" value="subj_lect">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="lec_id" value="<?= $row['LEC_ID'] ?>">
                                        <input type="hidden" name="subj_id" value="<?= $row['SUBJ_ID'] ?>">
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
</body>
</html>

