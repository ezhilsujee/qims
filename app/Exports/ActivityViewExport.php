<?php

namespace App\Exports;

use App\Models\TaskActivity;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;


class ActivityViewExport implements FromArray, WithHeadings, ShouldAutoSize, WithEvents, WithTitle
{
    protected $employeeId;
    protected $month;
    protected $year;
    protected $dates = [];
    protected $employeeName = '';

    public function __construct($employeeId, $month, $year)
    {
        $this->employeeId = $employeeId;
        $this->month = $month;
        $this->year = $year;
        $this->employeeName = optional(\App\Models\Employee::find($this->employeeId))->username ?: '';

        $this->prepareDates();
    }

    protected function prepareDates()
    {
        $start = Carbon::create($this->year, $this->month, 1);
        $end   = $start->copy()->endOfMonth();

        // Current month → till today only
        if ($this->month == now()->month && $this->year == now()->year) {
            $end = now();
        }

        foreach (CarbonPeriod::create($start, $end) as $date) {
            $this->dates[] = $date->format('Y-m-d');
        }
    }

    public function headings(): array
    {
        return array_merge(
            ['Related To', 'Description'],
            $this->dates
        );
    }

    public function array(): array
    {
        $rows = [];

        $tasks = TaskActivity::with([
            'employee:id,username',
            'managerActivities' => function ($q) {
                $q->whereYear('activity_date', $this->year)
                  ->whereMonth('activity_date', $this->month);
            }
        ])
        ->where('user_id', $this->employeeId)
        ->get();

        // Store employee name once
        if ($tasks->isNotEmpty()) {
            $this->employeeName = $tasks->first()->employee->username ?? '';
        }

        foreach ($tasks as $task) {

            $statusMap = [];

            foreach ($task->managerActivities as $ma) {
                $dateKey = Carbon::parse($ma->activity_date)->format('Y-m-d');
                $statusMap[$dateKey] = $ma->status;
            }

            $row = [
                $task->related_to ?? '-',
                $task->description ?? '-',
            ];

            foreach ($this->dates as $date) {
                $row[] = $statusMap[$date] ?? '-';
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Excel styling & extra rows
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // 👉 Insert new row at top
                $sheet->insertNewRowBefore(1, 1);

                // 👉 Person In Charge row
                $sheet->setCellValue(
                    'A1',
                    'PERSON IN CHARGE : ' . $this->employeeName
                );

                // Merge across columns
                $lastColumn = $sheet->getHighestColumn();
                $sheet->mergeCells("A1:{$lastColumn}1");

                // Style Person In Charge
                $sheet->getStyle("A1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                ]);

                // 👉 Make headings bold (row 2)
                $sheet->getStyle("A2:{$lastColumn}2")->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                ]);
            }
        ];
    }

    public function title(): string
    {
        $monthName = Carbon::createFromDate(
            (int) $this->year,
            (int) $this->month,
            1
        )->format('F');

        $employee = $this->employeeName ?: 'Activity';

        $title = "{$employee} - {$monthName} {$this->year}";

        // Excel allows max 31 characters
        return mb_substr($title, 0, 31);
    }


}