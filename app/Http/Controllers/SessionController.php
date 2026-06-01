<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function create()
    {
        $subjects = Subject::all();
        return view('session.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id'      => 'required|exists:subjects,id',
            'planned_minutes' => 'required|integer|min:5|max:480',
        ]);

        StudySession::create([
            'subject_id'      => $request->subject_id,
            'planned_minutes' => $request->planned_minutes,
            'status'          => 'pending',
            'date'            => Carbon::today()->toDateString(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Session created!');
    }

    public function start($id)
    {
        $session = StudySession::with(['subject', 'distractions'])->findOrFail($id);

        if ($session->status === 'pending') {
            $session->update(['status' => 'active']);
        }

        return view('session.start', compact('session'));
    }

    public function complete(Request $request, $id)
    {
        $session = StudySession::findOrFail($id);

        $request->validate([
            'actual_minutes' => 'required|integer|min:1',
        ]);

        $session->update([
            'actual_minutes' => $request->actual_minutes,
            'status'         => 'completed',
        ]);

        return redirect()->route('session.debrief', $session->id);
    }

    public function debrief($id)
    {
        $session = StudySession::with(['subject', 'distractions', 'debrief'])->findOrFail($id);
        return view('session.debrief', compact('session'));
    }

    public function history(Request $request)
    {
        $subjects = Subject::all();
        $query = StudySession::with(['subject', 'debrief'])
            ->withCount('distractions')
            ->where('status', 'completed')
            ->orderByDesc('date');

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $sessions = $query->paginate(15);

        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i)->toDateString();
            $mins = StudySession::where('date', $day)->where('status', 'completed')->sum('actual_minutes');
            $last7Days->push(['date' => $day, 'minutes' => $mins]);
        }

        return view('history', compact('sessions', 'subjects', 'last7Days'));
    }
}
