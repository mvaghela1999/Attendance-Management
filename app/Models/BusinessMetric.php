<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessMetric extends Model
{
    //
     protected $guarded = ['id'];

     public function employee() {
        return $this->BelongsTo(Employee::class);
     }
}
