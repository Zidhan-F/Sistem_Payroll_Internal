<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FpkAssignmentModel extends Model
{
    use HasFactory;

    protected $table = 'fpk_assignments';
    protected $primaryKey = 'id';

    protected $fillable = [
        'fpk_id', 'employee_id', 'nik', 'nama_karyawan',
        'nomor_fpk', 'nama_fpk', 'provinsi', 'city',
        'tanggal_penempatan', 'user_submit', 'status'
    ];
}

