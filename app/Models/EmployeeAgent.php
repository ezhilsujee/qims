<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class EmployeeAgent extends Model
{
     
    use HasFactory;

    // Table name (if it's not the plural form of the model name)
    protected $table = 'employee_agents';
    protected $fillable = [
        'employee_id',
        'agent_name',
        'agent_phone',
    ];
}
