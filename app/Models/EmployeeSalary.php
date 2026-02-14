<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSalary extends Model
{
    protected $fillable = [
        'employee_id', 'basic_salary_month', 'basic_salary_day', 'ot_1_70',
        'ot_71_80', 'ot_81_up', 'sunday_hour', 'sunday_allowance',
        'transport_allowance', 'food_allowance', 'punctual_allowance',
        'accommodation_allowance', 'accommodation_start', 'accommodation_end',
        'other_allowance', 'deduction',
    ];
}
