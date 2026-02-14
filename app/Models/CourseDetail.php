<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseDetail extends Model
{
    protected $fillable = [
        'employee_id',

        'bcss_start',

        'csoc_start',
        'csoc_expiry',

        'coretrade_start',
        'coretrade_expiry',

        'wah_start',
        'wah_expiry',

        'scissor_start',
        'scissor_expiry',

        'rigger_start',
        'rigger_expiry',

        'other_course_name',
        'other_start',
        'other_expiry',
    ];
}
