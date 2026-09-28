<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollPeriodModel extends Model
{
    use HasFactory;

    protected $table = 'payroll_periods';
    protected $primaryKey = 'id';

    protected $fillable = ['client_id', 'bulan', 'tahun', 'status_cutoff', 'pay_date'];
}

