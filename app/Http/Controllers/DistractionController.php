<?php

namespace App\Http\Controllers;

use App\Models\Distraction;
use App\Models\StudySession;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DistractionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:study_sessions,id',
            'note'       => 'nullable|string|max:255',
        ]);

        Distraction::create([
            'session_id' => $request->session_id,
            'note'       => $request->note,
            'logged_at'  => Carbon::now(),
        ]);

        $count = Distraction::where('session_id', $request->session_id)->count();

        return response()->json(['success' => true, 'count' => $count]);
    }
}
