<?php

namespace App\Models;

use App\Model;

class Fan extends Model
{
    protected string $table = 'fans';

    protected array $fillable = [
        'user_id',
        'display_name',
        'favorite_player',
        'bio',
    ];

    protected array $casts = [
        'user_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function findByUserId(int $userId): ?static
    {
        $statement = static::getConnection()->prepare(
            'SELECT * FROM fans WHERE user_id = :user_id LIMIT 1'
        );
        $statement->execute(['user_id' => $userId]);
        $row = $statement->fetch();

        return $row ? new static($row) : null;
    }

    public function user(): ?User
    {
        return User::find($this->user_id);
    }
}
