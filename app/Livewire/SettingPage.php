<?php

namespace App\Livewire;

use App\Models\Notification;
use App\Models\OfficeTimeTable;
use Carbon\Carbon;
use Livewire\Component;

class SettingPage extends Component
{
    public $start_time, $close_time, $working_hours;
    public $notification_message;
    public $activeSection = 'attendance';
    public $showDeleteModal = false;
    public $notificationToDelete = null;
    public $recentNotifications = [];

    public function mount()
    {
        $office = OfficeTimeTable::latest()->first();
        if ($office) {
            $this->start_time = $office->start_time ? Carbon::parse($office->start_time)->format('H:i') : null;
            $this->close_time = $office->close_time ? Carbon::parse($office->close_time)->format('H:i') : null;

            if ($office->working_hours) {
                list($hours, $minutes) = explode(':', $office->working_hours);
                $this->working_hours = (float)$hours + ((float)$minutes / 60);
            }
        }

        $this->recentNotifications = Notification::latest()->take(5)->get();
    }

    public function confirmDelete($id)
    {
        $this->notificationToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed()
    {
        $notification = Notification::find($this->notificationToDelete);

        if ($notification) {
            $notification->delete();
            session()->flash('success', 'Notification deleted successfully!');
            $this->recentNotifications = Notification::latest()->take(5)->get();
        } else {
            session()->flash('error', 'Notification not found!');
        }

        $this->showDeleteModal = false;
        $this->notificationToDelete = null;

       $this->recentNotifications = Notification::latest()->take(5)->get();

    }

    public function save()
    {
        if ($this->activeSection === 'attendance') {
            OfficeTimeTable::updateOrCreate(
                ['id' => 1],
                [
                    'start_time' => $this->start_time,
                    'close_time' => $this->close_time,
                    'working_hours' => $this->working_hours,
                ]
            );
            session()->flash('success', 'Office Time added successfully!');
        } elseif ($this->activeSection === 'notification') {
            Notification::create([
                'employee_id' => 1,
                'message' => 'Attendance settings updated successfully',
                'status' => 'unread',
                'notification_date' => now(),
            ]);
            session()->flash('success', 'Notification added successfully!');
        }
    }

    public function addNotification()
    {
        $this->validate([
            'notification_message' => 'required|string|min:3'
        ]);

        Notification::create([
            'employee_id' => 1,
            'message' => $this->notification_message,
            'status' => 'unread',
            'notification_date' => now(),
        ]);

        $this->notification_message = '';
        $this->recentNotifications = Notification::latest()->take(5)->get();
        session()->flash('success', 'Notification added successfully!');
    }

    public function render()
    {
        return view('livewire.setting-page',[
        'recentNotifications' => Notification::latest()->take(5)->get()
    ]);
    }
}
