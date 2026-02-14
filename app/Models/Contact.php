<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'contact_person',
        'designation',
        'hp_no',
        'phone_no',
        'email',
        'rep_name',
        'reference',
        'visiting_card'
       
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function employee()
{
    return $this->belongsTo(Employee::class, 'rep_name', 'id'); 
    // 'rep_name' is the foreign key in contacts table pointing to employees.id
}
  public function mcompany()
    {
        return $this->belongsTo(MCompany::class, 'company_id', 'id');
    }
}
