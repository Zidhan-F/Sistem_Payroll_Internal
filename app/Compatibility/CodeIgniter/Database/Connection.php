<?php

namespace CodeIgniter\Database;

use Illuminate\Support\Facades\DB;

class Connection {
    protected $inTransaction = false;

    public function table($name) {
        return new QueryBuilder(DB::table($name));
    }

    public function query($sql, $binds = []) {
        $sqlTrimmed = ltrim(strtolower($sql));
        if (str_starts_with($sqlTrimmed, 'select') || 
            str_starts_with($sqlTrimmed, 'with')) {
            
            $results = DB::select($sql, $binds);
            $arrayResults = array_map(function($item) {
                return (array)$item;
            }, $results);
            return new QueryResult($arrayResults, true);
        } else {
            $success = DB::statement($sql, $binds);
            return new QueryResult([], $success);
        }
    }

    public function insertID() {
        return DB::getPdo()->lastInsertId();
    }

    public function transStart() {
        DB::beginTransaction();
        $this->inTransaction = true;
    }

    public function transComplete() {
        if ($this->inTransaction) {
            DB::commit();
            $this->inTransaction = false;
        }
    }

    public function transStatus() {
        return true;
    }

    public function transRollback() {
        DB::rollBack();
        $this->inTransaction = false;
    }

    public function transCommit() {
        DB::commit();
        $this->inTransaction = false;
    }
}
