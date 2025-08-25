<?php

namespace App\Livewire;

use App\Exports\ReportExport;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\OfficeTimeTable;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class Report extends Component
{
    use WithPagination;

    public $month;

    public $currentReportDaysCount;
    public $currentReportMonthName;

    private $derivedStartDate;
    private $derivedEndDate;

    public $standardDailyWorkingHours = 8;
    public $officeStartTime;

    protected $paginationTheme = 'tailwind';

    
    public function mount()
    {
        $now = Carbon::now();

        
        $this->month = $now->format('Y-m');

        
        $this->updateReportDateProperties();

        
        $officeTime = OfficeTimeTable::first();
        if ($officeTime) {
            $this->officeStartTime = Carbon::parse($officeTime->start_time);
            $this->standardDailyWorkingHours = $officeTime->working_hours;
        } else {
            
            $this->officeStartTime = Carbon::createFromTimeString('08:00:00');
            $this->standardDailyWorkingHours = 8;
        }
    }

    
    public function updateReportDateProperties()
    {
        $selectedMonthCarbon = Carbon::parse($this->month);

        
        $this->derivedStartDate = $selectedMonthCarbon->copy()->startOfMonth()->toDateString();
        $this->derivedEndDate = $selectedMonthCarbon->copy()->endOfMonth()->toDateString();

        
        $this->currentReportDaysCount = $selectedMonthCarbon->daysInMonth;

        
        $this->currentReportMonthName = $selectedMonthCarbon->format('F Y');

        
        $this->resetPage();
    }

    
    public function updated($propertyName)
    {
        if ($propertyName === 'month') {
            $this->updateReportDateProperties();
        }
    }

    
    public function exportExcel()
    {
        
        $this->updateReportDateProperties();

        
        $allEmployees = Employee::with('user')->get();
        
        $employeesData = $this->getEmployeesAttendanceData($allEmployees);

        
        return Excel::download(
            new ReportExport(
                $employeesData,
                $this->currentReportDaysCount,
                $this->currentReportMonthName,
                $this->standardDailyWorkingHours,
                $this->officeStartTime
            ),
            'attendance_report_' . str_replace([' ', ',', '-'], '_', strtolower($this->currentReportMonthName)) . '.xlsx'
        );
    }

    
    private function getEmployeesAttendanceData(Collection $employees): array
    {
        
        $officeTime = OfficeTimeTable::first();
        if ($officeTime) {
            $standardDailyWorkingHours = $officeTime->working_hours;
            $officeStartTime = Carbon::parse($officeTime->start_time);
        } else {
            $standardDailyWorkingHours = 8;
            $officeStartTime = Carbon::createFromTimeString('08:00:00');
        }

        $employeesData = [];

        
        $employeeIds = $employees->pluck('id')->toArray();

        
        
        $attendanceRecords = Attendance::whereBetween('date', [$this->derivedStartDate, $this->derivedEndDate])
            ->whereIn('employee_id', $employeeIds)
            ->select('employee_id', 'date', 'status', 'check_in', 'check_out', 'is_half_day') 
            ->get()
            ->groupBy('employee_id')
            ->map(function ($items) {
                return $items->keyBy('date');
            });

        $startDate = Carbon::parse($this->derivedStartDate);
        $endDate = Carbon::parse($this->derivedEndDate);

        
        foreach ($employees as $employee) {
            $generatedAttendance = [];
            $generatedInTime = [];
            $generatedOutTime = [];
            $generatedDurationPaid = [];
            $generatedLateBy = [];

            
            $employeeAttendanceForMonth = $attendanceRecords[$employee->id] ?? collect();

            $currentDate = $startDate->copy();
            
            while ($currentDate->lessThanOrEqualTo($endDate)) {
                $dateString = $currentDate->toDateString();

                $status = 'A'; 
                $inTime = '-';
                $outTime = '-';
                $duration = '-';
                $lateMinutes = 0;

                
                if ($currentDate->isSunday()) {
                    $status = 'S';
                } else {
                    
                    $attendanceForDay = $employeeAttendanceForMonth[$dateString] ?? null;

                    if ($attendanceForDay) {
                        $dbStatus = $attendanceForDay->status;
                        $isHalfDay = (bool) $attendanceForDay->is_half_day; 
                        $checkIn = $attendanceForDay->check_in ? Carbon::parse($attendanceForDay->check_in) : null;
                        $checkOut = $attendanceForDay->check_out ? Carbon::parse($attendanceForDay->check_out) : null;

                        $inTime = $checkIn ? $checkIn->format('g:i') : '-';
                        $outTime = $checkOut ? $checkOut->format('g:i') : '-';

                        
                        if ($checkIn && $checkOut && $checkOut->greaterThan($checkIn)) {
                            $durationInSeconds = $checkIn->diffInSeconds($checkOut);
                            $duration = $this->secondsToTime($durationInSeconds);
                        } else {
                            $duration = ''; 
                        }

                        
                        
                        if ($checkIn && $checkIn->greaterThan($officeStartTime)) {
                            $lateMinutes = $checkIn->diffInMinutes($officeStartTime);
                        } else {
                            $lateMinutes = 0;
                        }

                        
                        if ($isHalfDay) {
                            $status = 'H'; 
                            
                            
                        } else {
                            switch ($dbStatus) {
                                case 'present':
                                    if ($checkIn && $checkIn->greaterThan($officeStartTime)) {
                                        $status = 'L'; 
                                    } else {
                                        $status = '✔'; 
                                    }
                                    break;
                                case 'absent':
                                    $status = 'A'; 
                                    
                                    $inTime = '-';
                                    $outTime = '-';
                                    $duration = '-';
                                    $lateMinutes = 0;
                                    break;
                                default:
                                    $status = 'A'; 
                                    $lateMinutes = 0;
                            }
                        }
                    }
                }

                
                $generatedAttendance[] = $status;
                $generatedInTime[] = $inTime;
                $generatedOutTime[] = $outTime;
                $generatedDurationPaid[] = $duration;
                
                $generatedLateBy[] = $lateMinutes > 0 ? $lateMinutes . 'm' : '-';

                $currentDate->addDay(); 
            }

            
            $stats = $this->calculateAttendanceStats($generatedAttendance, $generatedDurationPaid);
            $statisticsString = 'Statistics : ' .
                'Attended: ' . $stats['attended'] . ' | ' .
                'SUNDAY: ' . $stats['sunday'] . ' | ' .
                'ABSENT: ' . $stats['absent'] . ' | ' .
                'HALF DAY: ' . $stats['half_day'] . ' | ' . 
                'LATE: ' . $stats['late'] . ' | ' .
                'Working Hours: ' . $stats['working_hours'] . ' | ';

            
            $employeesData[] = [
                'name' => $employee->user->name,
                'attendance' => $generatedAttendance,
                'in_time' => $generatedInTime,
                'out_time' => $generatedOutTime,
                'duration_paid' => $generatedDurationPaid,
                'late_by' => $generatedLateBy,
                'stats_string' => $statisticsString,
                'stats' => $stats,
            ];
        }

        return $employeesData;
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

    
    private function calculateAttendanceStats(array $attendance, array $durationPaid): array
    {
        $attended = 0;
        $sunday = 0;
        $absent = 0;
        $halfDay = 0; 
        $late = 0;
        $totalDurationPaidSeconds = 0;
        

        $effectiveAttendance = $attendance;
        $effectiveDurationPaid = $durationPaid;

        foreach ($effectiveAttendance as $index => $status) {
            switch ($status) {
                case '✔': 
                    $attended++;
                    $totalDurationPaidSeconds += $this->timeToSeconds($effectiveDurationPaid[$index]);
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
                    $totalDurationPaidSeconds += $this->timeToSeconds($effectiveDurationPaid[$index]);
                    break;
                case 'H': 
                    $halfDay++;
                    
                    
                    
                    break;
            }
        }

        
        
        
        $workingDays = $attended + $halfDay; 
        $this->standardDailyWorkingHours = (float) $this->standardDailyWorkingHours;

        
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

    
    public function render()
    {
        
        $employees = Employee::with('user')->paginate(5);

        
        $employeesReportData = $this->getEmployeesAttendanceData($employees->getCollection());

        $totalPresent = 0;
        $totalAbsent = 0;

        
        foreach ($employeesReportData as $employee) {
            $totalPresent += $employee['stats']['attended'];
            $totalAbsent += $employee['stats']['absent'];
        }

        return view('livewire.report', [
            'employeesReportData' => $employeesReportData,
            'totalPresent' => $totalPresent,
            'totalAbsent' => $totalAbsent,
            'daysInMonth' => $this->currentReportDaysCount,
            'monthName' => $this->currentReportMonthName,
            'employees' => $employees, 
        ]);
    }
}