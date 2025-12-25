<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас - Портал фитнес-тренировок</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area-full">
            <h1 class="page-title">О нашей команде</h1>
            
            <div class="about-section">
                <h2>Кто мы такие?</h2>
                <p>Мы — команда энтузиастов фитнеса, которые верят, что спорт должен быть доступен каждому. Наша миссия — помочь вам стать лучшей версией себя, предоставляя качественные программы тренировок и профессиональную поддержку.</p>
            </div>

            <div class="about-section">
                <h2>Почему выбирают нас?</h2>
                <ul class="benefits-list">
                    <li>Индивидуальный подход к каждому клиенту</li>
                    <li>Опытные сертифицированные тренеры</li>
                    <li>Доступность 24/7 из любой точки мира</li>
                    <li>Проверенные методики с доказанной эффективностью</li>
                </ul>
            </div>

            <div class="about-section">
                <h2>Наши достижения</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>5000+</h3>
                        <p>Довольных клиентов</p>
                    </div>
                    <div class="stat-card">
                        <h3>100+</h3>
                        <p>Программ тренировок</p>
                    </div>
                    <div class="stat-card">
                        <h3>5 лет</h3>
                        <p>На рынке фитнеса</p>
                    </div>
                </div>
            </div>

            <div class="about-section">
                <h2>Наши тренеры</h2>
                <div class="coaches-grid">
                    <div class="coach-card">
                        <div class="coach-avatar"></div>
                        <h3>Александр Петров</h3>
                        <p>Специализация: Силовой тренинг</p>
                    </div>
                    <div class="coach-card">
                        <div class="coach-avatar"></div>
                        <h3>Мария Иванова</h3>
                        <p>Специализация: Йога и пилатес</p>
                    </div>
                    <div class="coach-card">
                        <div class="coach-avatar"></div>
                        <h3>Дмитрий Сидоров</h3>
                        <p>Специализация: Кроссфит</p>
                    </div>
                </div>
            </div>

        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>

