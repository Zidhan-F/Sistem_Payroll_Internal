<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalDepartmentModel extends Model
{
    use HasFactory;

    protected $table = 'global_departments';
    protected $primaryKey = 'id';

    protected $fillable = ['nama', 'kode', 'global_division_id'];
}
