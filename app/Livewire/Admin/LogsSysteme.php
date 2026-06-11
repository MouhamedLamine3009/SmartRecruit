<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use Livewire\Component;

class LogsSysteme extends Component
{
    public function render()
    {
        $logs = ActivityLog::with('user')
                           ->latest()
                           ->limit(10)
                           ->get();

        return view('livewire.admin.logs-systeme', compact('logs'));
    }
}

