<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class AttendanceReportExport implements FromArray, WithStyles, WithTitle, WithHeadings
{
    protected $month;
    protected $employees;

    public function __construct($month, $employees)
    {
        $this->month = Carbon::parse($month);
        $this->employees = $employees;
    }

    public function array(): array
    {
        $daysInMonth = $this->month->daysInMonth;
        $start = $this->month->copy()->startOfMonth();

        $headings = ['Employee Name', 'In Time', 'Out Time', 'Duration', 'Late By'];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $headings[] = $i;
        }
        $headings[] = 'Statistics';

        $data = [];

        foreach ($this->employees as $employee) {
            $row = [
                $employee->name,
                '', '', '', '' // optional: first day in/out/duration
            ];

            for ($i = 1; $i <= $daysInMonth; $i++) {
                $date = $start->copy()->addDays($i - 1);
                $attendance = $employee->attendances->where('date', $date->toDateString())->first();

                if ($attendance) {
                    $status = match ($attendance->status) {
                        'present' => '✔',
                        'absent' => '❌',
                        'late' => '🕓',
                        'half' => '⬛',
                        default => '',
                    };
                } elseif ($date->isSunday()) {
                    $status = '🟠';
                } else {
                    $status = '';
                }

                $row[] = $status;
            }

            // Simple statistics
            $stats = "Attended: " . $employee->attendances->where('status', 'present')->count();
            $stats .= ", A: " . $employee->attendances->where('status', 'absent')->count();
            $stats .= ", Sunday: " . $start->copy()->daysUntil($start->copy()->endOfMonth())->filter(fn($d) => $d->isSunday())->count();

            $row[] = $stats;

            $data[] = $row;
        }

        return [$headings, ...$data];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Month name top left
            'A1' => ['font' => ['bold' => true, 'size' => 14]],
            // Headings
            2 => ['font' => ['bold' => true], 'alignment' => ['horizontal' => 'center']],
        ];
    }

    public function title(): string
    {
        return $this->month->format('F');
    }

    public function headings(): array
    {
        return []; // already manually added in array()
    }
}
