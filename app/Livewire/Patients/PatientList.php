<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Livewire\Attributes\Layout;

class PatientList extends Component
{
    use WithPagination;
    public $search = '';

    public function updatedSearch()
        {
            $this->resetPage();
        }
    public function render()
    {
        $user = user();
        // dd($user->assignedPatients()->where('type', 'patient'));
        if ($user->type === 'doctor') {
            $query = $user->assignedPatients();
        } elseif ($user->type === 'admin') {
            $query = User::where('type', 'patient');
        } else {
            abort(403);
        }

        if ($this->search != '') {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('patient_id', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%');
            });
        }
        $patients = $query->latest()->paginate(20);
        return view('livewire.patients.patient-list', [
            'patients' => $patients
        ]);
    }
}
