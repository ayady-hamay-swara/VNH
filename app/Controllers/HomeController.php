<?php

namespace App\Controllers;

use App\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $this->render('index');
    }
    public function newsHub(): void
    {
        $this->render('newsHub');
    }
    public function news()
    {
        $this->render('news');
    }
    public function show(string $view)
    {
        if (!preg_match('/^[A-Za-z0-9_-]+$/', $view)) {
            http_response_code(404);
            echo 'View not found';
            return;
        }

        $file = BASE_PATH . '/app/Views/' . $view . '.php';
        if (!is_file($file)) {
            http_response_code(404);
            echo 'View not found';
            return;
        }

        $this->render($view);
    }
}