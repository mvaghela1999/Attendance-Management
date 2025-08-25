<?php

namespace App\Livewire;

use App\Models\Attendance as ModelsAttendance;
use App\Models\Employee;
use App\Models\OfficeTimeTable;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Attendance extends Component
{
    use WithPagination;

    public $loadingKey = null;
    public $selectedMode = null;
    public $loadingManual = false;
    public ?string $selectedDate = null;

    public $present = 0;
    public $leave = 0;
    public $total = 0;

    protected $listeners = [
        'attendance-deleted' => '$refresh',
        'manual-entry-finished' => 'resetManual'
    ];

    public function updatingSelectedDate()
    {
        $this->resetPage();
    }

    public function resetManual()
    {
        $this->loadingManual = false;
    }

    public function showPopup($attendanceId, $mode = 'view')
    {
        if ($mode === 'manual') {
            $this->loadingManual = true;
        }

        $this->loadingKey = $attendanceId . '-' . $mode;

        $this->dispatch('attendance-popup:show', [
            'attendanceId' => $attendanceId,
            'mode' => $mode,
        ]);
    }

    public function render()
    {
        $query = ModelsAttendance::with('employee.user')->orderBy('created_at', 'desc');;

        if ($this->selectedDate) {
            $query->whereDate('created_at', $this->selectedDate);
        }

        $attendanceList = $query->paginate(6);

        $date = $this->selectedDate ?? Carbon::today()->toDateString();

        $this->total = Employee::count();
        $this->present = ModelsAttendance::whereDate('created_at', $date)->where('status', 'present')->count();
        $this->leave = ModelsAttendance::whereDate('created_at', $date)->where('status', 'leave')->count();

        $workingHourRecord = OfficeTimeTable::latest()->first();
        $officeWorkingHoursDecimal = 8; // default

        if ($workingHourRecord && $workingHourRecord->working_hours) {
            [$hr, $min] = explode(':', $workingHourRecord->working_hours);
            $officeWorkingHoursDecimal = (int)$hr + ((int)$min / 60);
        }

        foreach ($attendanceList as $attendance) {
            $employeeId = $attendance->employee_id;

            // All attendance entries for this employee on selected date
            $employeeAttendances = ModelsAttendance::where('employee_id', $employeeId)
                ->whereDate('created_at', $date)
                ->get();

            // Find earliest check-in and latest check-out
            $checkIn = $employeeAttendances->whereNotNull('check_in')->sortBy('check_in')->first()?->check_in;
            $checkOut = $employeeAttendances->whereNotNull('check_out')->sortByDesc('check_out')->first()?->check_out;

            $totalSeconds = 0;

            if ($checkIn && $checkOut) {
                $in = Carbon::parse($date . ' ' . $checkIn);
                $out = Carbon::parse($date . ' ' . $checkOut);

                // Adjust for overnight shift
                if ($out->lt($in)) {
                    $out->addDay();
                }

                $totalSeconds = $out->diffInSeconds($in);
            }

            // Always use absolute value
            $workedHoursDecimal = abs($totalSeconds / 3600);

            // Calculate extra hours beyond office time
            $extraHoursDecimal = max(0, $workedHoursDecimal - $officeWorkingHoursDecimal);

            // Format worked hours
            $workedHours = (int) floor($workedHoursDecimal);
            $workedMinutes = (int) round(($workedHoursDecimal - $workedHours) * 60);
            $workedHoursFormatted = "{$workedHours}Hrs {$workedMinutes}Min";

            // Format extra hours
            if ($extraHoursDecimal > 0) {
                $extraHours = (int) floor($extraHoursDecimal);
                $extraMinutes = (int) round(($extraHoursDecimal - $extraHours) * 60);
                $extraHoursFormatted = "{$extraHours}Hrs {$extraMinutes}Min";
            } else {
                $extraHoursFormatted = "0Hrs 0Min";
            }

            // Assign back to model (for view)
            $attendance->worked_hours = $workedHoursFormatted;
            $attendance->extra_hours = $extraHoursFormatted;
        }

        return view('livewire.attendance', [
            'attendanceList' => $attendanceList,
        ]);
    }
}
