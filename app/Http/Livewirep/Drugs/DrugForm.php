<?php

namespace App\Http\Livewire\Drugs;

use Livewire\Component;
use App\Models\Drug;

class DrugForm extends Component
{
    public $drug;
    public $name, $dosage_form, $strength, $description;

    public function mount($drug = null)
    {
        $this->drug = $drug;
        if ($drug) {
            $this->name = $drug->name;
            $this->dosage_form = $drug->dosage_form;
            $this->strength = $drug->strength;
            $this->description = $drug->description;
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|string',
            'dosage_form' => 'required|string',
            'strength' => 'required|string',
            'description' => 'nullable|string',
        ]);

        if ($this->drug) {
            $this->drug->update($validated);
            session()->flash('success', 'Drug updated');
            return redirect()->route('drugs.index');
        }

        Drug::create($validated);
        session()->flash('success', 'Drug created');
        return redirect()->route('drugs.index');
    }

    public function render()
    {
        return view('livewire.drugs.drug-form');
    }
}
