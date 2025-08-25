<?php

namespace App\Exports;

use App\Models\BusinessMetric;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LiveExcel implements FromCollection, ShouldAutoSize, WithStyles, WithMapping, WithColumnWidths
{
    protected $date;
    protected $dateHeaderColor;
    protected $headerBgColor;
    protected $dataRowBgColor;
    protected $businessAmountBgColor;
    protected $totalRowBgColor;
    protected $grandTotalBgColor;

    public function __construct(
        $date,
        $dateHeaderColor,
        $headerBgColor,
        $dataRowBgColor,
        $businessAmountBgColor,
        $totalRowBgColor,
        $grandTotalBgColor
    ) {
        $this->date = $date;
        $this->dateHeaderColor = $this->formatColorForExcel($dateHeaderColor);
        $this->headerBgColor = $this->formatColorForExcel($headerBgColor);
        $this->dataRowBgColor = $this->formatColorForExcel($dataRowBgColor);
        $this->businessAmountBgColor = $this->formatColorForExcel($businessAmountBgColor);
        $this->totalRowBgColor = $this->formatColorForExcel($totalRowBgColor);
        $this->grandTotalBgColor = $this->formatColorForExcel($grandTotalBgColor);
    }

    private function formatColorForExcel(string $colorHex): string
    {
        $colorHex = ltrim($colorHex, '#');
        if (strlen($colorHex) === 6) {
            return 'FF' . strtoupper($colorHex);
        } elseif (strlen($colorHex) === 8) {
            return strtoupper($colorHex);
        }
        return 'FFFFFFFF'; 
    }

    
    public function collection()
    {
        
        $allEmployees = Employee::with(['user', 'business' => function ($query) {
            $query->whereDate('created_at', $this->date);
        }])->get();

        $employeesWithBusiness = $allEmployees->map(function ($employee) {
            return [
                'id' => $employee->id,
                'name' => $employee->user->name ?? 'N/A',
                'today_business' => $employee->business->sum('today_business'),
            ];
        })->sortByDesc('today_business')->values();

        $data = new Collection();

        
        $data->push(['DATE : ' . Carbon::parse($this->date)->format('d-m-Y'), '', '', '', '', '', '']);

        
        $data->push(['NO', 'Name', 'Today Bussiness', '', 'NO', 'Name', 'Today Bussiness']);

        
        $half = ceil($employeesWithBusiness->count() / 2);
        $leftColumnEmployees = $employeesWithBusiness->splice(0, $half);
        $rightColumnEmployees = $employeesWithBusiness;

        $maxRows = max($leftColumnEmployees->count(), $rightColumnEmployees->count());

        for ($i = 0; $i < $maxRows; $i++) {
            $row = [];

            
            if (isset($leftColumnEmployees[$i])) {
                $row[] = $i + 1; 
                $row[] = $leftColumnEmployees[$i]['name']; 
                $row[] = $leftColumnEmployees[$i]['today_business']; 
            } else {
                $row[] = ''; 
                $row[] = ''; 
                $row[] = ''; 
            }

            $row[] = ''; 

            
            if (isset($rightColumnEmployees[$i])) {
                $row[] = $i + 1 + $half; 
                $row[] = $rightColumnEmployees[$i]['name']; 
                $row[] = $rightColumnEmployees[$i]['today_business']; 
            } else {
                $row[] = ''; 
                $row[] = ''; 
                $row[] = ''; 
            }
            $data->push($row);
        }

        
        $leftTotal = $leftColumnEmployees->sum('today_business');
        $rightTotal = $rightColumnEmployees->sum('today_business');
        $grandTotal = $leftTotal + $rightTotal;

        
        $data->push(['', 'TOTAL', $leftTotal, '', '', 'TOTAL', $rightTotal]);

        
        
        $data->push([$grandTotal, '', '', '', '', '', '']); 

        return $data;
    }

    
    public function map($row): array
    {
        return $row;
    }

    
    public function styles(Worksheet $sheet)
    {
        
        $dateRow = 1;
        $headerRow = 2;
        $startEmployeeDataRow = 3;

        
        $allEmployeesForCount = Employee::with(['user', 'business' => function ($query) {
            $query->whereDate('created_at', $this->date);
        }])->get();
        $employeesWithBusinessForCount = $allEmployeesForCount->map(function ($employee) {
            return [
                'id' => $employee->id,
                'name' => $employee->user->name ?? 'N/A',
                'today_business' => $employee->business->sum('today_business'),
            ];
        });

        $numEmployeesTotal = $employeesWithBusinessForCount->count();
        $half = ceil($numEmployeesTotal / 2);
        $maxRows = max($half, $numEmployeesTotal - $half);

        $endEmployeeDataRow = $startEmployeeDataRow + $maxRows - 1;

        $totalRow = $endEmployeeDataRow + 1;
        $grandTotalRow = $endEmployeeDataRow + 2;


        

        
        $sheet->mergeCells('A' . $dateRow . ':G' . $dateRow);
        $sheet->getStyle('A' . $dateRow)->applyFromArray([
            'font' => ['bold' => true, 'size' => 18, 'color' => ['argb' => 'FF000000']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $this->dateHeaderColor]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        
        $sheet->getStyle('A' . $headerRow . ':G' . $headerRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $this->headerBgColor]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF000000']]],
        ]);

        
        if ($maxRows > 0) {
            for ($row = $startEmployeeDataRow; $row <= $endEmployeeDataRow; $row++) {
                
                $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                    'font' => ['bold' => true],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF000000']]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $this->dataRowBgColor]]
                ]);

                
                
                if ($sheet->getCell('C' . $row)->getValue() !== null && $sheet->getCell('C' . $row)->getValue() !== '') {
                    $sheet->getStyle('C' . $row)->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $this->businessAmountBgColor]]
                    ]);
                }
                if ($sheet->getCell('G' . $row)->getValue() !== null && $sheet->getCell('G' . $row)->getValue() !== '') {
                    $sheet->getStyle('G' . $row)->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $this->businessAmountBgColor]]
                    ]);
                }
            }
        }

        
        $sheet->getStyle('A' . $totalRow . ':G' . $totalRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FF000000']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $this->totalRowBgColor]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF000000']]],
        ]);
        
        $sheet->getStyle('B' . $totalRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('F' . $totalRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);


        
        $sheet->mergeCells('A' . $grandTotalRow . ':G' . $grandTotalRow); 
        $sheet->getStyle('A' . $grandTotalRow . ':G' . $grandTotalRow)->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FFFFFFFF']], 
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $this->grandTotalBgColor]], 
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF000000']]],
        ]);

        
        $sheet->getStyle('A' . $grandTotalRow)->getNumberFormat()->setFormatCode('#,##0'); 
        $sheet->getStyle('C' . $startEmployeeDataRow . ':C' . $totalRow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('G' . $startEmployeeDataRow . ':G' . $totalRow)->getNumberFormat()->setFormatCode('#,##0');
    }

    
    public function columnWidths(): array
    {
        return [
            'A' => 6,   
            'B' => 20, 
            'C' => 15, 
            'D' => 4,   
            'E' => 6,   
            'F' => 20, 
            'G' => 15, 
        ];
    }
}