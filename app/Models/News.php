<?php

namespace App\Models;

use App\Model;
use App\QueryBuilder;

class News extends Model
{
    protected string $table = 'news';

    protected array $fillable = [
        'title',
        'slug',
        'excerpt',
        'article',
        'author',
        'author_id',
        'tags',
        'featured_image',
        'user_id',
        'category_id',
        'status',
        'published_at',
        'views',
    ];

    protected array $hidden = [];

    protected array $casts = [
        'views' => 'integer',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'tags' => 'array',
    ];

    // Older rows hold a full path or URL, new uploads hold only the file name
    public static function imageUrl(string $image): string
    {
        return str_contains($image, '/') ? $image : '/VNH/public/uploads/pictures/' . $image;
    }

    public static function getStatuses(): array
    {
        return [
            'draft' => 'Draft',
            'published' => 'Published',
            'archived' => 'Archived',
        ];
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function getStatusLabel(): string
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }

    public function user(): ?User
    {
        return User::find($this->user_id);
    }

    public function category(): ?Category
    {
        return Category::find($this->category_id);
    }

    public static function published(): QueryBuilder
    {
        return static::query()
            ->where('status', 'published')
            ->where('published_at', '<=', date('Y-m-d H:i:s'))
            ->orderBy('published_at', 'desc');
    }

    public static function latest(int $limit = 10): array
    {
        return static::published()->limit($limit)->get();
    }

    public function incrementViews(): bool
    {
        $this->views++;
        return $this->save();
    }

    public function generateSlug(): string
    {
        $title = (string) ($this->title ?? '');
        $title = function_exists('mb_strtolower')
            ? mb_strtolower(trim($title), 'UTF-8')
            : strtolower(trim($title));
        $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $title);
        $slug = trim((string) $slug, '-');

        if ($slug === '') {
            $slug = 'news-' . bin2hex(random_bytes(6));
        }

        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function save(): bool
    {
        if (empty($this->slug)) {
            $this->slug = $this->generateSlug();
        }

        if (empty($this->published_at) && $this->status === 'published') {
            $this->published_at = date('Y-m-d H:i:s');
        }

        return parent::save();
    }
}