<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'company_id',
        'department_id',
        'shift_id',
        'shift_allocation_id',
        'attendance_date',
        'status',
        'check_in',
        'check_out',
        'late_minutes',
        'early_out_minutes',
        'overtime_minutes',
        'break_minutes',
        'is_manual',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'attendance_date'    => 'date',
        'check_in'           => 'datetime:H:i',
        'check_out'          => 'datetime:H:i',
        'late_minutes'       => 'integer',
        'early_out_minutes'  => 'integer',
        'overtime_minutes'   => 'integer',
        'break_minutes'      => 'integer',
        'is_manual'          => 'boolean',
    ];

    // Status constants
    public const STATUS_PRESENT = 'present';
    public const STATUS_ABSENT  = 'absent';
    public const STATUS_LEAVE   = 'leave';
    public const STATUS_HOLIDAY = 'holiday';

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function shiftAllocation()
    {
        return $this->belongsTo(ShiftAllocation::class);
    }

    public function company()
    {
        return $this->belongsTo(MCompany::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
