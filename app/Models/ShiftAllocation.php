<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShiftAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
    'employee_id',
    'shift_id', 
    'company_id', 
    'department_id', 
    'date'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relationships

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function company()
    {
        return $this->belongsTo(MCompany::class, 'company_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
