<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemLogModel extends Model
{
    use HasFactory;

    protected $table = 'system_logs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'description', 'client_id', 'action', 'created_by', 'user_name', 'created_at'
    ];

    public $timestamps = false;

    public function logAction($action, $description, $clientId = null, $createdBy = null)
    {
        $createdBy = $createdBy ?? session()->get('user_id') ?? 1;
        $userName = session()->get('username') ?? 'Sistem/Unknown';

        return static::create([
            'action'      => $action,
            'status_log'  => $description,
            'client_id'   => $clientId,
            'created_by'  => $createdBy,
            'user_name'   => $userName,
            'created_at'  => date('Y-m-d H:i:s')
        ]);
    }
}

