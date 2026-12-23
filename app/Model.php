<?php

namespace App;

use PDO;
use PDOException;

abstract class Model
{
    protected static ?PDO $pdo = null;
    protected string $table;
    protected array $fillable = [];
    protected array $hidden = [];
    protected array $casts = [];
    protected array $attributes = [];

    public function __construct(array $attributes = [])
    {
        $this->fill($attributes);
    }

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $config = require BASE_PATH . '/config.php';
            $db = $config['database'];

            $dsn = "{$db['connection']}:host={$db['host']};port={$db['port']};dbname={$db['database']};charset={$db['charset']}";

            self::$pdo = new PDO($dsn, $db['username'], $db['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return self::$pdo;
    }

    public static function query(): QueryBuilder
    {
        return new QueryBuilder(static::getConnection(), static::getTable());
    }

    public static function getTable(): string
    {
        $instance = new static();
        return $instance->table;
    }

    public function fill(array $attributes): self
    {
        foreach ($attributes as $key => $value) {
            if ($key === 'id' || in_array($key, $this->fillable, true) || empty($this->fillable)) {
                $this->attributes[$key] = $value;
            }
        }
        return $this;
    }

    public function toArray(): array
    {
        $result = [];
        foreach ($this->attributes as $key => $value) {
            if (!in_array($key, $this->hidden, true)) {
                $result[$key] = $this->castAttribute($key, $value);
            }
        }
        return $result;
    }

    /**
     * Values ready for PDO: booleans become 1/0, because PDO sends false as ''.
     */
    protected function databaseAttributes(): array
    {
        return array_map(
            fn($value) => is_bool($value) ? (int) $value : $value,
            $this->attributes
        );
    }

    protected function castAttribute(string $key, $value)
    {
        if (!isset($this->casts[$key])) {
            return $value;
        }

        return match ($this->casts[$key]) {
            'int', 'integer' => (int) $value,
            'float', 'double' => (float) $value,
            'bool', 'boolean' => (bool) $value,
            'array', 'json' => json_decode($value, true),
            'datetime', 'date' => $value,
            default => $value,
        };
    }

    public function save(): bool
    {
        if (isset($this->id)) {
            return $this->update();
        }
        return $this->insert();
    }

    protected function insert(): bool
    {
        $attributes = $this->databaseAttributes();
        unset($attributes['id']);

        $columns = implode(', ', array_keys($attributes));
        $placeholders = ':' . implode(', :', array_keys($attributes));

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";

        $stmt = static::getConnection()->prepare($sql);
        $result = $stmt->execute($attributes);

        if ($result) {
            $this->id = static::getConnection()->lastInsertId();
        }

        return $result;
    }

    protected function update(): bool
    {
        $attributes = $this->databaseAttributes();
        $id = $attributes['id'];
        unset($attributes['id']);

        $set = implode(', ', array_map(fn($col) => "$col = :$col", array_keys($attributes)));

        $sql = "UPDATE {$this->table} SET $set WHERE id = :id";
        $attributes['id'] = $id;

        $stmt = static::getConnection()->prepare($sql);
        return $stmt->execute($attributes);
    }

    public function delete(): bool
    {
        if (!isset($this->id)) {
            return false;
        }

        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = static::getConnection()->prepare($sql);
        return $stmt->execute(['id' => $this->id]);
    }

    public static function find($id): ?static
    {
        $sql = "SELECT * FROM " . static::getTable() . " WHERE id = :id";
        $stmt = static::getConnection()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        return $data ? new static($data) : null;
    }

    public static function all(): array
    {
        $sql = "SELECT * FROM " . static::getTable();
        $stmt = static::getConnection()->query($sql);
        $results = $stmt->fetchAll();

        return array_map(fn($data) => new static($data), $results);
    }

    public static function where(string $column, $operator, $value = null): QueryBuilder
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        return static::query()->where($column, $operator, $value);
    }

    public static function create(array $attributes): static
    {
        $model = new static($attributes);
        $model->save();
        return $model;
    }

    public function __get(string $name)
    {
        return array_key_exists($name, $this->attributes) ? $this->attributes[$name] : null;
    }

    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }
}