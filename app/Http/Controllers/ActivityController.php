<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\MCompany;
use App\Models\Company;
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
use App\Models\Contact;
use App\Models\Activity;
use App\Models\TaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Exports\ActivitiesExport;
use App\Exports\ActivityViewExport;
use Maatwebsite\Excel\Facades\Excel;

class ActivityController extends Controller
{
    public function index()
    {
        $companies = Company::all();
$contacts = Contact::with('mcompany')
                  ->whereHas('mcompany', function ($q) {
        $q->where('name', 'LIKE', 'Quality%');
    })->get();

$employees = Employee::with(['mcompany', 'department', 'designation'])
    ->whereHas('mcompany', function ($q) {
        $q->where('name', 'LIKE', 'Quality%');
    })
    ->whereHas('designation', function ($q) {
        $q->where('name', 'LIKE', '%Manager%');
    })
    ->get();
        $departments = Department::with('designations')->get();
        $activity = Activity::with('employees', 'contacts','company')->get();
        return view('activity.index', compact('departments','companies','employees','contacts','activity'));
    }



public function store(Request $request)
{
    // Base validation
    $rules = [
        'type'           => 'required|in:new,existing,general',
        'date'           => 'required|date',
        'relatedto'      => 'nullable|string',
        'representative' => 'required|exists:employees,id',
        'modeofcontact'  => 'required|string',
        'phone'          => 'required|string',
        'purpose'        => 'nullable|string',
        'meeting_area'   => 'nullable|string',
        'location'       => 'nullable|string|max:255',
        'reference'      => 'nullable|string|max:255',
        'accompanied'    => 'nullable|string|max:255',
        'remarks'        => 'nullable|string',
        'namecard'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ];

    // Conditional validation
    if ($request->type === 'new') {
        $rules['lead_client']  = 'nullable|string|max:255';
        $rules['contact_person'] = 'nullable|string|max:255';
        $rules['other_meeting_area'] = 'nullable|string|max:255'; // For "others"
    }

    if ($request->type === 'existing') {
        $rules['client_id']   = 'nullable|exists:companies,id';
        $rules['contact_id']  = 'nullable|exists:contacts,id';
        $rules['other_meeting_area'] = 'nullable|string|max:255'; // For "others"
    }

    if ($request->type === 'general') {
        $rules['lead_client']      = 'nullable|exists:mcompanies,id';
        $rules['gmeeting_area']    = 'nullable|string|max:255';
        $rules['other_meeting_area'] = 'nullable|string|max:255'; // For "others"
    }
    $validated = $request->validate($rules);
// print_r($_POST);die;
    // Save activity
    $activity = new Activity();
    $activity->type           = $request->type;
    $activity->date           = Carbon::parse($request->date)->format('Y-m-d');
    $activity->representative = $request->representative?? null;
    $activity->relatedto      = $request->relatedto?? null;
    $activity->client_id      = $request->client_id ?? null;
    $activity->contact_id      = $request->contact_id ?? null;
    $activity->lead_client    = $request->lead_client ?? null;
    $activity->contact_person = $request->contact_person ?? null;
    $activity->phone          = $request->phone ?? null;
    $activity->purpose        = $request->purpose ?? null;
    $activity->meeting_area = $request->meeting_area?? null;
    $activity->gmeeting_area = $request->gmeeting_area?? null;
    $activity->other_meeting_area = $request->other_meeting_area?? null;
    $activity->modeofcontact  = $request->modeofcontact;
    $activity->location       = $request->location ?? null;
    $activity->reference      = $request->reference ?? null;
    $activity->accompanied    = $request->accompanied?? null;
    $activity->remarks        = $request->remarks ?? null;

    // Namecard upload
    if ($request->hasFile('namecard')) {
        $fileName = time().'_'.$request->namecard->getClientOriginalName();
        $request->namecard->storeAs('namecards', $fileName, 'public');
        $activity->namecard = $fileName;
    }

    $activity->save();

    return response()->json([
        'status'  => true,
        'message' => 'Activity created successfully'
    ]);
}



