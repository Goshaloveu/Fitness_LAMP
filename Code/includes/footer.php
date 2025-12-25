<footer class="main-footer">
    <div class="container footer-content">
        <div class="footer-info">
            <h3>Портал фитнес-тренировок с собственным тренером</h3>
            <p>Сайт разработан студентом группы 22ИСП-3 Кудряшовым Георгием</p>
        </div>
        <div class="footer-links-column">
            <h3>Быстрые ссылки</h3>
            <ul class="footer-links">
                <li><a href="workouts.php">Тренировки</a></li>
                <li><a href="index.php">Главная</a></li>
                <li><a href="blog.php">Блог</a></li>
                <li><a href="about.php">О нас</a></li>
                <li><a href="coach.php">Тренер</a></li>
            </ul>
        </div>
        <div class="footer-subscribe">
            <h3>Подписка</h3>
            <p>Подпишитесь на наш еженедельный дайджест</p>
            <form class="subscribe-form">
                <input type="email" placeholder="Ваш email...">
                <button type="submit">Подписаться</button>
            </form>
        </div>
    </div>
    <div class="copyright">
        <p>&copy; 2025 Георгий Кудряшов. Все права защищены.</p>
    </div>
</footer>

<script>
    const burger = document.querySelector('.burger-menu');
    const navList = document.querySelector('.nav-list');

    burger.addEventListener('click', () => {
        navList.classList.toggle('active');
        burger.classList.toggle('active');
    });

    // Dropdown menu functionality for mobile
    document.addEventListener('DOMContentLoaded', function() {
        // Обработка главного выпадающего меню
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                if (window.innerWidth <= 991) {
                    e.preventDefault();
                    const parent = this.closest('.nav-item-dropdown, .dropdown-submenu');
                    parent.classList.toggle('active');
                    
                    // Закрываем другие открытые меню
                    const allDropdowns = document.querySelectorAll('.nav-item-dropdown, .dropdown-submenu');
                    allDropdowns.forEach(item => {
                        if (item !== parent) {
                            item.classList.remove('active');
                        }
                    });
                }
            });
        });

        // Обработка подменю
        const submenuLinks = document.querySelectorAll('.dropdown-submenu > .dropdown-link');
        
        submenuLinks.forEach(link => {
            // Обработка клика
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 991) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const parent = this.closest('.dropdown-submenu');
                    const parentMenu = parent.parentElement;
                    
                    // Закрываем все другие подменю на том же уровне
                    const allSiblingSubmenus = parentMenu.querySelectorAll(':scope > .dropdown-submenu');
                    allSiblingSubmenus.forEach(item => {
                        if (item !== parent) {
                            item.classList.remove('active');
                        }
                    });
                    
                    // Переключаем активность текущего элемента
                    parent.classList.toggle('active');
                }
            });
            
            // Обработка touch для мобильных устройств
            link.addEventListener('touchstart', function(e) {
                if (window.innerWidth <= 991) {
                    // Добавляем небольшую задержку для визуальной обратной связи
                    this.style.backgroundColor = 'rgba(41, 182, 246, 0.1)';
                    setTimeout(() => {
                        this.style.backgroundColor = '';
                    }, 200);
                }
            }, { passive: true });
        });
        
        // Закрытие меню при клике вне его области (только для мобильных)
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 991) {
                const isClickInsideMenu = e.target.closest('.nav-item-dropdown, .dropdown-submenu');
                
                if (!isClickInsideMenu) {
                    // Закрываем все открытые меню
                    const allDropdowns = document.querySelectorAll('.nav-item-dropdown.active, .dropdown-submenu.active');
                    allDropdowns.forEach(item => {
                        item.classList.remove('active');
                    });
                }
            }
        });
    });
</script>
<?php
// Автоматически определяет корень проекта
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/8/Code/');
?>
<script src="<?php echo BASE_URL; ?>js/snowfall2020.js"></script>