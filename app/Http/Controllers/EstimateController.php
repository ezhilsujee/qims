<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Quotation;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class EstimateController extends Controller
{
   public function index()
{
    $companies = Company::all();     // Already correct
    $employees = Employee::all();    // Add this
$contacts = Contact::with('employee')->get();
$quotations = Quotation::with('contacts','company')->get();
//print_r($quotations);exit;
    return view('estimate.index', compact('companies','employees','contacts','quotations'));
}

 public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'rep_name' => 'required',
            'phone_no' => 'required',
            'quotation_no' => 'required|unique:quotations,quotation_no',
            'items' => 'required|array',
        ]);

        Quotation::create([
            'quotation_type' =>$request->quotation_type,
            'company_id' => $request->company_id,
            'rep_name' => $request->rep_name,
             'phone_no1' => $request->phone_no1,
            'contact_person' => $request->contact_id,
            'phone_no' => $request->phone_no,
            'email' => $request->email,
            'client_address' => $request->client_address,
            'country' => $request->country,
            'quotation_no' => $request->quotation_no,
            'estimate_date' => $request->estimate_date,
            'expiry_date' => $request->expiry_date,
            'items' => $request->items,
            'other_info' => $request->other_info,
        ]);

        return redirect()->back()->with('success', 'Quotation created successfully.');
    }
public function getQuotationNo()
{
    $year = date('y'); // example: 26
    $prefix = "QTQ-$year-";

    // Get last quotation that has correct format
    $last = Quotation::whereNotNull('quotation_no')
                     ->orderBy('id', 'DESC')
                     ->first();

    // Default number
    $lastNumber = 0;

    // Extract last 3 digits safely
    if ($last && preg_match('/(\d{3})$/', $last->quotation_no, $match)) {
        $lastNumber = intval($match[1]);
    }

    // Generate new number
    $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

    return response()->json([
        'quotation_no' => $prefix . $newNumber
    ]);
}

public function getCompanyDetails($company_id)
{
    $company = Company::find($company_id);

    $contacts = Contact::where('company_id', $company_id)
                       ->with('employee')
                       ->get();

    return response()->json([
        'company' => $company,
        'contacts' => $contacts
    ]);
}
public function getContactDetails($contact_id)
{
    $contact = Contact::with('employee')->find($contact_id);

    return response()->json([
        'email'      => $contact->email,
        'phone_no'   => $contact->hp_no,   // contact phone
        'employee'   => $contact->employee ? [
            'id'    => $contact->employee->id,
            'name'  => $contact->employee->username,
            'phone' => $contact->employee->phone,
        ] : null
    ]);
}



public function edit($id)
{
    $quotation = Quotation::with('contacts','company','employee')->findOrFail($id);

    return response()->json($quotation);
}

public function update(Request $request, $id)
{
  $estimate = Quotation::findOrFail($id);

// Only validate items and other_info if needed
$request->validate([
    'items'      => 'required|array',
    'other_info' => 'nullable|string',
]);

// Update only items and other_info
$estimate->update([
    'items'      => $request->items,
    'other_info' => $request->other_info,
]);


    return response()->json([
        'status'  => true,
        'message' => 'Quotation updated successfully!',
    ]);
}
public function getContactByCompany($companyId)
{
    $contacts = Contact::where('company_id', $companyId)->get();

    return response()->json([
        'status' => true,
        'data' => $contacts
    ]);
}

public function getByCompany($company_id)
{
    // Get contacts belonging to this company
    $contacts = Contact::where('company_id', $company_id)->get();

    // Return as JSON
    return response()->json($contacts);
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
public function getReferenceByContact($contactId)
{
    $contacts = Contact::where('id', $contactId)->first();

    return response()->json([
        'status' => true,
        'data' => $contacts
    ]);
}


   
}
