<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceModel extends Model
{
    use HasFactory;

    protected $table = 'attendances';
    protected $primaryKey = 'id';

    protected $fillable = ['employee_id', 'tanggal', 'status', 'jam_lembur'];
}

