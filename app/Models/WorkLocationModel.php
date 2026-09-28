<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLocationModel extends Model
{
    use HasFactory;

    protected $table = 'work_locations';
    protected $primaryKey = 'id';

    protected $fillable = [
        'client_id',
        'lokasi_kerja',
        'location_code', 
        'division_id',
        'department_id',
        'position_id', 
        'provinsi',
        'kota_kabupaten',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(ClientModel::class, 'client_id');
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(DivisionModel::class, 'division_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(DepartmentModel::class, 'department_id');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(PositionModel::class, 'position_id');
    }
}

