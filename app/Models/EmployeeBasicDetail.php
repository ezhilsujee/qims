<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeBasicDetail extends Model
{
    protected $fillable = [
        'employee_id',
        'phone',
        'gender',
        'dob',
        'blood_group',
        'nationality',
        'other_nationality',
        'religion',
        'marital_status',
        'address'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
