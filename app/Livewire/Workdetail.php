<?php

namespace App\Livewire;

use App\Models\Leave;
use App\Models\WorkDetail as ModelsWorkDetail;
use Livewire\Component;
use Livewire\WithPagination;

class Workdetail extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedDate;
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['refreshWorkDetails' => 'refreshData'];
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingSelectedDate()
    {
        $this->resetPage();
    }
    public function refreshData()
    {
        $this->resetPage();
    }


    public function render()
    {
        $workDetails = ModelsWorkDetail::with('employee.user')
            ->when(
                $this->search,
                fn($q) =>
                $q->whereHas(
                    'employee.user',
                    fn($sub) =>
                    $sub->where('name', 'like', '%' . $this->search . '%')
                )
            )
            ->when(
                $this->selectedDate,
                fn($q) =>
                $q->whereDate('created_at', $this->selectedDate)
            )
            ->latest()
            ->paginate(10);

        return view('livewire.workdetail', compact('workDetails'));
    }
}
