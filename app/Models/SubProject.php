<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubProject extends Model
{
    use HasFactory;

    protected $table = 'sub_projects';

    protected $fillable = [
            'project_id',
            'sub_project_code',
            'name',
            'description',
            'line_no',
            'qty',
            'uom',
            'unit_price',
            'amount',
            'start_date',
            'end_date',
    ];

    /**
     * A sub-project belongs to one project
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
