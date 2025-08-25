<?php

namespace App\Livewire;

use App\Models\BusinessMetric;
use Livewire\Component;
use Carbon\Carbon;


class BusinessPopModal extends Component
{
    public bool $isOpen = false;
    public string $mode = 'view';
    public ?int $businessId = null;

    public $business;

    public $today_business;
    public $current_business;
    public $goal_business;
    public float $monthly_today_business_sum = 0;

    protected $listeners = ['business-popup:show' => 'openPopup'];

    public function openPopup($payload = [])
    {
        $this->businessId = $payload['businessId'] ?? null;
        $this->mode = $payload['mode'] ?? 'view';

        $this->business = BusinessMetric::with('employee.user')->find($this->businessId);

        if ($this->business) {
            $this->today_business = $this->business->today_business;
            $employeeId = $this->business->employee_id;

            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();

            $this->monthly_today_business_sum = BusinessMetric::where('employee_id', $employeeId)
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->sum('today_business');
            $this->current_business = $this->monthly_today_business_sum;
            $this->goal_business = $this->business->goal_business;
        }

        $this->isOpen = true;
    }

    public function closePopup()
    {
        $this->reset([
            'isOpen',
            'mode',
            'businessId',
            'business',
            'today_business',
            'current_business',
            'goal_business',
        ]);
    }

    public function updateBusiness()
    {
        $this->validate([
            'today_business' => 'required|numeric|min:0',
        ]);

        $this->business->update([
            'today_business' => $this->today_business,
        ]);

        session()->flash('success', 'Business updated successfully.');
        $this->dispatch('businessUpdated');
        $this->closePopup();
    }

    public function deleteBusiness()
    {
        $this->business->delete();

        session()->flash('success', 'Business deleted successfully.');
        $this->dispatch('businessUpdated');
        $this->closePopup();
    }
    public function render()
    {
        return view('livewire.business-pop-modal');
    }
}
