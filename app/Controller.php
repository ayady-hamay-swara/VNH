<?php

namespace App;

use App\Models\User;

class Controller
{
    protected function render($view, $data = [])
    {
        extract($data);

        include BASE_PATH . '/app/Views/' . $view . '.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }

    protected function verifyCsrf(string $back): void
    {
        $sent = (string) ($_POST['csrf_token'] ?? '');

        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
            $_SESSION['flash_error'] = 'Your form expired. Please try again.';
            $this->redirect($back);
        }
    }

    protected function requireAdmin(): User
    {
        $user = empty($_SESSION['user_id']) ? null : User::find((int) $_SESSION['user_id']);

        if ($user === null || !$user->isActive() || !$user->isAdmin()) {
            unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['is_admin']);
            $_SESSION['flash_error'] = 'Administrator access is required.';
            $this->redirect('/VNH/login');
        }

        return $user;
    }
}
