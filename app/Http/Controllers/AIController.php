<?php

namespace App\Http\Controllers;

use App\Models\Debrief;
use App\Models\StudySession;
use App\Models\Subject;
use App\Services\OpenRouterService;
use Illuminate\Http\Request;

class AIController extends Controller
{
    public function __construct(protected OpenRouterService $ai) {}

    public function debrief($sessionId)
    {
        $session = StudySession::with(['subject', 'distractions', 'debrief'])->findOrFail($sessionId);

        $subject         = $session->subject->name;
        $difficulty      = $session->subject->difficulty;
        $planned         = $session->planned_minutes;
        $actual          = $session->actual_minutes ?? $planned;
        $distractionCount = $session->distractions->count();

        $prompt = "Student studied {$subject} ({$difficulty}) for {$actual}min (planned {$planned}min). " .
                  "Distractions: {$distractionCount}. " .
                  "Give: 1) 2-line summary 2) one improvement tip 3) one motivation line. Be concise.";

        $summary = $this->ai->ask($prompt);

        $debrief = Debrief::updateOrCreate(
            ['session_id' => $sessionId],
            ['ai_summary' => $summary]
        );

        return response()->json(['summary' => $summary, 'debrief_id' => $debrief->id]);
    }

    public function weeklyPlan(Request $request)
    {
        $request->validate([
            'hours'      => 'required|numeric|min:1|max:50',
            'subject_ids' => 'required|array|min:1',
        ]);

        $subjects = Subject::whereIn('id', $request->subject_ids)->get();
        $subjectList = $subjects->map(fn($s) => "{$s->name} ({$s->difficulty})")->implode(', ');
        $hours = $request->hours;

        $prompt = "Student has {$hours}hrs this week. Subjects: {$subjectList}. " .
                  "Create a daily study plan Mon-Fri. Format as JSON array: [{\"day\":\"Monday\",\"subject\":\"...\",\"minutes\":60,\"priority\":\"high\"}]. No explanation, JSON only.";

        $raw = $this->ai->ask($prompt);

        $json = preg_replace('/```json\s*/i', '', $raw);
        $json = preg_replace('/```\s*/i', '', $json);
        $plan = json_decode(trim($json), true);

        return response()->json(['plan' => $plan ?? [], 'raw' => $raw]);
    }

    public function saveMood(Request $request, $sessionId)
    {
        $request->validate(['mood' => 'required|integer|min:1|max:5']);

        Debrief::updateOrCreate(
            ['session_id' => $sessionId],
            ['mood' => $request->mood]
        );

        return response()->json(['success' => true]);
    }
}
