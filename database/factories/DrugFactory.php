<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Drug;

class DrugFactory extends Factory
{
    protected $model = Drug::class;

    public function definition()
    {
        return [
            'name' => $this->faker->unique()->word(),
            'description' => $this->faker->sentence(),
            'dosage_form' => $this->faker->randomElement(['tablet','capsule','syrup','injection']),
            'strength' => $this->faker->randomElement(['100mg','250mg','500mg']),
        ];
    }
}
