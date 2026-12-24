<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard | VNH</title>
    <link rel="stylesheet" href="/VNH/public/css/auth.css">
    <link rel="stylesheet" href="/VNH/public/css/site-theme.css">
</head>
<body class="admin-dashboard-page">
<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfToken = (string) ($_SESSION['csrf_token'] ?? '');
$name = $name ?? 'Administrator';
?>
<main class="auth-card admin-dashboard-card">
    <h1>Admin dashboard</h1>
    <?php include BASE_PATH . '/app/Views/partials/flash.php'; ?>
    <p>Signed in as <?= $escape($name) ?></p>
    <div class="admin-dashboard-actions">
        <a class="admin-action-link" href="/VNH/admin/news/create">Write an article</a>
        <a href="/VNH/news">View latest news</a>
    </div>

    <section class="admin-article-management" aria-labelledby="admin-articles-heading">
        <h2 id="admin-articles-heading">Manage news</h2>
        <?php if (empty($articles)): ?>
            <p>No articles have been created yet.</p>
        <?php else: ?>
            <div class="admin-article-list">
                <?php foreach ($articles as $article): ?>
                    <?php $articleId = (int) ($article['id'] ?? 0); ?>
                    <article class="admin-article-row">
                        <div class="admin-article-info">
                            <h3><?= $escape($article['title'] ?? 'Untitled article') ?></h3>
                            <p>
                                <span class="admin-article-status admin-article-status--<?= $escape($article['status'] ?? 'draft') ?>"><?= $escape(ucfirst((string) ($article['status'] ?? 'draft'))) ?></span>
                                <span>Updated <?= $escape(!empty($article['updated_at']) ? date('M j, Y', strtotime($article['updated_at'])) : '—') ?></span>
                            </p>
                        </div>
                        <div class="admin-article-actions">
                            <?php if (($article['status'] ?? '') === 'published' && !empty($article['slug'])): ?>
                                <a href="/VNH/news/<?= rawurlencode((string) $article['slug']) ?>">View</a>
                            <?php endif; ?>
                            <a href="/VNH/admin/news/edit/<?= $articleId ?>">Edit</a>
                            <form method="post" action="/VNH/admin/news/delete/<?= $articleId ?>" onsubmit="return confirm('Delete this article permanently?')">
                                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                                <button class="admin-delete-button" type="submit">Delete</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <?php include BASE_PATH . '/app/Views/partials/logout.php'; ?>
</main>
<script src="/VNH/public/js/auth.js"></script>
</body>
</html>
