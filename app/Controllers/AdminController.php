<?php

namespace App\Controllers;

use App\Controller;
use App\Models\News;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $admin = $this->requireAdmin();
        $articles = News::query()->orderBy('created_at', 'desc')->get();
        $this->render('admin/admin-dashboard', [
            'name' => $admin->name,
            'articles' => $articles,
        ]);
    }
}
