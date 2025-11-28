<?php

namespace App\Http\Livewire\Drugs;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Drug;

class DrugList extends Component
{
    use WithPagination;
    public $search = '';

    public function render()
    {
        $query = Drug::query();
        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }
        $drugs = $query->paginate(20);
        return view('livewire.drugs.drug-list', compact('drugs'));
    }
}
