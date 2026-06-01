@extends('layouts.app')

@section('title', 'History')

@section('content')
<div class="space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Session History</h1>
            <p class="text-gray-400 mt-1">All completed study sessions.</p>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('session.history') }}" class="flex gap-2">
            <select name="subject_id" onchange="this.form.submit()"
                    class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-100 focus:outline-none focus:border-indigo-500">
                <option value="">All subjects</option>
                @foreach($subjects as $subj)
                    <option value="{{ $subj->id }}" {{ request('subject_id') == $subj->id ? 'selected' : '' }}>
                        {{ $subj->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Bar Chart —Last 7 Days --}}
    <div class="card">
        <h2 class="font-semibold text-white mb-4">Minutes Studied — Last 7 Days</h2>
        @php $maxMin = max(1, $last7Days->max('minutes')); @endphp
        <div class="flex items-end gap-2 h-32">
            @foreach($last7Days as $day)
                @php
                    $pct = round(($day['minutes'] / $maxMin) * 100);
                    $label = \Carbon\Carbon::parse($day['date'])->format('D');
                @endphp
                <div class="flex flex-col items-center flex-1 gap-1">
                    <span class="text-xs text-gray-500">{{ $day['minutes'] > 0 ? $day['minutes'].'m' : '' }}</span>
                    <div class="w-full bg-indigo-500/30 rounded-t-sm transition-all"
                         style="height: {{ max(4, $pct) }}%; min-height: 4px; background-color: {{ $day['minutes'] > 0 ? '#6366f1' : '#374151' }}">
                    </div>
                    <span class="text-xs text-gray-500">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Sessions Table --}}
    @if($sessions->isEmpty())
        <div class="card text-center py-12 text-gray-500">
            <p class="font-medium">No completed sessions found.</p>
        </div>
    @else
        <div class="card overflow-x-auto p-0">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800">
                        <th class="text-left text-gray-400 font-medium px-5 py-3">Date</th>
                        <th class="text-left text-gray-400 font-medium px-5 py-3">Subject</th>
                        <th class="text-center text-gray-400 font-medium px-4 py-3">Planned</th>
                        <th class="text-center text-gray-400 font-medium px-4 py-3">Actual</th>
                        <th class="text-center text-gray-400 font-medium px-4 py-3">Distractions</th>
                        <th class="text-center text-gray-400 font-medium px-4 py-3">Mood</th>
                        <th class="text-left text-gray-400 font-medium px-5 py-3">AI Summary</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($sessions as $session)
                        <tr class="hover:bg-gray-800/50 transition-colors">
                            <td class="px-5 py-3 text-gray-300 whitespace-nowrap">
                                {{ $session->date->format('M j, Y') }}
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full flex-shrink-0" style="background-color: {{ $session->subject->color }}"></div>
                                    <span class="text-gray-200 font-medium">{{ $session->subject->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-400">{{ $session->planned_minutes }}m</td>
                            <td class="px-4 py-3 text-center">
                                <span class="{{ $session->actual_minutes >= $session->planned_minutes ? 'text-green-400' : 'text-amber-400' }} font-medium">
                                    {{ $session->actual_minutes ?? '—' }}m
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="badge bg-red-500/10 text-red-400">
                                    {{ $session->distractions_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($session->debrief && $session->debrief->mood)
                                    <span class="text-amber-400">{{ str_repeat('⭐', $session->debrief->mood) }}</span>
                                @else
                                    <span class="text-gray-600">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 max-w-xs">
                                @if($session->debrief && $session->debrief->ai_summary)
                                    <p class="text-gray-400 text-xs truncate">{{ Str::limit($session->debrief->ai_summary, 80) }}</p>
                                @else
                                    <span class="text-gray-600 text-xs">No debrief</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('session.debrief', $session->id) }}" class="text-indigo-400 hover:text-indigo-300 text-xs">View →</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-center">
            {{ $sessions->withQueryString()->links() }}
        </div>
    @endif

</div>
@endsection
