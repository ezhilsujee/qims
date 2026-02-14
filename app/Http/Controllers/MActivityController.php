<?php

namespace App\Http\Controllers;

use App\Models\ManagerActivity;
use App\Models\TaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Exports\ActivitiesExport;
use Maatwebsite\Excel\Facades\Excel;

class MActivityController extends Controller
{

public function index()
{
    $tasks = TaskActivity::where('user_id', auth()->id())
        ->where('status', 'active') // ✅ ONLY ACTIVE TASKS
        ->select('id', 'related_to', 'description', 'input_field')
        ->orderBy('related_to')
        ->get();

    $today = Carbon::now('Asia/Kolkata')->startOfDay();

    $dates = [];

    // show last 3 days only (same as your UI)
    for ($i = 3; $i >= 1; $i--) {

        $date = $today->copy()->subDays($i);
        $isEditable = false;

        // 🔹 MONDAY SPECIAL CASE
        if ($today->isMonday()) {

            // Allow Saturday & Sunday
            if ($date->isSaturday() || $date->isSunday()) {
                $isEditable = true;
            }

        } else {

            // 🔹 NORMAL DAYS → only yesterday
            if ($date->isSameDay($today->copy()->subDay())) {
                $isEditable = true;
            }
        }

        $dates[] = [
            'date' => $date,
            'is_editable' => $isEditable
        ];
    }

    $activities = ManagerActivity::where('user_id', auth()->id())
        ->get()
        ->mapWithKeys(function ($item) {
            return [
                $item->task_id . '_' .
                Carbon::parse($item->activity_date)->format('Y-m-d') => $item
            ];
        });

    return view('mactivity.index', compact('tasks', 'dates', 'activities'));
}


public function store(Request $request)
{
    $request->validate([
        'task_id' => 'required',
        'user_id' => 'required',
        'activity_date' => 'required|date',
        'status' => 'nullable|string'
    ]);

    ManagerActivity::updateOrCreate(
        [
            'task_id'       => $request->task_id,   // static array key
            'user_id'       => $request->user_id,
            'activity_date' => $request->activity_date
        ],
        [
            'status' => $request->status
        ]
    );

    return response()->json(['success' => true]);
}

}
