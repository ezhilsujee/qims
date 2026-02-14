<?php

namespace App\Http\Controllers;

use App\Models\TaskHistory;
use Illuminate\Support\Facades\Auth;

class TaskHistoryController extends Controller
{
    /**
     * Display a listing of the task history.
     */
    public function index()
    {
        $isAdmin = Auth::guard('web')->check();
        $isEmployee = Auth::guard('employee')->check();
        $employeeId = $isEmployee ? Auth::guard('employee')->id() : null;

        // Fetch all histories for admin, or only own for employee
        $histories = TaskHistory::with(['employee', 'performedBy', 'task'])
            ->when($isEmployee, function ($query) use ($employeeId) {
                return $query->where('employee_id', $employeeId);
            })
            ->latest()
            ->get();

        return view('task.history', compact('histories', 'isAdmin', 'isEmployee', 'employeeId'));
    }
}
