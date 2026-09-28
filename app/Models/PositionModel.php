<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PositionModel extends Model
{
    use HasFactory;

    protected $table = 'positions';
    protected $primaryKey = 'id';

    protected $fillable = ['nama', 'level', 'employee_name', 'email', 'phone', 'department_id', 'hari_kerja'];
}

