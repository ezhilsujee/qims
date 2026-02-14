<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Company;
use App\Models\Contact;
use App\Models\EmployeeBasicDetail;
use App\Models\EmployeeBankDetail; 
use App\Models\EmployeePersonalDetail; 
use App\Models\EmergencyContact;
use App\Models\EmployeeAgent;
use App\Models\EmployeeSalary;
use App\Models\FamilyMember;
use App\Models\EducationDetail;
use App\Models\ExperienceDetail;
use App\Models\CourseDetail;
use App\Models\EmployeeAddress;
use App\Models\InterestedJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ContactController extends Controller
{
   public function index()
{
    $companies = Company::all();     // Already correct
    $employees = Employee::with(['mcompany', 'department', 'designation'])
    ->whereHas('mcompany', function ($q) {
        $q->where('name', 'LIKE', 'Quality%');
    })
    ->whereHas('designation', function ($q) {
        $q->where('name', 'LIKE', '%Manager%');
    })
    ->get();
$contacts = Contact::with('employee')->get();

    return view('contact.index', compact('companies','employees','contacts'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'company_id'    => 'required|integer',
        'contact_person'=> 'nullable|string',
        'designation'   => 'nullable|string',
        'hp_no'         => 'required|string',
        'phone_no'      => 'nullable|string',
        'email'         => 'nullable|email',
        'rep_name'      => 'required|string',
        'reference'     => 'nullable|string',
        'visiting_card' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // add validation for file
    ]);

    // Handle file upload
    if ($request->hasFile('visiting_card')) {
        $file = $request->file('visiting_card');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('visiting_cards', $filename, 'public'); // store in storage/app/public/visiting_cards
        $validated['visiting_card'] =  $path; // store path for DB
    }

    Contact::create($validated);

    return response()->json(['status' => 'success']);
}

public function edit($id)
{
    $contact = Contact::findOrFail($id);

    if ($contact->visiting_card) {
        // Directly generate a public URL
        $contact->visiting_card = $contact->visiting_card;
    }

    return response()->json($contact);
}


public function update(Request $request, $id)
{
    $contact = Contact::findOrFail($id);

    $validated = $request->validate([
        'company_id'    => 'required|integer',
        'contact_person'=> 'nullable|string',
        'designation'   => 'nullable|string',
        'hp_no'         => 'required|string',
        'phone_no'      => 'nullable|string',
        'email'         => 'nullable|email',
        'reference'     => 'nullable|string',
        'rep_name'      => 'required|integer',
        'visiting_card' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
    ]);
    // Handle visiting card upload
    if ($request->hasFile('visiting_card')) {
        // Delete old file if exists
        if($contact->visiting_card && file_exists(public_path($contact->visiting_card))){
            unlink(public_path($contact->visiting_card));
        }

        $file = $request->file('visiting_card');
        $filename = time().'_'.$file->getClientOriginalName();
        $path = $file->storeAs('visiting_cards', $filename, 'public');
        $validated['visiting_card'] =  $path;
    }

    $contact->update($validated);

    return response()->json(['status'=>'success']);
}

   
}
