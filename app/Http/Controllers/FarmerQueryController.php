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
    public function reply(Request $request, FarmerQuery $query)
    {
        $validated = $request->validate([
            'reply' => 'required|string|max:2000',
        ]);
        $user = Auth::user();
        // Only allow replying if not your own query and not already replied
        if ($query->user_id === $user->id) {
            return back()->withErrors('You cannot reply to your own query.');
        }
        if ($query->reply) {
            return back()->withErrors('This query has already been replied to.');
        }
        $query->reply = $validated['reply'];
        $query->replied_by = $user->id;
        $query->status = 'resolved';
        $query->save();
        return back()->with('success', 'Reply submitted successfully.');
    }
}
