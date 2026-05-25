<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('appointments.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Appointment Details</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl space-y-4">
        {{-- Main Info --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                        @if($appointment->status==='approved') bg-blue-100 text-blue-700
                        @elseif($appointment->status==='completed') bg-green-100 text-green-700
                        @elseif($appointment->status==='cancelled') bg-red-100 text-red-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ ucfirst($appointment->status) }}
                    </span>
                    <p class="mt-2 text-lg font-semibold text-gray-900 dark:text-white">{{ $appointment->concern_type ?? 'General' }} Concern</p>
                </div>
                <p class="text-sm text-gray-500">{{ $appointment->scheduled_at->format('M d, Y · H:i') }}</p>
            </div>
            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div><p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Student</p><p class="font-medium text-gray-900 dark:text-white">{{ $appointment->student->name ?? '—' }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Counsellor</p><p class="font-medium text-gray-900 dark:text-white">{{ $appointment->counsellor->name ?? 'Not assigned' }}</p></div>
                <div class="sm:col-span-2"><p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Concern Description</p><p class="text-gray-700 dark:text-gray-300">{{ $appointment->concern }}</p></div>
            </div>
        </div>

        {{-- Counsellor Actions --}}
        @if(auth()->user()->isCounsellor() && $appointment->counsellor_id === auth()->id())
            @if($appointment->status === 'pending')
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Manage Request</h3>
                <div class="flex flex-wrap gap-3">
                    <form action="{{ route('appointments.approve', $appointment) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="rounded-xl bg-blue-600 text-white text-sm font-semibold px-4 py-2 hover:bg-blue-700 transition">Approve</button>
                    </form>
                    <form action="{{ route('appointments.reject', $appointment) }}" method="POST" onsubmit="return confirm('Reject this appointment?')">
                        @csrf @method('PATCH')
                        <button class="rounded-xl bg-red-600 text-white text-sm font-semibold px-4 py-2 hover:bg-red-700 transition">Reject</button>
                    </form>
                </div>
                <form action="{{ route('appointments.reschedule', $appointment) }}" method="POST" class="mt-4 flex items-end gap-3">
                    @csrf @method('PATCH')
                    <div class="flex-1">
                        <label class="text-xs text-gray-500 uppercase tracking-wider block mb-1">Reschedule To</label>
                        <input type="datetime-local" name="scheduled_at" min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                            class="block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-sm" />
                    </div>
                    <button class="rounded-xl bg-gray-800 text-white text-sm font-semibold px-4 py-2 hover:bg-gray-700 transition">Reschedule</button>
                </form>
            </div>
            @endif
            @if($appointment->status === 'approved')
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
                <a href="{{ route('appointments.notes', $appointment) }}" class="inline-flex items-center gap-2 rounded-xl bg-green-600 text-white text-sm font-semibold px-4 py-2 hover:bg-green-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Write Session Notes
                </a>
            </div>
            @endif
        @endif

        {{-- SOAP Notes (completed) --}}
        @if($appointment->status === 'completed' && $appointment->subjective)
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Session Notes</h3>
            <div class="space-y-4 text-sm">
                @foreach(['subjective'=>'Subjective','objective'=>'Objective','assessment'=>'Assessment','plan'=>'Plan','notes'=>'Remarks'] as $field=>$label)
                    @if($appointment->$field)
                    <div><p class="text-xs text-gray-500 uppercase tracking-wider mb-1">{{ $label }}</p><p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $appointment->$field }}</p></div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
