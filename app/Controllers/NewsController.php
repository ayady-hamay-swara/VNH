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
        $slug = rawurldecode($slug);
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

        if ($title === '' || $this->textLength($title) > 255 || $body === '') {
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

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $article = $this->findAdminArticle($id);
        $this->renderAdminForm($article->toArray());
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        $back = '/VNH/admin/news/edit/' . rawurlencode($id);
        $this->verifyCsrf($back);
        $article = $this->findAdminArticle($id);

        $title = trim((string) ($_POST['title'] ?? ''));
        $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
        $body = trim((string) ($_POST['article'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'draft');

        if ($title === '' || $this->textLength($title) > 255 || $body === '') {
            $_SESSION['flash_error'] = 'Enter a title (up to 255 characters) and the full article text.';
            $this->redirect($back);
        }

        if (!in_array($status, ['draft', 'published', 'archived'], true)) {
            $status = 'draft';
        }

        $oldStatus = (string) $article->status;
        $oldImage = (string) ($article->featured_image ?? '');
        $newImage = $this->storeImage($_FILES['featured_image'] ?? null, $back);

        $article->title = $title;
        $article->excerpt = $excerpt !== '' ? $excerpt : null;
        $article->article = $body;
        $article->status = $status;
        if ($newImage !== null) {
            $article->featured_image = $newImage;
        }
        if ($status !== 'published') {
            $article->published_at = null;
        } elseif ($oldStatus !== 'published' || empty($article->published_at)) {
            $article->published_at = date('Y-m-d H:i:s');
        }
        if (empty($article->slug)) {
            $article->slug = $article->generateSlug();
        }

        try {
            if (!$article->save()) {
                throw new \RuntimeException('Could not update news article.');
            }
        } catch (Throwable $exception) {
            if ($newImage !== null && is_file(self::IMAGE_DIR . '/' . $newImage)) {
                unlink(self::IMAGE_DIR . '/' . $newImage);
            }
            error_log('News article update failed: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'The article could not be updated. Please try again.';
            $this->redirect($back);
        }

        if ($newImage !== null && $oldImage !== '' && $oldImage !== $newImage) {
            $this->deleteUnusedLocalImage($oldImage, (int) $article->id);
        }

        $_SESSION['flash_success'] = 'Article updated successfully.';
        $this->redirect('/VNH/admin/dashboard');
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf('/VNH/admin/dashboard');
        $article = $this->findAdminArticle($id);
        $image = (string) ($article->featured_image ?? '');

        try {
            if (!$article->delete()) {
                throw new \RuntimeException('Could not delete news article.');
            }
        } catch (Throwable $exception) {
            error_log('News article delete failed: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'The article could not be deleted. Please try again.';
            $this->redirect('/VNH/admin/dashboard');
        }

        if ($image !== '') {
            $this->deleteUnusedLocalImage($image, null);
        }

        $_SESSION['flash_success'] = 'Article deleted successfully.';
        $this->redirect('/VNH/admin/dashboard');
    }

    private function renderCreateForm(): void
    {
        $this->renderAdminForm(null);
    }

    private function renderAdminForm(?array $article): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->render('admin/news-create', [
            'csrfToken' => $_SESSION['csrf_token'],
            'article' => $article,
        ]);
    }

    private function findAdminArticle(string $id): News
    {
        if (!ctype_digit($id) || (int) $id < 1) {
            $_SESSION['flash_error'] = 'The requested article was not found.';
            $this->redirect('/VNH/admin/dashboard');
        }

        $article = News::find((int) $id);
        if ($article === null) {
            $_SESSION['flash_error'] = 'The requested article was not found.';
            $this->redirect('/VNH/admin/dashboard');
        }

        return $article;
    }

    private function textLength(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }

        $count = preg_match_all('/./us', $value, $characters);
        return $count === false ? strlen($value) : $count;
    }

    private function deleteUnusedLocalImage(string $image, ?int $exceptArticleId): void
    {
        if ($image === '' || basename($image) !== $image) {
            return;
        }

        $references = News::where('featured_image', $image);
        if ($exceptArticleId !== null) {
            $references->where('id', '!=', $exceptArticleId);
        }

        if (!$references->exists()) {
            $path = self::IMAGE_DIR . '/' . $image;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    /**
     * Saves the upload under a generated name and returns that name (null if no file was chosen).
     */
    private function storeImage(?array $file, string $back = '/VNH/admin/news/create'): ?string
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
            $this->fail('The image could not be uploaded. The limit is 2 MB.', $back);
        }

        // Check the real content, never the name or type sent by the browser
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if (!isset($types[$mime]) || getimagesize($file['tmp_name']) === false) {
            $this->fail('Choose a JPG, PNG, WebP or GIF image.', $back);
        }

        $name = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $types[$mime];

        if (!is_dir(self::IMAGE_DIR) && !mkdir(self::IMAGE_DIR, 0755, true)) {
            $this->fail('The upload folder could not be created.', $back);
        }

        if (!move_uploaded_file($file['tmp_name'], self::IMAGE_DIR . '/' . $name)) {
            $this->fail('The image could not be saved.', $back);
        }

        return $name;
    }

    private function fail(string $message, string $back = '/VNH/admin/news/create'): never
    {
        $_SESSION['flash_error'] = $message;
        $this->redirect($back);
    }
}
