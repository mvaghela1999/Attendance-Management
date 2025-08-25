<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    //
    protected $guarded = ['id'];

    protected $fillable = [
        'employee_id',
        'leave_type',
        'leave_type_id',
        'reason',
        'request_date',
        'leave_approved_by',
        'status',
        'is_read'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function approver()
    {
        return $this->belongsTo(User::class, 'leave_approved_by');
    }

}
