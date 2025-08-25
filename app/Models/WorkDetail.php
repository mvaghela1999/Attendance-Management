<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkDetail extends Model
{
    //
      protected $table = 'work_details';
     protected $guarded = ['id'];
    protected $fillable = [
        'employee_id',
        'total_call',
        'total_msg',
        'new_customer',
        'today_business',
    ];
   
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
