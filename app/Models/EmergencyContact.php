<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyContact extends Model
{
    protected $fillable = [
        'employee_id',

        'primary_name',
        'primary_hand_phone',
        'primary_address',
        'primary_marital_status',
        'primary_relationship',

        'sg1_name',
        'sg1_hand_phone',
        'sg1_company',
        'sg1_address',

        'sg2_name',
        'sg2_hand_phone',
        'sg2_company',
        'sg2_address',

        'ht1_name',
        'ht1_hand_phone',
        'ht1_country',
        'ht1_address',

        'ht2_name',
        'ht2_hand_phone',
        'ht2_country',
        'ht2_address',

        'verified_by',
        'verification_date'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
