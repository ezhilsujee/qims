<?php

// app/Http/Controllers/ProductionEntryController.php

namespace App\Http\Controllers;

use App\Models\ProductionEntry;
use App\Models\Employee;
use App\Models\Project;
use App\Models\SubProject;
use Illuminate\Http\Request;

class ProductionEntryController extends Controller
{
    public function index()
    {
        return view('production.index', [
            'productions' => ProductionEntry::with(['employee','project','subProject'])->get(),
            'employees'   => Employee::all(),
            'projects'    => Project::all(),
            'subProjects'    => SubProject::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'production_date'   => 'required|date',
            'employee_id'       => 'required|exists:employees,id',
            'project_id'        => 'required|exists:projects,id',
            'sub_project_id'    => 'required|exists:sub_projects,id',
            'production_hours'  => 'required|numeric|min:0',
            'remarks'           => 'nullable|string',
        ]);

        ProductionEntry::create($validated);

        return redirect()
            ->route('production.index')
            ->with('success', 'Production entry saved successfully');
    }

    public function edit($id)
    {
        return ProductionEntry::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $entry = ProductionEntry::findOrFail($id);
        $entry->update($request->all());

        return response()->json([
            'message' => 'Production entry updated successfully'
        ]);
    }

    public function destroy($id)
    {
        ProductionEntry::findOrFail($id)->delete();
        return response()->json(['message' => 'Production entry deleted']);
    }
}

