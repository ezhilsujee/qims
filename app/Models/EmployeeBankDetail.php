<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeBankDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'bank_name',
        'bank_account',
        'ifsc_code',
        'levy_rate',
        'levy_start_date',
        'levy_end_date',
        'levy_revised_date',
        'branch_address',
    ];

    /**
     * Get the employee that owns the bank details.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
