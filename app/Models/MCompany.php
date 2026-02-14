<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MCompany extends Model
{
    use HasFactory;

    protected $table = 'mcompanies';  // 👈 FIX

    protected $fillable = [
    'name',
    'email',
    'hp_no',
    'website',
    'industry',
    'source',
    'address',
    'country',
    'postal_code',
    'code', // include this since you added it earlier
    'reference',
];


    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
    public function contacts()
{
    return $this->hasMany(Contact::class);
}

}
