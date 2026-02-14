<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\MCompany;
use App\Models\Contact;
use App\Models\Quotation;
use Mpdf\Mpdf;
use App\Models\Expense;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ExpensesController extends Controller
{
   public function index()
{
    $companies = MCompany::all();     // Already correct
$expenses = Expense::with(['company']) // optional relations
                ->orderBy('expense_date', 'desc')
                ->get();

    return view('expenses.index', compact('companies','expenses'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'expense_type'   => 'required|in:GST,NGST',
        'expense_name'   => 'required|string',
        'expense_date'   => 'required|date',
        'invoice_no'     => 'required|string',
        'purchase_from'  => 'required|string',

        // OPTIONAL
        'qty'            => 'nullable|numeric|min:0',
        'uom'            => 'nullable|string',
        'unit_price'     => 'nullable|numeric|min:0',

        // REQUIRED
        'actual_amount'  => 'required|numeric|min:0',
        'discount_value' => 'nullable|numeric|min:0',

        'mcompany_id'    => 'required|exists:mcompanies,id',

        'trade'          => 'nullable|string',
        'type'           => 'nullable|string',
        'rep1_name'      => 'nullable|string',
        'rep2_name'      => 'nullable|string',
        'employee_name'  => 'nullable|string',
        'project_code'   => 'nullable|string',
        'project_name'   => 'nullable|string',
        'bank_account'   => 'nullable|string',
        'banking_date'   => 'nullable|date',
        'remarks'        => 'nullable|string',

        'bill_copy'      => 'nullable|file|mimes:jpg,png,pdf|max:2048',
    ]);

    /**
     * Qty & Unit Price optional
     */
    if (!empty($validated['qty']) && !empty($validated['unit_price'])) {
        $actualAmount = $validated['qty'] * $validated['unit_price'];
    } else {
        $actualAmount = $validated['actual_amount'];
    }

    /**
     * Discount optional
     */
    $discount = $validated['discount_value'] ?? 0;
    $afterDiscount = max($actualAmount - $discount, 0);

    /**
     * GST / NGST
     */
    $gstAmount = ($validated['expense_type'] === 'GST')
        ? round($afterDiscount * 0.09, 2)
        : 0;

    $totalAmount = $afterDiscount + $gstAmount;

    /**
     * File upload
     */
    if ($request->hasFile('bill_copy')) {
        $validated['bill_copy'] = $request->file('bill_copy')
            ->store('expenses', 'public');
    }

    /**
     * Force calculated values (DO NOT TRUST UI)
     */
    $validated['actual_amount']  = $actualAmount;
    $validated['after_discount'] = $afterDiscount;
    $validated['gst_amount']     = $gstAmount;
    $validated['total_amount']   = $totalAmount;

    Expense::create($validated);

    return response()->json([
        'status'  => true,
        'message' => 'Expense added successfully',
    ]);
}

public function edit($id)
{
    $expense = Expense::with('company')->findOrFail($id);
    return response()->json($expense);
}

public function update(Request $request, $id)
{
    $expense = Expense::findOrFail($id);

    $validated = $request->validate([
        'expense_type'   => 'required|in:GST,NGST',
        'expense_name'   => 'required|string',
        'expense_date'   => 'required|date',
        'invoice_no'     => 'required|string',
        'purchase_from'  => 'required|string',

        'qty'            => 'nullable|numeric|min:0',
        'uom'            => 'nullable|string',
        'unit_price'     => 'nullable|numeric|min:0',

        'actual_amount'  => 'required|numeric|min:0',
        'discount_value' => 'nullable|numeric|min:0',

        'mcompany_id'    => 'required|exists:mcompanies,id',

        'trade'          => 'nullable|string',
        'type'           => 'nullable|string',
        'rep1_name'      => 'nullable|string',
        'rep2_name'      => 'nullable|string',
        'employee_name'  => 'nullable|string',
        'project_code'   => 'nullable|string',
        'project_name'   => 'nullable|string',
        'bank_account'   => 'nullable|string',
        'banking_date'   => 'nullable|date',
        'remarks'        => 'nullable|string',

        'bill_copy'      => 'nullable|file|mimes:jpg,png,pdf|max:2048',
    ]);

    if (!empty($validated['qty']) && !empty($validated['unit_price'])) {
        $actualAmount = $validated['qty'] * $validated['unit_price'];
    } else {
        $actualAmount = $validated['actual_amount'];
    }

    $discount = $validated['discount_value'] ?? 0;
    $afterDiscount = max($actualAmount - $discount, 0);

    $gstAmount = ($validated['expense_type'] === 'GST')
        ? round($afterDiscount * 0.09, 2)
        : 0;

    $totalAmount = $afterDiscount + $gstAmount;

    if ($request->hasFile('bill_copy')) {
        $validated['bill_copy'] = $request->file('bill_copy')
            ->store('expenses', 'public');
    }

    $validated['actual_amount']  = $actualAmount;
    $validated['after_discount'] = $afterDiscount;
    $validated['gst_amount']     = $gstAmount;
    $validated['total_amount']   = $totalAmount;

    $expense->update($validated);

    return response()->json([
        'status'  => true,
        'message' => 'Expense updated successfully!',
    ]);
}



public function show($id)
{
    $contact = Contact::findOrFail($id);

    // Assuming 'rep_name' in contacts table is actually an employee ID
    $employee = Employee::find($contact->rep_name); // Use the column that stores employee ID

    return response()->json([
        'id' => $employee->id,
        'contact_person' => $contact->contact_person,
        'rep_name' => $employee ? $employee->username : null, // return employee username
    ]);
}
public function print($id)
{
    $quotation = Quotation::with(['contacts', 'company', 'employee'])->findOrFail($id);

    if ($quotation->quotation_type === 'Own Project') {
        return view('estimate.print1', compact('quotation'));
    } else {
        return view('estimate.print', compact('quotation'));
    }
}

public function download($id)
{
    $quotation = Quotation::with(['contacts', 'company', 'employee'])->findOrFail($id);

    if ($quotation->quotation_type === 'Own Project') {
    $html = View::make('estimate.printd1', compact('quotation'))->render();
    } else {
    $html = View::make('estimate.printd', compact('quotation'))->render();
    }

    $mpdf = new \Mpdf\Mpdf([
        'format' => 'A4',
        'margin_top' => 40,    // Reserve space for header
        'margin_bottom' => 30, // Reserve space for footer
        'margin_left' => 15,
        'margin_right' => 15
    ]);

    // Optional: explicitly set header/footer
    $mpdf->SetHTMLHeader(View::make('estimate.header')->render());
    $mpdf->SetHTMLFooter(View::make('estimate.footer')->render());

    $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

    return $mpdf->Output('Quotation-'.$quotation->quotation_no.'.pdf', 'I');
}


   
}
