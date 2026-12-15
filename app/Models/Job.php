<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;
    public $table = 'jobs';


    public $fillable = [
        'idcompany',
        'type',
        'job',
        'place',
        'desk',
        'req',
    ];
}
