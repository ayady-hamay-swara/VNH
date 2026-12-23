<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in | VNH</title>
    <link rel="stylesheet" href="/VNH/public/css/auth.css">
</head>
<body>
<main class="auth-card">
    <h1>Log in</h1>
    <?php include BASE_PATH . '/app/Views/partials/flash.php'; ?>
    <form action="/VNH/login" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <label class="show-password"><input type="checkbox" data-show-password> Show password</label>
        <button type="submit">Log in</button>
    </form>
    <p>No account? <a href="/VNH/register">Register</a></p>
</main>
<script src="/VNH/public/js/auth.js"></script>
</body>
</html>
