<?php

namespace App\Http\Livewire\Patients;

use Livewire\Component;
use App\Services\PatientIdGenerator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class PatientForm extends Component
{
    public $patient;
    public $name, $email, $phone, $address, $gender, $date_of_birth, $assigned_doctor_id;

    public function mount($patient = null)
    {
        if ($patient) {
            $this->patient = $patient;
            $this->name = $patient->name;
            $this->email = $patient->email;
            $this->phone = $patient->phone;
            $this->address = $patient->address;
            $this->gender = $patient->gender;
            $this->date_of_birth = optional($patient->date_of_birth)->format('Y-m-d');
            $this->assigned_doctor_id = $patient->assigned_doctor_id;
        }
    }

    public function save(PatientIdGenerator $gen)
    {
        $this->validate([
            'name' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable',
            'assigned_doctor_id' => 'nullable|exists:users,id'
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth,
            'assigned_doctor_id' => $this->assigned_doctor_id,
            'type' => 'patient',
        ];

        if ($this->patient) {
            $this->patient->update($data);
            ActivityLog::create([
                'user_id' => Auth::id(),
                'related_model_type' => User::class,
                'related_model_id' => $this->patient->id,
                'action' => 'updated patient',
            ]);
            session()->flash('success','Patient updated.');
            return redirect()->route('patients.show', $this->patient);
        }

        $data['password'] = bcrypt(str()->random(12));
        $data['patient_id'] = $gen->generate();

        $patient = User::create($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'related_model_type' => User::class,
            'related_model_id' => $patient->id,
            'action' => 'created patient',
        ]);

        session()->flash('success','Patient created.');
        return redirect()->route('patients.show', $patient);
    }

    public function render()
    {
        $doctors = User::where('type','doctor')->get();
        return view('livewire.patients.patient-form', compact('doctors'));
    }
}
