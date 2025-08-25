<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    //
    protected $guarded = ['id'];

   public function employee()
{
    return $this->belongsTo(Employee::class, 'employee_id');
}
public function logs()
{
    return $this->hasMany(AttendanceLog::class, 'attendance_id');
}



}
