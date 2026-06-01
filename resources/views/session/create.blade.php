@extends('layouts.app')

@section('title', 'New Session')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">New Study Session</h1>
        <p class="text-gray-400 mt-1">Set up your focus block for today.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('session.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Subject</label>
                @if($subjects->isEmpty())
                    <div class="bg-amber-500/10 border border-amber-500/30 text-amber-400 rounded-lg px-4 py-3 text-sm">
                        No subjects yet.
                        <a href="{{ route('subjects.index') }}" class="underline ml-1">Add one first →</a>
                    </div>
                @else
                    <select name="subject_id" required
                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2.5 text-gray-100 focus:outline-none focus:border-indigo-500">
                        <option value="">— Choose a subject —</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }} ({{ ucfirst($subject->difficulty) }})
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Planned Duration (minutes)</label>
                <div class="flex gap-2 flex-wrap mb-3">
                    @foreach([15, 25, 30, 45, 60, 90] as $preset)
                        <button type="button" onclick="document.getElementById('planned_minutes').value={{ $preset }}"
                                class="px-3 py-1.5 bg-gray-800 hover:bg-gray-700 border border-gray-700 text-sm text-gray-300 rounded-lg transition-colors">
                            {{ $preset }}m
                        </button>
                    @endforeach
                </div>
                <input type="number" id="planned_minutes" name="planned_minutes"
                       value="{{ old('planned_minutes', 25) }}" min="5" max="480"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2.5 text-gray-100 focus:outline-none focus:border-indigo-500"
                       required>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1 justify-center py-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Create Session
                </button>
                <a href="{{ route('dashboard') }}" class="btn-secondary justify-center py-3 px-5">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
