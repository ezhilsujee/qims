<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationDetail extends Model
{

    protected $fillable = [
        'employee_id', 
        'institution_name', 
        'course', 
        'start_date', 
        'end_date'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
