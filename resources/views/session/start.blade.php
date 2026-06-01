@extends('layouts.app')

@section('title', 'Session — ' . $session->subject->name)

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    {{-- Session header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $session->subject->name }}</h1>
            <div class="flex items-center gap-2 mt-1">
                <span class="badge-{{ $session->subject->difficulty }}">{{ ucfirst($session->subject->difficulty) }}</span>
                <span class="text-sm text-gray-400">{{ $session->planned_minutes }} min planned</span>
            </div>
        </div>
        <div class="w-4 h-4 rounded-full" style="background-color: {{ $session->subject->color }}"></div>
    </div>

    {{-- Pomodoro Timer --}}
    <div class="card flex flex-col items-center py-10 space-y-6">
        <div class="relative w-56 h-56">
            <svg class="w-full h-full -rotate-90" viewBox="0 0 200 200">
                <circle cx="100" cy="100" r="88" fill="none" stroke="#1f2937" stroke-width="12"/>
                <circle id="timer-circle" cx="100" cy="100" r="88" fill="none"
                        stroke="#6366f1" stroke-width="12"
                        stroke-linecap="round"
                        stroke-dasharray="553"
                        stroke-dashoffset="0"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span id="timer-display" class="text-5xl font-bold text-white tabular-nums">
                    {{ str_pad(floor($session->planned_minutes / 60), 2, '0', STR_PAD_LEFT) }}:{{ str_pad($session->planned_minutes % 60, 2, '0', STR_PAD_LEFT) }}
                </span>
                <span id="timer-label" class="text-sm text-gray-400 mt-1">remaining</span>
            </div>
        </div>

        <div class="flex gap-3">
            <button id="btn-pause" onclick="togglePause()" class="btn-secondary px-6">
                Pause
            </button>
        </div>
    </div>

    {{-- Distraction Logger --}}
    <div class="card space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-white">Distractions</h2>
            <span id="distraction-count" class="badge bg-red-500/20 text-red-400 text-sm">
                {{ $session->distractions->count() }}
            </span>
        </div>
        <div class="flex gap-2">
            <input type="text" id="distraction-note" placeholder="What distracted you? (optional)"
                   class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-indigo-500">
            <button onclick="logDistraction()" class="btn-danger text-sm px-4 py-2">
                Log
            </button>
        </div>
        <div id="distraction-list" class="space-y-1">
            @foreach($session->distractions as $d)
                <div class="text-xs text-gray-500 flex gap-2">
                    <span>{{ \Carbon\Carbon::parse($d->logged_at)->format('H:i') }}</span>
                    <span>{{ $d->note ?: '(no note)' }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Complete Session Form --}}
    <form id="complete-form" method="POST" action="{{ route('session.complete', $session->id) }}" class="card space-y-4">
        @csrf
        <input type="hidden" name="actual_minutes" id="actual-minutes-input" value="{{ $session->planned_minutes }}">
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Actual minutes studied</label>
            <input type="number" name="actual_minutes" id="actual-minutes-display"
                   value="{{ $session->planned_minutes }}" min="1"
                   class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-100 focus:outline-none focus:border-indigo-500">
        </div>
        <button type="submit" class="btn-primary w-full justify-center py-3 text-base">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Complete Session
        </button>
    </form>

</div>

<script>
    const SESSION_ID = {{ $session->id }};
    const PLANNED_MINUTES = {{ $session->planned_minutes }};
    const TOTAL_SECONDS = PLANNED_MINUTES * 60;
    const CIRCUMFERENCE = 2 * Math.PI * 88;

    const storageKey = `focusforge_session_${SESSION_ID}`;
    let savedData = JSON.parse(localStorage.getItem(storageKey) || 'null');
    let secondsLeft;
    let paused = false;
    let interval;

    if (savedData && savedData.startTime) {
        const elapsed = Math.floor((Date.now() - savedData.startTime) / 1000) - (savedData.pausedSeconds || 0);
        secondsLeft = Math.max(0, TOTAL_SECONDS - elapsed);
    } else {
        secondsLeft = TOTAL_SECONDS;
        localStorage.setItem(storageKey, JSON.stringify({ startTime: Date.now(), pausedSeconds: 0 }));
    }

    function formatTime(s) {
        const m = Math.floor(s / 60);
        const sec = s % 60;
        return String(m).padStart(2, '0') + ':' + String(sec).padStart(2, '0');
    }

    function updateDisplay() {
        document.getElementById('timer-display').textContent = formatTime(secondsLeft);
        const progress = (TOTAL_SECONDS - secondsLeft) / TOTAL_SECONDS;
        const offset = CIRCUMFERENCE * (1 - progress);
        document.getElementById('timer-circle').style.strokeDashoffset = CIRCUMFERENCE - offset;
        document.getElementById('actual-minutes-display').value = Math.max(1, Math.ceil((TOTAL_SECONDS - secondsLeft) / 60));
        document.getElementById('actual-minutes-input').value = document.getElementById('actual-minutes-display').value;
    }

    function tick() {
        if (!paused && secondsLeft > 0) {
            secondsLeft--;
            updateDisplay();
            if (secondsLeft === 0) {
                clearInterval(interval);
                document.getElementById('timer-label').textContent = 'Time\'s up!';
                document.getElementById('timer-circle').setAttribute('stroke', '#10b981');
                localStorage.removeItem(storageKey);
                setTimeout(() => document.getElementById('complete-form').submit(), 1500);
            }
        }
    }

    function togglePause() {
        paused = !paused;
        const btn = document.getElementById('btn-pause');
        btn.textContent = paused ? 'Resume' : 'Pause';
        btn.classList.toggle('bg-amber-500', paused);
        btn.classList.toggle('hover:bg-amber-600', paused);
    }

    function logDistraction() {
        const note = document.getElementById('distraction-note').value;
        fetch('{{ route('distraction.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ session_id: SESSION_ID, note: note }),
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('distraction-count').textContent = data.count;
            const list = document.getElementById('distraction-list');
            const item = document.createElement('div');
            item.className = 'text-xs text-gray-500 flex gap-2';
            const now = new Date();
            item.innerHTML = `<span>${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}</span><span>${note || '(no note)'}</span>`;
            list.prepend(item);
            document.getElementById('distraction-note').value = '';
        });
    }

    document.getElementById('actual-minutes-display').addEventListener('input', function() {
        document.getElementById('actual-minutes-input').value = this.value;
    });

    document.getElementById('timer-circle').style.strokeDasharray = CIRCUMFERENCE;
    updateDisplay();
    interval = setInterval(tick, 1000);
</script>
@endsection
