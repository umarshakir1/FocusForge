@extends('layouts.app')

@section('title', 'Debrief — ' . $session->subject->name)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-white">Session Debrief</h1>
        <p class="text-gray-400 mt-1">{{ $session->date->format('l, F j, Y') }}</p>
    </div>

    {{-- Summary Card --}}
    <div class="card space-y-4">
        <div class="flex items-center gap-3">
            <div class="w-4 h-4 rounded-full" style="background-color: {{ $session->subject->color }}"></div>
            <h2 class="text-lg font-semibold text-white">{{ $session->subject->name }}</h2>
            <span class="badge-{{ $session->subject->difficulty }}">{{ ucfirst($session->subject->difficulty) }}</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-gray-800 rounded-lg p-3 text-center">
                <div class="text-xl font-bold text-white">{{ $session->planned_minutes }}</div>
                <div class="text-xs text-gray-400 mt-0.5">Planned (min)</div>
            </div>
            <div class="bg-gray-800 rounded-lg p-3 text-center">
                <div class="text-xl font-bold {{ $session->actual_minutes >= $session->planned_minutes ? 'text-green-400' : 'text-amber-400' }}">
                    {{ $session->actual_minutes ?? '—' }}
                </div>
                <div class="text-xs text-gray-400 mt-0.5">Actual (min)</div>
            </div>
            <div class="bg-gray-800 rounded-lg p-3 text-center">
                <div class="text-xl font-bold text-red-400">{{ $session->distractions->count() }}</div>
                <div class="text-xs text-gray-400 mt-0.5">Distractions</div>
            </div>
            <div class="bg-gray-800 rounded-lg p-3 text-center">
                @php
                    $pct = $session->planned_minutes > 0
                        ? round(($session->actual_minutes / $session->planned_minutes) * 100)
                        : 0;
                @endphp
                <div class="text-xl font-bold {{ $pct >= 80 ? 'text-green-400' : 'text-amber-400' }}">{{ $pct }}%</div>
                <div class="text-xs text-gray-400 mt-0.5">Completion</div>
            </div>
        </div>
    </div>

    {{-- AI Debrief --}}
    <div class="card space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                AI Debrief
            </h2>
            <button id="btn-generate" onclick="generateDebrief()" class="btn-primary text-sm py-1.5">
                Generate
            </button>
        </div>

        <div id="debrief-result" class="hidden">
            <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-lg p-4 text-gray-200 text-sm leading-relaxed whitespace-pre-wrap" id="debrief-text"></div>
        </div>

        @if($session->debrief && $session->debrief->ai_summary)
            <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-lg p-4 text-gray-200 text-sm leading-relaxed whitespace-pre-wrap">{{ $session->debrief->ai_summary }}</div>
        @endif

        <div id="debrief-loading" class="hidden flex items-center gap-3 text-gray-400 text-sm py-2">
            <svg class="w-5 h-5 animate-spin text-indigo-400" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            Generating your debrief…
        </div>
    </div>

    {{-- Mood Rating --}}
    <div class="card space-y-3">
        <h2 class="font-semibold text-white">How was this session?</h2>
        <div class="flex gap-2" id="mood-stars">
            @for($i = 1; $i <= 5; $i++)
                <button onclick="saveMood({{ $i }})"
                        class="mood-star text-3xl transition-transform hover:scale-110 focus:outline-none"
                        data-value="{{ $i }}"
                        title="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                    {{ ($session->debrief && $session->debrief->mood >= $i) ? '⭐' : '☆' }}
                </button>
            @endfor
        </div>
        <div id="mood-saved" class="hidden text-sm text-green-400">Mood saved!</div>
    </div>

    {{-- Actions --}}
    <div class="flex gap-3">
        <a href="{{ route('dashboard') }}" class="btn-primary flex-1 justify-center py-3">
            Back to Dashboard
        </a>
        <a href="{{ route('session.create') }}" class="btn-secondary justify-center py-3 px-5">
            New Session
        </a>
    </div>

</div>

<script>
    const SESSION_ID = {{ $session->id }};

    function generateDebrief() {
        const btn = document.getElementById('btn-generate');
        const loading = document.getElementById('debrief-loading');
        const result = document.getElementById('debrief-result');

        btn.disabled = true;
        btn.textContent = 'Generating…';
        loading.classList.remove('hidden');
        result.classList.add('hidden');

        fetch(`/ai/debrief/${SESSION_ID}`)
            .then(r => r.json())
            .then(data => {
                document.getElementById('debrief-text').textContent = data.summary;
                result.classList.remove('hidden');
                loading.classList.add('hidden');
                btn.textContent = 'Regenerate';
                btn.disabled = false;
            })
            .catch(() => {
                loading.classList.add('hidden');
                btn.textContent = 'Retry';
                btn.disabled = false;
            });
    }

    function saveMood(value) {
        const stars = document.querySelectorAll('.mood-star');
        stars.forEach((star, i) => {
            star.textContent = i < value ? '⭐' : '☆';
        });

        fetch(`/ai/mood/${SESSION_ID}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ mood: value }),
        }).then(() => {
            const saved = document.getElementById('mood-saved');
            saved.classList.remove('hidden');
            setTimeout(() => saved.classList.add('hidden'), 2000);
        });
    }
</script>
@endsection
