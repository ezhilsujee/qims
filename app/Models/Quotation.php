<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $fillable = [
        'company_id', 'rep_name', 'contact_person', 'phone_no','phone_no1', 'email', 
        'client_address', 'country', 'quotation_no', 'estimate_date', 'quotation_type',
        'expiry_date', 'items', 'other_info'
    ];

    protected $casts = [
        'items' => 'array',
        'estimate_date' => 'date',
        'expiry_date' => 'date'
    ];
   public function contacts()
{
    return $this->belongsTo(Contact::class, 'contact_person'); // If you keep 'contact_person' as FK
}
  public function company()
{
    return $this->belongsTo(Company::class, 'company_id');
}

  public function employee()
{
    return $this->belongsTo(Employee::class, 'rep_name');
}
public function designation()
{
    return $this->belongsTo(Designation::class, 'designation_id');
}

}
