<?php

namespace App\Http\Livewire\Patients;

use Livewire\Component;
use App\Models\User;

class PatientDetails extends Component
{
    public $patient;

    public function mount(User $patient)
    {
        $this->patient = $patient;
    }

    public function render()
    {
        $records = $this->patient->medical_records()->latest()->get() ?? [];
        return view('livewire.patients.patient-details', ['patient' => $this->patient, 'records' => $records]);
    }
}
