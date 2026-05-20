<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FarmerQuery;

class FarmerQueryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
        ]);

        $user = Auth::user();

        $query = FarmerQuery::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'open'
        ]);

        return redirect()->route('dashboard')->with('success', 'Query submitted successfully.');
    }
}
