<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\TaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Exports\TActivitiesExport;
use Maatwebsite\Excel\Facades\Excel;

class TActivityController extends Controller
{
    public function index()
    {
        $activity = TaskActivity::with('employee')->get();
        $employees = Employee::with(['mcompany', 'department', 'designation'])
    ->whereHas('mcompany', function ($q) {
        $q->where('name', 'LIKE', 'Quality%');
    })
    ->whereHas('designation', function ($q) {
        $q->where('name', 'LIKE', '%Manager%');
    })
    ->get();
        return view('tactivity.index', compact('employees','activity'));
    }

  public function store(Request $request)
    {
        // 🧾 Validation rules
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|string|max:255',
            'related_to' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'input_field' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        // ❌ Validation Failed
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // 💾 Store Employee Data
        $employee = TaskActivity::create([
            'user_id' => $request->user_id,
            'related_to' => $request->related_to,
            'description' => $request->description,
            'input_field' => $request->input_field,
            'status' => $request->status,
        ]);

        // ✅ Success Response
        return response()->json([
            'status' => true,
            'success' => 'Task Activity has been successfully added!',
            'employee' => $employee
        ]);
    }


public function edit($id)
{
    $task = TaskActivity::with('employee')->findOrFail($id);

    return response()->json([
        'status' => true,
        'data' => $task
    ]);
}


public function update(Request $request, $id)
{
    $employee = TaskActivity::findOrFail($id);

    $request->validate([
        'user_id' => 'required|string|max:255',
            'related_to' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'input_field' => 'required|string',
            'status' => 'required|in:active,inactive',
    ]);

    // Convert date
  

    // Update all fields
    $employee->update([
       'user_id' => $request->user_id,
            'related_to' => $request->related_to,
            'description' => $request->description,
            'input_field' => $request->input_field,
            'status' => $request->status,
    ]);

    return response()->json(['success' => 'Task activity updated successfully!']);
}

public function exportExcel()
{
    return Excel::download(new TActivitiesExport, 'taskactivities.xlsx');
}
}
