<?php

namespace CodeIgniter\Database;

use Illuminate\Database\Eloquent\Builder as BaseEloquentBuilder;

class EloquentBuilder extends BaseEloquentBuilder {
    public function findAll() {
        return $this->get()->toArray();
    }

    public function first($columns = ['*']) {
        $result = parent::first($columns);
        if ($result) {
            return $result->toArray();
        }
        return null;
    }

    public function find($id, $columns = ['*']) {
        $result = parent::find($id, $columns);
        if ($result) {
            return $result->toArray();
        }
        return null;
    }

    public function countAllResults() {
        return $this->count();
    }

    public function where($column, $operator = null, $value = null, $boolean = 'and') {
        if (is_array($column)) {
            return parent::where($column, $operator, $value, $boolean);
        } elseif (is_string($column) && $operator === null && $value === null) {
            if (str_contains($column, '=') || str_contains($column, '<') || str_contains($column, '>') || str_contains($column, ' ') || str_contains($column, '(')) {
                return $this->whereRaw($column);
            }
        }
        return parent::where($column, $operator, $value, $boolean);
    }

    public function join($table, $first, $operator = null, $type = 'inner', $where = false) {
        if ($operator === null || (is_string($operator) && str_contains($first, '='))) {
            $type = $operator ?: 'inner';
            $condParts = explode('=', $first);
            if (count($condParts) === 2) {
                $left = trim($condParts[0]);
                $right = trim($condParts[1]);
                return parent::join($table, $left, '=', $right, $type);
            }
        }
        return parent::join($table, $first, $operator, $type, $where);
    }
}
