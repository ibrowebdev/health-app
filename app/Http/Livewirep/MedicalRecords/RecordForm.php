<?php

namespace App\Http\Livewire\MedicalRecords;

use Livewire\Component;
use App\Models\User;
use App\Models\Drug;

class RecordForm extends Component
{
    public $patient;
    public $complaint;
    public $diagnosis;
    public $notes;
    public $visit_date;
    public $visit_time;
    public $drugs = [];

    public function mount($patient = null)
    {
        $this->patient = $patient;
        $this->visit_date = now()->format('Y-m-d');
        $this->visit_time = now()->format('H:i');
    }

    public function addDrugRow()
    {
        $this->drugs[] = ['drug_id'=>null,'dosage'=>null,'frequency'=>null,'duration'=>null];
    }

    public function removeDrugRow($index)
    {
        unset($this->drugs[$index]);
        $this->drugs = array_values($this->drugs);
    }

    public function render()
    {
        $drugs = Drug::all();
        return view('livewire.medical-records.record-form', compact('drugs'));
    }
}
