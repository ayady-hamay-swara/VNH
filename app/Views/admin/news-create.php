<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfToken = $csrfToken ?? '';
$article = $article ?? null;
$isEditing = is_array($article);
$articleId = $isEditing ? (int) ($article['id'] ?? 0) : 0;
$status = (string) ($article['status'] ?? 'published');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEditing ? 'Edit news' : 'Publish news' ?> | Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/VNH/public/css/general.css">
    <link rel="stylesheet" href="/VNH/public/css/site-theme.css">
</head>
<body>
<main class="admin-news-page">
    <a class="news-back-link" href="/VNH/admin/dashboard">← Admin dashboard</a>
    <section class="admin-news-panel">
        <p class="news-page__eyebrow">News management</p>
        <h1><?= $isEditing ? 'Edit story' : 'Write a story' ?></h1>
        <p>Save this as a draft or publish it to the public Aston Villa news page.</p>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <p class="news-flash news-flash--error" role="alert"><?= $escape($_SESSION['flash_error']) ?></p>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <p class="news-flash news-flash--success" role="status"><?= $escape($_SESSION['flash_success']) ?></p>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <form class="admin-news-form" method="post" action="<?= $isEditing ? '/VNH/admin/news/update/' . $articleId : '/VNH/admin/news' ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
            <label for="news-title">Headline</label>
            <input id="news-title" name="title" type="text" maxlength="255" value="<?= $escape($article['title'] ?? '') ?>" required>

            <label for="news-excerpt">Summary <span>(optional)</span></label>
            <textarea id="news-excerpt" name="excerpt" rows="3" maxlength="500"><?= $escape($article['excerpt'] ?? '') ?></textarea>

            <label for="news-article">Article text</label>
            <textarea id="news-article" name="article" rows="14" required><?= $escape($article['article'] ?? '') ?></textarea>

            <label for="news-image">Featured image <span>(optional, max 2 MB<?= $isEditing ? '; leave empty to keep the current image' : '' ?>)</span></label>
            <?php if ($isEditing && !empty($article['featured_image'])): ?>
                <img class="admin-news-current-image" src="<?= $escape(\App\Models\News::imageUrl((string) $article['featured_image'])) ?>" alt="Current featured image">
            <?php endif; ?>
            <input id="news-image" name="featured_image" type="file" accept="image/jpeg,image/png,image/webp,image/gif">

            <label for="news-status">Publishing status</label>
            <select id="news-status" name="status">
                <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Publish now</option>
                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Save as draft</option>
                <?php if ($isEditing): ?>
                    <option value="archived" <?= $status === 'archived' ? 'selected' : '' ?>>Archive</option>
                <?php endif; ?>
            </select>

            <button type="submit"><?= $isEditing ? 'Save changes' : 'Save news article' ?></button>
        </form>
    </section>
</main>
</body>
</html>
