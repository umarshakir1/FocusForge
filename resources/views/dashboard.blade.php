@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">Good day! 🎯</h1>
            <p class="text-gray-400 mt-1">{{ \Carbon\Carbon::today()->format('l, F j, Y') }}</p>
        </div>
        <a href="{{ route('session.create') }}" class="btn-primary text-base px-6 py-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Start New Session
        </a>
    </div>

    {{-- Stats Bar --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="card flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-white">{{ $todaySessions->count() }}</div>
                <div class="text-sm text-gray-400">Sessions Today</div>
            </div>
        </div>
        <div class="card flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-white">{{ $totalMinutes }}<span class="text-sm font-normal text-gray-400 ml-1">min</span></div>
                <div class="text-sm text-gray-400">Total Studied</div>
            </div>
        </div>
        <div class="card flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-white">{{ $completedCount }}</div>
                <div class="text-sm text-gray-400">Completed</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Today's Sessions --}}
        <div class="lg:col-span-2 space-y-4">
            <h2 class="text-lg font-semibold text-white">Today's Sessions</h2>

            @forelse($todaySessions as $session)
                <div class="card flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full flex-shrink-0" style="background-color: {{ $session->subject->color }}"></div>
                        <div>
                            <div class="font-semibold text-white">{{ $session->subject->name }}</div>
                            <div class="text-sm text-gray-400 flex items-center gap-2 mt-0.5">
                                <span class="badge-{{ $session->subject->difficulty }}">{{ ucfirst($session->subject->difficulty) }}</span>
                                <span>{{ $session->planned_minutes }} min planned</span>
                                @if($session->actual_minutes)
                                    <span>· {{ $session->actual_minutes }} min actual</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="badge-{{ $session->status }}">{{ ucfirst($session->status) }}</span>
                        @if($session->status === 'pending')
                            <a href="{{ route('session.start', $session->id) }}" class="btn-primary text-sm py-1.5">
                                Start
                            </a>
                        @elseif($session->status === 'active')
                            <a href="{{ route('session.start', $session->id) }}" class="btn-secondary text-sm py-1.5">
                                Resume
                            </a>
                        @else
                            <a href="{{ route('session.debrief', $session->id) }}" class="btn-secondary text-sm py-1.5">
                                Debrief
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card text-center py-12 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <p class="font-medium">No sessions today yet</p>
                    <p class="text-sm mt-1">Hit "Start New Session" to begin!</p>
                </div>
            @endforelse
        </div>

        {{-- Quick Add Subject --}}
        <div class="space-y-4">
            <h2 class="text-lg font-semibold text-white">Quick Add Subject</h2>
            <div class="card">
                <form method="POST" action="{{ route('subjects.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                        <input type="text" name="name" placeholder="e.g. Mathematics"
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-100 placeholder-gray-500 focus:outline-none focus:border-indigo-500"
                               required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Difficulty</label>
                        <select name="difficulty" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-100 focus:outline-none focus:border-indigo-500">
                            <option value="easy">Easy</option>
                            <option value="medium" selected>Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Color</label>
                        <input type="color" name="color" value="#6366f1"
                               class="w-full h-10 bg-gray-800 border border-gray-700 rounded-lg px-1 py-1 cursor-pointer focus:outline-none focus:border-indigo-500">
                    </div>
                    <button type="submit" class="btn-primary w-full justify-center">Add Subject</button>
                </form>
            </div>

            {{-- Subjects list --}}
            @if($subjects->count())
            <div class="card space-y-2">
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide">My Subjects</h3>
                @foreach($subjects as $subj)
                    <div class="flex items-center justify-between py-1">
                        <div class="flex items-center gap-2">
                            <div class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $subj->color }}"></div>
                            <span class="text-sm text-gray-200">{{ $subj->name }}</span>
                        </div>
                        <span class="badge-{{ $subj->difficulty }} text-xs">{{ ucfirst($subj->difficulty) }}</span>
                    </div>
                @endforeach
            </div>
            @endif
        </div>

    </div>

</div>
@endsection
