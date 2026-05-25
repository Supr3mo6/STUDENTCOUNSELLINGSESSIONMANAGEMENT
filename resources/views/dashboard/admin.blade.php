<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold text-slate-800 dark:text-white">Admin Dashboard</h1>
    </x-slot>

    {{-- Announcements Banner --}}
    @if($announcements->count())
        <div class="mb-5 rounded-2xl px-5 py-3 flex items-center gap-3 shadow" style="background: linear-gradient(135deg, #6366f1, #7c3aed)">
            <svg class="w-5 h-5 shrink-0" style="color:#fff" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd"/></svg>
            <p style="color:#fff;font-size:0.875rem;font-weight:500"><strong>{{ $announcements->first()->title }}:</strong> {{ Str::limit($announcements->first()->body, 80) }}</p>
        </div>
    @endif

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
        $cards = [
            ['Students',       $stats['students'],   'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'Registered students'],
            ['Counsellors',    $stats['counsellors'],'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'Active counsellors'],
            ['Total Sessions', $stats['total'],      'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'All time sessions'],
            ['Pending',        $stats['pending'],    'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'Awaiting approval'],
        ];
        @endphp
        @foreach($cards as [$label, $value, $icon, $sub])
        <div class="rounded-2xl p-5 text-white" style="background:#6366f1;box-shadow:0 8px 24px rgba(99,102,241,0.3)">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold uppercase tracking-wider opacity-80">{{ $label }}</p>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.2)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                </div>
            </div>
            <p class="text-4xl font-bold">{{ $value }}</p>
            <p class="text-xs opacity-70 mt-1">{{ $sub }}</p>
        </div>
        @endforeach
    </div>

    {{-- Chart + Recent Sessions --}}
    <div class="grid lg:grid-cols-3 gap-5">
        {{-- Chart --}}
        <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-800 dark:text-white">Session Overview</h3>
                <div class="flex items-center gap-4 text-xs" style="color:#64748b">
                    <span class="flex items-center gap-1.5">
                        <span class="inline-block w-3 h-3 rounded-sm" style="background:#6366f1"></span>Sessions
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="inline-block w-4 h-0.5 rounded" style="background:#22c55e"></span>Cumulative
                    </span>
                </div>
            </div>
            <canvas id="sessionChart" height="110"></canvas>
        </div>

        {{-- Status Breakdown --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <h3 class="font-semibold text-slate-800 dark:text-white mb-4">Status Breakdown</h3>
            <div class="space-y-3">
                @php
                $statusConfig = [
                    'pending'   => ['Pending',   '#f59e0b', 'rgba(245,158,11,0.12)',  '#92400e'],
                    'approved'  => ['Approved',  '#6366f1', 'rgba(99,102,241,0.12)', '#3730a3'],
                    'completed' => ['Completed', '#22c55e', 'rgba(34,197,94,0.12)',  '#14532d'],
                    'cancelled' => ['Cancelled', '#f43f5e', 'rgba(244,63,94,0.12)',  '#881337'],
                ];
                @endphp
                @foreach($statusConfig as $key => [$label, $barColor, $badgeBg, $badgeText])
                @php $pct = $stats['total'] > 0 ? round(($stats[$key]/$stats['total'])*100) : 0; @endphp
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full inline-block" style="background:{{ $barColor }}"></span>
                            <span class="text-sm text-slate-600">{{ $label }}</span>
                        </div>
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full" style="background:{{ $badgeBg }};color:{{ $barColor }}">{{ $stats[$key] }}</span>
                    </div>
                    <div class="w-full rounded-full h-2" style="background:#f1f5f9">
                        <div class="h-2 rounded-full transition-all" style="width:{{ max($pct,2) }}%;background:{{ $barColor }}"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-5 space-y-2">
                <a href="{{ route('users.index', ['role'=>'student']) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition text-sm font-medium text-slate-700 dark:text-slate-300">
                    <span>Manage Students</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('users.index', ['role'=>'counsellor']) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition text-sm font-medium text-slate-700 dark:text-slate-300">
                    <span>Manage Counsellors</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('appointments.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 transition text-sm font-semibold text-white">
                    <span>View All Sessions</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Recent Sessions Table --}}
    <div class="mt-5 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800 dark:text-white">Recent Sessions</h3>
            <a href="{{ route('appointments.index') }}" class="text-xs font-semibold" style="color:#6366f1">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                <thead>
                    <tr style="background:#f8fafc">
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Student</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Counsellor</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Type</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Scheduled</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($recent as $s)
                    <tr style="transition:background 0.15s" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                        <td class="px-5 py-3 text-sm font-medium" style="color:#1e293b">{{ $s->student->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-sm" style="color:#64748b">{{ $s->counsellor->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-sm" style="color:#64748b">
                            @if($s->concern_type)
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium" style="background:#ede9fe;color:#5b21b6">{{ $s->concern_type }}</span>
                            @else —
                            @endif
                        </td>
                        <td class="px-5 py-3 text-sm" style="color:#64748b">{{ $s->scheduled_at->format('M d, Y H:i') }}</td>
                        <td class="px-5 py-3">
                            @php
                            $badge = match($s->status) {
                                'approved'  => ['background:#dbeafe;color:#1d4ed8', 'Approved'],
                                'completed' => ['background:#dcfce7;color:#15803d', 'Completed'],
                                'cancelled' => ['background:#fee2e2;color:#b91c1c', 'Cancelled'],
                                default     => ['background:#fef9c3;color:#a16207', 'Pending'],
                            };
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full" style="{{ $badge[0] }}">{{ $badge[1] }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-sm" style="color:#94a3b8">No sessions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
    const ctx = document.getElementById('sessionChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthLabels) !!},
            datasets: [
                {
                    type: 'bar',
                    label: 'Sessions',
                    data: {!! json_encode($monthlyData) !!},
                    backgroundColor: 'rgba(99,102,241,0.75)',
                    borderRadius: 8,
                    borderSkipped: false,
                    yAxisID: 'y',
                },
                {
                    type: 'line',
                    label: 'Cumulative',
                    data: {!! json_encode($cumulative) !!},
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34,197,94,0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#22c55e',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y',
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#1e293b',
                    bodyColor: '#475569',
                    borderColor: '#e2e8f0',
                    borderWidth: 1,
                    padding: 10,
                    callbacks: {
                        label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y} session${ctx.parsed.y !== 1 ? 's' : ''}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { precision: 0, color: '#94a3b8', font: { size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 11 } }
                }
            }
        }
    });
    </script>
</x-app-layout>
