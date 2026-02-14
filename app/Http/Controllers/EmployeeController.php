<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\MCompany;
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

class EmployeeController extends Controller
{
    public function index()
    {
        $companies = MCompany::all();
        $jobs = InterestedJob::all();
        $employees = Employee::with(['mcompany','department','designation'])->get();
        $departments = Department::with('designations')->get();
        return view('employees.index', compact('departments','companies','employees','jobs'));
    }

  public function store(Request $request)
    {
        // 🧾 Validation rules
        $validator = Validator::make($request->all(), [
            'profile_image' => 'required|image|mimes:jpg,jpeg,png|max:4096',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'company_id' => 'required|exists:mcompanies,id',
            'employee_id' => 'required|string|max:255|unique:employees,employee_id',
            'username' => 'required|string|max:255|unique:employees,username',
            'email' => 'required|email|unique:employees,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:15',
            'joining_date' => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',

            'user_role' => 'nullable|string|max:255',
            'reporting_to' => 'nullable|string|max:255',
            'about' => 'required|string|max:1000',
        ]);

        // ❌ Validation Failed
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // 🖼️ Handle Image Upload
        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $profileImagePath = $request->file('profile_image')->store('profile_images', 'public');
        }

        // 💾 Store Employee Data
        $employee = Employee::create([
            'profile_image' => $profileImagePath,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'company_id' => $request->company_id,
            'employee_id' => $request->employee_id,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'joining_date' => Carbon::createFromFormat('d-m-Y', $request->joining_date)->format('Y-m-d'),
            'department_id' => $request->department_id,
            'designation_id' => $request->designation_id,
            'user_role' => $request->user_role,
            'reporting_to' => $request->reporting_to,
            'about' => $request->about,
        ]);

        // ✅ Success Response
        return response()->json([
            'success' => 'Employee has been successfully added!',
            'employee' => $employee
        ]);
    }

    public function getNextEmployeeId($company_id)
{
    $company = MCompany::find($company_id);

    if (!$company) {
        return response()->json(['error' => 'Invalid company selected'], 404);
    }

    // Get company code (e.g., QT, QM, etc.)
    $code = $company->code ?? generateCompanyCode($company->name);

    // Find last employee with this company code
    $lastEmployee = Employee::where('employee_id', 'LIKE', $code . '-%')
                            ->orderBy('id', 'desc')
                            ->first();

    // Determine next number
    if ($lastEmployee) {
        $lastNumber = (int) str_replace($code . '-', '', $lastEmployee->employee_id);
        $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $nextNumber = '001';
    }

    $nextEmployeeId = $code . '-' . $nextNumber;

    return response()->json([
        'employee_id' => $nextEmployeeId
    ]);
}
function generateCompanyCode($name)
{
    $words = explode(' ', $name);
    $code = '';

    foreach ($words as $word) {
        $code .= strtoupper($word[0]);
    }

    return $code;
}

public function show($id)
{
    $employee = Employee::with([
        'company',
        'department',
        'designation',
        'basicDetails',
        'bankDetails',
        'personalDetails',
        'emergencyContact',
        'agent',
        'salary',
        'familyMembers',
        'educationaldetails', 
          'experience',  
          'certificates',
          'address'
    ])->findOrFail($id);

    $companies = MCompany::all();
    $departments = Department::all();
    $designations = Designation::all();
    $jobs = InterestedJob::all();

    return view('employees.employee-details', compact(
        'employee',
        'companies',
        'departments',
        'designations',
        'jobs'
    ));
}


