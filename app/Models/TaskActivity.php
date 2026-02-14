<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskActivity extends Model
{
    protected $table = 'task_activities';

    protected $fillable = [
        'user_id',
        'related_to',
        'description',
        'input_field',
        'status', // ✅ MUST BE HERE
    ];

   
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'user_id', 'id');
    }

    public function managerActivities()
    {
        return $this->hasMany(ManagerActivity::class, 'task_id');
    }

    public function latestManagerActivity()
    {
        return $this->hasOne(ManagerActivity::class, 'task_id')
                    ->latest('date');
    }
    
}
