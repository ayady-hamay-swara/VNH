<h1>Login</h1>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <p><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <p><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<form action="/VNH/login" method="POST">
    <div>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>
    </div>

    <div>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
    </div>

    <button type="submit">Login</button>
</form>

<p><a href="/VNH/register">Register</a></p>
