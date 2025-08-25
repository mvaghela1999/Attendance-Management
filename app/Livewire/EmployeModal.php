<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Livewire\Component;
use Illuminate\Validation\Rule;

class EmployeModal extends Component
{
    public bool $isOpen = false;
    public string $mode = 'view';
    public ?Employee $selectedEmployee = null;

    // Form fields
    public string $employee_code = '';
    public string $phone = '';
    public string $address = '';
    public string $joining_date = '';
    public ?int $department_id = null;
    public ?int $designation_id = null;
    public string $name = '';
    public string $email = '';
    public $departments = [];
    public $designations = [];


    // Listeners
    protected $listeners = ['show-employee-modal' => 'openModal'];

    public function openModal(string $employeeId, string $mode = 'view'): void
    {
        $this->mode = $mode;
        $this->selectedEmployee = Employee::with(['user', 'department', 'designation'])->findOrFail($employeeId);

        $this->departments = Department::all();
        $this->designations = Designation::all();
        $this->resetValidation();


        if ($this->mode === 'edit') {
            $this->fill([
                'employee_code' => $this->selectedEmployee->employee_code,
                'phone' => $this->selectedEmployee->phone,
                'address' => $this->selectedEmployee->address,
                'joining_date' => $this->selectedEmployee->joining_date,
                'department_id' => $this->selectedEmployee->department_id,
                'designation_id' => $this->selectedEmployee->designation_id,
                'name' => $this->selectedEmployee->user->name,
                'email' => $this->selectedEmployee->user->email,
            ]);
        }

        $this->isOpen = true;
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'employee_code',
            'phone',
            'address',
            'joining_date',
            'department_id',
            'designation_id',
            'name',
            'email',
            'mode',
            'selectedEmployee',
            'isOpen',
        ]);
    }

    public function save(): void
    {
        if (!$this->selectedEmployee)
            return;

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($this->selectedEmployee->user_id)],
            'employee_code' => ['required', 'string', 'max:255', Rule::unique('employees')->ignore($this->selectedEmployee->id)],
            'phone' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'joining_date' => ['required', 'date'],
            'department_id' => ['required', 'integer'],
            'designation_id' => ['required', 'integer'],
        ]);

        $this->selectedEmployee->user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $this->selectedEmployee->update([
            'employee_code' => $this->employee_code,
            'phone' => $this->phone,
            'address' => $this->address,
            'joining_date' => $this->joining_date,
            'department_id' => $this->department_id,
            'designation_id' => $this->designation_id,
        ]);

        session()->flash('success', 'Employee updated successfully.');

        $this->dispatch('employee-updated');
        $this->closeModal();
    }

    public function delete(): void
    {
        if (!$this->selectedEmployee)
            return;

        $this->selectedEmployee->delete();

        session()->flash('success', 'Employee deleted successfully.');

        $this->dispatch('employee-deleted');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.employe-modal');
    }
}
