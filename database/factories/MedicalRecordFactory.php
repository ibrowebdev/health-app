<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\MedicalRecord;
use App\Models\User;

class MedicalRecordFactory extends Factory
{
    protected $model = MedicalRecord::class;

    public function definition()
    {
        $patient = User::factory()->create(['type'=>'patient']);
        $doctor = User::factory()->create(['type'=>'doctor']);

        return [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'complaint' => $this->faker->sentence(),
            'diagnosis' => $this->faker->sentence(),
            'notes' => $this->faker->paragraph(),
            'visit_date' => $this->faker->date(),
            'visit_time' => $this->faker->time(),
        ];
    }
}
