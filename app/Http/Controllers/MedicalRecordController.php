<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\User;
use App\Models\Prescription;
use App\Models\PrescriptionDrug;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->authorizeResource(MedicalRecord::class, 'medical_record');
    // }

    public function create(Request $request)
    {
        $patient_id = $request->query('patient_id');
        $patient = $patient_id ? User::findOrFail($patient_id) : null;
        return view('livewire.medical-records.record-form', compact('patient'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'complaint' => 'required|string',
            'diagnosis' => 'nullable|string',
            'notes' => 'nullable|string',
            'visit_date' => 'nullable|date',
            'visit_time' => 'nullable',
            'drugs' => 'nullable|array',
            'drugs.*.drug_id' => 'nullable|exists:drugs,id',
            'drugs.*.dosage' => 'nullable',
            'drugs.*.frequency' => 'nullable',
            'drugs.*.duration' => 'nullable',
        ]);

        $patient = User::findOrFail($data['patient_id']);
        $data['doctor_id'] = user('id');
        // $this->authorize('createForPatient', [MedicalRecord::class, $patient]);

        $record = MedicalRecord::create($data);

        if (!empty($data['drugs'])) {
            $prescription = Prescription::create([
                'patient_id' => $data['patient_id'],
                'doctor_id' => Auth::id(),
                'medical_record_id' => $record->id,
            ]);

            $prescription->drugs()->createMany($data['drugs']);
            $record->prescription_id = $prescription->id;
            $record->save();

            ActivityLog::create([
                'user_id' => Auth::id(),
                'related_model_type' => Prescription::class,
                'related_model_id' => $prescription->id,
                'action' => 'created prescription',
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'related_model_type' => MedicalRecord::class,
            'related_model_id' => $record->id,
            'action' => 'created medical record',
        ]);

        return redirect()->route('patients.show', $data['patient_id'])->with('success','Medical record added');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        // $this->authorize('view', $medicalRecord);
        return view('livewire.medical-records.record-details', ['record' => $medicalRecord]);
    }
}
