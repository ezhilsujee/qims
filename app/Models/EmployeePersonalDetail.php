<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePersonalDetail extends Model
{
    use HasFactory;

    // Table name (if it's not the plural form of the model name)
    protected $table = 'employee_personal_details';

    // The attributes that are mass assignable
    protected $fillable = [
        'employee_id',
        'passport_no',
        'passport_issue_date',
        'passport_expiry_date',
        'hand_phone',
        'permit_type',
        'nric_no',
        'wp_no',
        'fin_no',
        'application_date',
        'permit_start_date',
        'permit_end_date',
        'permit_renewal_date',
    ];

    // The attributes that should be cast to a native type
    protected $casts = [
        'passport_issue_date' => 'date',
        'passport_expiry_date' => 'date',
        'application_date' => 'date',
        'permit_start_date' => 'date',
        'permit_end_date' => 'date',
        'permit_renewal_date' => 'date',
    ];

    // Define the relationship with Employee (if there is one)
    public function employee()
    {
        return $this->belongsTo(Employee::class); // Assuming an Employee model exists
    }
}
