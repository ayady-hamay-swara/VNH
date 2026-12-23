<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aston Villa News | News Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/VNH/public/css/general.css">
    <link rel="stylesheet" href="/VNH/public/css/site-header.css">
    <link rel="stylesheet" href="/VNH/public/css/site-theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<header class="site-header news-site-header">
    <a class="site-logo" href="/VNH/newshub" aria-label="Aston Villa News Hub home">
        <img src="/VNH/public/uploads/pictures/logo.png" alt="News Hub logo">
    </a>
    <nav class="primary-nav" aria-label="Main navigation">
        <a class="primary-nav-item" href="/VNH/newshub">News Hub</a>
       <pre>   </pre> <a class="primary-nav-item" href="/VNH/news" aria-current="page">Latest News</a>
       <pre>   </pre> <a class="primary-nav-item" href="/VNH/newshub#fixtures">Fixtures</a>
       <pre>   </pre> <a class="primary-nav-item" href="/VNH/newshub#results">Results</a>
    </nav>
    <a class="login-link" href="/VNH/login" aria-label="Log in"><i class="fa-regular fa-circle-user" aria-hidden="true"></i></a>
</header>
<main class="news-page">
    <header class="news-page__heading">
        <p class="news-page__eyebrow">The latest</p>
        <h1>Aston Villa News</h1>
        <p>Match reports, club updates and stories from Villa Park.</p>
    </header>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <p class="news-flash news-flash--success" role="status"><?= $escape($_SESSION['flash_success']) ?></p>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (empty($articles)): ?>
        <p class="news-empty">There are no published stories yet. Check back soon.</p>
    <?php else: ?>
        <div class="news-card-grid">
            <?php foreach ($articles as $article): ?>
                <?php
                $summary = $article['excerpt'] ?? '';
                if ($summary === '') {
                    preg_match('/^.{0,220}/us', strip_tags((string) $article['article']), $summaryMatch);
                    $summary = ($summaryMatch[0] ?? '') . '…';
                }
                ?>
                <article class="news-card">
                    <?php if (!empty($article['featured_image'])): ?>
                        <a class="news-card__image-link" href="/VNH/news/<?= rawurlencode((string) $article['slug']) ?>" aria-label="Read: <?= $escape($article['title']) ?>">
                            <img class="news-card__image" src="<?= $escape(\App\Models\News::imageUrl($article['featured_image'])) ?>" alt="<?= $escape($article['title']) ?>" loading="lazy">
                        </a>
                    <?php endif; ?>
                    <div class="news-card__content">
                        <p class="news-card__meta"><?= $escape(!empty($article['published_at']) ? date('F j, Y', strtotime($article['published_at'])) : '') ?></p>
                        <h2><a href="/VNH/news/<?= rawurlencode((string) $article['slug']) ?>"><?= $escape($article['title']) ?></a></h2>
                        <p><?= $escape($summary) ?></p>
                        <a class="news-card__read-more" href="/VNH/news/<?= rawurlencode((string) $article['slug']) ?>">Read story <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<footer class="news-page-footer"><a href="/VNH/newshub">← Back to News Hub</a></footer>
</body>
</html>
