<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold text-slate-800 dark:text-white">Counsellor Dashboard</h1>
            <p class="text-xs text-slate-400">Welcome back, {{ auth()->user()->name }} 👋</p>
        </div>
    </x-slot>

    @if($announcements->count())
        <div class="mb-5 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 px-5 py-3 flex items-center gap-3 shadow">
            <svg class="w-5 h-5 text-white shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd"/></svg>
            <p class="text-white text-sm font-medium">{{ $announcements->first()->title }}: {{ Str::limit($announcements->first()->body, 80) }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded-2xl p-5 text-white" style="background: linear-gradient(135deg, #06b6d4, #2563eb); box-shadow: 0 8px 24px rgba(6,182,212,0.35);">
            <p class="text-xs font-semibold uppercase tracking-wider opacity-80 mb-3">Today's Sessions</p>
            <p class="text-4xl font-bold">{{ $today }}</p>
            <p class="text-xs opacity-70 mt-1">Scheduled for today</p>
        </div>
        <div class="rounded-2xl p-5 text-white" style="background: linear-gradient(135deg, #f59e0b, #f97316); box-shadow: 0 8px 24px rgba(245,158,11,0.35);">
            <p class="text-xs font-semibold uppercase tracking-wider opacity-80 mb-3">Pending Requests</p>
            <p class="text-4xl font-bold">{{ $pending }}</p>
            <p class="text-xs opacity-70 mt-1">Awaiting your response</p>
        </div>
        <div class="rounded-2xl p-5 text-white flex flex-col justify-between" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9); box-shadow: 0 8px 24px rgba(139,92,246,0.35);">
            <p class="text-xs font-semibold uppercase tracking-wider opacity-80 mb-3">Quick Action</p>
            <a href="{{ route('appointments.index') }}" class="mt-auto inline-flex items-center justify-center rounded-xl text-white text-sm font-semibold px-4 py-2 transition" style="background:rgba(255,255,255,0.2)">
                View All Appointments →
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
            <h3 class="font-semibold text-slate-800 dark:text-white">Upcoming Appointments — Next 7 Days</h3>
        </div>
        @forelse($upcoming as $s)
        <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 dark:border-slate-800 last:border-0 hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-sm shadow">
                    {{ strtoupper(substr($s->student->name ?? '?', 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $s->student->name ?? '—' }}</p>
                    <p class="text-xs text-slate-400">{{ $s->concern_type }} · {{ $s->scheduled_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
            <a href="{{ route('appointments.show', $s) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 px-3 py-1.5 rounded-lg transition">View →</a>
        </div>
        @empty
        <div class="px-5 py-12 text-center text-sm text-slate-400">No upcoming appointments in the next 7 days.</div>
        @endforelse
    </div>
</x-app-layout>