public function update(Request $request, $id)
{
    $employee = Employee::findOrFail($id);

    $request->validate([
        'first_name'        => 'required|string',
        'company_id'        => 'required|integer',
        'employee_id'       => [
            'required',
            Rule::unique('employees')->where(function ($query) use ($request) {
                return $query->where('company_id', $request->company_id);
            })->ignore($id)
        ],
        'username'          => 'required|string',
        'email'             => 'required|email',
        'phone'             => 'required',
        'joining_date'      => 'required|string',
        'department_id'     => 'required',
        'designation_id'    => 'required',
        'about'             => 'required',
    ]);

    // Convert date
    $joining_date = Carbon::createFromFormat('d-m-Y', $request->joining_date)->format('Y-m-d');

    // Update Image
    if ($request->hasFile('profile_image')) {
        $fileName = time().'.'.$request->profile_image->extension();
        $request->profile_image->storeAs('public/profile_images', $fileName);
        $employee->profile_image = $fileName;
    }

    // Update all fields
    $employee->update([
        'first_name'        => $request->first_name,
        'last_name'         => $request->last_name,
        'company_id'        => $request->company_id,
        'employee_id'       => $request->employee_id,
        'username'          => $request->username,
        'email'             => $request->email,
        'phone'             => $request->phone,
        'joining_date'      => $joining_date,
        'department_id'     => $request->department_id,
        'designation_id'    => $request->designation_id,
        'login_allowed'     => $request->login_allowed,
        'active_status'     => $request->active_status,
        'about'             => $request->about,
    ]);

    return response()->json(['success' => 'Employee updated successfully!']);
}
public function nextId($company_id)
{
    $company = MCompany::findOrFail($company_id);

    $lastEmployee = Employee::where('company_id', $company_id)
                            ->orderBy('id', 'desc')
                            ->first();

    if ($lastEmployee) {
        $lastNumber = intval(substr($lastEmployee->employee_id, strlen($company->code) + 1));
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }

    $nextId = $company->code . "-" . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

    return response()->json(['next_id' => $nextId]);
}
public function getDesignations($department_id)
{
    $designations = Designation::where('department_id', $department_id)->get();
    return response()->json($designations);
}
public function updateBasicDetails(Request $request, $id)
{
    $employee = Employee::findOrFail($id);

   $basicDetails = $employee->basicDetails ?? new EmployeeBasicDetail();
$basicDetails->employee_id = $employee->id;
$basicDetails->phone = $request->phone;
$basicDetails->gender = $request->gender;

// Convert dob to Y-m-d format safely if provided
if ($request->dob) {
    // Try to parse common formats
    try {
        $basicDetails->dob = \Carbon\Carbon::createFromFormat('d/m/Y', $request->dob)->format('Y-m-d');
    } catch (\Exception $e) {
        // fallback: try auto-parse
        $basicDetails->dob = \Carbon\Carbon::parse($request->dob)->format('Y-m-d');
    }
} else {
    $basicDetails->dob = null;
}

$basicDetails->blood_group = $request->blood_group ?? null;
$basicDetails->nationality = $request->nationality;
$basicDetails->other_nationality = $request->other_nationality ?? null;
$basicDetails->religion = $request->religion ?? null;
$basicDetails->marital_status = $request->marital_status ?? null;
$basicDetails->address = $request->address;
$basicDetails->save();


    return response()->json(['message' => 'Basic details updated successfully']);
}

public function saveOrUpdateBankDetails(Request $request, $employeeId)
{
    try {
        // Validate incoming data (without date format validation for flexibility)
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'bank_account' => 'required|string|max:20',
            'ifsc_code' => 'required|string|max:20',
            'levy_rate' => 'required|numeric',
            'branch_address' => 'required|string|max:255',
            'levy_start_date' => 'required|string', // Validate as a valid date
            'levy_end_date' => 'required|string',   // Same for end date
            'levy_revised_date' => 'nullable|dastringte',  // If revised date is provided, must be a valid date
        ]);

        // Normalize date formats
        $levyStartDate = $request->levy_start_date;
        $levyEndDate = $request->levy_end_date;
        $levyRevisedDate = $request->levy_revised_date ? $request->levy_revised_date : null;

        // Find the employee
        $employee = Employee::findOrFail($employeeId);

        // Check if the employee already has bank details
        $employeeBank = $employee->bankDetails; // Assuming you have a relationship named 'bankDetails'

        if ($employeeBank) {
            // If bank details exist, update them
            $employeeBank->update([
                'bank_name' => $request->bank_name,
                'bank_account' => $request->bank_account,
                'ifsc_code' => $request->ifsc_code,
                'levy_rate' => $request->levy_rate,
                'levy_start_date' => $levyStartDate,
                'levy_end_date' => $levyEndDate,
                'levy_revised_date' => $levyRevisedDate,
                'branch_address' => $request->branch_address,
            ]);
        } else {
            // If bank details do not exist, create them
            EmployeeBankDetail::create([
                'employee_id' => $employee->id,
                'bank_name' => $request->bank_name,
                'bank_account' => $request->bank_account,
                'ifsc_code' => $request->ifsc_code,
                'levy_rate' => $request->levy_rate,
                'levy_start_date' => $levyStartDate,
                'levy_end_date' => $levyEndDate,
                'levy_revised_date' => $levyRevisedDate,
                'branch_address' => $request->branch_address,
            ]);
        }

        return response()->json(['success' => true]);

    } catch (\Exception $e) {
        // Log the exception to get more details
        \Log::error("Error in saveOrUpdateBankDetails: " . $e->getMessage(), [
            'employee_id' => $employeeId,
            'request_data' => $request->all(),
        ]);
        return response()->json(['error' => 'Something went wrong. Please try again.'], 500);
    }
}

