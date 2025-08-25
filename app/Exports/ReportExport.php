<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportExport implements FromCollection, WithHeadings, WithStyles, WithEvents
{
    private $daysInMonth;
    private $monthName;
    private $standardDailyWorkingHours;
    private $employeesData;
    private $officeStartTime;

    public function __construct(array $employeesData, int $daysInMonth, string $monthName, float $standardDailyWorkingHours, Carbon $officeStartTime)
    {
        $this->employeesData = $employeesData;
        $this->daysInMonth = $daysInMonth;
        $this->monthName = $monthName;
        $this->standardDailyWorkingHours = $standardDailyWorkingHours;
        $this->officeStartTime = $officeStartTime;
    }

    public function collection(): Collection
    {
        $data = collect();

        $dataLastColumnIndex = 1 + $this->daysInMonth;

        $legendRow = [
            'Attended:',
            '✔',
            '',
            'SUNDAY:',
            'S',
            '',
            'ABSENT:',
            'A',
            '',
            
            'LATE:',
            'L'
        ];

        
        $legendRow = array_pad($legendRow, $dataLastColumnIndex, '');
        $data->push($legendRow);

        $data->push(array_fill(0, $dataLastColumnIndex, '')); 

        $monthAndDatesRow = [$this->monthName];
        for ($i = 1; $i <= $this->daysInMonth; $i++) {
            $monthAndDatesRow[] = $i;
        }
        $monthAndDatesRow = array_pad($monthAndDatesRow, $dataLastColumnIndex, '');
        $data->push($monthAndDatesRow);

        foreach ($this->employeesData as $employee) {
            $employeeAttendanceRow = [$employee['name']];

            
            
            $stats = $this->calculateAttendanceStats($employee['attendance'], $employee['duration_paid']);

            
            
            $displayAttendance = [];
            foreach ($employee['attendance'] as $status) {
                $displayAttendance[] = ($status === 'H') ? '✔' : $status;
            }

            $employeeAttendanceRow = array_merge($employeeAttendanceRow, array_slice($displayAttendance, 0, $this->daysInMonth));
            

            $employeeAttendanceRow = array_pad($employeeAttendanceRow, $dataLastColumnIndex, '');
            $data->push($employeeAttendanceRow);

            $inTimeRow = ['IN TIME'];
            $inTimeRow = array_merge($inTimeRow, array_slice($employee['in_time'], 0, $this->daysInMonth));
            $inTimeRow = array_pad($inTimeRow, $dataLastColumnIndex, '');
            $data->push($inTimeRow);

            $outTimeRow = ['OUT TIME'];
            $outTimeRow = array_merge($outTimeRow, array_slice($employee['out_time'], 0, $this->daysInMonth));
            $outTimeRow = array_pad($outTimeRow, $dataLastColumnIndex, '');
            $data->push($outTimeRow);

            $durationPaidRow = ['DURATION PAID'];
            $durationPaidRow = array_merge($durationPaidRow, array_slice($employee['duration_paid'], 0, $this->daysInMonth));
            $durationPaidRow = array_pad($durationPaidRow, $dataLastColumnIndex, '');
            $data->push($durationPaidRow);

            $lateByRow = ['LATE BY'];
            $lateByCalculated = [];
            foreach (array_slice($employee['in_time'], 0, $this->daysInMonth) as $inTime) {
                $lateByCalculated[] = $this->calculateLateMinutes($inTime);
            }
            $lateByRow = array_merge($lateByRow, $lateByCalculated);
            $lateByRow = array_pad($lateByRow, $dataLastColumnIndex, '');
            $data->push($lateByRow);

            
            $statisticsString = 'Statistics : ' .
                'Attended: ' . $stats['attended'] . ' | ' .
                'SUNDAY: ' . $stats['sunday'] . ' | ' .
                'ABSENT: ' . $stats['absent'] . ' | ' .
                'HALF DAY: ' . $stats['half_day'] . ' | ' . 
                'LATE: ' . $stats['late'] . ' | ' .
                'Working Hours: ' . $stats['working_hours'] . ' | ';

            $employeeStatisticsRow = [$statisticsString];
            $employeeStatisticsRow = array_pad($employeeStatisticsRow, $dataLastColumnIndex, '');
            $data->push($employeeStatisticsRow);
        }

        return $data;
    }

    public function headings(): array
    {
        return [];
    }

    public function styles(Worksheet $sheet)
    {
        $headerBgColor = 'FF1A5276';
        $labelBgColor = 'FFE0F2F7';

        $styles = [];

        $dataLastColumnIndex = 1 + $this->daysInMonth;
        $dataLastColumnLetter = Coordinate::stringFromColumnIndex($dataLastColumnIndex);

        
        $sheet->mergeCells('A1:B1'); 
        $sheet->mergeCells('D1:E1'); 
        $sheet->mergeCells('G1:H1'); 
        $sheet->mergeCells('J1:K1'); 
        

        
        $sheet->getStyle('A1')->applyFromArray($this->getLegendStyle('#4472C4', '#FFFFFF')); 
        $sheet->getStyle('D1')->applyFromArray($this->getLegendStyle('#7030A0', '#FFFFFF')); 
        $sheet->getStyle('G1')->applyFromArray($this->getLegendStyle('#ED7D31', '#FFFFFF')); 
        $sheet->getStyle('J1')->applyFromArray($this->getLegendStyle('#FF0000', '#FFFFFF')); 

        
        $sheet->getStyle('A3:' . $dataLastColumnLetter . '3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => $headerBgColor],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ]);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);


        $currentRow = 4;
        foreach ($this->employeesData as $employee) {
            $nameRow = $currentRow;
            $inTimeRow = $currentRow + 1;
            $outTimeRow = $currentRow + 2;
            $durationPaidRow = $currentRow + 3;
            $lateByRow = $currentRow + 4;
            $statsRow = $currentRow + 5;

            
            $sheet->getStyle('A' . $nameRow)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => $headerBgColor],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            
            
            
            $displayAttendanceForStyling = [];
            foreach ($employee['attendance'] as $status) {
                $displayAttendanceForStyling[] = ($status === 'H') ? '✔' : $status;
            }

            for ($colIndex = 0; $colIndex < $this->daysInMonth; $colIndex++) {
                $cell = Coordinate::stringFromColumnIndex(2 + $colIndex) . $nameRow;
                $status = $displayAttendanceForStyling[$colIndex]; 
                $style = [];
                switch ($status) {
                    case 'S':
                        $style = [
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF7030A0']],
                            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                        ];
                        break;
                    case 'A':
                        $style = [
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFED7D31']],
                            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                        ];
                        break;
                    case '✔':
                        $style = ['fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4472C4']]];
                        break;
                    case 'L':
                        $style = [
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFF0000']],
                            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                        ];
                        break;
                }
                if (!empty($style)) {
                    $sheet->getStyle($cell)->applyFromArray($style);
                }
                $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            }

            
            $sheet->getStyle('A' . $inTimeRow . ':A' . $statsRow)->applyFromArray([
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => $labelBgColor],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            
            $sheet->getStyle('B' . $inTimeRow . ':' . $dataLastColumnLetter . $inTimeRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('B' . $outTimeRow . ':' . $dataLastColumnLetter . $outTimeRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('B' . $durationPaidRow . ':' . $dataLastColumnLetter . $durationPaidRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('B' . $lateByRow . ':' . $dataLastColumnLetter . $lateByRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);


            
            $lateByData = $employee['in_time'];
            for ($colIndex = 0; $colIndex < $this->daysInMonth; $colIndex++) {
                $cell = Coordinate::stringFromColumnIndex(2 + $colIndex) . $lateByRow;
                $lateMinutes = $this->calculateLateMinutes($lateByData[$colIndex], true);
                if ($lateMinutes > 0) {
                    $sheet->getStyle($cell)->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['argb' => 'FFFF0000'],
                        ],
                    ]);
                }
                $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            }

            
            $sheet->mergeCells('A' . $statsRow . ':' . $dataLastColumnLetter . $statsRow);
            $sheet->getStyle('A' . $statsRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER);

            $currentRow += 6;
        }

        return $styles;
    }

    private function getLegendStyle($bgColor, $fontColor): array
    {
        return [
            'font' => ['bold' => true, 'color' => ['argb' => str_replace('#', 'FF', $fontColor)]],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => str_replace('#', 'FF', $bgColor)],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
    }

    private function calculateLateMinutes($inTime, $returnRawMinutes = false)
    {
        if ($inTime === '00:00:00' || is_null($inTime) || $inTime === '-') {
            return $returnRawMinutes ? 0 : '';
        }

        try {
            $standardStartTime = $this->officeStartTime;
            $actualInTime = Carbon::createFromTimeString($inTime);

            if ($actualInTime->greaterThan($standardStartTime)) {
                $lateMinutes = $actualInTime->diffInMinutes($standardStartTime);
                return $returnRawMinutes ? $lateMinutes : $lateMinutes . 'm';
            }
        } catch (\Exception $e) {
            return $returnRawMinutes ? 0 : '';
        }

        return $returnRawMinutes ? 0 : '';
    }

    
    private function calculateAttendanceStats(array $attendance, array $durationPaid): array
    {
        $attended = 0;
        $sunday = 0;
        $absent = 0;
        $halfDay = 0; 
        $late = 0;
        $totalDurationPaidSeconds = 0;

        foreach ($attendance as $index => $status) {
            switch ($status) {
                case '✔': 
                    $attended++;
                    $totalDurationPaidSeconds += $this->timeToSeconds($durationPaid[$index]);
                    break;
                case 'S': 
                    $sunday++;
                    break;
                case 'A': 
                    $absent++;
                    break;
                case 'L': 
                    $late++;
                    $attended++; 
                    $totalDurationPaidSeconds += $this->timeToSeconds($durationPaid[$index]);
                    break;
                case 'H': 
                    $halfDay++;
                    
                    
                    
                    $attended++; 
                    $totalDurationPaidSeconds += $this->timeToSeconds($durationPaid[$index]); 
                    break;
            }
        }

        
        
        
        
        $workingDays = $attended; 

        $standardHours = floor($this->standardDailyWorkingHours);
        $standardMinutes = ($this->standardDailyWorkingHours - $standardHours) * 60; 
        $standardDailyWorkingSeconds = ($standardHours * 3600) + ($standardMinutes * 60);

        $totalExpectedHoursSeconds = $workingDays * $standardDailyWorkingSeconds;

        return [
            'attended' => $attended,
            'sunday' => $sunday,
            'absent' => $absent,
            'half_day' => $halfDay, 
            'late' => $late,
            'working_hours' => $this->secondsToTime($totalDurationPaidSeconds),
            'total_expected_hours' => $this->secondsToTime($totalExpectedHoursSeconds),
        ];
    }

    private function timeToSeconds(string $time): int
    {
        if ($time === '0' || $time === '00:00:00' || is_null($time) || $time === '') {
            return 0;
        }
        $parts = explode(':', $time);
        if (count($parts) >= 2) {
            return (int) $parts[0] * 3600 + (int) $parts[1] * 60 + (count($parts) === 3 ? (int) $parts[2] : 0);
        }
        return 0;
    }

    private function secondsToTime(int $seconds): string
    {
        if ($seconds < 0) {
            $seconds = 0;
        }
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $dataLastColumnIndex = 1 + $this->daysInMonth;
                $dataLastColumnLetter = Coordinate::stringFromColumnIndex($dataLastColumnIndex);

                $sheet->getRowDimension(1)->setRowHeight(25);
                $sheet->getRowDimension(2)->setRowHeight(15);
                $sheet->getRowDimension(3)->setRowHeight(30);

                $currentRow = 4;
                foreach ($this->employeesData as $employee) {
                    $sheet->getRowDimension($currentRow)->setRowHeight(25);
                    $sheet->getRowDimension($currentRow + 1)->setRowHeight(20);
                    $sheet->getRowDimension($currentRow + 2)->setRowHeight(20);
                    $sheet->getRowDimension($currentRow + 3)->setRowHeight(20);
                    $sheet->getRowDimension($currentRow + 4)->setRowHeight(20);
                    $sheet->getRowDimension($currentRow + 5)->setRowHeight(25);
                    $currentRow += 6;
                }

                $sheet->getStyle('A1:' . $sheet->getHighestColumn() . $sheet->getHighestRow())
                    ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                $sheet->getColumnDimension('A')->setAutoSize(true);

                
                $sheet->getColumnDimension('B')->setWidth(5);
                $sheet->getColumnDimension('E')->setWidth(5);
                $sheet->getColumnDimension('H')->setWidth(5);
                $sheet->getColumnDimension('K')->setWidth(5); 

                $sheet->getColumnDimension('C')->setWidth(2);
                $sheet->getColumnDimension('F')->setWidth(2);
                $sheet->getColumnDimension('I')->setWidth(2);
                $sheet->getColumnDimension('L')->setWidth(2); 

                for ($colIndex = 2; $colIndex <= $dataLastColumnIndex; $colIndex++) {
                    $columnLetter = Coordinate::stringFromColumnIndex($colIndex);
                    $sheet->getColumnDimension($columnLetter)->setWidth(7);
                }

                $sheet->getStyle('B1:' . $dataLastColumnLetter . $sheet->getHighestRow())
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('G1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('J1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT); 

                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->getStyle('A1:' . $dataLastColumnLetter . $sheet->getHighestRow())
                    ->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            },
        ];
    }
}