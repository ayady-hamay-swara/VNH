<?php

namespace App\Controllers;

use App\Controller;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $admin = $this->requireAdmin();
        $this->render('admin/admin-dashboard', ['name' => $admin->name]);
    }
}
