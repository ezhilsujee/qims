<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shift;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        Shift::insert([
            [
                'shift_name' => 'General Shift',
                'total_hours' => 10,
                'mandatory_hours' => 8,
                'in_time' => '09:00:00',
                'out_time' => '18:00:00',
                'normal_hours' => 8,
                'ot_hours' => null,
                'break_hours' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shift_name' => 'Morning Shift',
                'total_hours' => 11,
                'mandatory_hours' => 10,
                'in_time' => '08:00:00',
                'out_time' => '19:00:00',
                'normal_hours' => 8,
                'ot_hours' => 2,
                'break_hours' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shift_name' => 'Night Shift',
                'total_hours' => 11,
                'mandatory_hours' => 10,
                'in_time' => '20:00:00',
                'out_time' => '06:00:00',
                'normal_hours' => 8,
                'ot_hours' => 2,
                'break_hours' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shift_name' => 'Supply Worker Shift',
                'total_hours' => 8,
                'mandatory_hours' => 10,
                'in_time' => '08:00:00',
                'out_time' => '19:00:00',
                'normal_hours' => 8,
                'ot_hours' => 2,
                'break_hours' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
