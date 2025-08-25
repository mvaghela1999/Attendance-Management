<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class Pagination extends Component
{
   public $pagination;
     use WithPagination;
     
     public function mount($pagination) {
        $this->pagination = $pagination;

      
     }
    public function render()
    {
        return view('livewire.pagination');
    }
}
