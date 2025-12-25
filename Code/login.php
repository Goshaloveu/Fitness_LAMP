<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - Портал фитнес-тренировок</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php 
    require_once 'includes/auth.php';
    
    // Если пользователь уже авторизован, перенаправляем на главную
    if (isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
    
    $error = '';
    $success = '';
    $active_tab = 'login';
    
    // Обработка входа
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (loginUser($email, $password)) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Неверный email или пароль';
            $active_tab = 'login';
        }
    }
    
    // Обработка регистрации
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_submit'])) {
        $surname = $_POST['surname'] ?? '';
        $name = $_POST['name'] ?? '';
        $patronymic = $_POST['patronymic'] ?? '';
        $email = $_POST['reg_email'] ?? '';
        $password = $_POST['reg_password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';
        $phone = $_POST['phone'] ?? '';
        
        if ($password !== $password_confirm) {
            $error = 'Пароли не совпадают';
            $active_tab = 'register';
        } elseif (strlen($password) < 6) {
            $error = 'Пароль должен содержать минимум 6 символов';
            $active_tab = 'register';
        } else {
            $result = registerUser($surname, $name, $patronymic, $email, $password, $phone);
            if ($result['success']) {
                header('Location: index.php');
                exit;
            } else {
                $error = $result['error'];
                $active_tab = 'register';
            }
        }
    }
    
    include 'includes/header.php';
    include 'includes/nav.php';
    ?>

    <main class="main-content container">
        <section class="content-area centered-content">
            <h1 class="page-title">Личный кабинет</h1>
            
            <?php if ($error): ?>
                <div class="message-error" style="background: #FFCDD2; padding: 15px; border-radius: 8px; margin: 20px 0; color: #C62828; border-left: 4px solid #F44336;">
                    ❌ <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="message-success" style="background: #C8E6C9; padding: 15px; border-radius: 8px; margin: 20px 0; color: #2E7D32; border-left: 4px solid #4CAF50;">
                    ✅ <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>
            
            <div class="auth-container">
                <div class="auth-tabs">
                    <button class="auth-tab <?= $active_tab === 'login' ? 'active' : '' ?>" data-tab="login">Вход</button>
                    <button class="auth-tab <?= $active_tab === 'register' ? 'active' : '' ?>" data-tab="register">Регистрация</button>
                </div>

                <form id="login-form" class="auth-form <?= $active_tab === 'login' ? 'active' : '' ?>" method="POST">
                    <div class="form-group">
                        <label for="login-email">Email</label>
                        <input type="email" name="email" id="login-email" placeholder="Введите ваш email" required>
                    </div>
                    <div class="form-group">
                        <label for="login-password">Пароль</label>
                        <input type="password" name="password" id="login-password" placeholder="Введите пароль" required>
                    </div>
                    <button type="submit" name="login_submit" class="btn-submit">Войти</button>
                    <p style="margin-top: 15px; text-align: center; color: #666; font-size: 0.9em;">
                        Для тестирования: admin@fitness.ru / 123456
                    </p>
                </form>

                <form id="register-form" class="auth-form <?= $active_tab === 'register' ? 'active' : '' ?>" method="POST">
                    <div class="form-group">
                        <label for="reg-surname">Фамилия *</label>
                        <input type="text" name="surname" id="reg-surname" placeholder="Иванов" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-name">Имя *</label>
                        <input type="text" name="name" id="reg-name" placeholder="Иван" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-patronymic">Отчество</label>
                        <input type="text" name="patronymic" id="reg-patronymic" placeholder="Иванович">
                    </div>
                    <div class="form-group">
                        <label for="reg-email">Email *</label>
                        <input type="email" name="reg_email" id="reg-email" placeholder="ivan@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-phone">Телефон</label>
                        <input type="tel" name="phone" id="reg-phone" placeholder="+7 (999) 123-45-67">
                    </div>
                    <div class="form-group">
                        <label for="reg-password">Пароль *</label>
                        <input type="password" name="reg_password" id="reg-password" placeholder="Минимум 6 символов" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label for="password-confirm">Повторите пароль *</label>
                        <input type="password" name="password_confirm" id="password-confirm" placeholder="Введите пароль еще раз" required>
                    </div>
                    <button type="submit" name="register_submit" class="btn-submit">Зарегистрироваться</button>
                </form>
            </div>

        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Зачем регистрироваться?</h3>
                <p>Получите доступ к личному кабинету, сохраняйте тренировки и общайтесь с тренером!</p>
            </div>
        </aside>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Tab switching for login/register
        const tabs = document.querySelectorAll('.auth-tab');
        const forms = document.querySelectorAll('.auth-form');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.tab;
                
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                forms.forEach(f => {
                    if (f.id === target + '-form') {
                        f.classList.add('active');
                    } else {
                        f.classList.remove('active');
                    }
                });
            });
        });
    </script>
</body>
</html>

