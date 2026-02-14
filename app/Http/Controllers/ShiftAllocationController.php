<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;
use App\Models\Employee;
use App\Models\MCompany;
use App\Models\Department;
use App\Models\ShiftAllocation;

class ShiftAllocationController extends Controller
{
    // Index page
    public function index()
    {
        $companies = MCompany::all();
        $departments = Department::all();
        $shifts = Shift::where('status','active')->orderBy('shift_name')->get();

        return view('shift_allocation.index', compact('companies','departments','shifts'));
    }

    // Load employees & their shift allocations
    public function loadEmployees(Request $request)
    {
        $request->validate([
            'company_id'=>'nullable|exists:mcompanies,id',
            'department_id'=>'nullable|exists:departments,id',
            'date'=>'required|date',
        ]);

        $query = Employee::query();
        if($request->company_id) $query->where('company_id',$request->company_id);
        if($request->department_id) $query->where('department_id',$request->department_id);

        $employees = $query->get();

        $allocations = ShiftAllocation::with('shift')
            ->whereIn('employee_id', $employees->pluck('id'))
            ->where('date', $request->date)
            ->get()
            ->keyBy('employee_id');

        $data = $employees->map(function($emp) use ($allocations){
            return [
                'id' => $emp->id,
                'employee_code' => $emp->employee_id,
                'name' => trim($emp->first_name.' '.$emp->last_name),
                'shift_name' => $allocations[$emp->id]->shift->shift_name ?? null,
            ];
        });

        return response()->json($data);
    }

    // Store multiple allocations
    public function store(Request $request)
    {
        $request->validate([
            'employee_ids'=>'required|array',
            'shift_id'=>'required|exists:shifts,id',
            'date'=>'required|date',
            'company_id'=>'nullable|exists:mcompanies,id',
            'department_id'=>'nullable|exists:departments,id',
        ]);

        foreach($request->employee_ids as $empId){
            ShiftAllocation::updateOrCreate(
                ['employee_id'=>$empId, 'date'=>$request->date],
                [
                    'shift_id'=>$request->shift_id,
                    'company_id'=>$request->company_id,
                    'department_id'=>$request->department_id,
                ]
            );
        }

        return redirect()->back()->with('success','Shift allocation saved successfully.');
    }

    // Fetch allocation for edit modal
    public function editAllocation(Request $request)
    {
        $request->validate([
            'employee_id'=>'required|exists:employees,id',
            'date'=>'required|date',
        ]);

        $allocation = ShiftAllocation::where('employee_id',$request->employee_id)
                        ->where('date',$request->date)
                        ->first();

        $shifts = Shift::where('status','active')->orderBy('shift_name')->get();

        return response()->json([
            'allocation' => $allocation,
            'shifts' => $shifts,
        ]);
    }

    // Update allocation (AJAX)
    public function updateAllocation(Request $request)
    {
        $request->validate([
            'employee_id'=>'required|exists:employees,id',
            'date'=>'required|date',
            'shift_id'=>'required|exists:shifts,id',
            'company_id'=>'nullable|exists:mcompanies,id',
            'department_id'=>'nullable|exists:departments,id',
        ]);

        $allocation = ShiftAllocation::updateOrCreate(
            ['employee_id'=>$request->employee_id,'date'=>$request->date],
            [
                'shift_id'=>$request->shift_id,
                'company_id'=>$request->company_id,
                'department_id'=>$request->department_id,
            ]
        );

        return response()->json(['success'=>true,'shift_name'=>$allocation->shift->shift_name]);
    }

    // Delete allocation (AJAX)
    public function deleteAllocation(Request $request)
    {
        $request->validate([
            'employee_id'=>'required|exists:employees,id',
            'date'=>'required|date',
        ]);

        $allocation = ShiftAllocation::where('employee_id',$request->employee_id)
                        ->where('date',$request->date)
                        ->first();

        if($allocation) $allocation->delete();

        return response()->json(['success'=>true]);
    }
}
