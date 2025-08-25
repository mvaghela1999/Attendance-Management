<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    //
     protected $guarded = ['id'];
      protected $fillable = [
        'attendance_id',
        'type',
    ];
   public function logs()
{
    return $this->hasMany(AttendanceLog::class, 'attendance_id');
}

}
