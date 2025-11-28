<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PatientPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return in_array($user->type, ['doctor','admin']);
    }

    public function view(User $user, User $patient)
    {
        if ($patient->type !== 'patient') return false;
        if ($user->type === 'admin') return true;
        if ($user->type === 'doctor') {
            return $patient->assigned_doctor_id === $user->id;
        }
        return false;
    }

    public function create(User $user)
    {
        return in_array($user->type, ['doctor','admin']);
    }

    public function update(User $user, User $patient)
    {
        if ($user->type === 'admin') return true;
        return $user->type === 'doctor' && $patient->assigned_doctor_id === $user->id;
    }

    public function delete(User $user, User $patient)
    {
        if ($user->type === 'admin') return true;
        return $user->type === 'doctor' && $patient->assigned_doctor_id === $user->id;
    }
}
