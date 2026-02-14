<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAddress extends Model
{
   
    protected $fillable = [
        'employee_id',

        'stay_address_1', 'stay_address_2', 'stay_address_3',
        'stay_address_4', 'stay_address_other',

        'ofwas_address_1', 'ofwas_address_2', 'ofwas_address_3',
        'ofwas_address_4', 'ofwas_address_other',

        'utilities', 'utilities_effective',
    ];


}
