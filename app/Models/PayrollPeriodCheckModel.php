<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollPeriodCheckModel extends Model
{
    use HasFactory;

    protected $table = 'payroll_period_checks';
    protected $primaryKey = 'id';

    protected $fillable = [
        'period_id', 'employee_id', 'issue_type', 'issue_detail', 'is_resolved'
    ];

    public function getByPeriod($periodId)
    {
        return static::where('period_id', $periodId)->get();
    }

    public function hasUnresolved($periodId)
    {
        return static::where('period_id', $periodId)
            ->where('is_resolved', 0)
            ->count() > 0;
    }
}

