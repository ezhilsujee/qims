<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;
use Carbon\Carbon;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::orderBy('id', 'desc')->get();
        return view('shifts.index', compact('shifts'));
    }

   private function calculateHours($in_time, $out_time, $break_hours = 1)
{
    $in  = Carbon::parse($in_time);  // handles 'HH:MM' or 'HH:MM:SS'
    $out = Carbon::parse($out_time);

    // Handle night shift safely (NO mutation bug)
    if ($out->lte($in)) {
        $out = $out->copy()->addDay();
    }

    // Correct diff calculation
    $totalMinutes = $in->diffInMinutes($out);
    $totalMinutes -= ($break_hours * 60);

    $totalMinutes = max($totalMinutes, 0);

    $totalHours = round($totalMinutes / 60, 2);

    return [
        'normal_hours' => min($totalHours, 8),
        'ot_hours'     => max($totalHours - 8, 0),
    ];
}


   public function store(Request $request)
{
    // ✅ Validation
    $validated = $request->validate([
        'shift_name' => 'required|string|max:255',
        'shift_type' => 'required|in:day,night',
        'in_time' => 'required|date_format:H:i',
        'out_time' => 'required|date_format:H:i',
        'break_hours' => 'nullable|numeric|min:0',
        'half_day_cutoff_time' => 'required|date_format:H:i',
        'status' => 'required|in:Active,Inactive',
    ]);

    // ✅ Default break hour
    $breakHours = $validated['break_hours'] ?? 1;

    // ✅ Calculate hours
    $hours = $this->calculateHours(
        $validated['in_time'],
        $validated['out_time'],
        $breakHours
    );

    // ✅ Force safe values
    $validated['break_hours']  = $breakHours;
    $validated['normal_hours'] = round($hours['normal_hours'], 2);
    $validated['ot_hours']     = round($hours['ot_hours'], 2);

    // ✅ Save
    Shift::create($validated);

    return redirect()
        ->route('shifts.index')
        ->with('success', 'Shift created successfully');
}


        public function edit(Shift $shift)
        {
            return response()->json($shift);
        }

    public function update(Request $request, Shift $shift)
    {
        // ✅ Validation
        $request->validate([
            'shift_name' => 'required|string|max:255',
            'shift_type' => 'required|in:day,night',
            'in_time' => 'required',
            'out_time' => 'required',
            'break_hours' => 'nullable|numeric|min:0',
            'half_day_cutoff_time' => 'required',
            'status' => 'required|in:Active,Inactive',
        ]);

        $break_hours = $request->break_hours ?? 1;

        $hours = $this->calculateHours($request->in_time, $request->out_time, $break_hours);

        $shift->update([
            'shift_name' => $request->shift_name,
            'shift_type' => $request->shift_type,
            'in_time' => $request->in_time,
            'out_time' => $request->out_time,
            'break_hours' => $break_hours,
            'half_day_cutoff_time' => $request->half_day_cutoff_time,
            'status' => $request->status,
            'normal_hours' => $hours['normal_hours'],
            'ot_hours' => $hours['ot_hours'],
        ]);

        return redirect()->route('shifts.index')->with('success', 'Shift updated successfully');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return redirect()->route('shifts.index')->with('success', 'Shift deleted successfully');
    }
}
