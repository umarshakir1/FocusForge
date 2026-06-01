@extends('layouts.app')

@section('title', 'Weekly Planner')

@section('content')
<div class="max-w-3xl mx-auto space-y-8">

    <div>
        <h1 class="text-2xl font-bold text-white">AI Weekly Planner</h1>
        <p class="text-gray-400 mt-1">Let AI build your Mon–Fri study schedule.</p>
    </div>

    <div class="card space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2">Available hours this week</label>
            <input type="number" id="hours-input" value="10" min="1" max="50" step="0.5"
                   class="w-full sm:w-48 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2.5 text-gray-100 focus:outline-none focus:border-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2">Select subjects</label>
            @if($subjects->isEmpty())
                <div class="text-sm text-amber-400">
                    No subjects yet. <a href="{{ route('subjects.index') }}" class="underline">Add some →</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($subjects as $subject)
                        <label class="flex items-center gap-3 p-3 bg-gray-800 rounded-lg cursor-pointer hover:bg-gray-700 transition-colors">
                            <input type="checkbox" name="subject_ids[]" value="{{ $subject->id }}"
                                   class="w-4 h-4 rounded border-gray-600 text-indigo-500 bg-gray-700 focus:ring-indigo-500 focus:ring-offset-gray-900">
                            <div class="w-3 h-3 rounded-full" style="background-color: {{ $subject->color }}"></div>
                            <span class="text-sm text-gray-200">{{ $subject->name }}</span>
                            <span class="badge-{{ $subject->difficulty }} ml-auto">{{ ucfirst($subject->difficulty) }}</span>
                        </label>
                    @endforeach
                </div>
            @endif
        </div>

        <button onclick="generatePlan()" id="btn-plan" class="btn-primary py-3 px-8">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
            Generate Weekly Plan
        </button>

        <div id="plan-loading" class="hidden flex items-center gap-3 text-gray-400 text-sm py-2">
            <svg class="w-5 h-5 animate-spin text-indigo-400" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            AI is building your plan…
        </div>
    </div>

    {{-- Plan Output --}}
    <div id="plan-output" class="hidden space-y-4">
        <h2 class="text-lg font-semibold text-white">Your Weekly Plan</h2>
        <div id="plan-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>
        <div id="plan-raw" class="hidden card text-xs text-gray-500 font-mono whitespace-pre-wrap overflow-x-auto"></div>
        <button onclick="document.getElementById('plan-raw').classList.toggle('hidden')"
                class="text-xs text-gray-500 hover:text-gray-400 underline">
            Toggle raw AI response
        </button>
    </div>

</div>

<script>
    const PRIORITY_COLORS = {
        high:   'bg-red-500/20 text-red-400 border-red-500/30',
        medium: 'bg-amber-500/20 text-amber-400 border-amber-500/30',
        low:    'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
    };

    function generatePlan() {
        const hours = document.getElementById('hours-input').value;
        const checkboxes = document.querySelectorAll('input[name="subject_ids[]"]:checked');
        const subjectIds = Array.from(checkboxes).map(c => parseInt(c.value));

        if (!subjectIds.length) {
            alert('Please select at least one subject.');
            return;
        }

        const btn = document.getElementById('btn-plan');
        btn.disabled = true;
        btn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg> Generating…';
        document.getElementById('plan-loading').classList.remove('hidden');
        document.getElementById('plan-output').classList.add('hidden');

        fetch('{{ route('ai.weeklyPlan') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ hours, subject_ids: subjectIds }),
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('plan-loading').classList.add('hidden');
            document.getElementById('plan-output').classList.remove('hidden');
            document.getElementById('plan-raw').textContent = data.raw || '';

            const grid = document.getElementById('plan-grid');
            grid.innerHTML = '';

            if (data.plan && data.plan.length) {
                const grouped = {};
                data.plan.forEach(item => {
                    if (!grouped[item.day]) grouped[item.day] = [];
                    grouped[item.day].push(item);
                });

                Object.entries(grouped).forEach(([day, items]) => {
                    const col = document.createElement('div');
                    col.className = 'card space-y-2';
                    const total = items.reduce((s, i) => s + (parseInt(i.minutes) || 0), 0);
                    col.innerHTML = `<div class="flex items-center justify-between">
                        <h3 class="font-semibold text-white">${day}</h3>
                        <span class="text-xs text-gray-400">${total}m total</span>
                    </div>`;

                    items.forEach(item => {
                        const priority = (item.priority || 'medium').toLowerCase();
                        const colorClass = PRIORITY_COLORS[priority] || PRIORITY_COLORS.medium;
                        const card = document.createElement('div');
                        card.className = `rounded-lg p-3 border ${colorClass} space-y-1`;
                        card.innerHTML = `<div class="font-medium text-sm">${item.subject}</div>
                            <div class="flex items-center justify-between text-xs opacity-80">
                                <span>${item.minutes} min</span>
                                <span class="capitalize">${priority}</span>
                            </div>`;
                        col.appendChild(card);
                    });

                    grid.appendChild(col);
                });
            } else {
                grid.innerHTML = '<div class="col-span-full text-gray-500 text-sm">Could not parse plan. See raw response below.</div>';
                document.getElementById('plan-raw').classList.remove('hidden');
            }

            btn.disabled = false;
            btn.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Regenerate`;
        })
        .catch(err => {
            document.getElementById('plan-loading').classList.add('hidden');
            alert('Failed to generate plan. Please try again.');
            btn.disabled = false;
            btn.textContent = 'Generate Weekly Plan';
        });
    }
</script>
@endsection
