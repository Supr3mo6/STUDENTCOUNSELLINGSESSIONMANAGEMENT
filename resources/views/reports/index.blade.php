<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold" style="color:#1e293b">Reports</h1>
    </x-slot>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
        $summaryCards = [
            ['Pending',   $totals['pending'],   '#f59e0b'],
            ['Approved',  $totals['approved'],  '#6366f1'],
            ['Completed', $totals['completed'], '#22c55e'],
            ['Cancelled', $totals['cancelled'], '#f43f5e'],
        ];
        @endphp
        @foreach($summaryCards as [$label, $value, $color])
        <div class="rounded-2xl p-5 text-white" style="background:{{ $color }};box-shadow:0 6px 20px {{ $color }}44">
            <p class="text-xs font-semibold uppercase tracking-wider opacity-80 mb-2">{{ $label }}</p>
            <p class="text-4xl font-bold">{{ $value }}</p>
            <p class="text-xs opacity-70 mt-1">All time</p>
        </div>
        @endforeach
    </div>

    {{-- Monthly Chart --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-5">
        <h3 class="font-semibold mb-4" style="color:#1e293b">Monthly Sessions — {{ $year }}</h3>
        <canvas id="monthlyChart" height="80"></canvas>
    </div>

    {{-- Concern Type + Monthly Table --}}
    <div class="grid lg:grid-cols-2 gap-5">
        {{-- Concern Type Chart --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="font-semibold mb-4" style="color:#1e293b">Concern Types</h3>
            @if($concerns->count())
                <canvas id="concernChart" height="160"></canvas>
                <div class="mt-4 space-y-2">
                    @foreach($concerns as $c)
                    <div class="flex items-center justify-between text-sm">
                        <span style="color:#475569">{{ $c->concern_type ?? 'Unknown' }}</span>
                        <span class="font-semibold px-2 py-0.5 rounded-full text-xs" style="background:#ede9fe;color:#6366f1">{{ $c->total }}</span>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-center py-8" style="color:#94a3b8">No data available.</p>
            @endif
        </div>

        {{-- Monthly Table --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4" style="border-bottom:1px solid #f1f5f9">
                <h3 class="font-semibold" style="color:#1e293b">Monthly Breakdown — {{ $year }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead style="background:#f8fafc">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Month</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider" style="color:#f59e0b">Pending</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider" style="color:#6366f1">Approved</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider" style="color:#22c55e">Completed</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider" style="color:#f43f5e">Cancelled</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($months as $m)
                        @php $rowTotal = $m['pending'] + $m['approved'] + $m['completed'] + $m['cancelled']; @endphp
                        <tr style="border-bottom:1px solid #f1f5f9;{{ $rowTotal > 0 ? 'background:#fafbff' : '' }}">
                            <td class="px-4 py-3 text-sm font-medium" style="color:#1e293b">{{ $m['label'] }}</td>
                            <td class="px-4 py-3 text-center text-sm" style="color:#92400e">{{ $m['pending'] ?: '—' }}</td>
                            <td class="px-4 py-3 text-center text-sm" style="color:#3730a3">{{ $m['approved'] ?: '—' }}</td>
                            <td class="px-4 py-3 text-center text-sm" style="color:#14532d">{{ $m['completed'] ?: '—' }}</td>
                            <td class="px-4 py-3 text-center text-sm" style="color:#881337">{{ $m['cancelled'] ?: '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    // Monthly bar chart
    new Chart(document.getElementById('monthlyChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($months, 'label')) !!},
            datasets: [
                { label: 'Pending',   data: {!! json_encode(array_column($months, 'pending')) !!},   backgroundColor: 'rgba(245,158,11,0.8)',  borderRadius: 6 },
                { label: 'Approved',  data: {!! json_encode(array_column($months, 'approved')) !!},  backgroundColor: 'rgba(99,102,241,0.8)', borderRadius: 6 },
                { label: 'Completed', data: {!! json_encode(array_column($months, 'completed')) !!}, backgroundColor: 'rgba(34,197,94,0.8)',  borderRadius: 6 },
                { label: 'Cancelled', data: {!! json_encode(array_column($months, 'cancelled')) !!}, backgroundColor: 'rgba(244,63,94,0.8)',  borderRadius: 6 },
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top', labels: { font: { size: 11 }, boxWidth: 12 } } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { precision: 0, color: '#94a3b8', font: { size: 11 } } }
            }
        }
    });

    @if($concerns->count())
    // Concern type doughnut
    new Chart(document.getElementById('concernChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($concerns->pluck('concern_type')) !!},
            datasets: [{
                data: {!! json_encode($concerns->pluck('total')) !!},
                backgroundColor: ['#6366f1','#f59e0b','#22c55e','#f43f5e','#06b6d4'],
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12 } } },
            cutout: '65%'
        }
    });
    @endif
    </script>
</x-app-layout>
