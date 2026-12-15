<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apply extends Model
{
    use HasFactory;

    public $fillable = [
        'idjob',
        'iduser',
        'idcompany',
        'cv',
        'status',
        'created_at' => 'datetime:Y-m-d'
    ];
}
