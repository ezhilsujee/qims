<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Yard extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'yard_name',
        'address',
    ];

    // Relationship to client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
