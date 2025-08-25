<?php

namespace App\Livewire;

use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class UserSearch extends Component
{
    public $query = '';
    public function render()
    {
        $users = [];

        if (strlen($this->query) >= 2) {
            $today = Carbon::today();

            $users = User::with(['employee.business' => function ($query) use ($today) {
                $query->whereDate('created_at', $today);
            }])
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->query . '%')
                      ->orWhere('email', 'like', '%' . $this->query . '%');
            })
            ->get();
        }

        return view('livewire.user-search', [
            'users' => $users,
        ]);
    }
}
