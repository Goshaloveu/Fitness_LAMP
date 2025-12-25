<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пост - Портал фитнес-тренировок</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .post-full {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .post-full h1 {
            color: #0277BD;
            margin-bottom: 20px;
            line-height: 1.3;
        }
        .post-meta {
            display: flex;
            gap: 25px;
            margin: 20px 0;
            padding: 15px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
            font-size: 0.95em;
            color: #666;
        }
        .post-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .post-content {
            line-height: 1.8;
            font-size: 1.05em;
            color: #333;
            margin: 30px 0;
        }
        .post-content p {
            margin: 15px 0;
        }
        .category-badge {
            display: inline-block;
            padding: 6px 15px;
            background: #29B6F6;
            color: white;
            border-radius: 20px;
            font-size: 0.9em;
            margin-bottom: 15px;
        }
        .comments-section {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid #29B6F6;
        }
        .comments-section h2 {
            color: #0277BD;
            margin-bottom: 25px;
        }
        .comment {
            background: #F9F9F9;
            padding: 20px;
            border-radius: 10px;
            margin: 15px 0;
            border-left: 3px solid #29B6F6;
        }
        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .comment-author {
            font-weight: 600;
            color: #0277BD;
        }
        .comment-date {
            font-size: 0.85em;
            color: #999;
        }
        .comment-text {
            color: #333;
            line-height: 1.6;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #0277BD;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        .back-link:hover {
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
    <?php 
    include 'includes/header.php';
    include 'includes/nav.php';
    require_once 'labs/lab9/db_config.php';
    
    $post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($post_id === 0) {
        header('Location: blog.php');
        exit;
    }
    
    // Получение поста
    $conn = getDBConnection();
    
    // Увеличиваем счетчик просмотров
    $conn->query("UPDATE BLOG_POSTS SET VIEWS_COUNT = VIEWS_COUNT + 1 WHERE POST_ID = $post_id");
    
    // Получаем данные поста
    $query = "SELECT p.*, u.SURNAME, u.NAME as AUTHOR_NAME
              FROM BLOG_POSTS p 
              LEFT JOIN USERS u ON p.AUTHOR_ID = u.USER_ID
              WHERE p.POST_ID = $post_id";
    $result = executeQuery($conn, $query);
    $post = $result->fetch_assoc();
    
    if (!$post) {
        header('Location: blog.php');
        exit;
    }
    
    // Получаем комментарии
    $comments_query = "SELECT c.*, u.SURNAME, u.NAME
                       FROM BLOG_COMMENTS c
                       LEFT JOIN USERS u ON c.USER_ID = u.USER_ID
                       WHERE c.POST_ID = $post_id
                       ORDER BY c.CREATED_AT DESC";
    $comments_result = executeQuery($conn, $comments_query);
    $comments = fetchAllRows($comments_result);
    
    closeDBConnection($conn);
    ?>

    <main class="main-content container">
        <section class="content-area">
            <a href="blog.php" class="back-link">← Вернуться к блогу</a>
            
            <article class="post-full">
                <span class="category-badge"><?= htmlspecialchars($post['CATEGORY']) ?></span>
                <h1><?= htmlspecialchars($post['TITLE']) ?></h1>
                
                <div class="post-meta">
                    <span>👤 <?= htmlspecialchars($post['SURNAME'] . ' ' . $post['AUTHOR_NAME']) ?></span>
                    <span>📅 <?= date('d.m.Y', strtotime($post['CREATED_AT'])) ?></span>
                    <span>👁️ <?= htmlspecialchars($post['VIEWS_COUNT']) ?> просмотров</span>
                    <span>💬 <?= count($comments) ?> комментариев</span>
                </div>
                
                <div class="post-content">
                    <?= nl2br(htmlspecialchars($post['CONTENT'])) ?>
                </div>
                
                <?php if (!empty($comments)): ?>
                    <div class="comments-section">
                        <h2>Комментарии (<?= count($comments) ?>)</h2>
                        
                        <?php foreach ($comments as $comment): ?>
                            <div class="comment">
                                <div class="comment-header">
                                    <span class="comment-author">
                                        <?= htmlspecialchars($comment['SURNAME'] . ' ' . $comment['NAME']) ?>
                                    </span>
                                    <span class="comment-date">
                                        <?= date('d.m.Y H:i', strtotime($comment['CREATED_AT'])) ?>
                                    </span>
                                </div>
                                <div class="comment-text">
                                    <?= nl2br(htmlspecialchars($comment['COMMENT_TEXT'])) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </section>

        <aside class="sidebar">
            <div class="ad-block">
                <h3>Навигация</h3>
                <p style="font-size: 0.95em; line-height: 1.8;">
                    <a href="blog.php" style="color: #0277BD; text-decoration: none;">← Все посты</a><br><br>
                    <a href="index.php" style="color: #0277BD; text-decoration: none;">🏠 Главная</a><br>
                    <a href="workouts.php" style="color: #0277BD; text-decoration: none;">💪 Тренировки</a>
                </p>
            </div>
            
            <div class="ad-block">
                <h3>Реклама</h3>
                <p>Здесь могла быть ваша<br><strong>РЕКЛАМА!</strong><br>такая же дешевая<br>как билеты на<br><strong>АВИАСЕЙЛС!</strong></p>
            </div>
        </aside>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>

