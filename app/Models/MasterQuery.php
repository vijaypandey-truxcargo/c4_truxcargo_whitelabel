<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\BaseBuilder;

/** Builds CI4 queries when existing master logic selects the table after its conditions. */
final class MasterQuery
{
    private ?string $table = null;
    private array $operations = [];

    public function __construct(private BaseConnection $connection)
    {
    }

    public function from(string $table): self
    {
        $this->table = $table;
        return $this;
    }

    public function __call(string $method, array $arguments)
    {
        $builderMethods = [
            'select' => 'select', 'select_max' => 'selectMax', 'where' => 'where', 'where_in' => 'whereIn',
            'or_where' => 'orWhere', 'like' => 'like', 'or_like' => 'orLike',
            'join' => 'join', 'group_start' => 'groupStart', 'group_end' => 'groupEnd',
            'order_by' => 'orderBy', 'limit' => 'limit',
        ];
        if (isset($builderMethods[$method])) {
            $this->operations[] = [$builderMethods[$method], $arguments];
            return $this;
        }
        $connectionMethods = [
            'escape' => 'escape', 'escape_like_str' => 'escapeLikeString',
            'query' => 'query', 'insert_id' => 'insertID', 'affected_rows' => 'affectedRows', 'trans_start' => 'transStart',
            'trans_complete' => 'transComplete', 'trans_begin' => 'transBegin',
            'trans_rollback' => 'transRollback',
        ];
        if (isset($connectionMethods[$method])) {
            return $this->connection->{$connectionMethods[$method]}(...$arguments);
        }
        throw new \BadMethodCallException('Unsupported master query operation: ' . $method);
    }

    private function builder(?string $table = null): BaseBuilder
    {
        $table ??= $this->table;
        $operations = $this->operations;
        $this->operations = [];
        $this->table = null;
        if ($table === null || $table === '') {
            throw new \LogicException('A table is required for the master query.');
        }

        $builder = $this->connection->table($table);
        foreach ($operations as [$method, $arguments]) {
            if (($method === 'where' || $method === 'orWhere') && count($arguments) === 1 && is_string($arguments[0])) {
                $builder->$method($arguments[0], null, false);
            } else {
                $builder->$method(...$arguments);
            }
        }
        return $builder;
    }

    public function get(?string $table = null, ?int $limit = null, int $offset = 0)
    {
        return $this->builder($table)->get($limit, $offset);
    }

    public function get_where(string $table, array $where)
    {
        return $this->where($where)->get($table);
    }

    public function count_all_results(?string $table = null): int
    {
        return $this->builder($table)->countAllResults();
    }

    public function insert(string $table, array $data): bool
    {
        return $this->builder($table)->insert($data);
    }

    public function update(string $table, array $data): bool
    {
        return $this->builder($table)->update($data);
    }

    public function delete(string $table, array $where = []): bool
    {
        return $this->builder($table)->where($where)->delete();
    }
}
