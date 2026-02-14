<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\MCompany as Company;
use App\Models\Designation;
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

class MCompanyController extends Controller
{
    public function index()
    {
        $companies = Company::all();
        $jobs = InterestedJob::all();
        $employees = Employee::with(['company','department','designation'])->get();
        $departments = Department::with('designations')->get();
        return view('mcompanies.index', compact('departments','companies','employees','jobs'));
    }

  public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'          => 'nullable|email',
            'hp_no'          => 'required|string|max:50',
            'website'        => 'nullable|string|max:255',
            'industry'       => 'required|string',
            'source'         => 'required|string',
            'address'        => 'required|string',
            'country'        => 'required|string',
            'postal_code'    => 'required|string|max:20',
            'reference'      => 'nullable|string|max:255',
        ]);

        $company = new Company();
        $company->name = $request->name;
        $name = trim($request->name);
$words = preg_split('/\s+/', $name);

if (count($words) >= 2) {
    // Two or more words → take first letter of first two words
    $code = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
} else {
    // Single word → take first two letters
    $code = strtoupper(substr($name, 0, 2));
}

$company->code = $code;   // Save the generated code
        $company->email        = $request->email;
        $company->hp_no        = $request->hp_no;
        $company->website      = $request->website;
        $company->industry     = $request->industry;
        $company->source       = $request->source;
        $company->address      = $request->address;
        $company->country      = $request->country;
        $company->postal_code  = $request->postal_code;
        $company->reference    = $request->reference;

        $company->save();

    return response()->json(['success' => true, 'message' => 'Company Added successfully!']);
    }
    public function editData($id)
{
    $company = Company::findOrFail($id);
    return response()->json($company);
}
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'email'       => 'nullable|email',
        'hp_no'       => 'required|string|max:50',
        'website'     => 'nullable|string|max:255',
        'industry'    => 'required|string',
        'source'      => 'required|string',
        'address'     => 'required|string',
        'country'     => 'required|string',
        'postal_code' => 'required|string|max:20',
        'reference'   => 'nullable|string|max:255',
    ]);

    $company = Company::findOrFail($id);

    // Auto-generate code again based on updated name
    $name = trim($request->name);
    $words = preg_split('/\s+/', $name);

    if (count($words) >= 2) {
        $code = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    } else {
        $code = strtoupper(substr($name, 0, 2));
    }

    // UPDATE FIELDS
    $company->name        = $request->name;
    $company->code        = $code;
    $company->email       = $request->email;
    $company->hp_no       = $request->hp_no;
    $company->website     = $request->website;
    $company->industry    = $request->industry;
    $company->source      = $request->source;
    $company->address     = $request->address;
    $company->country     = $request->country;
    $company->postal_code = $request->postal_code;
    $company->reference   = $request->reference;

    $company->save();

    return response()->json(['success' => true, 'message' => 'Company updated successfully!']);
}

   
}
