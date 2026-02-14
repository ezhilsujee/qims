<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';

    protected $fillable = [
        'project_code',
        'name',
        'description',
        'start_date',
        'end_date',
        'client_id',
        'yard_id',
        'work_order_no',
        'work_order_date',
        'representative_id',
        'status',
    ];

    protected $casts = [
        'start_date'      => 'date',
        'end_date'        => 'date',
        'work_order_date' => 'date',
    ];

    /* =========================
     * Relationships
     * ========================= */

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function representative()
    {
        return $this->belongsTo(Employee::class, 'representative_id');
    }

    public function yard()
    {
        return $this->belongsTo(Yard::class, 'yard_id');
    }

    public function subProjects()
    {
        return $this->hasMany(SubProject::class, 'project_id');
    }

    /* =========================
     * Members (one pivot table: project_members)
     * ========================= */

    // All members (any role)
    public function members()
    {
        return $this->belongsToMany(Employee::class, 'project_members', 'project_id', 'user_id')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    // Employees only
    public function employees()
    {
        return $this->members()->wherePivot('role', 'Employee');
    }

    // Supervisors / Leaders only
    public function leaders()
    {
        return $this->members()->wherePivot('role', 'Supervisor');
    }

    // Project Managers only
    public function managers()
    {
        return $this->members()->wherePivot('role', 'SManager');
    }
}
