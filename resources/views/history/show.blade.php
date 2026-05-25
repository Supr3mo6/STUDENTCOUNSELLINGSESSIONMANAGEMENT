<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('history.index') }}" style="color:#94a3b8">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-lg font-bold" style="color:#1e293b">Session Details</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    @php
                    $badge = match($appointment->status) {
                        'approved'  => 'background:#dbeafe;color:#1d4ed8',
                        'completed' => 'background:#dcfce7;color:#15803d',
                        'cancelled' => 'background:#fee2e2;color:#b91c1c',
                        default     => 'background:#fef9c3;color:#a16207',
                    };
                    @endphp
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full" style="{{ $badge }}">{{ ucfirst($appointment->status) }}</span>
                    <p class="mt-2 text-lg font-semibold" style="color:#1e293b">{{ $appointment->concern_type ?? 'General' }} Concern</p>
                </div>
                <p class="text-sm" style="color:#94a3b8">{{ $appointment->scheduled_at->format('M d, Y · H:i') }}</p>
            </div>
            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs uppercase tracking-wider mb-1" style="color:#94a3b8">Counsellor</p>
                    <p class="font-medium" style="color:#1e293b">{{ $appointment->counsellor->name ?? 'Not assigned' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider mb-1" style="color:#94a3b8">Concern Description</p>
                    <p style="color:#475569">{{ $appointment->concern }}</p>
                </div>
            </div>
        </div>

        @if($appointment->status === 'completed' && $appointment->subjective)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="font-semibold mb-4" style="color:#1e293b">Session Notes</h3>
            <div class="space-y-4 text-sm">
                @foreach(['subjective'=>'Subjective','objective'=>'Objective','assessment'=>'Assessment','plan'=>'Plan','notes'=>'Remarks'] as $field=>$label)
                    @if($appointment->$field)
                    <div>
                        <p class="text-xs uppercase tracking-wider mb-1" style="color:#94a3b8">{{ $label }}</p>
                        <p class="whitespace-pre-wrap" style="color:#475569">{{ $appointment->$field }}</p>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
