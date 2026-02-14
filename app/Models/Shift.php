<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'shift_name',
        'shift_type',
        'in_time',
        'out_time',

        // ✅ calculated values
        'normal_hours',
        'ot_hours',

        // optional / config
        'break_hours',
        'half_day_cutoff_time',
        'is_night_shift',
        'status',
    ];

    protected $casts = [
        'normal_hours' => 'float',
        'ot_hours'     => 'float',
        'break_hours'  => 'float',
        'is_night_shift' => 'boolean',
    ];
}
