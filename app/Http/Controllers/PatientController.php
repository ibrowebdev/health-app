<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\PatientIdGenerator;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    // public function __construct()
    // {

    // }

    public function index()
    {
        // $user = user();
        // if ($user->type === 'doctor') {
        //     $patients = $user->assignedPatients()->get();
        // } elseif ($user->type === 'admin') {
        //     $patients = User::where('type', 'patient')->paginate(15);
        // } else {
        //     abort(403);
        // }
        return view('patients.patient-list');
    }

    public function create()
    {
        return view('livewire.patients.patient-form');
    }

    public function store(Request $request, PatientIdGenerator $gen)
    {

        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'nullable|email|unique:users,email',
            'phone'=>'nullable|string',
            'address'=>'nullable|string',
            'gender'=>'nullable|string',
            'date_of_birth'=>'nullable|date',
            'assigned_doctor_id'=>'nullable|exists:users,id',
        ]);

        $data['type'] = 'patient';
        $data['password'] = bcrypt(str()->random(12));
        $data['patient_id'] = $gen->generate();

        $patient = User::create($data);

        ActivityLog::create([
            'user_id'=>Auth::id(),
            'related_model_type'=>User::class,
            'related_model_id'=>$patient->id,
            'action'=>'created patient',
        ]);

        return redirect()->route('patients.show', $patient)->with('success','Patient created');
    }

    public function show(User $patient)
    {
        $patient->isPatient() ? $records =  $patient->medical_records()->latest()->get() : abort(404);
        return view('livewire.patients.patient-details', compact('patient', 'records'));
    }

    public function edit(User $patient)
    {
        return view('livewire.patients.patient-form', compact('patient'));
    }

    public function update(Request $request, User $patient)
    {

        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'nullable|email|unique:users,email,'.$patient->id,
            'phone'=>'nullable|string',
            'address'=>'nullable|string',
            'gender'=>'nullable|string',
            'date_of_birth'=>'nullable|date',
            'assigned_doctor_id'=>'nullable|exists:users,id',
        ]);

        $patient->update($data);

        ActivityLog::create([
            'user_id'=>Auth::id(),
            'related_model_type'=>User::class,
            'related_model_id'=>$patient->id,
            'action'=>'updated patient',
        ]);

        return redirect()->route('patients.show', $patient)->with('success', 'Patient updated');
    }

    public function destroy(User $patient)
    {
        $patient->delete();

        ActivityLog::create([
            'user_id'=>Auth::id(),
            'related_model_type'=>User::class,
            'related_model_id'=>$patient->id,
            'action'=>'deleted patient',
        ]);

        return redirect()->route('patients.index')->with('success','Patient deleted');
    }
}
