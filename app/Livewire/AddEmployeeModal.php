<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\User;
use Livewire\Component;

class AddEmployeeModal extends Component
{
    public $isOpen = false;

    public $user_id, $employee_code, $phone, $address, $joining_date, $department_id, $designation_id;
     public $users = [];
     protected $listeners = [
        'employeeAdded' => 'reloadUsers',
        'employeeDeleted' => 'reloadUsers', // Listen to deleted event also
    ];



    protected $rules = [
        'user_id' => 'required|exists:users,id',
        'employee_code' => 'required|unique:employees,employee_code',
        'phone' => 'nullable|string',
        'address' => 'nullable|string',
        'joining_date' => 'required|date',
        'department_id' => 'required|exists:departments,id',
        'designation_id' => 'required|exists:designations,id',
    ];
    public function mount()
    {
        $this->reloadUsers();
    }
      public function reloadUsers()
    {
        // Load users with role employee but NOT already assigned as employee
        $this->users = User::where('role', 'employee')
            ->whereNotIn('id', Employee::pluck('user_id'))
            ->get();
    }

    public function openModal()
    {
        $this->reset(['user_id','employee_code', 'phone', 'address', 'joining_date', 'department_id', 'designation_id']);
           $this->reloadUsers();
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->reset([
            'user_id',
            'employee_code',
            'phone',
            'address',
            'joining_date',
            'department_id',
            'designation_id'
        ]);
        $this->isOpen = false;
    }

    public function save()
    {
        $this->validate();

        Employee::create([
            'user_id' => $this->user_id,
            'employee_code' => $this->employee_code,
            'phone' => $this->phone,
            'address' => $this->address,
            'joining_date' => $this->joining_date,
            'department_id' => $this->department_id,
            'designation_id' => $this->designation_id,
        ]);
        session()->flash('message', 'Employee added successfully.');

        $this->dispatch('employee-added');
        sleep(1);


        $this->closeModal();
    }

   
    public function render()
    {
        return view('livewire.add-employee-modal', [
            'departments' => Department::all(),
            'designations' => Designation::all(),
            

        ]);
    }
}
