<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'representative',
        'modeofcontact',
        'relatedto',
        'reference',
        'client_id',
        'lead_client',
        'contact_person',
        'contact_id',
        'phone',
        'purpose',
        'meeting_area',
        'gmeeting_area',
        'other_meeting_area',
        'location',
        'accompanied',
        'namecard',
        'remarks'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    protected $appends = ['relatedto_label', 'formatted_date'];

    /**
     * Related To label accessor
     */
    public function getRelatedtoLabelAttribute()
    {
        return [
            'new_client_visit'    => 'New Client Visit',
            'follow_up_client'    => 'Follow Up Client',
            'payment_follow_up'   => 'Payment Follow Up',
            'sic'                 => 'SIC',
            'quotation_follow_up' => 'Quotation Follow Up',
            'order_new'           => 'Order New',
            'order_topup'         => 'Order Topup',
            'order_drop'          => 'Order Drop',
            'adhoc'               => 'Ad-hoc',
        ][$this->relatedto] ?? $this->relatedto;
    }

    /**
     * Date format d-m-Y
     */
    public function getFormattedDateAttribute()
    {
        return $this->date
            ? Carbon::parse($this->date)->format('d-m-Y')
            : null;
    }

    /**
     * Representative (Employee)
     */
    public function employees()
    {
        return $this->belongsTo(Employee::class, 'representative');
    }

    /**
     * Client (Contact)
     */
     public function contacts()
{
    return $this->belongsTo(Contact::class,'contact_id','id');
}
  public function company()
{
    return $this->belongsTo(Company::class,'client_id','id');
}
}

