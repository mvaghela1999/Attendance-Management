<?php

namespace App\Livewire;

use App\Models\WorkDetail;
use App\Models\Employee;
use Livewire\Component;

class WorkDetailModal extends Component
{
   public $show = false;
    public $mode = 'view';
    public $workDetailId;
    public $work;

    public $total_call, $total_msg, $new_customer, $today_business;

    protected $listeners = ['openWorkModal'];

  public function openWorkModal($id, $mode)
    {
        $this->show = true;
        $this->mode = $mode;
        $this->workDetailId = $id;

        $this->work = WorkDetail::with('employee.user')->findOrFail($id);

        $this->total_call = $this->work->total_call;
        $this->total_msg = $this->work->total_msg;
        $this->new_customer = $this->work->new_customer;
        $this->today_business = $this->work->today_business;
    }

    public function update()
    {
        $this->validate([
            'total_call' => 'required|integer',
            'total_msg' => 'required|integer',
            'new_customer' => 'required|integer',
            'today_business' => 'required|numeric',
        ]);

        WorkDetail::where('id', $this->workDetailId)->update([
            'total_call' => $this->total_call,
            'total_msg' => $this->total_msg,
            'new_customer' => $this->new_customer,
            'today_business' => $this->today_business,
        ]);

        $this->dispatch('closeModal');
          $this->dispatch('refreshWorkDetails');
        $this->show = false;
        session()->flash('success', 'Work detail updated successfully.');
    }

    public function render()
    {
        return view('livewire.work-detail-modal');
    }
}
