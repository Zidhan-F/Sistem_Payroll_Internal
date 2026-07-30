<?php

namespace CodeIgniter\Database;

use Illuminate\Support\Facades\DB;

class QueryBuilder {
    protected $builder;

    public function __construct($builder) {
        $this->builder = $builder;
    }

    public function select($select) {
        $this->builder->select($select);
        return $this;
    }

    public function selectMax($field, $alias = '') {
        $this->builder->selectRaw("MAX($field)" . ($alias ? " as $alias" : ""));
        return $this;
    }

    public function where($key, $value = null) {
        if (is_array($key)) {
            $this->builder->where($key);
        } elseif (is_string($key) && $value === null) {
            if (str_contains($key, '=') || str_contains($key, '<') || str_contains($key, '>') || str_contains($key, ' ') || str_contains($key, '(')) {
                $this->builder->whereRaw($key);
            } else {
                $this->builder->where($key, $value);
            }
        } else {
            $this->builder->where($key, $value);
        }
        return $this;
    }

    public function whereIn($key, $values) {
        if (empty($values)) {
            $this->builder->whereRaw('1 = 0');
        } else {
            $this->builder->whereIn($key, $values);
        }
        return $this;
    }

    public function whereNotIn($key, $values) {
        if (empty($values)) {
            // Do nothing
        } else {
            $this->builder->whereNotIn($key, $values);
        }
        return $this;
    }

    public function orWhere($key, $value = null) {
        $this->builder->orWhere($key, $value);
        return $this;
    }

    public function like($key, $value) {
        $this->builder->where($key, 'like', "%$value%");
        return $this;
    }

    public function orLike($key, $value) {
        $this->builder->orWhere($key, 'like', "%$value%");
        return $this;
    }

    public function join($table, $cond, $type = 'inner') {
        $condParts = explode('=', $cond);
        if (count($condParts) === 2) {
            $first = trim($condParts[0]);
            $second = trim($condParts[1]);
            $this->builder->join($table, $first, '=', $second, $type);
        } else {
            $this->builder->join($table, DB::raw($cond), null, null, $type);
        }
        return $this;
    }

    public function orderBy($col, $dir = 'ASC') {
        $this->builder->orderBy($col, $dir);
        return $this;
    }

    public function groupBy($fields) {
        $this->builder->groupBy($fields);
        return $this;
    }

    public function limit($limit, $offset = 0) {
        $this->builder->limit($limit)->offset($offset);
        return $this;
    }

    public function get() {
        $results = $this->builder->get();
        $arrayResults = $results->map(function($item) {
            return (array)$item;
        })->toArray();
        return new QueryResult($arrayResults, true);
    }

    public function insert($data) {
        return $this->builder->insert($data);
    }

    public function insertBatch($data) {
        return $this->builder->insert($data);
    }

    public function update($data, $where = null) {
        if ($where) {
            $this->where($where);
        }
        return $this->builder->update($data);
    }

    public function delete($where = null) {
        if ($where) {
            $this->where($where);
        }
        return $this->builder->delete();
    }

    public function countAllResults() {
        return $this->builder->count();
    }
}