/**
 * Normalize the date format to Y-m-d, regardless of whether the date is using slashes or hyphens
 */
private function normalizeDateFormat($date)
{
    // Replace any hyphens with slashes
    $normalizedDate = str_replace('-', '/', $date);

    // Convert the date to Y-m-d format
    return Carbon::createFromFormat('d/m/Y', $normalizedDate)->format('Y-m-d');
}
public function savePersonalDetails(Request $request)
{
    // Validate only the required fields
    $request->validate([
        'employee_id' => 'required|exists:employees,id', // Ensure the employee exists
        'passport_no' => 'required|string',
        'passport_issue_date' => 'required|string',
        'passport_expiry_date' => 'required|string',
        'hand_phone' => 'required|string',
    ]);

    // Get the employee ID from request
    $employeeId = $request->employee_id;

    // Check if personal details already exist for this employee
    $personalDetails = EmployeePersonalDetail::where('employee_id', $employeeId)->first();

    if (!$personalDetails) {
        // Create new personal details if not exist
        $personalDetails = new EmployeePersonalDetail();
        $personalDetails->employee_id = $employeeId; // associate with employee
    }

    // Fill the model with optional fields
    $personalDetails->permit_type = $request->permit_type ?? null;
    $personalDetails->nric_no = $request->nric_no ?? null;
    $personalDetails->wp_no = $request->wp_no ?? null;
    $personalDetails->fin_no = $request->fin_no ?? null;
    $personalDetails->application_date = $request->application_date ?? null;
    $personalDetails->permit_start_date = $request->permit_start_date ?? null;
    $personalDetails->permit_end_date = $request->permit_end_date ?? null;
    $personalDetails->permit_renewal_date = $request->permit_renewal_date ?? null;

    // Fill required fields
    $personalDetails->passport_no = $request->passport_no;
    $personalDetails->passport_issue_date = $request->passport_issue_date;
    $personalDetails->passport_expiry_date = $request->passport_expiry_date;
    $personalDetails->hand_phone = $request->hand_phone;

    // Save or update the data
    $personalDetails->save();

    return response()->json([
        'success' => true,
        'message' => $personalDetails->wasRecentlyCreated
            ? 'Employee personal details added successfully!'
            : 'Employee personal details updated successfully!',
        'data' => $personalDetails
    ]);
}

