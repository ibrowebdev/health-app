<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index()
    {

        return view('prescriptions.prescription-list');
    }

    public function show(Prescription $prescription)
    {
        return view('livewire.prescriptions.prescription-details', compact('prescription'));
    }
}
