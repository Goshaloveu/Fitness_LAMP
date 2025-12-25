<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная - Портал фитнес-тренировок</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/nav.php'; ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Добро пожаловать!</h1>
            
            <article class="news-card">
                <div class="news-content">
                    <h2>Твой путь к идеальной форме</h2>
                    <p>Наш портал предоставляет доступ к лучшим методикам тренировок и консультациям профессионалов. Независимо от твоего уровня подготовки, здесь ты найдешь всё необходимое для прогресса.</p>
                    <a href="about.php" class="read-more">Узнать больше о нас</a>
                </div>
            </article>

            <div class="features-grid">
                <article class="news-card" style="background: linear-gradient(135deg, #4FC3F7 0%, #29B6F6 100%);">
                    <div class="news-content">
                        <h3>Тренировки</h3>
                        <p>Огромная база упражнений для дома и зала.</p>
                        <a href="workouts.php" class="read-more">Перейти</a>
                    </div>
                </article>

                <article class="news-card" style="background: linear-gradient(135deg, #81D4FA 0%, #4FC3F7 100%);">
                    <div class="news-content">
                        <h3>Личный тренер</h3>
                        <p>Поддержка и консультации в режиме онлайн.</p>
                        <a href="coach.php" class="read-more">Написать</a>
                    </div>
                </article>
            </div>

        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Новости</h3>
                <p>Читайте наш блог, чтобы быть в курсе последних тенденций фитнеса!</p>
                <a href="blog.php" style="color: #333; font-weight: bold; margin-top: 10px; display: inline-block;">В блог &rarr;</a>
            </div>
            
            <div class="ad-block">
                <h3>Реклама</h3>
                <p>Ваша реклама может быть здесь!</p>
            </div>
        </aside>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>

