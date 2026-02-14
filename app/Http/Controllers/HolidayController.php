<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::orderBy('holiday_date')->get();
        return view('holidays.index', compact('holidays'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'holiday_date' => 'required|date',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        Holiday::create($request->all());

          $data['status'] = $request->has('status') ? 1 : 0;

        return redirect()->back()->with('success', 'Holiday added successfully');
    }

    public function update(Request $request, Holiday $holiday)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'holiday_date' => 'required|date',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $holiday->update($request->all());

           $data['status'] = $request->has('status') ? 1 : 0;


        return redirect()->back()->with('success', 'Holiday updated successfully');
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();
        return redirect()->back()->with('success', 'Holiday deleted successfully');
    }
}