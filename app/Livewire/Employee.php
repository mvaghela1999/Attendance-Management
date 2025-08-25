<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Models\BusinessMetric;
use Livewire\Component;
use App\Models\Employee as EmployeeModel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Livewire\WithPagination;

class Employee extends Component
{
    use WithPagination;
    public $showModal = false;

    public $name;
    public $email;
    public $password;
    public $successMessage = '';

    protected $listeners = ['employee-added' => 'handleEmployeeadded', 'employee-updated' => 'handleEmployeeUpdated', 'employee-deleted' => 'handleEmployeeDeleted', 'show-add-user-modal' => 'openModal'];

    public function openModal()
    {
        $this->reset(['name', 'email', 'password']);
        $this->showModal = true;
    }

    public function handleEmployeeUpdated()
    {
        $this->successMessage = 'Employee updated successfully.';
    }

    public function handleEmployeeadded()
    {
        $this->successMessage = 'Employee Added successfully.';
    }

    public function handleEmployeeDeleted()
    {
        $this->successMessage = 'Employee deleted successfully.';
    }

    public function clearMessage()
    {
        $this->successMessage = '';
    }

    public function saveUser()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);
          $this->successMessage = 'User Add successfully.';

        $this->showModal = false;
        $this->dispatch('employee-added');
    }
public function downloadReport($employeeId)
{
    $employee = EmployeeModel::with(['user', 'department', 'designation'])->findOrFail($employeeId);

    $startOfMonth = Carbon::now()->startOfMonth();
    $endOfMonth = Carbon::now()->endOfMonth();

    $rawBusinessRecords = BusinessMetric::where('employee_id', $employeeId)
        ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        ->get();

    $groupedBusiness = $rawBusinessRecords->groupBy(function ($item) {
        return Carbon::parse($item->created_at)->format('Y-m-d');
    })->map(function ($items) {
        return [
            'date' => $items->first()->created_at,
            'total_business' => $items->sum('today_business'),
            'goal_business' => $items->first()->goal_business,
        ];
    });

    $attendanceRecords = Attendance::where('employee_id', $employeeId)
        ->whereBetween('date', [$startOfMonth, $endOfMonth])
        ->get()
        ->keyBy(function ($item) {
            return Carbon::parse($item->date)->format('Y-m-d');
        });

    $reportDate = now()->format('d M, Y');

    $pdf = Pdf::loadView('employereport', compact(
        'employee',
        'groupedBusiness',
        'attendanceRecords',
        'reportDate'
    ));

    return response()->streamDownload(function () use ($pdf) {
        echo $pdf->stream();
    }, 'Employee_Report_' . $employee->employee_code . '.pdf');
}



    public function showEmployeeModal(string $employeeId, string $mode = 'view'): void
    {
        $this->dispatch('show-employee-modal', employeeId: $employeeId, mode: $mode);
    }

    public function updatingPage()
    {
        $this->clearMessage();
    }

    public function render()
    {
        return view('livewire.employee', [
            'employees' => EmployeeModel::with(['user', 'department', 'designation'])->orderBy('created_at', 'desc')->paginate(6),
        ]);
    }
}
