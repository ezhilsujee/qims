<?php

namespace App\Exports;

use App\Models\TaskActivity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TActivitiesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return TaskActivity::with(['employee'])->get();
    }

   public function headings(): array
{
    return [
        'S.No',
        'Employee',
        'Related to',
        'Description',
    ];
}

   public function map($item): array
{
   static $slno = 1;

    return [
        $slno++, // ✅ SL No


        $item->employee->username ?? '-',

        
        $item->related_to?? '-',

        // Accompanied
        $item->description ?? '-',

      
    ];
}

}