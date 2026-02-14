<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerActivity extends Model
{
    protected $table = 'manager_activities';

    protected $fillable = [
        'task_id',
        'user_id',
        'activity_date',
        'status',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function task()
    {
        return $this->belongsTo(TaskActivity::class, 'task_id');
    }
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function getDateAttribute($value) {
        return Carbon::parse($value)->format('Y-m-d'); // ensures exact match with $dates
    }

}
