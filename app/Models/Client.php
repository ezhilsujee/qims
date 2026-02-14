<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        
        'client_id',
        'name',
        'company_name',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function yards()
    {
        return $this->hasMany(Yard::class);
    }

}