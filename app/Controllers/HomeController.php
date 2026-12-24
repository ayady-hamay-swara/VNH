<?php

namespace App\Controllers;

use App\Controller;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $this->render('index');
    }
    public function newsHub(): void
    {
        $fallbackImage = '/VNH/public/uploads/pictures/1.jpg';
        $heroItems = array_map(static function (array $article) use ($fallbackImage): array {
            $title = (string) ($article['title'] ?? 'Aston Villa News');
            $image = !empty($article['featured_image'])
                ? News::imageUrl((string) $article['featured_image'])
                : $fallbackImage;

            return [
                'id' => (int) $article['id'],
                'image' => $image,
                'thumb' => $image,
                'href' => '/VNH/news/' . rawurlencode((string) ($article['slug'] ?? '')),
                'title' => $title,
                'alt' => $title,
            ];
        }, News::latest(10));

        if ($heroItems === []) {
            $heroItems[] = [
                'id' => 'latest-news',
                'image' => $fallbackImage,
                'thumb' => $fallbackImage,
                'href' => '/VNH/news',
                'title' => 'Latest Aston Villa news',
                'alt' => 'Latest Aston Villa news',
            ];
        }

        $this->render('newsHub', ['heroItems' => $heroItems]);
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