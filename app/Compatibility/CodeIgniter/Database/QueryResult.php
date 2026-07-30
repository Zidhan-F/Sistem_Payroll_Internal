<?php

namespace CodeIgniter\Database;

class QueryResult {
    protected $results;
    protected $success;

    public function __construct($results = [], $success = true) {
        $this->results = $results;
        $this->success = $success;
    }

    public function getRow() {
        return !empty($this->results) ? (object)$this->results[0] : null;
    }

    public function getRowArray() {
        return !empty($this->results) ? $this->results[0] : null;
    }

    public function getResultArray() {
        return $this->results;
    }

    public function getResult() {
        return array_map(function($row) {
            return (object)$row;
        }, $this->results);
    }
}