public function saveEmergencyContact(Request $request)
{
    $validated = $request->validate([
        'employee_id' => 'required|exists:employees,id',

        'primary_name' => 'required',
        'primary_hand_phone' => 'required',
        'primary_address' => 'required',

        'ht1_name' => 'required',
        'ht1_hand_phone' => 'required',
        'ht1_country' => 'required',

        // Optional fields:
        'primary_marital_status' => 'nullable|string',
        'primary_relationship' => 'nullable|string',

        // Singapore 1
        'sg1_name' => 'nullable',
        'sg1_relationship' => 'nullable',
        'sg1_hand_phone' => 'nullable',
        'sg1_company' => 'nullable',
        'sg1_address' => 'nullable',

        // Singapore 2
        'sg2_name' => 'nullable',
        'sg2_relationship' => 'nullable',
        'sg2_hand_phone' => 'nullable',
        'sg2_company' => 'nullable',
        'sg2_address' => 'nullable',

        // Home town 2
        'ht2_name' => 'nullable',
        'ht2_relationship' => 'nullable',
        'ht2_hand_phone' => 'nullable',
        'ht2_country' => 'nullable',
        'ht2_address' => 'nullable',

        // Verification
        'verified_by' => 'nullable',
        'verification_date' => 'nullable|date',
    ]);

    $contact = EmergencyContact::updateOrCreate(
        ['employee_id' => $validated['employee_id']],  
        $validated  
    );

    return response()->json([
        'status' => 'success',
        'message' => 'Emergency Contact Saved Successfully',
        'data' => $contact
    ]);
}
public function agent_save(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'agent_name' => 'required|string',
        'agent_phone' => 'required|string'
    ]);

    if ($request->agent_id == null) {

        // ---------- CREATE ----------
        $agent = EmployeeAgent::create([
            'employee_id' => $request->employee_id,
            'agent_name'  => $request->agent_name,
            'agent_phone' => $request->agent_phone,
        ]);

        return response()->json([
            'status' => true,
            'message' => "Agent Added Successfully"
        ]);

    } else {

        // ---------- UPDATE ----------
        $agent = EmployeeAgent::find($request->agent_id);

        if (!$agent) {
            return response()->json([
                'status' => false,
                'message' => "Agent not found!"
            ]);
        }

        $agent->update([
            'agent_name'  => $request->agent_name,
            'agent_phone' => $request->agent_phone,
        ]);

        return response()->json([
            'status' => true,
            'message' => "Agent Updated Successfully"
        ]);
    }
}

