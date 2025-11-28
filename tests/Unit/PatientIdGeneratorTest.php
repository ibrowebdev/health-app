<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\PatientIdGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class PatientIdGeneratorTest extends TestCase
{
    use RefreshDatabase;

    public function test_generates_incremental_patient_ids()
    {
        $gen = new PatientIdGenerator();

        User::factory()->create(['patient_id' => 'PAT-0001', 'type' => 'patient']);
        $next = $gen->generate();
        $this->assertEquals('PAT-0002', $next);
    }
}
