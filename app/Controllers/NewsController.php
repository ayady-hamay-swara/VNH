<?php

namespace App\Controllers;

use App\Controller;
use App\Models\News;
use App\Models\User;
use Throwable;

class NewsController extends Controller
{
    private const IMAGE_DIR = BASE_PATH . '/public/uploads/pictures';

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

        // PHP empties $_POST when the request is bigger than post_max_size
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $this->fail('The image is too large. The limit is 2 MB.');
        }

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
        $status = (string) ($_POST['status'] ?? 'draft');

        if ($title === '' || \strlen($title) > 255 || $body === '') {
            $_SESSION['flash_error'] = 'Enter a title (up to 255 characters) and the full article text.';
            header('Location: /VNH/admin/news/create');
            exit;
        }

        if (!\in_array($status, ['draft', 'published'], true)) {
            $status = 'draft';
        }

        $image = $this->storeImage($_FILES['featured_image'] ?? null);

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
                'featured_image' => $image,
                'status' => $status,
            ]);
        } catch (Throwable $exception) {
            if ($image !== null) {
                unlink(self::IMAGE_DIR . '/' . $image);
            }
            error_log('News article save failed: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'The article could not be saved. Please try again.';
            header('Location: /VNH/admin/news/create');
            exit;
        }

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

    /**
     * Saves the upload under a generated name and returns that name (null if no file was chosen).
     */
    private function storeImage(?array $file): ?string
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
            $this->fail('The image could not be uploaded. The limit is 2 MB.');
        }

        // Check the real content, never the name or type sent by the browser
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if (!isset($types[$mime]) || getimagesize($file['tmp_name']) === false) {
            $this->fail('Choose a JPG, PNG, WebP or GIF image.');
        }

        $name = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $types[$mime];

        if (!is_dir(self::IMAGE_DIR) && !mkdir(self::IMAGE_DIR, 0755, true)) {
            $this->fail('The upload folder could not be created.');
        }

        if (!move_uploaded_file($file['tmp_name'], self::IMAGE_DIR . '/' . $name)) {
            $this->fail('The image could not be saved.');
        }

        return $name;
    }

    private function fail(string $message): never
    {
        $_SESSION['flash_error'] = $message;
        $this->redirect('/VNH/admin/news/create');
    }
}