public function saveSalary(Request $request)
{
    $request->validate([
        'basic_salary_month' => 'required',
        'basic_salary_day' => 'required',
        'ot_1_70' => 'required',
    ]);

    $salary = EmployeeSalary::updateOrCreate(
        ['id' => $request->salary_id], // edit
        $request->all()                // add/update all fields
    );

    return response()->json([
        'status' => true,
        'message' => $request->salary_id ? "Salary updated successfully" : "Salary added successfully",
        'data' => $salary
    ]);
}

  public function familymemberssave(Request $request)
{
    $request->validate([
        'employee_id' => 'required|integer',
        'name.*'      => 'required|string|max:255',
    ]);

    $employeeId = $request->employee_id;

    // Get all existing family member IDs for this employee
    $existingIds = FamilyMember::where('employee_id', $employeeId)->pluck('id')->toArray();

    // Get submitted IDs (may be empty for new rows)
    $submittedIds = $request->family_member_id ?? [];

    // 1️⃣ Delete any DB rows that are not in submitted form
    $idsToDelete = array_diff($existingIds, $submittedIds);
    if (!empty($idsToDelete)) {
        FamilyMember::whereIn('id', $idsToDelete)->delete();
    }

    // 2️⃣ Loop over submitted data: update or insert
    foreach ($request->name as $index => $name) {
        $familyMemberId = $submittedIds[$index] ?? null;

        if ($familyMemberId) {
            // UPDATE existing
            FamilyMember::where('id', $familyMemberId)->update([
                'name'         => $name,
                'relationship' => $request->relationship[$index] ?? null,
                'phone'        => $request->phone[$index] ?? null,
            ]);
        } else {
            // CREATE new
            FamilyMember::create([
                'employee_id'  => $employeeId,
                'name'         => $name,
                'relationship' => $request->relationship[$index] ?? null,
                'phone'        => $request->phone[$index] ?? null,
            ]);
        }
    }

    return response()->json([
        'status'  => 'success',
        'message' => 'Family Information Saved / Updated Successfully'
    ]);
}

 public function educationaldetailsave(Request $request)
{
    $validator = Validator::make($request->all(), [
        'employee_id'        => 'required|integer',
        'institution_name.*' => 'required|string|max:255',
        'course.*'           => 'required|string|max:255',
        'year.*'             => 'required|string|max:10',  // Year is required
        'duration.*'         => 'nullable|string|max:50',  // Duration NOT mandatory
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => 'Please fill all required fields'
        ], 422);
    }

    $employeeId = $request->employee_id;

    // Existing IDs
    $existingIds = EducationDetail::where('employee_id', $employeeId)->pluck('id')->toArray();
    $submittedIds = $request->education_id ?? [];

    // Delete removed rows
    $idsToDelete = array_diff($existingIds, $submittedIds);
    if (!empty($idsToDelete)) {
        EducationDetail::whereIn('id', $idsToDelete)->delete();
    }

    // Insert or update
    foreach ($request->institution_name as $index => $institution) {

        $educationId = $submittedIds[$index] ?? null;

        if ($educationId) {
            // Update
            EducationDetail::where('id', $educationId)->update([
                'institution_name' => $institution,
                'course'           => $request->course[$index],
                'duration'         => $request->duration[$index] ?? null,
                'year'             => $request->year[$index],
            ]);
        } else {
            // Insert
            EducationDetail::create([
                'employee_id'      => $employeeId,
                'institution_name' => $institution,
                'course'           => $request->course[$index],
                'duration'         => $request->duration[$index] ?? null,
                'year'             => $request->year[$index],
            ]);
        }
    }

    return response()->json([
        'status'  => 'success',
        'message' => 'Education Details Saved Successfully'
    ]);
}
public function saveExperience(Request $request)
{
    $validator = Validator::make($request->all(), [
        "employee_id" => "required|integer",

        // Company Information (NOT mandatory)
        "previous_company_name" => "nullable|string|max:255",
        "designation"           => "nullable|string|max:255",
        "start_date"            => "nullable|string",
        "end_date"              => "nullable|string",
        "job_position"          => "nullable|string|max:255",
        "salary"                => "nullable|string|max:100",
        "reason_for_leaving"    => "nullable|string|max:255",
        "present_working"       => "nullable",

        // Summary
        "construction_company_name" => "nullable|string|max:255",
        "construction_years"        => "nullable|integer",
        "construction_months"       => "nullable|integer",

        "marine_company_name"       => "nullable|string|max:255",
        "marine_years"              => "nullable|integer",
        "marine_months"             => "nullable|integer",

        "other_company_name"        => "nullable|string|max:255",
        "other_years"               => "nullable|integer",
        "other_months"              => "nullable|integer",
    ]);
    if ($validator->fails()) {
        return response()->json([
            "status" => "error",
            "message" => "Please fill valid details"
        ], 422);
    }

  $presentWorking = $request->has('present_working') ? 1 : null;

$data = $request->except(['_token', 'present_working']);
$data['present_working'] = $presentWorking;

ExperienceDetail::updateOrCreate(
    [
        'employee_id' => $request->employee_id,
    ],
    $data
);



    return response()->json([
        "status" => "success",
        "message" => "Experience Details Saved Successfully"
    ]);
}
public function saveCourse(Request $request)
{
    // no validation because user wants NONE required
    $data = $request->except('_token');

    CourseDetail::updateOrCreate(
        ['employee_id' => $request->employee_id],
        $data
    );

    return response()->json([
        'status' => 'success',
        'message' => 'Course details saved successfully'
    ]);
}
public function Addresssave(Request $request)
    {
        EmployeeAddress::updateOrCreate(
            ['employee_id' => $request->employee_id],
            $request->all() // no required fields
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Address saved successfully'
        ]);
    }
public function saveInterested(Request $request)
{
    $request->validate([
        'employee_id'          => 'required|integer|exists:employees,id',
        'previous_experience'  => 'required|array',
        'interested_work'      => 'required|array',
    ]);

    $employee = Employee::findOrFail($request->employee_id);

    $employee->previous_experience = $request->previous_experience;
    $employee->interested_work = $request->interested_work;

    $employee->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Details saved successfully'
    ]);
}

}
