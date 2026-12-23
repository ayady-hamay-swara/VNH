<?php foreach (['flash_error' => 'error', 'flash_success' => 'success'] as $key => $type): ?>
    <?php if (!empty($_SESSION[$key])): ?>
        <p class="flash flash--<?= $type ?>" role="alert"><?= htmlspecialchars($_SESSION[$key], ENT_QUOTES, 'UTF-8') ?></p>
        <?php unset($_SESSION[$key]); ?>
    <?php endif; ?>
<?php endforeach; ?>
