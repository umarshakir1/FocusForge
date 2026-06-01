@extends('layouts.app')

@section('title', 'Subjects')

@section('content')
<div class="space-y-8">

    <div>
        <h1 class="text-2xl font-bold text-white">Subjects</h1>
        <p class="text-gray-400 mt-1">Manage your study subjects.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Add Subject Form --}}
        <div class="card space-y-4">
            <h2 class="font-semibold text-white">Add New Subject</h2>
            <form method="POST" action="{{ route('subjects.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Mathematics"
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
                <button type="submit" class="btn-primary w-full justify-center">
                    Add Subject
                </button>
            </form>
        </div>

        {{-- Subjects List --}}
        <div class="lg:col-span-2">
            @if($subjects->isEmpty())
                <div class="card text-center py-12 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <p class="font-medium">No subjects yet.</p>
                    <p class="text-sm mt-1">Add your first subject using the form.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($subjects as $subject)
                        <div class="card flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center text-lg font-bold text-white"
                                     style="background-color: {{ $subject->color }}">
                                    {{ strtoupper(substr($subject->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-white">{{ $subject->name }}</div>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="badge-{{ $subject->difficulty }}">{{ ucfirst($subject->difficulty) }}</span>
                                        <span class="text-xs text-gray-500">{{ $subject->sessions_count }} session{{ $subject->sessions_count != 1 ? 's' : '' }}</span>
                                    </div>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('subjects.destroy', $subject->id) }}"
                                  onsubmit="return confirm('Delete {{ addslashes($subject->name) }}? This will also delete its sessions.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger text-sm py-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
