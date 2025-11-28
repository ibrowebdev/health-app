<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Drug;
use Illuminate\Auth\Access\HandlesAuthorization;

class DrugPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return in_array($user->type, ['doctor','admin']);
    }

    public function view(User $user, Drug $drug)
    {
        return in_array($user->type, ['doctor','admin']);
    }

    public function create(User $user)
    {
        return in_array($user->type, ['doctor','admin']);
    }

    public function update(User $user, Drug $drug)
    {
        return in_array($user->type, ['doctor','admin']);
    }

    public function delete(User $user, Drug $drug)
    {
        return in_array($user->type, ['doctor','admin']);
    }
}
