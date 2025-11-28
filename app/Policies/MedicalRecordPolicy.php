<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MedicalRecord;
use Illuminate\Auth\Access\HandlesAuthorization;

class MedicalRecordPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return in_array($user->type, ['doctor','admin']);
    }

    public function view(User $user, MedicalRecord $record)
    {
        if ($user->type === 'admin') return true;
        if ($user->type === 'doctor') return $record->doctor_id === $user->id;
        if ($user->type === 'patient') return $record->patient_id === $user->id;
        return false;
    }

    public function create(User $user)
    {
        return $user->type === 'doctor' || $user->type === 'admin';
    }

    public function createForPatient(User $user, $patient)
    {
        if ($user->type === 'admin') return true;
        return $user->type === 'doctor' && $patient->assigned_doctor_id == $user->id;
    }
}
