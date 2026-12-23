<?php

namespace App;

use PDO;

class QueryBuilder
{
    protected PDO $pdo;
    protected string $table;
    protected array $wheres = [];
    protected array $bindings = [];
    protected ?string $orderBy = null;
    protected ?int $limit = null;
    protected ?int $offset = null;
    protected array $selects = ['*'];

    public function __construct(PDO $pdo, string $table)
    {
        $this->pdo = $pdo;
        $this->table = $table;
    }

    public function select(array|string $columns = ['*']): self
    {
        $this->selects = is_array($columns) ? $columns : func_get_args();
        return $this;
    }

    public function where(string $column, $operator, $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        $this->wheres[] = compact('column', 'operator', 'value');
        return $this;
    }

    public function whereIn(string $column, array $values): self
    {
        $placeholders = implode(', ', array_fill(0, count($values), '?'));
        $this->wheres[] = [
            'column' => $column,
            'operator' => "IN ($placeholders)",
            'value' => $values,
        ];
        return $this;
    }

    public function orderBy(string $column, string $direction = 'asc'): self
    {
        $this->orderBy = "$column $direction";
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }

    public function get(): array
    {
        $sql = $this->toSql();
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->getBindings());
        return $stmt->fetchAll();
    }

    public function first(): ?array
    {
        $this->limit(1);
        $results = $this->get();
        return $results[0] ?? null;
    }

    public function count(): int
    {
        $originalSelects = $this->selects;
        $this->selects = ['COUNT(*) as count'];
        $result = $this->first();
        $this->selects = $originalSelects;
        return (int) ($result['count'] ?? 0);
    }

    public function exists(): bool
    {
        return $this->count() > 0;
    }

    public function insert(array $data): bool
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function insertGetId(array $data): int|false
    {
        if ($this->insert($data)) {
            return (int) $this->pdo->lastInsertId();
        }
        return false;
    }

    public function update(array $data): int
    {
        $set = implode(', ', array_map(fn($col) => "$col = :$col", array_keys($data)));

        $sql = "UPDATE {$this->table} SET $set";
        $sql .= $this->buildWheres();

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_merge($data, $this->getBindings()));
        return $stmt->rowCount();
    }

    public function delete(): int
    {
        $sql = "DELETE FROM {$this->table}";
        $sql .= $this->buildWheres();

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->getBindings());
        return $stmt->rowCount();
    }

    protected function toSql(): string
    {
        $selects = implode(', ', $this->selects);
        $sql = "SELECT $selects FROM {$this->table}";
        $sql .= $this->buildWheres();

        if ($this->orderBy) {
            $sql .= " ORDER BY {$this->orderBy}";
        }

        if ($this->limit) {
            $sql .= " LIMIT {$this->limit}";
        }

        if ($this->offset) {
            $sql .= " OFFSET {$this->offset}";
        }

        return $sql;
    }

    protected function buildWheres(): string
    {
        if (empty($this->wheres)) {
            return '';
        }

        $clauses = [];
        foreach ($this->wheres as $where) {
            if (is_array($where['value'])) {
                $clauses[] = "{$where['column']} {$where['operator']}";
            } else {
                $clauses[] = "{$where['column']} {$where['operator']} ?";
            }
        }

        return ' WHERE ' . implode(' AND ', $clauses);
    }

    protected function getBindings(): array
    {
        $bindings = [];
        foreach ($this->wheres as $where) {
            if (is_array($where['value'])) {
                $bindings = array_merge($bindings, $where['value']);
            } else {
                $bindings[] = $where['value'];
            }
        }
        return $bindings;
    }
}