<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold" style="color:#1e293b">My Counselling History</h1>
    </x-slot>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead style="background:#f8fafc;border-bottom:1px solid #e2e8f0">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Counsellor</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Type</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Scheduled</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $a)
                    <tr style="border-bottom:1px solid #f1f5f9;transition:background 0.15s"
                        onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background=''">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-sm"
                                     style="background:linear-gradient(135deg,#6366f1,#7c3aed)">
                                    {{ strtoupper(substr($a->counsellor->name ?? '?', 0, 1)) }}
                                </div>
                                <span class="text-sm font-medium" style="color:#1e293b">{{ $a->counsellor->name ?? 'Not assigned' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($a->concern_type)
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full" style="background:#ede9fe;color:#6366f1">{{ $a->concern_type }}</span>
                            @else <span style="color:#94a3b8">—</span> @endif
                        </td>
                        <td class="px-6 py-4 text-sm" style="color:#64748b">{{ $a->scheduled_at->format('M d, Y H:i') }}</td>
                        <td class="px-6 py-4">
                            @php
                            $badge = match($a->status) {
                                'approved'  => 'background:#dbeafe;color:#1d4ed8',
                                'completed' => 'background:#dcfce7;color:#15803d',
                                'cancelled' => 'background:#fee2e2;color:#b91c1c',
                                default     => 'background:#fef9c3;color:#a16207',
                            };
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full" style="{{ $badge }}">{{ ucfirst($a->status) }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('history.show', $a) }}"
                               class="text-xs font-semibold px-3 py-1.5 rounded-lg"
                               style="background:#ede9fe;color:#6366f1">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center" style="background:#f1f5f9">
                                    <svg class="w-7 h-7" style="color:#cbd5e1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <p class="text-sm" style="color:#94a3b8">No counselling history yet.</p>
                                <a href="{{ route('appointments.create') }}"
                                   class="text-xs font-semibold px-4 py-2 rounded-xl text-white"
                                   style="background:linear-gradient(135deg,#6366f1,#7c3aed)">Book an Appointment</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($appointments->hasPages())
        <div class="px-6 py-4" style="border-top:1px solid #f1f5f9">{{ $appointments->links() }}</div>
        @endif
    </div>
</x-app-layout>
