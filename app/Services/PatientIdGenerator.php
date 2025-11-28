<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PatientIdGenerator
{
    protected $prefix = 'PAT-';
    protected $padding = 4;

    public function generate()
    {
        $last = DB::table('users')->whereNotNull('patient_id')->orderByDesc('id')->value('patient_id');
        if (!$last) {
            $seq = 1;
        } else {
            $seq = (int)str_replace($this->prefix, '', $last) + 1;
        }
        return $this->prefix . str_pad($seq, $this->padding, '0', STR_PAD_LEFT);
    }
}
