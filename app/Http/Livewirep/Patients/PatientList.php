<?php

namespace App\Http\Livewire\Patients;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Livewire\Attributes\Layout;

class PatientList extends Component
{
    use WithPagination;
    public $search = 'dd';
    public $patients;
// public function mount(){
//     $user = Auth::user();
//         if ($user->type === 'doctor') {
//             $patients = $user->assignedPatients()->paginate(15);
//         } elseif ($user->type === 'admin') {
//             $patients = User::where('type', 'patient')->paginate(15);
//         } else {
//             abort(403);
//         }
// }

    public function getQuery(){
         $user = Auth::user();
        $query = User::where('type', 'patient');

        if ($user->type === 'doctor') {
            $query->where('assigned_doctor_id', $user->id);
        }

        if ($this->search != '') {
            dd($this->search);
            $query->where(function($q){
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('patient_id', 'like', '%'.$this->search.'%');
            });
        }

        return $query->latest();
    }
    public function render()
    {
       $patients = $this->getQuery();

        return view('livewire.patients.patient-list', compact('patients'));
    }
}
