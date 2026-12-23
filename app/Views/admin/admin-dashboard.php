<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard | VNH</title>
    <link rel="stylesheet" href="/VNH/public/css/auth.css">
</head>
<body>
<main class="auth-card">
    <h1>Admin dashboard</h1>
    <?php include BASE_PATH . '/app/Views/partials/flash.php'; ?>
    <p>Signed in as <?= htmlspecialchars((string) $name, ENT_QUOTES, 'UTF-8') ?></p>
    <p><a href="/VNH/admin/news/create">Write an article</a></p>
    <p><a href="/VNH/news">View latest news</a></p>
    <?php include BASE_PATH . '/app/Views/partials/logout.php'; ?>
</main>
<script src="/VNH/public/js/auth.js"></script>
</body>
</html>
