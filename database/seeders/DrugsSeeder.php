<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Drug;

class DrugsSeeder extends Seeder
{
    public function run(): void
    {
        Drug::factory()->count(20)->create();
    }
}
