<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Leave as NotificationModel;
use App\Models\Leave;

class Notification extends Component
{
    public $filter = 'unread'; 
    public $totalCount;
    public $unreadCount;

    public $filterdate;

    public function markAllAsRead()
    {
        Leave::where('is_read', false)
            ->where('status', 'pending')
            ->update(['is_read' => true]);
            $this->date();
    }

   public function markAsRead($id)
{
    $leave = Leave::find($id);

    if ($leave && $leave->status === 'pending') {
        session()->flash('error', 'Please approve or reject the request before marking it as read.');
        return;
    }

    $leave?->update(['is_read' => true]);
}

    public function deleteNotification($id)
    {
        Leave::find($id)?->delete();
    }

    public function updateStatus($id, $status)
    {
        Leave::find($id)?->update([
            'status' => $status,
            'is_read' => true, // mark as read when status is changed
        ]);
    }

    public function render()
    {
    $query = Leave::with('employee')->latest();

    if ($this->filter === 'unread') {
        // Show only pending and unread
        $query->where('is_read', false)->where('status', 'pending');
    } elseif ($this->filter === 'all') {
        // Show only approved/rejected AND read ones
        $query->where('is_read', true)
              ->whereIn('status', ['approved', 'rejected']);
    }
     if ($this->filterdate) {
        $query->whereDate('created_at', $this->filterdate); // Better than LIKE
    }

    $this->totalCount = Leave::where('is_read', true)
                             ->whereIn('status', ['approved', 'rejected'])
                             ->count();

    $this->unreadCount = Leave::where('is_read', false)
                              ->where('status', 'pending')
                              ->count();
    

    $notifications = $query->get();
        return view('livewire.notification', compact('notifications'));
    }
}
