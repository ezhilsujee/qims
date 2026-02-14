<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Yard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    private const STATUSES = [
        'Not Yet Started',
        'In Progress',
        'On Hold',
        'Pending',
        'Completed',
        'Canceled',
    ];

    public function index()
    {
        $projectsQuery = Project::with([
            'subProjects', 'client', 'yard', 'representative', 'members'
        ])->latest();

        if (!Auth::guard('web')->check()) {
            $projectsQuery->where('representative_id', Auth::guard('employee')->id());
        }

        $projects = $projectsQuery->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $clients = Client::all();
        $employees = Employee::all();
        $yards = [];
        return view('projects.create', compact('clients', 'employees', 'yards'));
    }

    public function store(Request $request)
{
    $request->validate([
        'project_code' => 'required|unique:projects,project_code',
        'name' => 'required',
        'description' => 'nullable|string',
        'client_id' => 'required|exists:clients,id',
        'yard_id' => 'nullable|exists:yards,id',
        'representative_id' => 'nullable|exists:employees,id',
        'work_order_no' => 'nullable|string|max:100',
        'work_order_date' => 'nullable|date',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date',
        'status' => 'required|in:Not Yet Started,In Progress,On Hold,Pending,Completed,Canceled',
        'sub_projects' => 'nullable|array',
        'sub_projects.*.sub_project_code' => 'nullable|string',
        'sub_projects.*.name' => 'nullable|string',
        'sub_projects.*.line_no' => 'nullable|integer',
        'sub_projects.*.qty' => 'nullable|numeric|min:0',
        'sub_projects.*.uom' => 'nullable|string|max:50',
        'sub_projects.*.unit_price' => 'nullable|numeric|min:0',
        'members_input' => 'nullable|string',
        'leaders_input' => 'nullable|string',
        'project_managers_input' => 'nullable|string',
    ]);

    DB::transaction(function () use ($request) {

        $project = Project::create([
            'project_code'       => $request->project_code,
            'name'               => $request->name,
            'description'        => $request->description,
            'client_id'          => $request->client_id,
            'yard_id'            => $request->yard_id,
            'representative_id'  => $request->representative_id,
            'work_order_no'      => $request->work_order_no,
            'work_order_date'    => $request->work_order_date,
            'start_date'         => $request->start_date,
            'end_date'           => $request->end_date,
            'status'             => $request->status,
        ]);

        // Sub Projects
        if ($request->filled('sub_projects')) {
            foreach ($request->sub_projects as $sub) {
                if (empty($sub['sub_project_code'])) continue;
                $sub['amount'] = ($sub['qty'] ?? 0) * ($sub['unit_price'] ?? 0);
                $project->subProjects()->create($sub);
            }
        }

        // Sync Members, Leaders, Managers
        $project->members()->sync([]); // clear pivot first

        if ($request->filled('members_input')) {
            $members = array_map('trim', explode(',', $request->members_input));
            $memberIds = Employee::whereIn('username', $members)->pluck('id')->toArray();
            $project->members()->syncWithPivotValues($memberIds, ['role' => 'Employee']);
        }

        if ($request->filled('leaders_input')) {
            $leaders = array_map('trim', explode(',', $request->leaders_input));
            $leaderIds = Employee::whereIn('username', $leaders)->pluck('id')->toArray();
            $project->members()->syncWithPivotValues($leaderIds, ['role' => 'Supervisor'], false);
        }

        if ($request->filled('project_managers_input')) {
            $managers = array_map('trim', explode(',', $request->project_managers_input));
            $managerIds = Employee::whereIn('username', $managers)->pluck('id')->toArray();
            $project->members()->syncWithPivotValues($managerIds, ['role' => 'SManager'], false);
        }

    });

    return redirect()->route('projects.index')->with('success', 'Project created successfully.');
}

    public function show(Project $project)
    {
        $project->load(['subProjects','client','yard','representative','members']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $project->load(['subProjects','client','yard','representative','members']);
        $clients = Client::all();
        $employees = Employee::all();
        $yards = Yard::where('client_id', $project->client_id)->get();
        return view('projects.edit', compact('project','clients','employees','yards'));
    }

    public function update(Request $request, Project $project)
{
    $request->validate([
        'project_code' => 'required|unique:projects,project_code,' . $project->id,
        'name' => 'required',
        'description' => 'nullable|string',
        'client_id' => 'required|exists:clients,id',
        'yard_id' => 'nullable|exists:yards,id',
        'representative_id' => 'nullable|exists:employees,id',
        'work_order_no' => 'nullable|string|max:100',
        'work_order_date' => 'nullable|date',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date',
        'status' => 'required|in:Not Yet Started,In Progress,On Hold,Pending,Completed,Canceled',
        'sub_projects' => 'nullable|array',
        'sub_projects.*.sub_project_code' => 'nullable|string',
        'sub_projects.*.name' => 'nullable|string',
        'sub_projects.*.line_no' => 'nullable|integer',
        'sub_projects.*.qty' => 'nullable|numeric|min:0',
        'sub_projects.*.uom' => 'nullable|string|max:50',
        'sub_projects.*.unit_price' => 'nullable|numeric|min:0',
        'members_input' => 'nullable|string',
        'leaders_input' => 'nullable|string',
        'project_managers_input' => 'nullable|string',
    ]);

    DB::transaction(function () use ($request, $project) {

        // Update project details
        $project->update([
            'project_code'       => $request->project_code,
            'name'               => $request->name,
            'description'        => $request->description,
            'client_id'          => $request->client_id,
            'yard_id'            => $request->yard_id,
            'representative_id'  => $request->representative_id,
            'work_order_no'      => $request->work_order_no,
            'work_order_date'    => $request->work_order_date,
            'start_date'         => $request->start_date,
            'end_date'           => $request->end_date,
            'status'             => $request->status,
        ]);

        // Reset sub projects
        $project->subProjects()->delete();
        if ($request->filled('sub_projects')) {
            foreach ($request->sub_projects as $sub) {
                if (empty($sub['sub_project_code'])) continue;
                $sub['amount'] = ($sub['qty'] ?? 0) * ($sub['unit_price'] ?? 0);
                $project->subProjects()->create($sub);
            }
        }

        // Sync Members, Leaders, Managers
        $project->members()->sync([]); // clear pivot first

        if ($request->filled('members_input')) {
            $members = array_map('trim', explode(',', $request->members_input));
            $memberIds = Employee::whereIn('name', $members)->pluck('id')->toArray();
            $project->members()->syncWithPivotValues($memberIds, ['user_role' => 'Employee']);
        }

        if ($request->filled('leaders_input')) {
            $leaders = array_map('trim', explode(',', $request->leaders_input));
            $leaderIds = Employee::whereIn('name', $leaders)->pluck('id')->toArray();
            $project->members()->syncWithPivotValues($leaderIds, ['user_role' => 'Supervisor'], false);
        }

        if ($request->filled('project_managers_input')) {
            $managers = array_map('trim', explode(',', $request->project_managers_input));
            $managerIds = Employee::whereIn('name', $managers)->pluck('id')->toArray();
            $project->members()->syncWithPivotValues($managerIds, ['user_role' => 'SManager'], false);
        }

    });

    return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
}

    public function markCompleted(Project $project)
    {
        $project->update(['status' => 'Completed']);
        return redirect()->route('projects.index')->with('success', 'Project marked as Completed.');
    }

    public function destroy(Project $project)
    {
        try {
            $project->delete();
            return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()->route('projects.index')
                    ->with('error', 'Cannot delete this project. Production entries already exist.');
            }
            throw $e;
        }
    }

    public function yardsByClient(Request $request)
    {
        $yards = $request->client_id
            ? Yard::where('client_id', $request->client_id)->get(['id','yard_name'])
            : collect();

        return response()->json($yards);
    }
}
