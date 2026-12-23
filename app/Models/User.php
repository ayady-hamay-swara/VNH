<?php

namespace App\Models;

use App\Model;
use App\QueryBuilder;

class User extends Model
{
    protected string $table = 'users';

    protected array $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'avatar',
        'is_active',
        'email_verified_at',
    ];

    protected array $hidden = [
        'remember_token',
    ];

    protected array $casts = [
        'is_active' => 'boolean',
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    public function setPassword(string $password): self
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        return $this;
    }

    public function checkPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    public function isAdmin(): bool
    {
        return (bool) ($this->is_admin ?? ($this->role === 'admin'));
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public static function findByEmail(string $email): ?static
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $statement = static::getConnection()->prepare($sql);
        $statement->execute(['email' => $email]);
        $row = $statement->fetch();
        return $row ? new static($row) : null;
    }

    public static function news(int $userId): QueryBuilder
    {
        return News::query()->where('user_id', $userId);
    }
}