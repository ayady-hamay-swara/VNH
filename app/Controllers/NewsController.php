<?php

namespace App\Controllers;

use App\Controller;
use App\Models\News;
use App\Models\User;
use Throwable;

class NewsController extends Controller
{
    public function index(): void
    {
        $articles = News::latest(30);
        $this->render('news/index', ['articles' => $articles]);
    }

    public function show(string $slug): void
    {
        $article = News::where('slug', $slug)
            ->where('status', 'published')
            ->where('published_at', '<=', date('Y-m-d H:i:s'))
            ->first();

        if ($article === null) {
            http_response_code(404);
            $this->render('news/not-found');
            return;
        }

        $this->render('news/show', ['article' => $article]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->renderCreateForm();
    }

    public function store(): void
    {
        $admin = $this->requireAdmin();
        $postedToken = (string) ($_POST['csrf_token'] ?? '');
        $sessionToken = (string) ($_SESSION['csrf_token'] ?? '');

        if ($sessionToken === '' || !hash_equals($sessionToken, $postedToken)) {
            http_response_code(419);
            $_SESSION['flash_error'] = 'Your form expired. Please try again.';
            header('Location: /VNH/admin/news/create');
            exit;
        }

        $title = trim((string) ($_POST['title'] ?? ''));
        $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
        $body = trim((string) ($_POST['article'] ?? ''));
        $image = trim((string) ($_POST['featured_image'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'draft');

        if ($title === '' || \strlen($title) > 255 || $body === '') {
            $_SESSION['flash_error'] = 'Enter a title (up to 255 characters) and the full article text.';
            header('Location: /VNH/admin/news/create');
            exit;
        }

        if (!\in_array($status, ['draft', 'published'], true)) {
            $status = 'draft';
        }

        if ($image !== '' && !$this->isAllowedImageUrl($image)) {
            $_SESSION['flash_error'] = 'Use an HTTPS image URL or a path under /VNH/public/uploads/.';
            header('Location: /VNH/admin/news/create');
            exit;
        }

        try {
            $adminAttributes = $admin->toArray();
            $adminId = (int) ($adminAttributes['id'] ?? 0);
            $article = News::create([
                'title' => $title,
                'excerpt' => $excerpt !== '' ? $excerpt : null,
                'article' => $body,
                'author' => (string) (($adminAttributes['name'] ?? '') ?: 'Aston Villa News'),
                'author_id' => $adminId,
                'user_id' => $adminId,
                'featured_image' => $image !== '' ? $image : null,
                'status' => $status,
            ]);
        } catch (Throwable $exception) {
            error_log('News article save failed: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'The article could not be saved. Please try again.';
            header('Location: /VNH/admin/news/create');
            exit;
        }

        unset($_SESSION['csrf_token']);
        $_SESSION['flash_success'] = $status === 'published'
            ? 'Article published successfully.'
            : 'Draft saved successfully.';

        if ($status === 'published') {
            $articleSlug = (string) ($article->toArray()['slug'] ?? '');
            header('Location: /VNH/news/' . rawurlencode($articleSlug));
        } else {
            header('Location: /VNH/admin/news/create');
        }
        exit;
    }

    private function renderCreateForm(): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->render('admin/news-create', [
            'csrfToken' => $_SESSION['csrf_token'],
        ]);
    }

    private function requireAdmin(): User
    {
        if (empty($_SESSION['user_id'])) {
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

        return $user;
    }

    private function isAllowedImageUrl(string $image): bool
    {
        if (filter_var($image, FILTER_VALIDATE_URL)) {
            return parse_url($image, PHP_URL_SCHEME) === 'https';
        }

        return preg_match('#^/VNH/public/uploads/[A-Za-z0-9_./-]+$#', $image) === 1
            && !str_contains($image, '..');
    }
}
