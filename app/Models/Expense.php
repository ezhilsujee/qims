<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_type',
        'expense_name',
        'expense_date',
        'invoice_no',
        'purchase_from',
        'qty',
        'uom',
        'unit_price',
        'actual_amount',
        'discount_value',
        'after_discount',
        'gst_amount',
        'total_amount',
        'mcompany_id',
        'trade',
        'type',
        'rep1_name',
        'rep2_name',
        'employee_name',
        'project_code',
        'project_name',
        'bank_account',
        'banking_date',
        'bill_copy',
        'remarks',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'banking_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(MCompany::class);
    }
}
