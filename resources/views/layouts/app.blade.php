<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FocusForge') — FocusForge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen font-sans">

    <nav class="bg-gray-900 border-b border-gray-800 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-xl font-bold text-indigo-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                FocusForge
            </a>

            <div class="flex items-center gap-1 sm:gap-2">
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-500/20 text-indigo-400' : 'text-gray-400 hover:text-gray-100 hover:bg-gray-800' }} transition-colors">
                    Dashboard
                </a>
                <a href="{{ route('session.create') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('session.create') ? 'bg-indigo-500/20 text-indigo-400' : 'text-gray-400 hover:text-gray-100 hover:bg-gray-800' }} transition-colors">
                    New Session
                </a>
                <a href="{{ route('subjects.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('subjects.*') ? 'bg-indigo-500/20 text-indigo-400' : 'text-gray-400 hover:text-gray-100 hover:bg-gray-800' }} transition-colors">
                    Subjects
                </a>
                <a href="{{ route('session.history') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('session.history') ? 'bg-indigo-500/20 text-indigo-400' : 'text-gray-400 hover:text-gray-100 hover:bg-gray-800' }} transition-colors">
                    History
                </a>
                <a href="{{ route('planner') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('planner') ? 'bg-indigo-500/20 text-indigo-400' : 'text-gray-400 hover:text-gray-100 hover:bg-gray-800' }} transition-colors">
                    Planner
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        @if(session('success'))
            <div class="mb-4 bg-green-500/10 border border-green-500/30 text-green-400 rounded-lg px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-gray-800 py-6 text-center text-gray-600 text-sm">
        FocusForge &mdash; Study smarter, not harder.
    </footer>

</body>
</html>
