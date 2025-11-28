<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $users = User::whereType('patient');

        return view('dashboard', [
            'totalPatients' => $users->count(),
            'monthPatients' => $users->whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->count(),
            'drugsCount' => Drug::count(),                                    
        ]);
    }
}
