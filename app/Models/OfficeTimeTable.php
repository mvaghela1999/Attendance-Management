<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OfficeTimeTable extends Model
{
    //
     protected $guarded = ['id'];

      use HasFactory;

    protected $fillable = [
        'start_time',
        'close_time',
        'working_hours',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'close_time' => 'datetime',
    ];
}
