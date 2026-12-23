<?php

namespace App\Controllers;

use App\Controller;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = 'Please sign in first.';
            header('Location: /VNH/login');
            exit;
        }

        $user = User::find((int) $_SESSION['user_id']);
        if ($user === null || !$user->isActive() || !$user->isAdmin()) {
            unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['is_admin']);
            $_SESSION['flash_error'] = 'Administrator access is required.';
            header('Location: /VNH/login');
            exit;
        }

        $this->render('admin/admin-dashboard');
    }
}
