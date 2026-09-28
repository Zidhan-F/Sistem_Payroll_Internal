<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FpkMasterModel extends Model
{
    use HasFactory;

    protected $table = 'fpk_master';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nomor_fpk', 'nama_fpk', 'provinsi', 'city', 'status'
    ];
}

