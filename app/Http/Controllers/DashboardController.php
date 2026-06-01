<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $todaySessions = StudySession::with('subject')
            ->where('date', $today)
            ->latest()
            ->get();

        $totalMinutes = $todaySessions->sum('actual_minutes');
        $completedCount = $todaySessions->where('status', 'completed')->count();
        $subjects = Subject::all();

        return view('dashboard', compact('todaySessions', 'totalMinutes', 'completedCount', 'subjects', 'today'));
    }
}
