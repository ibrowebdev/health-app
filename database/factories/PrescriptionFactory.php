<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Prescription;
use App\Models\User;

class PrescriptionFactory extends Factory
{
    protected $model = Prescription::class;

    public function definition()
    {
        $patient = User::factory()->create(['type'=>'patient']);
        $doctor = User::factory()->create(['type'=>'doctor']);

        return [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
        ];
    }
}
