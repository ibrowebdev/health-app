<?php

namespace App\Http\Livewire;

use App\Models\ActivityLog as ActivityLogModel;
use Livewire\Component;

class ActivityLog extends Component
{
    public function render()
    {
        return view('livewire.activity-log', [
            'activities' => ActivityLogModel::latest()->paginate(20)
        ]);
    }
}
