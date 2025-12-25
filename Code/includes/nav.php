<?php
// Определяем текущую страницу
$current_page = basename($_SERVER['PHP_SELF']);
// Определяем корневую директорию для относительных путей
$root_path = '';
if (strpos($_SERVER['PHP_SELF'], '/labs/') !== false) {
    $root_path = '../../';
} elseif (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
    $root_path = '../';
}
?>
<nav class="main-nav">
    <div class="container nav-container">
        <button class="burger-menu" aria-label="Меню">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <ul class="nav-list">
            <li><a href="<?= $root_path ?>workouts.php" class="nav-link <?= $current_page == 'workouts.php' ? 'active' : '' ?>"><img src="<?= $root_path ?>icon/calendar.svg" alt="" class="nav-icon"> Тренировки</a></li>
            <li><a href="<?= $root_path ?>index.php" class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>"><img src="<?= $root_path ?>icon/home.svg" alt="" class="nav-icon"> Главная</a></li>
            <li><a href="<?= $root_path ?>blog.php" class="nav-link <?= $current_page == 'blog.php' ? 'active' : '' ?>"><img src="<?= $root_path ?>icon/blog.svg" alt="" class="nav-icon"> Блог</a></li>
            <li><a href="<?= $root_path ?>about.php" class="nav-link <?= $current_page == 'about.php' ? 'active' : '' ?>"><img src="<?= $root_path ?>icon/about.svg" alt="" class="nav-icon"> О нас</a></li>
            <li><a href="<?= $root_path ?>coach.php" class="nav-link <?= $current_page == 'coach.php' ? 'active' : '' ?>"><img src="<?= $root_path ?>icon/people.svg" alt="" class="nav-icon"> Тренер</a></li>
            <li class="nav-item-dropdown">
                <a href="#" class="nav-link dropdown-toggle">
                    Лабораторные
                </a>
                <ul class="dropdown-menu">
                    <li class="dropdown-submenu">
                        <a href="#" class="dropdown-link">Лабораторная 7</a>
                        <ul class="dropdown-submenu-items">
                            <li><a href="<?= $root_path ?>labs/lab7/task2.php" class="dropdown-link">Задание 2</a></li>
                            <li><a href="<?= $root_path ?>labs/lab7/task3.php" class="dropdown-link">Задание 3</a></li>
                        </ul>
                    </li>
                    <li class="dropdown-submenu">
                        <a href="#" class="dropdown-link">Лабораторная 8</a>
                        <ul class="dropdown-submenu-items">
                            <li><a href="<?= $root_path ?>labs/lab8/task1.php" class="dropdown-link">Задание 1</a></li>
                            <li><a href="<?= $root_path ?>labs/lab8/task2.php" class="dropdown-link">Задание 2</a></li>
                        </ul>
                    </li>
                    <li class="dropdown-submenu">
                        <a href="#" class="dropdown-link">Лабораторная 9</a>
                        <ul class="dropdown-submenu-items">
                            <li><a href="<?= $root_path ?>labs/lab9/task1.php" class="dropdown-link">Задание 1</a></li>
                            <li><a href="<?= $root_path ?>labs/lab9/task2.php" class="dropdown-link">Задание 2</a></li>
                            <li><a href="<?= $root_path ?>labs/lab9/task3.php" class="dropdown-link">Задание 3</a></li>
                            <li><a href="<?= $root_path ?>labs/lab9/task4.php" class="dropdown-link">Задание 4</a></li>
                        </ul>
                    </li>
                    <li class="dropdown-submenu">
                        <a href="#" class="dropdown-link">Лабораторная 10</a>
                        <ul class="dropdown-submenu-items">
                            <li><a href="<?= $root_path ?>labs/lab10/task3.php" class="dropdown-link">Задание 3 (Чат)</a></li>
                            <li><a href="<?= $root_path ?>labs/lab10/task4.php" class="dropdown-link">Задание 4 (Whirlpool)</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <?php
            // Показываем админ-панель только для администраторов
            if (!isset($is_lab9)) $is_lab9 = strpos($_SERVER['PHP_SELF'], '/labs/lab9/') !== false;
            if (!isset($is_lab10)) $is_lab10 = strpos($_SERVER['PHP_SELF'], '/labs/lab10/') !== false;
            if (!isset($is_main)) $is_main = !strpos($_SERVER['PHP_SELF'], '/labs/lab7/') && !strpos($_SERVER['PHP_SELF'], '/labs/lab8/');
            $show_admin = ($is_lab9 || $is_lab10 || $is_main) && function_exists('isAdmin') && isAdmin();
            
            if ($show_admin): ?>
            <li><a href="<?= $root_path ?>admin/index.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : '' ?>" style="white-space: nowrap;"><img src="<?= $root_path ?>icon/admin.svg" alt="" class="nav-icon">Админка</a></li>
            <?php endif; ?>
            <?php
            // Показываем кнопки входа/выхода только на lab9, lab10 и основных страницах
            $is_lab9 = strpos($_SERVER['PHP_SELF'], '/labs/lab9/') !== false;
            $is_lab10 = strpos($_SERVER['PHP_SELF'], '/labs/lab10/') !== false;
            $is_main = !strpos($_SERVER['PHP_SELF'], '/labs/lab7/') && !strpos($_SERVER['PHP_SELF'], '/labs/lab8/');
            
            if ($is_lab9 || $is_lab10 || $is_main) {
                // Подключаем систему авторизации если еще не подключена
                if (!function_exists('isLoggedIn')) {
                    require_once __DIR__ . '/auth.php';
                }
                
                if (isLoggedIn()): ?>
                    <li><a href="<?= $root_path ?>logout.php" class="nav-link"><img src="<?= $root_path ?>icon/contacts.svg" alt="" class="nav-icon"> Выйти</a></li>
                <?php else: ?>
                    <li><a href="<?= $root_path ?>login.php" class="nav-link <?= $current_page == 'login.php' ? 'active' : '' ?>"><img src="<?= $root_path ?>icon/contacts.svg" alt="" class="nav-icon"> Войти</a></li>
                <?php endif;
            } else { ?>
                <li><a href="<?= $root_path ?>login.php" class="nav-link <?= $current_page == 'login.php' ? 'active' : '' ?>"><img src="<?= $root_path ?>icon/contacts.svg" alt="" class="nav-icon"> Войти</a></li>
            <?php } ?>
        </ul>
    </div>
</nav>

