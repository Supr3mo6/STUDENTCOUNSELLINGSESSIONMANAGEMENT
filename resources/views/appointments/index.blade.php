<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                @if(auth()->user()->isAdmin()) All Sessions
                @elseif(auth()->user()->isCounsellor()) My Appointments
                @else My Appointments @endif
            </h1>
        </div>
    </x-slot>

    @if(auth()->user()->isStudent())
    <div class="flex justify-center mb-5">
        <a href="{{ route('appointments.create') }}" class="inline-flex items-center gap-2 rounded-xl text-white text-sm font-semibold px-5 py-2.5 hover:opacity-90 transition" style="background: linear-gradient(135deg, #6366f1, #7c3aed)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Appointment
        </a>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-gray-800/50">
                    <tr>
                        @if(!auth()->user()->isStudent())
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Student</th>
                        @endif
                        @if(!auth()->user()->isCounsellor())
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Counsellor</th>
                        @endif
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Type</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Scheduled</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($appointments as $a)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40 transition">
                        @if(!auth()->user()->isStudent())
                        <td class="px-5 py-3 text-sm text-gray-900 dark:text-white">{{ $a->student->name ?? '—' }}</td>
                        @endif
                        @if(!auth()->user()->isCounsellor())
                        <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $a->counsellor->name ?? '—' }}</td>
                        @endif
                        <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $a->concern_type ?? '—' }}</td>
                        <td class="px-5 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $a->scheduled_at->format('M d, Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                                @if($a->status==='approved') bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                @elseif($a->status==='completed') bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300
                                @elseif($a->status==='cancelled') bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300
                                @else bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300 @endif">
                                {{ ucfirst($a->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('appointments.show', $a) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">View</a>
                            @if(auth()->user()->isCounsellor() && $a->status === 'pending')
                                <span class="mx-1 text-gray-300">|</span>
                                <form action="{{ route('appointments.approve', $a) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button class="text-xs font-semibold" style="color:#16a34a">Approve</button>
                                </form>
                                <span class="mx-1 text-gray-300">|</span>
                                <form action="{{ route('appointments.reject', $a) }}" method="POST" class="inline" onsubmit="return confirm('Reject this appointment?')">
                                    @csrf @method('PATCH')
                                    <button class="text-xs font-semibold" style="color:#dc2626">Reject</button>
                                </form>
                            @endif
                            @if(auth()->user()->isCounsellor() && $a->status === 'approved')
                                <span class="mx-1 text-gray-300">|</span>
                                <a href="{{ route('appointments.notes', $a) }}" class="text-xs font-semibold" style="color:#16a34a">Write Notes</a>
                            @endif
                            @if(auth()->user()->isStudent() && $a->status === 'pending')
                                <span class="mx-1 text-gray-300">|</span>
                                <form action="{{ route('appointments.cancel', $a) }}" method="POST" class="inline" onsubmit="return confirm('Cancel this appointment?')">
                                    @csrf @method('PATCH')
                                    <button class="text-xs font-semibold text-red-600 hover:text-red-800 dark:text-red-400">Cancel</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-gray-400">No appointments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($appointments->hasPages())
        <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-800">{{ $appointments->links() }}</div>
        @endif
    </div>
</x-app-layout>
