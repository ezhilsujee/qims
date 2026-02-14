<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskHistory extends Model
{
    use HasFactory;

    protected $fillable = [
    'task_id',
    'action',
    'remark',
    'title',
    'employee_id',
    'category',
    'start_date',
    'due_date',
    'priority',
    'status',
    'description',
    'performed_by',
    'performed_by_id',];
    
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

      public function performedBy()
    {
        if ($this->performed_by === 'admin') {
            return $this->belongsTo(\App\Models\User::class, 'performed_by_id');
        } else {
            return $this->belongsTo(\App\Models\Employee::class, 'performed_by_id');
        }
    }
}
