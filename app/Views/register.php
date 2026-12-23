<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | VNH</title>
    <link rel="stylesheet" href="/VNH/public/css/auth.css">
</head>
<body>
<main class="auth-card">
    <h1>Register</h1>
    <?php include BASE_PATH . '/app/Views/partials/flash.php'; ?>
    <form action="/VNH/register" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" autocomplete="name" required maxlength="100">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required maxlength="191">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8">
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        <label class="show-password"><input type="checkbox" data-show-password> Show password</label>
        <button type="submit">Create account</button>
    </form>
    <p>Have an account? <a href="/VNH/login">Log in</a></p>
</main>
<script src="/VNH/public/js/auth.js"></script>
</body>
</html>
