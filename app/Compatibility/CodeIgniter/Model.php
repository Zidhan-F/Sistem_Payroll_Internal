<?php

namespace CodeIgniter;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use CodeIgniter\Database\EloquentBuilder;

class Model extends EloquentModel {
    protected $guarded = [];
    public $timestamps = false;

    public function __construct(array $attributes = []) {
        parent::__construct($attributes);
        if (isset($this->table)) {
            $this->setTable($this->table);
        }
        if (isset($this->primaryKey)) {
            $this->setKeyName($this->primaryKey);
        }
        if (isset($this->useTimestamps) && $this->useTimestamps) {
            $this->timestamps = true;
        }
    }

    public function newEloquentBuilder($query) {
        return new EloquentBuilder($query);
    }

    public static function connect() {
        return \Config\Database::connect();
    }

    public function findAll() {
        return $this->newQuery()->findAll();
    }

    public function find($id = null, $columns = ['*']) {
        return $this->newQuery()->find($id);
    }

    public function first() {
        return $this->newQuery()->first();
    }

    public function insert($data, $returnID = true) {
        // Eloquent bulk vs single insert
        if (is_array($data) && count($data) > 0 && is_array(reset($data))) {
            return $this->insertBatch($data);
        }
        $model = $this->create($data);
        if ($returnID && $model) {
            return $model->getKey();
        }
        return (bool)$model;
    }

    public function insertBatch($data) {
        return $this->newQuery()->insert($data);
    }

    public function update($id = null, $data = null): bool {
        if ($id !== null && $data !== null) {
            return (bool)$this->newQuery()->where($this->getKeyName(), $id)->update($data);
        }
        if (is_array($id)) {
            return parent::update($id);
        }
        return parent::update($id ?: []);
    }

    public function delete($id = null, $purge = false) {
        if ($id !== null) {
            if (is_array($id)) {
                return $this->newQuery()->whereIn($this->getKeyName(), $id)->delete();
            }
            return $this->newQuery()->where($this->getKeyName(), $id)->delete();
        }
        return parent::delete();
    }

    public function countAllResults() {
        return $this->newQuery()->count();
    }
}
