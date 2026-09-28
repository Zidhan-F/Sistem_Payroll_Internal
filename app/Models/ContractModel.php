<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractModel extends Model
{
    use HasFactory;

    protected $table = 'contracts';
    protected $primaryKey = 'id';

    protected $fillable = [
        'employee_id', 'client_id', 'no_kontrak', 
        'tgl_mulai', 'tgl_berakhir', 'gaji_pokok', 'status_pkwt'
    ];
}

