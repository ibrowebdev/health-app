<?php

namespace App\Http\Livewire\Prescriptions;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Prescription;

class PrescriptionList extends Component
{
    use WithPagination;

    public function render()
    {
        $user = Auth::user();
        $query = Prescription::query();

        if ($user->type === 'doctor') {
            $query->where('doctor_id', $user->id);
        } elseif ($user->type === 'patient') {
            $query->where('patient_id', $user->id);
        }

        $prescriptions = $query->latest()->paginate(20);
        return view('livewire.prescriptions.prescription-list', compact('prescriptions'));
    }
}
