<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExperienceDetail extends Model
{
   protected $fillable = [
        'employee_id',

        'previous_company_name',
        'designation',
        'start_date',
        'end_date',
        'job_position',
        'salary',
        'reason_for_leaving',
        'present_working',

        'construction_company_name',
        'construction_years',
        'construction_months',

        'marine_company_name',
        'marine_years',
        'marine_months',

        'other_company_name',
        'other_years',
        'other_months',
    ];
}
