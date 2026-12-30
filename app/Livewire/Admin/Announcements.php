<?php

namespace App\Livewire\Admin;

use App\Models\Announcement;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin', ['title' => 'Announcement bar'])]
class Announcements extends Component
{
    public string $message = '';

    public bool $enabled = true;

    public $duration = 25;

    public function mount(): void
    {
        $announcement = Announcement::find(1);
        if ($announcement) {
            $this->message = $announcement->message;
            $this->enabled = $announcement->enabled;
            $this->duration = $announcement->duration;
        }
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->is_admin, 403);
        $this->message = trim($this->message);
        $data = $this->validate([
            'message' => ['required', 'string', 'max:500'],
            'enabled' => ['boolean'],
            'duration' => ['required', 'integer', 'min:10', 'max:90'],
        ]);

        Announcement::updateOrCreate(['id' => 1], $data);
        session()->flash('success', 'Announcement saved. Your storefront is updated.');
    }

    public function render()
    {
        return view('livewire.admin.announcements');
    }
}
