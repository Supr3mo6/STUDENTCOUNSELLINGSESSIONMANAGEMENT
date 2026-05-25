<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', now()->year);

        // Monthly counts by status for selected year
        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $base = CounselingSession::whereYear('scheduled_at', $year)
                ->whereMonth('scheduled_at', $m);
            $months[] = [
                'label'     => date('M', mktime(0, 0, 0, $m, 1)),
                'pending'   => (clone $base)->where('status', 'pending')->count(),
                'approved'  => (clone $base)->where('status', 'approved')->count(),
                'completed' => (clone $base)->where('status', 'completed')->count(),
                'cancelled' => (clone $base)->where('status', 'cancelled')->count(),
            ];
        }

        // Concern type frequency
        $concerns = CounselingSession::selectRaw('concern_type, count(*) as total')
            ->whereNotNull('concern_type')
            ->groupBy('concern_type')
            ->orderByDesc('total')
            ->get();

        // Available years
        $years = CounselingSession::selectRaw('YEAR(scheduled_at) as yr')
            ->groupBy('yr')->orderByDesc('yr')->pluck('yr')->toArray();
        if (empty($years)) $years = [now()->year];

        // Totals
        $totals = [
            'pending'   => CounselingSession::where('status', 'pending')->count(),
            'approved'  => CounselingSession::where('status', 'approved')->count(),
            'completed' => CounselingSession::where('status', 'completed')->count(),
            'cancelled' => CounselingSession::where('status', 'cancelled')->count(),
        ];

        return view('reports.index', compact('months', 'concerns', 'year', 'years', 'totals'));
    }
}
