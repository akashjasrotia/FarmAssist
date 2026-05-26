<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // User's own queries
        $myQueries = $user->farmerQueries()->latest()->get();
        // All other users' queries (open only)
        $otherQueries = \App\Models\FarmerQuery::where('user_id', '!=', $user->id)
            ->where('status', 'open')
            ->latest()->get();
        return view('dashboard', compact('user', 'myQueries', 'otherQueries'));
    }
}
