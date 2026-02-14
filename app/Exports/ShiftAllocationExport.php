<?php

namespace App\Exports;

use App\Models\ShiftAllocation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ShiftAllocationExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        return ShiftAllocation::with([
                'employee',
                'company',
                'department',
                'shift'
            ])
            ->when($this->request->company_id, function ($q) {
                $q->where('company_id', $this->request->company_id);
            })
            ->when($this->request->shift_id, function ($q) {
                $q->where('shift_id', $this->request->shift_id);
            })
            ->when(
                $this->request->from_date && $this->request->to_date,
                function ($q) {
                    $q->whereBetween('effective_date', [
                        $this->request->from_date,
                        $this->request->to_date
                    ]);
                }
            )
            ->orderBy('effective_date')
            ->get()
            ->map(function ($row) {
                return [
                    $row->employee->employee_id ?? '',
                    $row->employee->name ?? '',
                    $row->company->name ?? '',
                    $row->department->name ?? '',
                    $row->shift->shift_name ?? '',
                    $row->shift->in_time . ' - ' . $row->shift->out_time,
                    $row->effective_date,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Employee Code',
            'Employee Name',
            'Company',
            'Department',
            'Shift',
            'Shift Time',
            'Effective Date',
        ];
    }
}

