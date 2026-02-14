<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'title',
        'category',
        'start_date',
        'due_date',
        'project',
        'employee_id',
        'priority',
        'status',
        'description',
        'attachment',
        'created_by',
        'created_by_id',
    ];

    public function creatorEmployee()
    {
    return $this->belongsTo(Employee::class, 'created_by_id');
    }
    
   public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function histories()
{
    return $this->hasMany(TaskHistory::class, 'task_id');
}
}