 public function editData($id)
{
    $activity = Activity::findOrFail($id);

    return response()->json([
        'id' => $activity->id,
        'type' => $activity->type,
        'date_formatted' => $activity->date->format('d-m-Y'),
        'representative' => $activity->representative,
        'modeofcontact' => $activity->modeofcontact,
        'relatedto' => $activity->relatedto,
        'lead_client' => $activity->lead_client,
        'client_id' => $activity->client_id,
        'contact_person' => $activity->contact_person,
        'contact_id' => $activity->contact_id,
        'phone' => $activity->phone,
        'purpose' => $activity->purpose,
        'meeting_area' => $activity->meeting_area,
        'gmeeting_area' => $activity->gmeeting_area,
        'other_meeting_area' => $activity->other_meeting_area,
        'location' => $activity->location,
        'reference' => $activity->reference,
        'accompanied' => $activity->accompanied,
        'namecard' => $activity->namecard,
        'remarks' => $activity->remarks,
    ]);
}

public function update(Request $request, $id)
{
    $activity = Activity::findOrFail($id);

    // Base validation
    $rules = [
        'type'           => 'required|in:new,existing,general',
        'date'           => 'required|date',
        'relatedto'      => 'nullable|string',
        'representative' => 'required|exists:employees,id',
        'modeofcontact'  => 'required|string',
        'phone'          => 'required|string',
        'purpose'        => 'nullable|string',
        'meeting_area'   => 'nullable|string',
        'location'       => 'nullable|string|max:255',
        'reference'      => 'nullable|string|max:255',
        'accompanied'    => 'required|string|max:255',
        'remarks'        => 'nullable|string',
        'namecard'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ];

    // Conditional validation
    if ($request->type === 'new') {
        $rules['lead_client']  = 'nullable|string|max:255';
        $rules['contact_person'] = 'nullable|string|max:255';
        $rules['other_meeting_area'] = 'nullable|string|max:255';
    }

    if ($request->type === 'existing') {
        $rules['client_id']   = 'nullable|exists:companies,id';
        $rules['contact_id']  = 'nullable|exists:contacts,id';
        $rules['other_meeting_area'] = 'nullable|string|max:255';
    }

    if ($request->type === 'general') {
        $rules['lead_client']      = 'nullable|exists:mcompanies,id';
        $rules['gmeeting_area']    = 'nullable|string|max:255';
        $rules['other_meeting_area'] = 'nullable|string|max:255';
        $rules['accompanied'] = 'nullable'; // Not required for general
    }

    $validated = $request->validate($rules);

    // Update activity
    $activity->type           = $request->type;
    $activity->date           = Carbon::parse($request->date)->format('Y-m-d');
    $activity->representative = $request->representative;
    $activity->relatedto      = $request->relatedto?? null;
    $activity->client_id      = $request->client_id ?? null;
    $activity->lead_client    = $request->lead_client ?? null;
    $activity->contact_person = $request->contact_person ?? null;
    $activity->contact_id     = $request->contact_id ?? null;
    $activity->phone          = $request->phone ?? null;
    $activity->purpose        = $request->purpose ?? null;
    $activity->meeting_area   = $request->meeting_area?? null  ;
    $activity->gmeeting_area  = $request->gmeeting_area?? null;
    $activity->other_meeting_area = $request->other_meeting_area?? null;
    $activity->modeofcontact  = $request->modeofcontact ?? null;
    $activity->location       = $request->location ?? null;
    $activity->reference      = $request->reference ?? null;
    $activity->accompanied    = $request->accompanied ?? null;
    $activity->remarks        = $request->remarks ?? null;

    // Handle namecard upload
    if ($request->hasFile('namecard')) {
        $fileName = time().'_'.$request->namecard->getClientOriginalName();
        $request->namecard->storeAs('namecards', $fileName, 'public');
        $activity->namecard = $fileName;
    }

    $activity->save();

    return response()->json([
        'status' => true,
        'message' => 'Activity updated successfully',
        'activity' => $activity
    ]);
}

    public function getRepReference($employeeId)
    {
        // Find employee
        $employee = Employee::find($employeeId);

    
        // Find company
        $company = MCompany::find($employee->company_id);

        if (!$company) {
            return response()->json([
                'reference' => null
            ]);
        }

        // Return company reference (or name/code as needed)
        return response()->json([
            'reference' => $company->reference   // OR $company->reference OR $company->code
        ]);
    }

    public function exportExcel()
    {
        return Excel::download(new ActivitiesExport, 'activities.xlsx');
    }

    public function view()
    {
        $companies = Company::all();
$contacts = Contact::with('mcompany')
                  ->whereHas('mcompany', function ($q) {
        $q->where('name', 'LIKE', 'Quality%');
    })->get();

$employees = Employee::with(['mcompany', 'department', 'designation'])
    ->whereHas('mcompany', function ($q) {
        $q->where('name', 'LIKE', 'Quality%');
    })
    ->whereHas('designation', function ($q) {
        $q->where('name', 'LIKE', '%Manager%');
    })
    ->get();
        $departments = Department::with('designations')->get();
        $activity = Activity::with('employees', 'contacts','company')->get();
        return view('activity.view', compact('departments','companies','employees','contacts','activity'));
    }

    public function filter(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'month' => 'required|integer|min:1|max:12',
            'year'  => 'required|integer|min:2000|max:2100',
        ]);


        $year  = $request->year;
        $month = $request->month;


        $start = Carbon::create($year, $month, 1);
        $end = $start->copy()->endOfMonth();

        // if current month → till today
        if ($month == now()->month && $year == now()->year) {
            $end = now();
        }


       $dates = [];

        foreach (CarbonPeriod::create($start, $end) as $date) {
            $dates[] = $date->format('Y-m-d');
        }


        // fetch tasks
        $tasks = TaskActivity::with([
            'employee:id,username',
            'managerActivities' => function ($q) use ($start, $end) {
                $q->select('id','task_id','activity_date','status')
                     ->whereBetween('activity_date', [$start, $end]);
            }
        ])
        ->where('user_id', $request->employee_id)
        ->get();

        return response()->json([
            'dates' => $dates,
            'tasks' => $tasks
        ]);
    }

    public function exportViewActivity(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'month'       => 'required|integer|min:1|max:12',
            'year'        => 'required|integer',
        ]);

        return Excel::download(
            new ActivityViewExport(
                $request->employee_id,
                $request->month,
                $request->year
            ),
            'activity-export.xlsx'
        );
    }
}
