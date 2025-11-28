<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Drug;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class DrugController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->authorizeResource(Drug::class, 'drug');
    // }

    public function index()
    {
        $drugs = Drug::paginate(20);
        return view('livewire.drugs.drug-list', compact('drugs'));
    }

    public function create()
    {
        return view('livewire.drugs.drug-form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'dosage_form' => 'required|string',
            'strength' => 'required|string',
        ]);

        $drug = Drug::create($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'related_model_type' => Drug::class,
            'related_model_id' => $drug->id,
            'action' => 'created drug',
        ]);

        return redirect()->route('drugs.index')->with('success','Drug created');
    }

    public function edit(Drug $drug)
    {
        return view('livewire.drugs.drug-form', compact('drug'));
    }

    public function update(Request $request, Drug $drug)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'dosage_form' => 'required|string',
            'strength' => 'required|string',
        ]);

        $drug->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'related_model_type' => Drug::class,
            'related_model_id' => $drug->id,
            'action' => 'updated drug',
        ]);

        return redirect()->route('drugs.index')->with('success','Drug updated');
    }

    public function destroy(Drug $drug)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'related_model_type' => Drug::class,
            'related_model_id' => $drug->id,
            'action' => 'deleted drug',
        ]);

        $drug->delete();
        return redirect()->route('drugs.index')->with('success','Drug deleted');
    }
}
