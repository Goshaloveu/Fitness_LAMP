<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Блог - Портал фитнес-тренировок</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .post-meta {
            display: flex;
            gap: 20px;
            margin-top: 10px;
            font-size: 0.9em;
            color: #666;
        }
        .post-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .category-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #29B6F6;
            color: white;
            border-radius: 15px;
            font-size: 0.85em;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <?php 
    include 'includes/header.php';
    include 'includes/nav.php';
    require_once 'labs/lab9/db_config.php';
    
    // Подключение к БД и получение постов
    $conn = getDBConnection();
    
    // Обработка сортировки
    $sort = $_GET['sort'] ?? 'newest';
    $order = ($sort === 'oldest') ? 'ASC' : 'DESC';
    
    // Обработка поиска
    $search = $_GET['search'] ?? '';
    $where = '';
    if ($search) {
        $search_safe = $conn->real_escape_string($search);
        $where = "WHERE (p.TITLE LIKE '%$search_safe%' 
                  OR p.CONTENT LIKE '%$search_safe%' 
                  OR p.PREVIEW_TEXT LIKE '%$search_safe%'
                  OR p.CATEGORY LIKE '%$search_safe%')";
    }
    
    $query = "SELECT p.*, u.SURNAME, u.NAME as AUTHOR_NAME,
              (SELECT COUNT(*) FROM BLOG_COMMENTS WHERE POST_ID = p.POST_ID) as COMMENTS_COUNT
              FROM BLOG_POSTS p 
              LEFT JOIN USERS u ON p.AUTHOR_ID = u.USER_ID
              $where
              ORDER BY p.CREATED_AT $order";
    $result = executeQuery($conn, $query);
    $posts = fetchAllRows($result);
    closeDBConnection($conn);
    ?>

    <main class="main-content container">
        <section class="content-area">
            <h1 class="page-title">Блог</h1>
            
            <div class="search-controls" style="margin-bottom: 30px;">
                <form method="GET" style="display: flex; gap: 15px; align-items: center; width: 100%;">
                    <input type="text" name="search" class="search-input" placeholder="Поиск по блогу..." 
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                           style="flex: 1;">
                    <select class="sort-select" name="sort" style="min-width: 200px;">
                        <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort'] === 'newest') ? 'selected' : '' ?>>Сначала новые</option>
                        <option value="oldest" <?= (isset($_GET['sort']) && $_GET['sort'] === 'oldest') ? 'selected' : '' ?>>Сначала старые</option>
                    </select>
                    <button type="submit" class="btn-start" style="white-space: nowrap; padding: 12px 20px; border: none; cursor: pointer;">🔍 Искать</button>
                    <?php if ($search): ?>
                        <a href="blog.php" class="btn-start" style="background: #E0E0E0; color: #333; text-decoration: none; padding: 12px 20px; white-space: nowrap;">✕ Сбросить</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <?php if ($search): ?>
                <div style="background: #E3F2FD; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #0277BD;">
                    <strong>Результаты поиска:</strong> найдено <strong><?= count($posts) ?></strong> постов по запросу "<?= htmlspecialchars($search) ?>"
                </div>
            <?php endif; ?>
            
            <?php if (empty($posts)): ?>
                <article class="news-card">
                    <div class="news-content">
                        <p style="text-align: center; padding: 20px; color: #666;">
                            <?php if ($search): ?>
                                По вашему запросу ничего не найдено. <a href="blog.php" style="color: #0277BD;">Показать все посты</a>
                            <?php else: ?>
                                Посты пока не добавлены. <a href="labs/lab9/task4.php?table=blog" style="color: #0277BD;">Добавить пост</a>
                            <?php endif; ?>
                        </p>
                    </div>
                </article>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <article class="news-card">
                        <div class="news-content">
                            <span class="category-badge"><?= htmlspecialchars($post['CATEGORY']) ?></span>
                            <h2><?= htmlspecialchars($post['TITLE']) ?></h2>
                            <p><?= htmlspecialchars($post['PREVIEW_TEXT']) ?></p>
                            <div class="post-meta">
                                <span>👤 <?= htmlspecialchars($post['SURNAME'] . ' ' . $post['AUTHOR_NAME']) ?></span>
                                <span>📅 <?= date('d.m.Y', strtotime($post['CREATED_AT'])) ?></span>
                                <span>👁️ <?= htmlspecialchars($post['VIEWS_COUNT']) ?> просмотров</span>
                                <span>💬 <?= htmlspecialchars($post['COMMENTS_COUNT']) ?> комментариев</span>
                            </div>
                            <a href="blog_post.php?id=<?= $post['POST_ID'] ?>" class="read-more">Читать далее</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Реклама</h3>
                <p>Здесь могла быть ваша<br><strong>РЕКЛАМА!</strong><br>такая же дешевая<br>как билеты на<br><strong>АВИАСЕЙЛС!</strong></p>
            </div>
        </aside>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>

