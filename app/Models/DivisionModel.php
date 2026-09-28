<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivisionModel extends Model
{
    use HasFactory;

    protected $table = 'divisions';
    protected $primaryKey = 'id';

    protected $fillable = ['nama', 'client_id'];
}

