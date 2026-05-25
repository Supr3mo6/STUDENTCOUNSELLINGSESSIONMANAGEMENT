<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SCMS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased" style="font-family:'Inter',sans-serif;background:#eef2f7;color:#1e293b">
<div x-data="{ sidebarOpen: true }" class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside :class="sidebarOpen ? 'w-64' : 'w-0 overflow-hidden'"
           class="flex-shrink-0 transition-all duration-300 flex flex-col shadow-2xl z-30"
           style="background: linear-gradient(180deg, #1e1b4b 0%, #312e81 40%, #4c1d95 100%)">

        {{-- Logo --}}
        <div class="px-5 py-5" style="border-bottom: 1px solid rgba(255,255,255,0.1)">
        </div>

        {{-- User Info --}}
        @auth
        <div class="px-5 py-3" style="border-bottom: 1px solid rgba(255,255,255,0.1)">
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <p class="px-4 text-xs font-semibold uppercase tracking-widest mb-2" style="color:rgba(199,210,254,0.6)">Main</p>

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="{{ request()->routeIs('dashboard') ? 'background:rgba(255,255,255,0.15);color:#fff;font-weight:600' : 'color:rgba(199,210,254,0.85)' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            @if(!auth()->user()->isAdmin())
            <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="{{ request()->routeIs('appointments.*') ? 'background:rgba(255,255,255,0.15);color:#fff;font-weight:600' : 'color:rgba(199,210,254,0.85)' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Appointments
            </a>
            @endif

            @if(auth()->user()->isAdmin())
            <p class="px-4 text-xs font-semibold uppercase tracking-widest mt-4 mb-2" style="color:rgba(199,210,254,0.6)">Management</p>
            <a href="{{ route('users.index', ['role'=>'student']) }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="{{ request()->routeIs('users.*') && request()->get('role','student')==='student' ? 'background:rgba(255,255,255,0.15);color:#fff;font-weight:600' : 'color:rgba(199,210,254,0.85)' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Students
            </a>
            <a href="{{ route('users.index', ['role'=>'counsellor']) }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="{{ request()->routeIs('users.*') && request()->get('role')==='counsellor' ? 'background:rgba(255,255,255,0.15);color:#fff;font-weight:600' : 'color:rgba(199,210,254,0.85)' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Counsellors
            </a>
            <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="{{ request()->routeIs('appointments.*') ? 'background:rgba(255,255,255,0.15);color:#fff;font-weight:600' : 'color:rgba(199,210,254,0.85)' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Sessions
            </a>
            <a href="{{ route('announcements.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="{{ request()->routeIs('announcements.*') ? 'background:rgba(255,255,255,0.15);color:#fff;font-weight:600' : 'color:rgba(199,210,254,0.85)' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                Announcements
            </a>
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="{{ request()->routeIs('reports.*') ? 'background:rgba(255,255,255,0.15);color:#fff;font-weight:600' : 'color:rgba(199,210,254,0.85)' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Reports
            </a>
            @endif

            @if(auth()->user()->isStudent())
            @endif

            <p class="px-4 text-xs font-semibold uppercase tracking-widest mt-4 mb-2" style="color:rgba(199,210,254,0.6)">Account</p>
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="{{ request()->routeIs('profile.*') ? 'background:rgba(255,255,255,0.15);color:#fff;font-weight:600' : 'color:rgba(199,210,254,0.85)' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all" style="color:rgba(199,210,254,0.85)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Log Out
                </button>
            </form>
        </nav>
        @endauth
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Top Bar --}}
        <header style="background:#fff;border-bottom:1px solid #e2e8f0;padding:12px 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 3px rgba(0,0,0,0.06);z-index:20">
            <div class="flex items-center gap-4">
                @isset($header)
                    <div>{{ $header }}</div>
                @endisset
            </div>
            @auth
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-sm" style="background: linear-gradient(135deg, #f472b6, #a855f7)">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
            @endauth
        </header>

        {{-- Impersonation Banner --}}
        @if(session('original_admin_id'))
        <div style="background:#f59e0b;padding:8px 24px;display:flex;align-items:center;justify-content:space-between">
            <span style="color:#fff;font-size:0.875rem;font-weight:600">
                ⚠️ You are logged in as <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})
            </span>
            <form method="POST" action="{{ route('impersonate.stop') }}">
                @csrf
                <button type="submit" style="background:#fff;color:#92400e;font-size:0.75rem;font-weight:700;padding:4px 14px;border-radius:8px;border:none;cursor:pointer">
                    ← Switch Back to Admin
                </button>
            </form>
        </div>
        @endif

        {{-- Flash Messages --}}
        <div style="padding:12px 24px 0;display:flex;flex-direction:column;gap:8px">
            @if(session('success'))
                <div x-data="{show:true}" x-show="show" x-transition
                     class="flex items-center gap-3 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                    <button @click="show=false" class="ml-auto text-green-600">✕</button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{show:true}" x-show="show" x-transition
                     class="flex items-center gap-3 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                    <button @click="show=false" class="ml-auto text-red-600">✕</button>
                </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto" style="padding:24px;background:#eef2f7">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
