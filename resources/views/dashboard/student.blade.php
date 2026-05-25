<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold text-slate-800 dark:text-white">Student Dashboard</h1>
            <p class="text-xs text-slate-400">Welcome back, {{ auth()->user()->name }} 👋</p>
        </div>
    </x-slot>

    @if($latestSession)
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        @php
        $cardStyles = [
            'pending'   => ['Pending',   'background: linear-gradient(135deg, #f59e0b, #f97316); box-shadow: 0 8px 24px rgba(245,158,11,0.35);'],
            'approved'  => ['Approved',  'background: linear-gradient(135deg, #06b6d4, #2563eb); box-shadow: 0 8px 24px rgba(6,182,212,0.35);'],
            'completed' => ['Completed', 'background: linear-gradient(135deg, #22c55e, #059669); box-shadow: 0 8px 24px rgba(34,197,94,0.35);'],
            'cancelled' => ['Cancelled', 'background: linear-gradient(135deg, #f43f5e, #dc2626); box-shadow: 0 8px 24px rgba(244,63,94,0.35);'],
        ];
        @endphp
        @foreach($cardStyles as $status => [$label, $style])
        <div class="rounded-2xl p-5 text-white" style="{{ $style }}">
            <p class="text-xs font-semibold uppercase tracking-wider opacity-80 mb-2">{{ $label }}</p>
            <p class="text-4xl font-bold">{{ $counts[$status] ?? 0 }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-5 mb-5">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Latest Appointment</p>
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold text-slate-800 dark:text-white">{{ $latestSession->concern_type ?? 'General' }}</p>
                    <p class="text-sm text-slate-400 mt-0.5">{{ $latestSession->scheduled_at->format('M d, Y H:i') }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">with {{ $latestSession->counsellor->name ?? 'TBA' }}</p>
                </div>
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full
                    @if($latestSession->status==='approved') bg-blue-100 text-blue-700
                    @elseif($latestSession->status==='completed') bg-green-100 text-green-700
                    @elseif($latestSession->status==='cancelled') bg-red-100 text-red-700
                    @else bg-amber-100 text-amber-700 @endif">
                    {{ ucfirst($latestSession->status) }}
                </span>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Next Approved Session</p>
            @if($nextSession)
                <p class="font-semibold text-slate-800 dark:text-white">{{ $nextSession->counsellor->name ?? 'TBA' }}</p>
                <p class="text-sm text-slate-400 mt-0.5">{{ $nextSession->scheduled_at->format('l, M d, Y') }}</p>
                <p class="text-sm text-slate-400">{{ $nextSession->scheduled_at->format('H:i') }}</p>
            @else
                <p class="text-sm text-slate-400">No upcoming approved sessions.</p>
                <a href="{{ route('appointments.create') }}" class="mt-3 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-800">Book one now →</a>
            @endif
        </div>
    </div>

    <div class="flex justify-center">
        <a href="{{ route('appointments.create') }}" class="inline-flex items-center gap-2 rounded-2xl text-white font-semibold px-6 py-3 hover:opacity-90 transition" style="background: linear-gradient(135deg, #6366f1, #7c3aed); box-shadow: 0 8px 24px rgba(99,102,241,0.35);">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Request New Appointment
        </a>
    </div>

    @else
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-14 shadow-sm text-center">
        <div class="w-16 h-16 rounded-2xl bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <p class="text-slate-500 mb-5 text-sm">You haven't made any appointments yet.</p>
        <a href="{{ route('appointments.create') }}" class="inline-flex items-center gap-2 rounded-2xl text-white font-semibold px-6 py-3 hover:opacity-90 transition" style="background: linear-gradient(135deg, #6366f1, #7c3aed); box-shadow: 0 8px 24px rgba(99,102,241,0.35);">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Request an Appointment
        </a>
    </div>
    @endif
</x-app-layout>
