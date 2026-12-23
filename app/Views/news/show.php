<?php
$article = $article ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$publishedDate = !empty($article['published_at']) ? date('F j, Y', strtotime($article['published_at'])) : '';
$articleBlocks = preg_split('/\R{2,}/u', trim((string) ($article['article'] ?? ''))) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escape($article['title']) ?> | Aston Villa News</title>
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
        <pre>   </pre>
        <a class="primary-nav-item" href="/VNH/news" aria-current="page">Latest News</a>
        <pre>   </pre> <a class="primary-nav-item" href="/VNH/newshub#fixtures">Fixtures</a>
         <pre>   </pre><a class="primary-nav-item" href="/VNH/newshub#results">Results</a>
    </nav>
</header>
<main class="news-article-page">
    <a class="news-back-link" href="/VNH/news">← All news</a>
    <article class="news-article-card">
        <p class="news-page__eyebrow">Club News</p>
        <h1><?= $escape($article['title']) ?></h1>
        <p class="news-article-card__meta">By <?= $escape($article['author'] ?: 'Aston Villa News') ?><?= $publishedDate !== '' ? ' · ' . $escape($publishedDate) : '' ?></p>
        <?php if (!empty($article['featured_image'])): ?>
            <img class="news-article-card__image" src="<?= $escape(\App\Models\News::imageUrl($article['featured_image'])) ?>" alt="<?= $escape($article['title']) ?>" fetchpriority="high">
        <?php endif; ?>
        <?php if (!empty($article['excerpt'])): ?>
            <p class="news-article-card__lead"><?= $escape($article['excerpt']) ?></p>
        <?php endif; ?>
        <div class="news-article-card__body">
            <?php foreach ($articleBlocks as $block): ?>
                <?php
                $lines = preg_split('/\R/u', trim($block)) ?: [];
                $isMilestoneList = count($lines) > 1;
                foreach ($lines as $line) {
                    if (!preg_match('/^\d+\)\s+/', $line)) {
                        $isMilestoneList = false;
                        break;
                    }
                }
                ?>
                <?php if ($isMilestoneList): ?>
                    <ol class="news-milestone-list">
                        <?php foreach ($lines as $line): ?>
                            <?php if (preg_match('/^(\d+)\)\s+(.*)$/u', $line, $milestone)): ?>
                                <li value="<?= (int) $milestone[1] ?>"><?= $escape($milestone[2]) ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ol>
                <?php else: ?>
                    <p><?= nl2br($escape($block)) ?></p>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </article>
</main>
<footer class="news-page-footer"><a href="/VNH/newshub">← Back to News Hub</a></footer>
</body>
</html>
