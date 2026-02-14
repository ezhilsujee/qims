<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

class AutoMarkAttendance extends Command
{
    // Command signature
    protected $signature = 'attendance:auto-mark';

    // Command description
    protected $description = 'Automatically mark attendance for employees based on active shifts';

    public function handle()
    {
        $today = Carbon::today()->toDateString();

        // System user ID for created_by and updated_by
        // $systemUserId = 1;

        // Get all employees with their active shift
        $employees = Employee::with('activeShift')->get();

        foreach ($employees as $employee) {

            // Skip if attendance already exists for today
            $exists = Attendance::where('employee_id', $employee->id)
                                ->where('date', $today)
                                ->exists();
            if ($exists) continue;

            // If employee has active shift, get its ID, else null
            $shiftId = $employee->activeShift ? $employee->activeShift->id : null;

            // Create attendance record
            Attendance::create([
                'employee_id' => $employee->id,
                'shift_allocation_id' => $shiftId,
                'date' => $today,
                'status' => 'present',
                // 'created_by' => $systemUserId,
                // 'updated_by' => $systemUserId,
            ]);
        }

        $this->info('Attendance marked successfully for today.');
    }
}
