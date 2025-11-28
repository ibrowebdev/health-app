<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\MedicalRecord;
use App\Models\Drug;
use App\Policies\PatientPolicy;
use App\Policies\MedicalRecordPolicy;
use App\Policies\DrugPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => PatientPolicy::class,
        MedicalRecord::class => MedicalRecordPolicy::class,
        Drug::class => DrugPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
