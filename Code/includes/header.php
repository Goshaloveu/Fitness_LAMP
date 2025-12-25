<?php
// Определяем корневую директорию для относительных путей
$root_path = '';
if (strpos($_SERVER['PHP_SELF'], '/labs/') !== false) {
    $root_path = '../../';
} elseif (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
    $root_path = '../';
}

// Подключаем систему авторизации только для lab9, lab10 и основных страниц
$is_lab9_page = strpos($_SERVER['PHP_SELF'], '/labs/lab9/') !== false;
$is_lab10_page = strpos($_SERVER['PHP_SELF'], '/labs/lab10/') !== false;
$is_admin_page = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$is_main_page = !strpos($_SERVER['PHP_SELF'], '/labs/lab7/') && !strpos($_SERVER['PHP_SELF'], '/labs/lab8/');

$current_user = null;
if ($is_lab9_page || $is_lab10_page || $is_admin_page || $is_main_page) {
    require_once __DIR__ . '/auth.php';
    $current_user = getCurrentUser();
}
?>
<header class="top-bar">
    <div class="container top-bar-content">
        <div class="contact-info">
            <span>Почта: ExampleMail@gmail.com</span>
        </div>
        <div class="logo">
            <img width="80" height="80" src="<?= $root_path ?>icon/shape.svg" alt="Logo" class="main-icon">
        </div>
        <div class="address-info">
            <?php if ($current_user): ?>
                <a href="<?= $root_path ?>profile.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit; transition: opacity 0.3s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'" title="Личный кабинет">
                    <?php 
                    $avatar_path = $root_path . 'uploads/avatars/' . ($current_user['avatar'] ?? 'default.png');
                    ?>
                    <img src="<?= $avatar_path ?>" alt="Аватар" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #29B6F6;">
                    <strong><?= htmlspecialchars($current_user['surname'] . ' ' . $current_user['name']) ?></strong>
                    <?php if ($current_user['is_admin']): ?>
                        <span style="background: #F44336; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.75em;">ADMIN</span>
                    <?php endif; ?>
                </a>
            <?php else: ?>
                <span>Адрес: Улица Пушкина д.20/1</span>
            <?php endif; ?>
        </div>
    </div>
</header>

