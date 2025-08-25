<?php

namespace App\Livewire;

use App\Models\BusinessMetric;
use App\Models\Employee;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Business extends Component
{
    use WithPagination;

    public $totalGoal = 0, $totalCurrent = 0, $totalRemaining = 0;
    public $start_date;
    public $end_date;
    public $search = '';
    public $employee_id = '';
    public $employees;

    protected $listeners = ['businessUpdated' => 'refreshList'];
    protected $queryString = ['search', 'employee_id', 'start_date', 'end_date'];

    public function mount()
    {
        $this->start_date = now()->startOfMonth()->toDateString();
        $this->end_date = now()->endOfMonth()->toDateString();
        $this->employees = Employee::with('user')->get();
    }

    public function updated($property)
    {
        if (in_array($property, ['start_date', 'end_date', 'search', 'employee_id'])) {
            $this->resetPage();
        }
    }

    public function getFilteredBusinessesProperty()
    {
        $query = BusinessMetric::with('employee.user');

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('created_at', [$this->start_date, $this->end_date]);
        }

        if (!empty($this->search)) {
            $query->whereHas('employee.user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->employee_id)) {
            $query->where('employee_id', $this->employee_id);
        }

        $filtered = $query->get();
        $this->totalGoal = $filtered->sum('goal_business');
        $this->totalCurrent = $filtered->sum('current_business');
        $this->totalRemaining = $this->totalGoal - $this->totalCurrent;

        return $query->latest()->paginate(8);
    }

    public function refreshList()
    {
        $this->resetPage();
    }

    public function showPopup($businessId, $mode = 'view')
    {
        $this->dispatch('business-popup:show', [
            'businessId' => $businessId,
            'mode' => $mode,
        ]);
    }

    public function render()
    {
        return view('livewire.business', [
            'businesses' => $this->filteredBusinesses,
        ]);
    }
}
