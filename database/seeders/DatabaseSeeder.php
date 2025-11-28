<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // User::factory()->create([
        //     'name' => 'Admin',
        //     'email' => 'admin@example.com',
        // ]);

        // Sample doctors and patients
        User::factory()->create(['name'=>'Abu Maryam','email'=>'doctor@example.com','type'=>'doctor']);
        User::factory()->create(['name'=>'Admin User','email'=>'admin@example.com','type'=>'admin']);

        $doctor = User::factory()->create(['name'=>'Dr. Jane','email'=>'drjane@example.com','type'=>'doctor']);
        // Create some patients assigned to $doctor
        User::factory()->count(5)->create(['type'=>'patient','assigned_doctor_id'=>$doctor->id]);

        // Drugs seeder
        $this->call(DrugsSeeder::class);
    }
}
