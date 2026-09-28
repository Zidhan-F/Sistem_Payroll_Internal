<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollComponentModel extends Model
{
    use HasFactory;

    protected $table = 'payroll_components';
    protected $primaryKey = 'id';

    protected $fillable = [
        'client_id', 'nama_komponen', 'tipe', 'jenis_nilai', 'nilai', 'is_active'
    ];

    public function getByClient($clientId)
    {
        return static::where('client_id', $clientId)
            ->where('is_active', 1)
            ->orderBy('tipe', 'ASC')
            ->get();
    }
}

