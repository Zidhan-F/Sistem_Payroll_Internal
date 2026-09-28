<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollDetailModel extends Model
{
    use HasFactory;

    protected $table = 'payroll_details';
    protected $primaryKey = 'id';

    protected $fillable = ['payroll_id', 'nama_komponen', 'tipe', 'jumlah'];
}

