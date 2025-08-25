<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Employee as EmployeeModel;
use App\Models\Attendance;

class AttendancePopModal extends Component
{
    public bool $isOpen = false;
    public bool $isEdit = false;
    public bool $isDelete = false;

    public $attendance;
    public $employee_id;
    public $check_in, $check_out, $status, $overtime_hours, $early_leave;
    public $date, $late_by, $latitude, $longitude;

    public $employees = [];

    protected $listeners = ['attendance-popup:show' => 'openPopup'];

    public function openPopup($payload = [])
    {
        $attendanceId = $payload['attendanceId'] ?? null;
        $mode = $payload['mode'] ?? 'view';

        $this->resetExcept('listeners');

        $this->employees = EmployeeModel::with('user')->get();

        if ($attendanceId) {
            $this->attendance = Attendance::with('employee.user')->find($attendanceId);
            $this->employee_id = $this->attendance->employee_id;
            $this->check_in = $this->attendance->check_in;
            $this->check_out = $this->attendance->check_out;
            $this->status = $this->attendance->status;
            $this->overtime_hours = $this->attendance->overtime_hours;
            $this->early_leave = $this->attendance->early_leave;
              $this->date = $this->attendance->date; 
            $this->isEdit = $mode === 'edit';
        } elseif ($mode === 'manual') {
            $this->attendance = null;
            $this->employee_id = null;
            $this->check_in = null;
            $this->check_out = null;
            $this->status = null;
            $this->overtime_hours = null;
            $this->early_leave = null;
            $this->isEdit = true;
        }

        $this->isDelete = $mode === 'delete';
        $this->isOpen = true;
    }

    public function save()
    {
        if ($this->attendance) {
            $this->attendance->update([
                'check_in' => $this->check_in,
                'check_out' => $this->check_out,
                'status' => $this->status,
                'overtime_hours' => $this->overtime_hours,
                'early_leave' => $this->early_leave,
                'late_by' => $this->late_by,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'date' => $this->date,
            ]);
        } else {
            $this->validate([
                'employee_id' => 'required|exists:employees,id',
                'check_in' => 'required',
                'check_out' => 'required',
                'status' => 'required',
                'date' => 'required|date',
                'late_by' => 'nullable|numeric',
                'early_leave' => 'nullable|numeric',
                'overtime_hours' => 'nullable|numeric',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',

            ]);

            Attendance::create([
                'employee_id' => $this->employee_id,
                'date' => $this->date,
                'check_in' => $this->check_in,
                'check_out' => $this->check_out,
                'status' => $this->status,
                'overtime_hours' => $this->overtime_hours ?: null,
                'early_leave' => $this->early_leave ?: null,
                'late_by' => $this->late_by ?: null,
                'latitude' => $this->normalizeInput($this->latitude),
                'longitude' => $this->normalizeInput($this->longitude),
            ]);

        }

        $this->dispatch('attendance-deleted');
        $this->closePopup();
        session()->flash('success', 'Attendance saved successfully.');
    }


    public function delete()
    {
        if ($this->attendance) {
            $this->attendance->delete();
            $this->dispatch('attendance-deleted');
            $this->closePopup();
            session()->flash('success', 'Attendance deleted successfully.');
        }
    }

    public function closePopup()
    {
        $this->isOpen = false;
        $this->isEdit = false;
        $this->isDelete = false;
        $this->dispatch('manual-entry-finished');
    }
    private function normalizeInput($value)
    {
        return ($value === '' || is_null($value)) ? null : $value;
    }


    public function render()
    {
        return view('livewire.attendance-popup-modal', [
            'employees' => EmployeeModel::with('user')->get(),
        ]);
    }
}
